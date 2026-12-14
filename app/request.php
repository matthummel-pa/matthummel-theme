<?php

/**
 * Update and fix requests: the matthummel/request-form handler and the one-time draft of /request/.
 *
 * New projects keep using the contact form and /start/. This form is for changes to a site that
 * already exists.
 *
 * @since 3.76.0
 */

namespace App;

defined('ABSPATH') || exit;

/**
 * Choices for the two menus on the request form, stored value => label.
 *
 * @return array{kind: array<string, string>, when: array<string, string>, worked: array<string, string>}
 */
function mh_request_choices(): array
{
    return [
        'kind' => [
            'fix' => __('Fix something broken', 'sage'),
            'change' => __('Change something', 'sage'),
            'add' => __('Add something new', 'sage'),
            'unsure' => __('Not sure', 'sage'),
        ],
        'when' => [
            'none' => __('No fixed date', 'sage'),
            'two-weeks' => __('Within two weeks', 'sage'),
            'month' => __('Within a month', 'sage'),
            'date' => __('By a certain date (add it above)', 'sage'),
        ],
        'worked' => [
            'yes' => __('Yes', 'sage'),
            'no' => __('No', 'sage'),
        ],
    ];
}

/**
 * Longest value kept for each typed field.
 *
 * @return array<string, int>
 */
function mh_request_limits(): array
{
    return ['name' => 100, 'email' => 254, 'site' => 300, 'details' => 5000];
}

/** Transient key for the visitor's unsent request, scoped to IP and user-agent. */
function mh_request_draft_key(): string
{
    $ip = sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'] ?? ''));
    $ua = sanitize_text_field(wp_unslash($_SERVER['HTTP_USER_AGENT'] ?? ''));

    return 'mh_rq_'.md5($ip.'|'.$ua);
}

/**
 * The visitor's unsent request, so a failed send does not lose what they typed.
 *
 * @return array{values: array<string, string>, errors: list<string>}
 */
function mh_request_draft(): array
{
    $draft = get_transient(mh_request_draft_key());

    return [
        'values' => is_array($draft) && is_array($draft['values'] ?? null) ? array_map('strval', $draft['values']) : [],
        'errors' => is_array($draft) && is_array($draft['errors'] ?? null) ? array_values(array_map('strval', $draft['errors'])) : [],
    ];
}

/**
 * A typed web address as an http(s) URL, or an empty string when it is not one.
 * "example.com" is accepted and gets a scheme.
 */
function mh_request_site_url(string $raw): string
{
    $url = esc_url_raw(trim($raw), ['http', 'https']);
    $host = (string) wp_parse_url($url, PHP_URL_HOST);

    return preg_match('/^[^\s%]+\.[^\s%.]{2,}$/', $host) === 1 ? $url : '';
}

/**
 * Validate and deliver a posted request, then redirect.
 */
function mh_handle_request_form(): void
{
    $action = isset($_POST['action']) ? sanitize_key(wp_unslash($_POST['action'])) : '';
    if ($action !== 'mh_request') {
        return;
    }

    $page = get_page_by_path('request');
    $fallback = $page instanceof \WP_Post ? (string) get_permalink($page) : home_url('/request/');
    $back = remove_query_arg('request_status', mh_contact_return_url($fallback));
    $thankyou = get_page_by_path('thank-you');
    $thankyouUrl = $thankyou instanceof \WP_Post ? (string) get_permalink($thankyou) : home_url('/thank-you/');

    $redirect = static function (string $status) use ($back, $thankyouUrl): void {
        wp_safe_redirect($status === 'ok'
            ? add_query_arg('from', 'request', $thankyouUrl)
            : add_query_arg('request_status', $status, $back).'#request-status');
        exit;
    };

    $values = [];
    foreach (['name', 'kind', 'when', 'worked'] as $key) {
        $values[$key] = sanitize_text_field(wp_unslash($_POST['mh_'.$key] ?? ''));
    }
    // Kept as typed for the redisplayed form; validated with is_email() below.
    $values['email'] = sanitize_text_field(wp_unslash($_POST['mh_email'] ?? ''));
    $values['details'] = sanitize_textarea_field(wp_unslash($_POST['mh_details'] ?? ''));
    // Not sanitize_text_field(): it drops %xx from addresses. Validated by esc_url_raw() and escaped on output.
    $rawSite = $_POST['mh_site'] ?? ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- unslashed and stripped on the next line.
    $values['site'] = is_string($rawSite) ? wp_strip_all_tags(wp_unslash($rawSite), true) : '';

    // The form sets the same limits. These stop a script from filling the options table.
    foreach (mh_request_limits() as $key => $limit) {
        $values[$key] = mb_substr($values[$key], 0, $limit);
    }

    $save = static function (array $errors) use ($values): void {
        set_transient(mh_request_draft_key(), ['values' => $values, 'errors' => $errors], 10 * MINUTE_IN_SECONDS);
    };

    $nonce = sanitize_text_field(wp_unslash($_POST['mh_request_nonce'] ?? ''));
    if (! wp_verify_nonce($nonce, 'mh_request')) {
        // Usually an expired page. Keep the text only for this site, so another site cannot prefill the form.
        $origin = esc_url_raw(wp_unslash($_SERVER['HTTP_ORIGIN'] ?? ''));
        if (wp_parse_url($origin, PHP_URL_HOST) === wp_parse_url(home_url(), PHP_URL_HOST)) {
            $save([]);
        }
        $redirect('failed');
    }

    // Honeypot: bots fill this; pretend success so bots stop retrying.
    if (! empty($_POST['mh_hp'])) {
        $redirect('ok');
    }

    $choices = mh_request_choices();
    $email = sanitize_email($values['email']);
    $site = mh_request_site_url($values['site']);

    $errors = array_keys(array_filter([
        'name' => $values['name'] === '',
        'email' => ! is_email($values['email']),
        'site' => $site === '',
        'kind' => ! isset($choices['kind'][$values['kind']]),
        'details' => $values['details'] === '',
    ]));

    if ($errors !== []) {
        $save($errors);
        $redirect('error');
    }

    $kind = $choices['kind'][$values['kind']];
    $when = $choices['when'][$values['when']] ?? '';
    $worked = $choices['worked'][$values['worked']] ?? '';

    $lines = [
        'Website: '.$site,
        'Request: '.$kind,
    ];
    if ($when !== '') {
        $lines[] = 'Needed: '.$when;
    }
    if ($worked !== '') {
        $lines[] = 'Worked together before: '.$worked;
    }
    $message = implode("\n", $lines)."\n\n".$values['details'];
    /* translators: %s: the kind of change asked for, e.g. "Fix something broken". */
    $subject = sprintf(__('Update request: %s', 'sage'), $kind);

    // Sent in the contact form's shape so the CRM workflow needs no new branch.
    $sent = mh_crm_deliver(
        [
            'form' => 'contact',
            'name' => $values['name'],
            'email' => $email,
            'who' => '',
            'who_key' => '',
            'subject' => $subject,
            'message' => $message,
            'page' => $back,
            'project' => '',
            'url' => $site,
        ],
        $subject,
        "Name: {$values['name']}\nEmail: {$email}\n{$message}",
        $values['name'],
        $email
    );

    if (! $sent) {
        $save([]);
        $redirect('failed');
    }

    delete_transient(mh_request_draft_key());
    $redirect('ok');
}
add_action('init', __NAMESPACE__.'\\mh_handle_request_form');

/** Block markup for the first draft of /request/. After that the copy is edited in the block editor. */
function mh_request_page_markup(): string
{
    $text = static fn (string $value, string $style = ''): string => mh_blocks_paragraph(esc_html($value), $style);

    $out = mh_blocks_wrap(
        'matthummel/hero',
        ['eyebrow' => __('Updates and fixes', 'sage')],
        mh_blocks_heading(__('Request an Update or Fix', 'sage'), 1)
        .$text(__('Is something on your site broken or out of date? Tell me about it. I read every request myself.', 'sage'), 'lead')
        .mh_blocks_paragraph(sprintf(
            /* translators: %s: contact page URL. */
            __('Planning a new website? Use the <a href="%s">project form</a> instead.', 'sage'),
            esc_url(home_url('/contact/'))
        ))
    );

    $out .= mh_blocks_section(
        ['anchor' => 'help', 'navLabel' => __('What I help with', 'sage')],
        mh_blocks_heading(__('What I Can Help With', 'sage'))
        .mh_blocks_list([
            __('Fixing something that stopped working', 'sage'),
            __('Changing text, layouts, or page sections', 'sage'),
            __('Adding a feature, such as booking or a better contact form', 'sage'),
            __('Cleaning up a messy site', 'sage'),
            __('Connecting your site to another tool', 'sage'),
        ], 'checklist')
    );

    $out .= mh_blocks_section(
        ['anchor' => 'next', 'navLabel' => __('What happens next', 'sage'), 'tone' => 'alt'],
        mh_blocks_heading(__('What Happens Next', 'sage'))
        .mh_blocks_cards([
            ['title' => __('You send the form', 'sage'), 'body' => esc_html__('A few sentences are enough.', 'sage')],
            ['title' => __('I reply within one business day (ET)', 'sage'), 'body' => esc_html__('You get questions, a written plan with one price, or an honest no.', 'sage')],
            ['title' => __('You decide', 'sage'), 'body' => esc_html__('Nothing starts until you say yes. Then I send a payment link.', 'sage')],
            ['title' => __('You check the work', 'sage'), 'body' => esc_html__('You see it on a preview link (a private test copy) before it goes live.', 'sage')],
        ], 2, true)
    );

    $out .= mh_blocks_section(
        ['anchor' => 'fit', 'navLabel' => __('Not a fit', 'sage')],
        mh_blocks_heading(__('When I\'m Not the Right Fit', 'sage'))
        .mh_blocks_list([
            __('Design-only projects', 'sage'),
            __('Ads or social media management', 'sage'),
        ])
    );

    $out .= mh_blocks_section(
        ['anchor' => 'send', 'navLabel' => __('Send', 'sage'), 'tone' => 'alt'],
        mh_blocks_heading(__('Send Your Request', 'sage'))
        .mh_blocks_data('request-form')
    );

    return $out;
}

/**
 * Create /request/ once, as a draft, so nothing is public until it has been read and published.
 * A page that already uses that address is left alone.
 */
function mh_ensure_request_page(): void
{
    // add_option() fails when the flag exists, so two requests cannot both create the page.
    if (wp_installing() || get_option('mh_request_page_seeded') || ! add_option('mh_request_page_seeded', '1')) {
        return;
    }

    if (get_page_by_path('request') instanceof \WP_Post) {
        return;
    }

    $id = wp_insert_post([
        'post_title' => __('Request an update', 'sage'),
        'post_name' => 'request',
        'post_status' => 'draft',
        'post_type' => 'page',
        'post_content' => wp_slash(trim(mh_request_page_markup())."\n"),
    ], true);

    if (is_wp_error($id)) {
        delete_option('mh_request_page_seeded');

        return;
    }

    update_post_meta($id, '_wp_page_template', MH_BLOCK_PAGE_TEMPLATE);
    update_post_meta($id, MH_BLOCK_PAGE_META, '1');
    update_post_meta($id, 'rank_math_title', __('Request a WordPress Update or Fix | Matt Hummel', 'sage'));
    update_post_meta($id, 'rank_math_description', __('Need a change or fix on your WordPress site? Tell me what\'s going on. I\'ll answer with questions, a plan and price, or an honest no.', 'sage'));
}
add_action('init', __NAMESPACE__.'\\mh_ensure_request_page', 61);
