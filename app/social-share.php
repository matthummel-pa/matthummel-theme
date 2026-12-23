<?php

/**
 * Journal social share: frontend buttons + editor draft generators / auto-share.
 */

namespace App;

defined('ABSPATH') || exit;

require_once __DIR__.'/social-ai.php';
require_once __DIR__.'/social-settings.php';
require_once __DIR__.'/bundled-plugins.php';

/** Soft caps for draft generators (platform guidance, not hard API limits). */
const MH_SOCIAL_FACEBOOK_MAX = 400;

const MH_SOCIAL_REDDIT_TITLE_MAX = 300;

const MH_SOCIAL_REDDIT_BODY_MAX = 900;

const MH_SOCIAL_LINKEDIN_MAX = 700;

/**
 * Share intent URLs for a journal post (frontend + admin “open share” buttons).
 *
 * @return array{
 *   bluesky: string,
 *   linkedin: string,
 *   facebook: string,
 *   reddit: string,
 *   url: string,
 *   title: string
 * }
 */
function mh_post_share_urls(int $postId = 0, string $prefill = ''): array
{
    $post = get_post($postId > 0 ? $postId : get_the_ID());
    $url = $post instanceof \WP_Post ? (string) get_permalink($post) : '';
    $title = $post instanceof \WP_Post
        ? html_entity_decode(get_the_title($post), ENT_QUOTES | ENT_HTML5, 'UTF-8')
        : '';

    $text = trim($prefill);
    if ($text === '' && $title !== '') {
        $text = $title;
    }

    $blueskyText = $text;
    if ($url !== '' && ! str_contains($blueskyText, $url)) {
        $blueskyText = trim($blueskyText === '' ? $url : $blueskyText."\n\n".$url);
    }
    if (function_exists(__NAMESPACE__.'\\mh_bluesky_trim_text')) {
        // Intent compose counts the full string; keep under ~300 graphemes.
        $blueskyText = mh_bluesky_trim_text($blueskyText, 300);
    }

    return [
        'url' => $url,
        'title' => $title,
        'bluesky' => 'https://bsky.app/intent/compose?text='.rawurlencode($blueskyText),
        'linkedin' => 'https://www.linkedin.com/sharing/share-offsite/?url='.rawurlencode($url),
        'facebook' => 'https://www.facebook.com/sharer/sharer.php?u='.rawurlencode($url),
        'reddit' => 'https://www.reddit.com/submit?url='.rawurlencode($url).'&title='.rawurlencode($title),
    ];
}

/**
 * Plain excerpt helper for social drafts.
 */
function mh_social_post_excerpt(\WP_Post $post, int $words = 28): string
{
    $excerpt = has_excerpt($post)
        ? get_the_excerpt($post)
        : wp_trim_words(wp_strip_all_tags((string) $post->post_content), $words);

    return html_entity_decode(wp_strip_all_tags((string) $excerpt), ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

function mh_social_trim(string $text, int $max): string
{
    $text = trim(preg_replace('/\s+/u', ' ', $text) ?? $text);
    if (mb_strlen($text, 'UTF-8') <= $max) {
        return $text;
    }
    $cut = mb_substr($text, 0, $max, 'UTF-8');
    $cut = preg_replace('/\s+\S*$/u', '', $cut) ?? $cut;

    return rtrim($cut, '.,;:!?'." \t").'…';
}

/**
 * @return array{ok: bool, network: string, title: string, body: string, text: string, tips: list<string>, share_url: string, message: string}
 */
function mh_social_generate_draft(int $postId, string $network, bool $useAi = false): array
{
    $network = strtolower(sanitize_key($network));
    $empty = [
        'ok' => false,
        'network' => $network,
        'title' => '',
        'body' => '',
        'text' => '',
        'tips' => [],
        'share_url' => '',
        'message' => 'Unknown network.',
    ];

    $post = get_post($postId);
    if (! $post instanceof \WP_Post || $post->post_type !== 'post') {
        $empty['message'] = 'Not a journal post.';

        return $empty;
    }

    $url = (string) get_permalink($post);
    $title = html_entity_decode(get_the_title($post), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $excerpt = mh_social_post_excerpt($post);

    return match ($network) {
        'bluesky' => mh_social_draft_bluesky($post, $useAi),
        'facebook' => mh_social_draft_facebook($post, $title, $excerpt, $url, $useAi),
        'reddit' => mh_social_draft_reddit($post, $title, $excerpt, $url, $useAi),
        'linkedin' => mh_social_draft_linkedin($post, $title, $excerpt, $url, $useAi),
        'devto' => mh_social_draft_devto($post),
        default => $empty,
    };
}

/**
 * @return array{ok: bool, network: string, title: string, body: string, text: string, tips: list<string>, share_url: string, message: string}
 */
function mh_social_draft_bluesky(\WP_Post $post, bool $useAi): array
{
    $prepared = mh_bluesky_prepare_share((int) $post->ID, $useAi, true);
    if ($prepared['ok'] && $prepared['body'] !== '') {
        update_post_meta((int) $post->ID, '_mh_bluesky_custom_text', sanitize_textarea_field($prepared['body']));
    }
    $urls = mh_post_share_urls((int) $post->ID, (string) ($prepared['body'] ?? ''));

    return [
        'ok' => (bool) $prepared['ok'],
        'network' => 'bluesky',
        'title' => '',
        'body' => (string) ($prepared['body'] ?? ''),
        'text' => (string) ($prepared['text'] ?? ''),
        'tips' => [
            'Hard limit is 300 graphemes (characters including emoji).',
            'Put the link on its own line — Bluesky link facets work best that way.',
            'Skip hashtag spam; one clear sentence beats a keyword pile.',
            'App password lives in Appearance → Social & AI (never your account password).',
        ],
        'share_url' => $urls['bluesky'],
        'message' => (string) ($prepared['message'] ?? ''),
    ];
}

/**
 * @return array{ok: bool, network: string, title: string, body: string, text: string, tips: list<string>, share_url: string, message: string}
 */
function mh_social_draft_facebook(\WP_Post $post, string $title, string $excerpt, string $url, bool $useAi): array
{
    $body = null;
    if ($useAi) {
        $body = mh_social_ai_compose($post, 'facebook', MH_SOCIAL_FACEBOOK_MAX);
    }
    if (! is_string($body) || $body === '') {
        $body = mh_social_trim(
            'New on the journal: '.$title.($excerpt !== '' ? '. '.$excerpt : '')."\n\n".$url,
            MH_SOCIAL_FACEBOOK_MAX
        );
    } elseif (! str_contains($body, $url)) {
        $body = mh_social_trim($body."\n\n".$url, MH_SOCIAL_FACEBOOK_MAX + 80);
    }

    update_post_meta((int) $post->ID, '_mh_social_facebook_text', sanitize_textarea_field($body));
    $urls = mh_post_share_urls((int) $post->ID);

    return [
        'ok' => true,
        'network' => 'facebook',
        'title' => '',
        'body' => $body,
        'text' => $body,
        'tips' => [
            'Lead with the takeaway, then the link — Facebook truncates long walls.',
            'Native share dialog uses the page URL + Open Graph; paste this text into the composer if you want custom copy.',
            'One clear CTA (“questions welcome”) beats emoji decoration.',
        ],
        'share_url' => $urls['facebook'],
        'message' => $useAi && mh_social_ai_available() ? 'Facebook draft ready (AI).' : 'Facebook draft ready.',
    ];
}

/**
 * @return array{ok: bool, network: string, title: string, body: string, text: string, tips: list<string>, share_url: string, message: string}
 */
function mh_social_draft_reddit(\WP_Post $post, string $title, string $excerpt, string $url, bool $useAi): array
{
    $redditTitle = mh_social_trim($title, MH_SOCIAL_REDDIT_TITLE_MAX);
    $body = null;
    if ($useAi) {
        $body = mh_social_ai_compose($post, 'reddit', MH_SOCIAL_REDDIT_BODY_MAX);
    }
    if (! is_string($body) || $body === '') {
        $body = "I wrote this up.\n\n"
            .($excerpt !== '' ? $excerpt."\n\n" : '')
            ."Full post: {$url}\n\n"
            .'Happy to answer questions in the comments.';
        $body = mh_social_trim($body, MH_SOCIAL_REDDIT_BODY_MAX);
    }

    update_post_meta((int) $post->ID, '_mh_social_reddit_title', sanitize_text_field($redditTitle));
    update_post_meta((int) $post->ID, '_mh_social_reddit_text', sanitize_textarea_field($body));

    $share = 'https://www.reddit.com/submit?url='.rawurlencode($url).'&title='.rawurlencode($redditTitle);

    return [
        'ok' => true,
        'network' => 'reddit',
        'title' => $redditTitle,
        'body' => $body,
        'text' => $redditTitle."\n\n".$body,
        'tips' => [
            'Title sells the click — specific > clever. Stay under ~300 characters.',
            'Read the subreddit rules before posting (self-promo limits, flair, link vs text).',
            'For link posts, the URL is the post; keep self-text short. For text posts, put the URL in the body once.',
            'Engage in comments — Reddit rewards replies more than drive-by links.',
        ],
        'share_url' => $share,
        'message' => $useAi && mh_social_ai_available() ? 'Reddit draft ready (AI).' : 'Reddit draft ready.',
    ];
}

/**
 * @return array{ok: bool, network: string, title: string, body: string, text: string, tips: list<string>, share_url: string, message: string}
 */
function mh_social_draft_linkedin(\WP_Post $post, string $title, string $excerpt, string $url, bool $useAi): array
{
    $body = null;
    if ($useAi) {
        $body = mh_social_ai_compose($post, 'linkedin', MH_SOCIAL_LINKEDIN_MAX);
    }
    if (! is_string($body) || $body === '') {
        $body = mh_social_trim(
            $title."\n\n".($excerpt !== '' ? $excerpt."\n\n" : '')."I wrote this up here:\n{$url}",
            MH_SOCIAL_LINKEDIN_MAX
        );
    } elseif (! str_contains($body, $url)) {
        $body = mh_social_trim($body."\n\n{$url}", MH_SOCIAL_LINKEDIN_MAX + 80);
    }

    update_post_meta((int) $post->ID, '_mh_social_linkedin_text', sanitize_textarea_field($body));
    $urls = mh_post_share_urls((int) $post->ID);

    return [
        'ok' => true,
        'network' => 'linkedin',
        'title' => '',
        'body' => $body,
        'text' => $body,
        'tips' => [
            'First two lines show before “see more” — put the hook there.',
            'LinkedIn’s share dialog primarily uses the URL; paste custom copy into the composer.',
            'First person, one idea, no fake metrics.',
        ],
        'share_url' => $urls['linkedin'],
        'message' => $useAi && mh_social_ai_available() ? 'LinkedIn draft ready (AI).' : 'LinkedIn draft ready.',
    ];
}

/**
 * DEV.to “what tends to rank” checklist + pointers to the export box.
 *
 * @return array{ok: bool, network: string, title: string, body: string, text: string, tips: list<string>, share_url: string, message: string}
 */
function mh_social_draft_devto(\WP_Post $post): array
{
    $prepared = function_exists(__NAMESPACE__.'\\mh_devto_prepare_export')
        ? mh_devto_prepare_export((int) $post->ID, false)
        : ['ok' => false, 'title' => get_the_title($post), 'tags' => [], 'markdown' => ''];

    $tags = is_array($prepared['tags'] ?? null) ? $prepared['tags'] : [];
    $tagLine = $tags !== [] ? implode(', ', array_slice($tags, 0, 4)) : 'wordpress, webdev, php, beginners';
    $title = (string) ($prepared['title'] ?? get_the_title($post));
    $checklist = <<<MD
# {$title}

Suggested tags: {$tagLine}

## DEV.to ranking checklist
1. Specific title with a clear outcome (not “My thoughts on X”).
2. Cover image 1000×420; add alt text on images in the body.
3. Canonical URL pointing back to this journal post (export box sets this).
4. 3–4 tags max; pick ones with active readers (wordpress, webdev, php, beginners…).
5. Open with a short problem → what you built → who it helps. First screen matters.
6. Subheads every few screens; one code sample readers can paste.
7. End with a question so comments start — replies boost distribution.
8. Publish when your timezone’s developers are awake; bump once with a meaningful edit, not spam republish.

Use the **DEV.to** sidebar box to preview Markdown, save a draft, or publish via API.
MD;

    $exportUrl = (string) get_post_meta((int) $post->ID, '_mh_devto_export_url', true);

    return [
        'ok' => true,
        'network' => 'devto',
        'title' => $title,
        'body' => $checklist,
        'text' => $checklist,
        'tips' => [
            'Canonical URL back to matthummel.com avoids duplicate-content confusion.',
            'Series + consistent tags help returning readers more than one viral swing.',
            'API key: Appearance → Social & AI.',
        ],
        'share_url' => $exportUrl !== '' ? $exportUrl : 'https://dev.to/new',
        'message' => 'DEV.to checklist ready. Use the DEV.to box to export or publish.',
    ];
}

/**
 * Optional OpenAI draft for Facebook / Reddit / LinkedIn. Fails soft.
 */
function mh_social_ai_compose(\WP_Post $post, string $network, int $maxChars): ?string
{
    if (! mh_social_ai_available()) {
        return null;
    }

    $title = get_the_title($post);
    $excerpt = mh_social_post_excerpt($post, 40);
    $voices = [
        'facebook' => 'Friendly Facebook post. First person (I/my). 2–4 short sentences. No hashtag spam.',
        'reddit' => 'Reddit self-post body only (no title). First person. Helpful, not salesy. Invite questions.',
        'linkedin' => 'LinkedIn post. First person. Hook in line 1. Plain technical voice. No fake metrics.',
    ];
    $voice = $voices[$network] ?? 'Short social post. First person.';

    $prompt = "{$voice}\n"
        .'Max '.($maxChars - mb_strlen(mh_social_audience_line((int) $post->ID, $network), 'UTF-8'))." characters. Do NOT wrap in quotes.\n"
        ."You may omit the URL — I may append it.\n\n"
        .mh_social_rules_prompt((int) $post->ID, $network)."\n"
        ."Title: {$title}\n"
        ."Summary: {$excerpt}";

    // Leave room for the "For ...:" line the editor adds.
    $maxChars -= mb_strlen(mh_social_audience_line((int) $post->ID, $network), 'UTF-8') + 1;
    $text = mh_social_ai_complete('You write social posts for a WordPress developer journal.', $prompt, 500);
    if ($text === null) {
        return null;
    }

    return mh_social_trim($text, $maxChars);
}

/* ───────────────────────── Facebook Page posting ───────────────────────── */

/** Facebook Page ID from wp-config or the Customizer. */
function mh_facebook_page_id(): string
{
    if (defined('MH_FACEBOOK_PAGE_ID') && (string) MH_FACEBOOK_PAGE_ID !== '') {
        return (string) MH_FACEBOOK_PAGE_ID;
    }

    return trim((string) get_theme_mod('mh_facebook_page_id', ''));
}

/** Facebook Page access token from wp-config or the Customizer. Never printed. */
function mh_facebook_page_token(): string
{
    if (defined('MH_FACEBOOK_PAGE_TOKEN') && (string) MH_FACEBOOK_PAGE_TOKEN !== '') {
        return (string) MH_FACEBOOK_PAGE_TOKEN;
    }

    return trim((string) get_theme_mod('mh_facebook_page_token', ''));
}

/**
 * Meta app secret from wp-config or the Customizer. Optional: only needed when the app has
 * "Require App Secret" on, which makes Graph calls carry an appsecret_proof. Never printed.
 */
function mh_facebook_app_secret(): string
{
    if (defined('MH_FACEBOOK_APP_SECRET') && (string) MH_FACEBOOK_APP_SECRET !== '') {
        return (string) MH_FACEBOOK_APP_SECRET;
    }

    return trim((string) get_theme_mod('mh_facebook_app_secret', ''));
}

/** Whether the editor can post straight to the Page. */
function mh_facebook_can_post(): bool
{
    return mh_facebook_page_id() !== '' && mh_facebook_page_token() !== '';
}

const MH_FACEBOOK_API = 'https://graph.facebook.com/v27.0/';

const MH_FACEBOOK_OPTIONS_META = '_mh_facebook_options';

/**
 * @return array{attach: string, link_in: string, alt: string, when: string, time: string, button: string, countries: list<string>, comment: string}
 */
function mh_facebook_options_clean(mixed $raw): array
{
    $raw = is_array($raw) ? $raw : [];
    $str = static fn (string $key): string => is_string($raw[$key] ?? null) ? trim($raw[$key]) : '';
    $pick = static fn (string $value, array $allowed): string => in_array($value, $allowed, true) ? $value : $allowed[0];

    $countries = is_array($raw['countries'] ?? null) ? $raw['countries'] : explode(',', $str('countries'));
    $countries = array_map(static fn ($c): string => sanitize_text_field(strtoupper(trim((string) $c))), $countries);
    $time = $str('time');
    $linkIn = $pick($str('link_in'), ['comment', 'post']);
    $attach = $pick($str('attach'), ['photo', 'media', 'link', 'text']);

    return [
        // A link preview puts the link in the post, so it cannot be used with the link in a comment.
        'attach' => $linkIn === 'comment' && $attach === 'link' ? 'photo' : $attach,
        'link_in' => $linkIn,
        'alt' => sanitize_text_field($str('alt')),
        'when' => $pick($str('when'), ['now', 'schedule', 'draft']),
        'time' => preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $time) === 1 ? $time : '',
        'button' => $pick($str('button'), ['', 'LEARN_MORE', 'SIGN_UP', 'SHOP_NOW', 'BOOK_TRAVEL', 'GET_QUOTE']),
        // Mistakes are kept so that posting can refuse them instead of dropping the limit.
        'countries' => array_values(array_unique(array_filter($countries, static fn (string $c): bool => $c !== ''))),
        'comment' => sanitize_textarea_field($str('comment')),
    ];
}

/**
 * @return array{attach: string, link_in: string, alt: string, when: string, time: string, button: string, countries: list<string>, comment: string}
 */
function mh_facebook_options(int $postId): array
{
    return mh_facebook_options_clean(get_post_meta($postId, MH_FACEBOOK_OPTIONS_META, true));
}

/**
 * One Graph API call. The token travels in a header, never in the address. With an app secret
 * saved, the call also carries appsecret_proof (a hash of the token, not the secret itself).
 *
 * @param  array<string, string>  $params
 * @return array{ok: bool, data: array<string, mixed>, message: string}
 */
function mh_facebook_api(string $method, string $path, array $params = [], bool $video = false): array
{
    $token = mh_facebook_page_token();
    $secret = mh_facebook_app_secret();
    if ($token !== '' && $secret !== '') {
        // Signs the token with the app secret. Meta asks for it when "Require App Secret" is on.
        $params['appsecret_proof'] = hash_hmac('sha256', $token, $secret);
    }
    $args = ['method' => $method, 'timeout' => 25, 'headers' => ['Authorization' => 'Bearer '.$token]];
    $url = ($video ? str_replace('://graph.', '://graph-video.', MH_FACEBOOK_API) : MH_FACEBOOK_API).$path;
    if ($method === 'GET') {
        $url = add_query_arg(array_map('rawurlencode', $params), $url);
    } else {
        $args['body'] = $params;
    }
    $res = wp_remote_request($url, $args);
    if (is_wp_error($res)) {
        /* translators: %s: error message from the HTTP request. */
        return ['ok' => false, 'data' => [], 'message' => sprintf(__('Facebook request failed: %s', 'sage'), $res->get_error_message())];
    }
    $data = json_decode((string) wp_remote_retrieve_body($res), true);
    $data = is_array($data) ? $data : [];
    $code = (int) wp_remote_retrieve_response_code($res);
    if ($code >= 200 && $code < 300 && ! isset($data['error'])) {
        return ['ok' => true, 'data' => $data, 'message' => ''];
    }
    if ((int) ($data['error']['code'] ?? 0) === 190) {
        return ['ok' => false, 'data' => $data, 'message' => __('The Facebook token has expired or was signed out. Make a new Page access token and save it under Appearance → Social & AI.', 'sage')];
    }
    $detail = sanitize_text_field((string) ($data['error']['message'] ?? 'HTTP '.$code));

    /* translators: %s: error message from Facebook. */
    return ['ok' => false, 'data' => $data, 'message' => sprintf(__('Facebook said no: %s', 'sage'), $detail)];
}

/** Unix time for a "YYYY-MM-DDTHH:MM" value in the site's timezone, or 0. */
function mh_facebook_schedule_time(string $value): int
{
    $date = \DateTimeImmutable::createFromFormat('Y-m-d\TH:i', $value, wp_timezone());

    return $date === false ? 0 : $date->getTimestamp();
}

/**
 * Create a Page post: link, photo or text, published now, scheduled or unpublished.
 *
 * @return array{ok: bool, message: string, id: string, url: string, status: string}
 */
function mh_facebook_post_to_page(int $postId, string $message): array
{
    $fail = static fn (string $why): array => ['ok' => false, 'message' => $why, 'id' => '', 'url' => '', 'status' => ''];
    $post = get_post($postId);
    if (! $post instanceof \WP_Post || $post->post_type !== 'post' || $post->post_status !== 'publish' || $post->post_password !== '') {
        return $fail(__('Publish the post (without a password) first, then share it.', 'sage'));
    }
    if (! mh_facebook_can_post()) {
        return $fail(__('Add the Page ID and token under Appearance → Social & AI.', 'sage'));
    }
    if ((string) get_post_meta($postId, '_mh_facebook_post_id', true) !== '') {
        return $fail(__('This entry already has a Page post. Delete it, or use Forget if you removed it on Facebook.', 'sage'));
    }
    $message = mb_substr(trim($message), 0, 5000, 'UTF-8');
    if ($message === '') {
        return $fail(__('Write or generate the Facebook text first.', 'sage'));
    }

    $options = mh_facebook_options($postId);
    if (count($options['countries']) > 25 || preg_grep('/^[A-Z]{2}$/', $options['countries'], PREG_GREP_INVERT) !== []) {
        return $fail(__('Use up to 25 two-letter country codes, such as US, CA. Leave the box empty for everyone.', 'sage'));
    }
    $link = (string) get_permalink($post);
    $page = rawurlencode(mh_facebook_page_id());
    $edge = $page.'/feed';
    $inComment = $options['link_in'] === 'comment';
    if ($inComment) {
        $message = mh_facebook_strip_link($message, $link);
        if ($message === '') {
            return $fail(__('Write some text besides the link.', 'sage'));
        }
    }
    $params = ['message' => $message];
    $kind = 'post';
    $media = $options['attach'] === 'media' ? mh_facebook_media($postId) : null;
    if ($options['attach'] === 'media' && $media === null) {
        return $fail(__('Generate an image or video first, or change Attach.', 'sage'));
    }

    // 'preview' posts carry the link as an attachment; 'post' in the text; 'comment' in the first comment.
    $placement = $options['attach'] === 'link' ? 'preview' : $options['link_in'];
    if ($options['attach'] === 'text' && ! $inComment && ! str_contains($message, $link)) {
        $params['message'] = $message."\n\n".$link;
    }
    if ($options['attach'] === 'link') {
        $params['link'] = $link;
        if ($options['button'] !== '') {
            $params['call_to_action'] = (string) wp_json_encode(['type' => $options['button'], 'value' => ['link' => $link]]);
        }
    } elseif ($media !== null && $media['type'] === 'video') {
        $kind = 'video';
        $edge = $page.'/videos';
        $params = [
            'file_url' => $media['url'],
            'title' => html_entity_decode(get_the_title($post), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            'description' => $inComment || str_contains($message, $link) ? $message : $message."\n\n".$link,
        ];
    } elseif ($options['attach'] === 'photo' || $media !== null) {
        $image = $media !== null ? $media['url'] : (string) get_the_post_thumbnail_url($post, 'large');
        // With the link in a comment, a post without a featured image simply goes out as text.
        if ($image === '' && ! $inComment) {
            return $fail(__('Set a featured image, or change Attach.', 'sage'));
        }
        if ($image !== '') {
            $source = $media !== null ? $media['id'] : (int) get_post_thumbnail_id($post);
            $alt = $options['alt'] !== '' ? $options['alt'] : (string) get_post_meta($source, '_wp_attachment_image_alt', true);
            $edge = $page.'/photos';
            $params = [
                'url' => $image,
                'caption' => $inComment || str_contains($message, $link) ? $message : $message."\n\n".$link,
                'alt_text_custom' => $alt !== '' ? $alt : html_entity_decode(get_the_title($post), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            ];
        }
    }
    if ($options['countries'] !== []) {
        $params['targeting'] = (string) wp_json_encode(['geo_locations' => ['countries' => $options['countries']]]);
    }

    $status = 'published';
    if ($options['when'] === 'schedule') {
        $time = mh_facebook_schedule_time($options['time']);
        if ($time < time() + 10 * MINUTE_IN_SECONDS || $time > time() + 30 * DAY_IN_SECONDS) {
            return $fail(__('Pick a time between 10 minutes and 30 days from now.', 'sage'));
        }
        $status = 'scheduled';
        $params['published'] = 'false';
        $params['scheduled_publish_time'] = (string) $time;
        if ($edge !== $page.'/feed') {
            $params['unpublished_content_type'] = 'SCHEDULED';
        }
    } elseif ($options['when'] === 'draft') {
        $status = 'draft';
        $params['published'] = 'false';
        if ($edge !== $page.'/feed') {
            $params['unpublished_content_type'] = 'DRAFT';
        }
    }

    $result = mh_facebook_api('POST', $edge, $params, $kind === 'video');
    // A photo answers with the photo id and the Page post id; the post is the one to keep.
    $id = sanitize_text_field((string) ($result['data']['post_id'] ?? $result['data']['id'] ?? ''));
    if (! $result['ok'] || $id === '') {
        return $fail($result['message'] !== '' ? $result['message'] : __('Facebook did not return a post.', 'sage'));
    }

    $info = mh_facebook_api('GET', rawurlencode($id), ['fields' => 'permalink_url']);
    $url = (string) ($info['data']['permalink_url'] ?? 'https://www.facebook.com/'.rawurlencode($id));
    if (str_starts_with($url, '/')) {
        $url = 'https://www.facebook.com'.$url;
    }
    update_post_meta($postId, '_mh_facebook_kind', $kind);
    update_post_meta($postId, '_mh_facebook_link_in', $placement);
    delete_post_meta($postId, '_mh_facebook_comment_id');
    delete_post_meta($postId, '_mh_facebook_comment_error');
    update_post_meta($postId, '_mh_social_facebook_text', sanitize_textarea_field($message));
    update_post_meta($postId, '_mh_facebook_post_id', $id);
    update_post_meta($postId, '_mh_facebook_url', esc_url_raw($url));
    update_post_meta($postId, '_mh_facebook_status', $status);
    update_post_meta($postId, '_mh_facebook_shared_at', (string) time());

    $done = [
        'published' => __('Posted to the Facebook Page.', 'sage'),
        'scheduled' => __('Scheduled on the Facebook Page.', 'sage'),
        'draft' => __('Saved on the Page as an unpublished post.', 'sage'),
    ][$status];
    // The post exists now, so a comment problem is a warning rather than a failure.
    $comment = mh_facebook_comment_text($postId);
    if ($status === 'published' && $comment !== '') {
        $done .= ' '.mh_facebook_comment($postId, $id, $comment);
    } elseif ($status === 'scheduled' && $comment !== '') {
        $queued = wp_schedule_single_event((int) $params['scheduled_publish_time'] + 180, 'mh_facebook_comment_later', [$postId, $id, 1]);
        $done .= ' '.($queued ? __('The first comment is added after it goes live.', 'sage') : __('The comment could not be queued. Use Add first comment once it is live.', 'sage'));
    }

    return ['ok' => true, 'message' => trim($done), 'id' => $id, 'url' => $url, 'status' => $status];
}

/** Remove the entry's own link, with any tracking query, from the post text. */
function mh_facebook_strip_link(string $text, string $link): string
{
    $pattern = '~[ \t]*'.preg_quote(untrailingslashit($link), '~').'/?(\?[^\s]*)?(?![A-Za-z0-9_/-])~u';
    $text = (string) preg_replace($pattern, '', $text);

    return trim((string) preg_replace(['/[ \t]+\n/', '/\n{3,}/'], ["\n", "\n\n"], $text));
}

/** The first comment to add: your text, plus the link when it belongs in the comment. */
function mh_facebook_comment_text(int $postId): string
{
    $options = mh_facebook_options($postId);
    $placement = (string) get_post_meta($postId, '_mh_facebook_link_in', true);
    if (($placement !== '' ? $placement : $options['link_in']) !== 'comment') {
        return $options['comment'];
    }
    $link = (string) get_permalink($postId);
    $text = mh_facebook_strip_link($options['comment'], $link);

    return ($text !== '' ? $text : __('Read the full post:', 'sage'))."\n".$link;
}

/** Add the first comment as the Page. Returns a warning, or an empty string. */
function mh_facebook_comment(int $postId, string $id, string $comment): string
{
    if (! add_post_meta($postId, '_mh_facebook_comment_id', 'sending', true)) {
        return '';
    }
    $result = mh_facebook_api('POST', rawurlencode($id).'/comments', ['message' => $comment]);
    if ($result['ok']) {
        update_post_meta($postId, '_mh_facebook_comment_id', sanitize_text_field((string) ($result['data']['id'] ?? '1')));
        delete_post_meta($postId, '_mh_facebook_comment_error');

        return '';
    }
    delete_post_meta($postId, '_mh_facebook_comment_id');
    /* translators: %s: reason from Facebook. */
    $warning = sprintf(__('The first comment was not added. %s', 'sage'), $result['message']);
    update_post_meta($postId, '_mh_facebook_comment_error', sanitize_text_field($warning));

    return $warning;
}

/** Adds the comment to a scheduled post once it is live. Tries six times, ten minutes apart. */
function mh_facebook_comment_later(int $postId, string $id, int $attempt = 1): void
{
    if ((string) get_post_meta($postId, '_mh_facebook_post_id', true) !== $id || (string) get_post_meta($postId, '_mh_facebook_comment_id', true) !== '') {
        return;
    }
    $field = get_post_meta($postId, '_mh_facebook_kind', true) === 'video' ? 'published' : 'is_published';
    $info = mh_facebook_api('GET', rawurlencode($id), ['fields' => $field]);
    if ((string) get_post_meta($postId, '_mh_facebook_post_id', true) !== $id) {
        return;
    }
    if ($info['ok'] && ! empty($info['data'][$field])) {
        update_post_meta($postId, '_mh_facebook_status', 'published');
        if (mh_facebook_comment($postId, $id, mh_facebook_comment_text($postId)) === '') {
            return;
        }
    }
    if ($attempt < 6) {
        wp_schedule_single_event(time() + 10 * MINUTE_IN_SECONDS, 'mh_facebook_comment_later', [$postId, $id, $attempt + 1]);
    }
}
add_action('mh_facebook_comment_later', __NAMESPACE__.'\\mh_facebook_comment_later', 10, 3);

/**
 * The generated image or video saved for this entry.
 *
 * @return array{id: int, url: string, type: string}|null
 */
function mh_facebook_media(int $postId): ?array
{
    $id = (int) get_post_meta($postId, '_mh_facebook_media_id', true);
    $url = $id > 0 ? (string) wp_get_attachment_url($id) : '';
    if ($url === '') {
        return null;
    }

    return ['id' => $id, 'url' => $url, 'type' => str_starts_with((string) get_post_mime_type($id), 'video/') ? 'video' : 'image'];
}

function mh_facebook_forget(int $postId): void
{
    foreach (['post_id', 'url', 'status', 'shared_at', 'kind', 'comment_id', 'link_in', 'comment_error'] as $key) {
        delete_post_meta($postId, '_mh_facebook_'.$key);
    }
}

/**
 * Publish now, update the text, read the numbers, delete or forget the Page post.
 *
 * @return array{ok: bool, message: string, status?: string}
 */
function mh_facebook_manage(int $postId, string $task, string $message = ''): array
{
    if ($task === 'check') {
        if (! mh_facebook_can_post()) {
            return ['ok' => false, 'message' => __('Add the Page ID and token under Appearance → Social & AI.', 'sage')];
        }
        $page = mh_facebook_api('GET', rawurlencode(mh_facebook_page_id()), ['fields' => 'name']);
        if (! $page['ok']) {
            return ['ok' => false, 'message' => $page['message']];
        }

        /* translators: %s: Facebook Page name. */
        return ['ok' => true, 'message' => sprintf(__('Connected to %s. Posting and comment permissions are checked when you post.', 'sage'), sanitize_text_field((string) ($page['data']['name'] ?? '')))];
    }

    $id = (string) get_post_meta($postId, '_mh_facebook_post_id', true);
    if ($id === '') {
        return ['ok' => false, 'message' => __('There is no Page post for this entry.', 'sage')];
    }
    $path = rawurlencode($id);
    $video = get_post_meta($postId, '_mh_facebook_kind', true) === 'video';

    if ($task === 'forget') {
        mh_facebook_forget($postId);

        return ['ok' => true, 'message' => __('Forgotten here. Nothing was changed on Facebook.', 'sage')];
    }
    if ($task === 'delete') {
        $result = mh_facebook_api('DELETE', $path);
        if ($result['ok']) {
            mh_facebook_forget($postId);
        }

        return ['ok' => $result['ok'], 'message' => $result['ok'] ? __('Deleted from the Page.', 'sage') : $result['message']];
    }
    if ($task === 'update') {
        if (trim($message) === '') {
            return ['ok' => false, 'message' => __('Write the new text first.', 'sage')];
        }
        $link = (string) get_permalink($postId);
        $placement = (string) get_post_meta($postId, '_mh_facebook_link_in', true);
        $text = trim($message);
        if ($placement === 'comment') {
            $text = mh_facebook_strip_link($text, $link);
        } elseif ($placement === 'post' && ! str_contains($text, $link)) {
            $text .= "\n\n".$link;
        }
        $result = mh_facebook_api('POST', $path, [$video ? 'description' : 'message' => $text]);

        return ['ok' => $result['ok'], 'message' => $result['ok'] ? __('Page post text updated.', 'sage') : $result['message']];
    }
    if ($task === 'publish') {
        $result = mh_facebook_api('POST', $path, [$video ? 'published' : 'is_published' => 'true']);
        if (! $result['ok']) {
            return ['ok' => false, 'message' => $result['message']];
        }
        update_post_meta($postId, '_mh_facebook_status', 'published');
        $comment = mh_facebook_comment_text($postId);
        $added = (string) get_post_meta($postId, '_mh_facebook_comment_id', true) !== '';
        $warning = $comment === '' || $added ? '' : mh_facebook_comment($postId, $id, $comment);

        return ['ok' => true, 'message' => trim(__('Published on the Page.', 'sage').' '.$warning), 'status' => 'published'];
    }
    if ($task === 'comment') {
        if ((string) get_post_meta($postId, '_mh_facebook_comment_id', true) !== '') {
            return ['ok' => false, 'message' => __('The first comment is already there.', 'sage')];
        }
        $comment = mh_facebook_comment_text($postId);
        if ($comment === '') {
            return ['ok' => false, 'message' => __('Write the first comment first.', 'sage')];
        }
        $warning = mh_facebook_comment($postId, $id, $comment);

        return ['ok' => $warning === '', 'message' => $warning === '' ? __('First comment added.', 'sage') : $warning];
    }
    if ($task === 'stats') {
        $fields = $video ? 'published,likes.summary(total_count).limit(0),comments.summary(true).limit(0)' : 'is_published,shares,reactions.summary(total_count).limit(0),comments.summary(true).limit(0)';
        $result = mh_facebook_api('GET', $path, ['fields' => $fields]);
        if (! $result['ok']) {
            return ['ok' => false, 'message' => $result['message']];
        }
        $data = $result['data'];
        $live = (bool) ($data[$video ? 'published' : 'is_published'] ?? true);
        if ($live) {
            update_post_meta($postId, '_mh_facebook_status', 'published');
        }
        $numbers = sprintf(
            /* translators: 1: reactions, 2: comments, 3: shares. */
            __('Reactions %1$d, comments %2$d, shares %3$d.', 'sage'),
            (int) ($data[$video ? 'likes' : 'reactions']['summary']['total_count'] ?? 0),
            (int) ($data['comments']['summary']['total_count'] ?? 0),
            (int) ($data['shares']['count'] ?? 0)
        );

        return ['ok' => true, 'message' => $live ? $numbers : __('Not published yet.', 'sage'), 'status' => $live ? 'published' : ''];
    }

    return ['ok' => false, 'message' => __('Unknown Facebook action.', 'sage')];
}

/** Post options inside the Facebook card. No name attributes: they autosave. */
function mh_facebook_options_html(int $postId): string
{
    $chosen = mh_facebook_options($postId);
    $select = static function (string $key, string $label, array $choices) use ($chosen): string {
        $html = '<label><span>'.esc_html($label).'</span><select data-mh-fb="'.esc_attr($key).'">';
        foreach ($choices as $value => $text) {
            $html .= '<option value="'.esc_attr((string) $value).'"'.selected($chosen[$key], (string) $value, false).'>'.esc_html($text).'</option>';
        }

        return $html.'</select></label>';
    };
    $input = static fn (string $type, string $key, string $label, string $value, string $hint): string => '<label><span>'.esc_html($label).'</span>'
        .'<input type="'.esc_attr($type).'" data-mh-fb="'.esc_attr($key).'" value="'.esc_attr($value).'" placeholder="'.esc_attr($hint).'"></label>';

    return '<details class="mh-social__opts" open><summary>'.esc_html__('Facebook post options', 'sage').'</summary>'
        .$select('link_in', __('Put the blog link', 'sage'), ['comment' => __('In the first comment (added automatically)', 'sage'), 'post' => __('In the post', 'sage')])
        .$select('attach', __('Attach', 'sage'), ['photo' => __('Featured image as a photo', 'sage'), 'media' => __('Generated image or video', 'sage'), 'link' => __('Link preview (link goes in the post)', 'sage'), 'text' => __('Text only', 'sage')])
        .$input('text', 'alt', __('Photo alt text', 'sage'), $chosen['alt'], __('Uses the image alt text if empty', 'sage'))
        .$select('button', __('Button on the link preview', 'sage'), ['' => __('No button', 'sage'), 'LEARN_MORE' => __('Learn more', 'sage'), 'SIGN_UP' => __('Sign up', 'sage'), 'SHOP_NOW' => __('Shop now', 'sage'), 'BOOK_TRAVEL' => __('Book now', 'sage'), 'GET_QUOTE' => __('Get quote', 'sage')])
        .$select('when', __('When', 'sage'), ['now' => __('Publish now', 'sage'), 'schedule' => __('Schedule', 'sage'), 'draft' => __('Save unpublished on the Page', 'sage')])
        /* translators: %s: site timezone name. */
        .$input('datetime-local', 'time', sprintf(__('Scheduled time (%s)', 'sage'), wp_timezone_string()), $chosen['time'], '')
        .$input('text', 'countries', __('Only show in these countries', 'sage'), implode(', ', $chosen['countries']), __('US, CA (empty means everyone)', 'sage'))
        .'<label><span>'.esc_html__('First comment text (optional, the link is added for you)', 'sage').'</span><textarea data-mh-fb="comment" rows="2">'.esc_textarea($chosen['comment']).'</textarea></label>'
        .'<button type="button" class="button button-small" data-mh-act="fb-check" data-network="facebook">'.esc_html__('Check connection', 'sage').'</button>'
        .'</details>';
}

/** Make a branded image or short video for the post. Drawn in the browser, saved to the media library. */
function mh_facebook_media_html(\WP_Post $post): string
{
    $media = mh_facebook_media((int) $post->ID);
    $fonts = [];
    foreach (['inter' => 'inter-latin-wght-normal', 'plex' => 'ibm-plex-sans-latin-wght-normal'] as $key => $name) {
        $found = glob(get_theme_file_path('public/build/assets/'.$name.'-*.woff2')) ?: [];
        $fonts[$key] = $found === [] ? '' : get_theme_file_uri('public/build/assets/'.basename($found[0]));
    }
    $title = html_entity_decode(get_the_title($post), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $line = html_entity_decode(wp_strip_all_tags(has_excerpt($post) ? get_the_excerpt($post) : wp_trim_words(wp_strip_all_tags(strip_shortcodes((string) $post->post_content)), 16)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $choices = static function (array $list): string {
        $html = '';
        foreach ($list as $value => $label) {
            $html .= '<option value="'.esc_attr((string) $value).'">'.esc_html($label).'</option>';
        }

        return $html;
    };
    $isVideo = $media !== null && $media['type'] === 'video';

    return '<details class="mh-social__opts mh-social__media" data-mh-media data-inter="'.esc_url($fonts['inter']).'" data-plex="'.esc_url($fonts['plex']).'" data-photo="'.esc_url((string) get_the_post_thumbnail_url($post, 'large')).'" open>'
        .'<summary>'.esc_html__('Image or video for this post', 'sage').'</summary>'
        .'<label><span>'.esc_html__('Headline', 'sage').'</span><input type="text" data-mh-art="title" value="'.esc_attr($title).'" maxlength="120"></label>'
        .'<label><span>'.esc_html__('Second line', 'sage').'</span><input type="text" data-mh-art="line" value="'.esc_attr($line).'" maxlength="160"></label>'
        .'<label><span>'.esc_html__('Style', 'sage').'</span><select data-mh-art="style">'.$choices(['navy' => __('Navy', 'sage'), 'light' => __('Light', 'sage')]).'</select></label>'
        .'<label><span>'.esc_html__('Shape', 'sage').'</span><select data-mh-art="shape">'.$choices(['1080x1350' => __('Portrait 4:5', 'sage'), '1080x1080' => __('Square', 'sage'), '1200x630' => __('Landscape', 'sage')]).'</select></label>'
        .'<p class="mh-social__media-buttons">'
        .'<button type="button" class="button" data-mh-art-make="image">'.esc_html__('Generate image', 'sage').'</button> '
        .'<button type="button" class="button" data-mh-art-make="video">'.esc_html__('Generate video (8 seconds)', 'sage').'</button> '
        .'<button type="button" class="button-link-delete" data-mh-art-make="remove"'.($media === null ? ' hidden' : '').'>'.esc_html__('Remove', 'sage').'</button>'
        .'</p>'
        .'<p class="mh-social__media-status" role="status" aria-live="polite"></p>'
        .'<img class="mh-social__media-image" alt="'.esc_attr__('Generated image preview', 'sage').'" src="'.esc_url($media !== null && ! $isVideo ? $media['url'] : '').'"'.($media !== null && ! $isVideo ? '' : ' hidden').'>'
        .'<video class="mh-social__media-video" controls playsinline aria-label="'.esc_attr__('Generated video preview', 'sage').'"'.($isVideo ? ' src="'.esc_url($media['url']).'"' : ' hidden').'></video>'
        .'</details>';
}

/** Buttons for a Page post that already exists. */
function mh_facebook_posted_html(int $postId): string
{
    $exists = (string) get_post_meta($postId, '_mh_facebook_post_id', true) !== '';
    $status = (string) get_post_meta($postId, '_mh_facebook_status', true);
    $button = static fn (string $act, string $label, string $class = 'button'): string => '<button type="button" class="'.esc_attr($class).'" data-mh-act="'.esc_attr($act).'" data-network="facebook">'.esc_html($label).'</button> ';
    $waiting = in_array($status, ['scheduled', 'draft'], true);
    $error = (string) get_post_meta($postId, '_mh_facebook_comment_error', true);

    return '<div class="mh-social__posted" data-posted-actions="facebook"'.($exists ? '' : ' hidden').'>'
        .($error === '' ? '' : '<p class="description">'.esc_html($error).'</p>')
        .'<span data-fb-waiting'.($waiting ? '' : ' hidden').'>'.$button('fb-publish', __('Publish now', 'sage')).'</span>'
        .$button('fb-stats', __('Show reactions and comments', 'sage'))
        .$button('fb-comment', __('Add first comment', 'sage'))
        .$button('fb-update', __('Update post text', 'sage'))
        .$button('fb-delete', __('Delete from Page', 'sage'), 'button-link-delete')
        .$button('fb-forget', __('Forget (already removed)', 'sage'), 'button-link')
        .'</div>';
}

/* ───────────────────────── Editor box ───────────────────────── */

add_action('add_meta_boxes', function (): void {
    add_meta_box(
        'mh_social_share',
        __('Social share & drafts', 'sage'),
        __NAMESPACE__.'\\mh_social_share_metabox',
        'post',
        'normal',
        'high'
    );
});

/** Small action icons for the social box (currentColor, 16px). */
function mh_social_icon(string $name): string
{
    $paths = [
        'sparkles' => '<path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"/><path d="M19 15l.8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8z"/><path d="M5 2l.6 1.6L7.2 4.2l-1.6.6L5 6.4l-.6-1.6L2.8 4.2l1.6-.6z"/>',
        'send' => '<path d="M22 2 11 13"/><path d="M22 2 15 22l-4-9-9-4z"/>',
        'copy' => '<rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>',
        'open' => '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14 21 3"/>',
        'check' => '<path d="M20 6 9 17l-5-5"/>',
    ];
    $d = $paths[$name] ?? $paths['open'];

    return '<svg class="mh-social__ico" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'.$d.'</svg>';
}

/**
 * Tags the social box markup helpers may emit (buttons with inline SVG).
 *
 * @return array<string, array<string, bool>>
 */
function mh_social_allowed_html(): array
{
    $svg = ['class' => true, 'data-icon' => true, 'width' => true, 'height' => true, 'viewbox' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true, 'aria-hidden' => true, 'focusable' => true, 'd' => true, 'x' => true, 'y' => true, 'rx' => true];

    return [
        'svg' => $svg,
        'path' => $svg,
        'rect' => $svg,
        'span' => ['class' => true],
        'button' => ['type' => true, 'class' => true, 'disabled' => true, 'title' => true, 'data-mh-act' => true, 'data-network' => true, 'data-url' => true],
    ];
}

/**
 * One icon button for a social card.
 *
 * @param  array<string, string>  $data  Extra data attributes (without the data- prefix).
 */
function mh_social_button(string $icon, string $label, string $network, string $action, bool $primary = false, bool $disabled = false, array $data = []): string
{
    $attrs = '';
    foreach ($data as $key => $value) {
        $attrs .= ' data-'.esc_attr($key).'="'.esc_attr($value).'"';
    }

    return sprintf(
        '<button type="button" class="button%1$s mh-social__btn" data-mh-act="%2$s" data-network="%3$s"%4$s%5$s title="%6$s">%7$s<span>%6$s</span></button>',
        $primary ? ' button-primary' : '',
        esc_attr($action),
        esc_attr($network),
        $disabled ? ' disabled' : '',
        $attrs,
        esc_attr($label),
        mh_social_icon($icon)
    );
}

function mh_social_share_metabox(\WP_Post $post): void
{
    wp_nonce_field('mh_social_share', 'mh_social_share_nonce');

    $urls = mh_post_share_urls((int) $post->ID);
    $hasBluesky = function_exists(__NAMESPACE__.'\\mh_bluesky_app_password') && mh_bluesky_app_password() !== '';
    $hasFacebook = mh_facebook_can_post();
    $hasDevto = function_exists(__NAMESPACE__.'\\mh_devto_token') && mh_devto_token() !== '';
    $published = $post->post_status === 'publish';
    $blueskyUrl = (string) get_post_meta($post->ID, '_mh_bluesky_url', true);
    $facebookUrl = (string) get_post_meta($post->ID, '_mh_facebook_url', true);
    $devtoUrl = (string) get_post_meta($post->ID, '_mh_devto_export_url', true);
    $fbDraft = (string) get_post_meta($post->ID, '_mh_social_facebook_text', true);
    $redditTitle = (string) get_post_meta($post->ID, '_mh_social_reddit_title', true);
    $redditBody = (string) get_post_meta($post->ID, '_mh_social_reddit_text', true);
    $liDraft = (string) get_post_meta($post->ID, '_mh_social_linkedin_text', true);
    $blueskyCustom = (string) get_post_meta($post->ID, '_mh_bluesky_custom_text', true);

    $cards = [
        [
            'network' => 'bluesky',
            'label' => 'Bluesky',
            'max' => MH_BLUESKY_TEXT_MAX,
            'connected' => $hasBluesky,
            'connect_hint' => __('App password: Appearance → Social & AI', 'sage'),
            'fields' => [['textarea', 'mh-bluesky-custom', 'mh_bluesky_custom_text', $blueskyCustom, 3, __('Custom text (optional). The link is added on post.', 'sage')]],
            'post_label' => __('Post to Bluesky', 'sage'),
            'post_action' => 'post-bluesky',
            'can_post' => $hasBluesky && $published,
            'open_url' => $urls['bluesky'],
            'done_url' => $blueskyUrl,
            'done_label' => __('View on Bluesky', 'sage'),
        ],
        [
            'network' => 'facebook',
            'label' => 'Facebook',
            'max' => MH_SOCIAL_FACEBOOK_MAX,
            'connected' => $hasFacebook,
            'connect_hint' => __('Page ID + token: Appearance → Social & AI. Until then the share dialog opens.', 'sage'),
            'fields' => [['textarea', 'mh-social-facebook', 'mh_social_facebook_text', $fbDraft, 4, '']],
            'post_label' => __('Post to Page', 'sage'),
            'post_action' => 'post-facebook',
            'can_post' => $hasFacebook && $published,
            'open_url' => $urls['facebook'],
            'done_url' => $facebookUrl,
            'done_label' => __('View on Facebook', 'sage'),
        ],
        [
            'network' => 'linkedin',
            'label' => 'LinkedIn',
            'max' => MH_SOCIAL_LINKEDIN_MAX,
            'connected' => null,
            'connect_hint' => '',
            'fields' => [['textarea', 'mh-social-linkedin', 'mh_social_linkedin_text', $liDraft, 4, '']],
            'post_label' => '',
            'post_action' => '',
            'can_post' => false,
            'open_url' => $urls['linkedin'],
            'done_url' => '',
            'done_label' => '',
        ],
        [
            'network' => 'reddit',
            'label' => 'Reddit',
            'max' => MH_SOCIAL_REDDIT_BODY_MAX,
            'connected' => null,
            'connect_hint' => '',
            'fields' => [
                ['text', 'mh-social-reddit-title', 'mh_social_reddit_title', $redditTitle, 0, __('Title', 'sage')],
                ['textarea', 'mh-social-reddit-body', 'mh_social_reddit_text', $redditBody, 4, ''],
            ],
            'post_label' => '',
            'post_action' => '',
            'can_post' => false,
            'open_url' => $urls['reddit'],
            'done_url' => '',
            'done_label' => '',
        ],
        [
            'network' => 'devto',
            'label' => 'DEV.to',
            'max' => 0,
            'connected' => $hasDevto,
            'connect_hint' => __('API key: Appearance → Social & AI', 'sage'),
            'fields' => [],
            'post_label' => __('Publish to DEV.to', 'sage'),
            'post_action' => 'post-devto',
            'can_post' => $hasDevto && $published,
            'open_url' => '',
            'done_url' => $devtoUrl,
            'done_label' => __('View article', 'sage'),
        ],
    ];

    echo '<div class="mh-social" id="mh-social-share" data-permalink="'.esc_url((string) get_permalink($post)).'" data-title="'.esc_attr(html_entity_decode(get_the_title($post), ENT_QUOTES | ENT_HTML5, 'UTF-8')).'" data-image="'.esc_url((string) get_the_post_thumbnail_url($post, 'medium_large')).'">';
    echo '<div class="mh-social__top">';
    echo mh_social_ai_controls_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside
    if (! $published) {
        echo '<span class="mh-social__note">'.esc_html__('Posting unlocks once the post is published.', 'sage').'</span>';
    }
    echo '</div>';

    echo '<div class="mh-social__grid">';
    foreach ($cards as $card) {
        $net = $card['network'];
        echo '<section class="mh-social__card mh-social__card--'.esc_attr($net).'" data-card="'.esc_attr($net).'" aria-labelledby="mh-social-h-'.esc_attr($net).'">';
        echo '<header class="mh-social__head">';
        echo '<h3 id="mh-social-h-'.esc_attr($net).'" class="mh-social__name">'.wp_kses(mh_svg_icon($net, 16), mh_social_allowed_html()).' '.esc_html($card['label']).'</h3>';
        if ($card['connected'] === true) {
            echo '<span class="mh-social__pill is-on">'.wp_kses(mh_social_icon('check'), mh_social_allowed_html()).' '.esc_html__('Connected', 'sage').'</span>';
        } elseif ($card['connected'] === false) {
            echo '<span class="mh-social__pill" title="'.esc_attr($card['connect_hint']).'">'.esc_html__('Not connected', 'sage').'</span>';
        }
        echo '</header>';
        echo wp_kses(mh_social_filters_html((int) $post->ID, $net), mh_social_filters_allowed_html());

        foreach ($card['fields'] as [$type, $id, $name, $value, $rows, $placeholder]) {
            if ($type === 'text') {
                echo '<input type="text" id="'.esc_attr($id).'" name="'.esc_attr($name).'" class="widefat mh-social__field" value="'.esc_attr($value).'" maxlength="300" placeholder="'.esc_attr($placeholder).'" data-mh-text="'.esc_attr($net).'">';
            } else {
                echo '<textarea id="'.esc_attr($id).'" name="'.esc_attr($name).'" class="widefat mh-social__field" rows="'.(int) $rows.'" placeholder="'.esc_attr($placeholder).'" data-mh-text="'.esc_attr($net).'" data-max="'.(int) $card['max'].'">'.esc_textarea($value).'</textarea>';
            }
        }
        if ($card['max'] > 0 && $card['fields'] !== []) {
            echo '<div class="mh-social__meter" data-meter-for="'.esc_attr($net).'" data-max="'.(int) $card['max'].'"><span class="mh-social__meter-track"><span class="mh-social__meter-fill"></span></span><span class="mh-social__meter-num"></span></div>';
        }

        if ($net === 'bluesky') {
            echo mh_bluesky_options_html((int) $post->ID); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside
        }
        if ($net === 'facebook') {
            echo mh_facebook_media_html($post); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside
            echo mh_facebook_options_html((int) $post->ID); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside
        }
        echo mh_social_review_html($net); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside

        echo '<div class="mh-social__actions">';
        echo wp_kses(mh_social_button('sparkles', $net === 'devto' ? __('Checklist', 'sage') : __('Generate', 'sage'), $net, 'generate'), mh_social_allowed_html());
        if ($card['post_action'] !== '') {
            echo wp_kses(mh_social_button('send', $card['post_label'], $net, $card['post_action'], true, ! $card['can_post']), mh_social_allowed_html());
        }
        if ($card['open_url'] !== '') {
            echo wp_kses(mh_social_button('open', __('Share dialog', 'sage'), $net, 'open', false, false, ['url' => $card['open_url']]), mh_social_allowed_html());
        }
        if ($card['fields'] !== []) {
            echo wp_kses(mh_social_button('copy', __('Copy', 'sage'), $net, 'copy'), mh_social_allowed_html());
        }
        echo '</div>';

        if ($net === 'bluesky') {
            echo '<div class="mh-social__posted" data-posted-actions="bluesky"'.($card['done_url'] === '' ? ' hidden' : '').'>';
            echo '<button type="button" class="button" data-mh-act="stats-bluesky" data-network="bluesky">'.esc_html__('Show likes and replies', 'sage').'</button> ';
            echo '<button type="button" class="button-link-delete" data-mh-act="delete-bluesky" data-network="bluesky">'.esc_html__('Delete from Bluesky', 'sage').'</button>';
            echo '</div>';
        }

        if ($net === 'facebook') {
            echo mh_facebook_posted_html((int) $post->ID); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside
        }

        echo '<p class="mh-social__done" data-done-for="'.esc_attr($net).'"'.($card['done_url'] === '' ? ' hidden' : '').'>';
        echo wp_kses(mh_social_icon('check'), mh_social_allowed_html()).' <a href="'.esc_url($card['done_url'] !== '' ? $card['done_url'] : '#').'" target="_blank" rel="noopener">'.esc_html($card['done_label'] !== '' ? $card['done_label'] : __('View', 'sage')).'</a>';
        echo '</p>';
        if ($card['connected'] === false && $card['connect_hint'] !== '') {
            echo '<p class="description mh-social__hint">'.esc_html($card['connect_hint']).'</p>';
        }
        echo '</section>';
    }
    echo '</div>';

    echo '<p id="mh-social-status" class="mh-social__status" role="status" aria-live="polite"></p>';
    echo '<details class="mh-social__tips"><summary>'.esc_html__('Preview and tips from the last generate', 'sage').'</summary>';
    echo '<textarea id="mh-social-preview" class="widefat" rows="8" readonly></textarea></details>';
    echo mh_social_connections_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside
    echo '</div>';
}

add_action('save_post_post', function (int $postId): void {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (! isset($_POST['mh_social_share_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['mh_social_share_nonce'])), 'mh_social_share')) {
        return;
    }
    if (! current_user_can('edit_post', $postId)) {
        return;
    }

    $map = [
        'mh_bluesky_custom_text' => '_mh_bluesky_custom_text',
        'mh_social_facebook_text' => '_mh_social_facebook_text',
        'mh_social_reddit_title' => '_mh_social_reddit_title',
        'mh_social_reddit_text' => '_mh_social_reddit_text',
        'mh_social_linkedin_text' => '_mh_social_linkedin_text',
    ];
    foreach ($map as $field => $meta) {
        if (! isset($_POST[$field])) {
            continue;
        }
        $raw = wp_unslash($_POST[$field]);
        $value = $field === 'mh_social_reddit_title'
            ? sanitize_text_field($raw)
            : sanitize_textarea_field($raw);
        if ($value === '') {
            delete_post_meta($postId, $meta);
        } else {
            update_post_meta($postId, $meta, $value);
        }
    }
}, 15);

add_action('admin_enqueue_scripts', function (string $hook): void {
    if (! in_array($hook, ['post.php', 'post-new.php'], true)) {
        return;
    }
    $screen = get_current_screen();
    if (! $screen || $screen->post_type !== 'post') {
        return;
    }
    wp_add_inline_style('wp-admin', <<<'CSS'
.mh-social__top{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:8px 16px;margin:0 0 12px}
.mh-social__ai{display:inline-flex;align-items:center;gap:6px;font-weight:600}
.mh-social__note{font-size:12px;color:#646970}
.mh-social__grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:12px}
.mh-social__card{padding:12px 14px 10px;border:1px solid #dcdcde;border-radius:6px;background:#fff;border-top:3px solid #8c8f94}
.mh-social__card--bluesky{border-top-color:#1185fe}.mh-social__card--facebook{border-top-color:#1877f2}.mh-social__card--linkedin{border-top-color:#0a66c2}.mh-social__card--reddit{border-top-color:#ff4500}.mh-social__card--devto{border-top-color:#0a0a0a}
.mh-social__head{display:flex;align-items:center;justify-content:space-between;gap:8px;margin:0 0 8px}
.mh-social__name{display:inline-flex;align-items:center;gap:6px;margin:0;font-size:13px}
.mh-social__name svg{width:16px;height:16px}
.mh-social__pill{display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:999px;font-size:11px;background:#f0f0f1;color:#50575e;border:1px solid #dcdcde}
.mh-social__pill.is-on{background:#edfaef;border-color:#b8e6bf;color:#1d6b2f}
.mh-social__field{margin:0 0 6px;font-size:13px}
.mh-social__filters{display:flex;flex-wrap:wrap;gap:6px;margin:0 0 8px}
.mh-social__filter{display:flex;flex-direction:column;flex:1 1 90px;gap:2px;font-size:11px;color:#50575e}
.mh-social__filter select{max-width:100%}
.mh-social__readers{display:flex;flex-wrap:wrap;gap:4px 10px;flex:1 1 100%;font-size:12px}
.mh-social__readers>span{flex:1 1 100%;font-size:11px;color:#50575e}
.mh-social__check{margin:0 0 8px;font-size:12px;color:#8a4b00}
.mh-social__check.is-clean{color:#1d6b2f}
.mh-social__check ul{margin:2px 0 0 16px;list-style:disc}
.mh-social__preview{margin:0 0 8px;padding:10px 12px;border:1px solid #dcdcde;border-radius:8px;background:#f6f7f7}
.mh-social__preview-label{display:block;margin:0 0 6px;font-size:11px;font-weight:600;color:#50575e}
.mh-social__preview-text{display:block;font-size:13px;line-height:1.5;background:#fff;resize:vertical}
.mh-social__preview-card[hidden]{display:none}
.mh-social__preview-card{margin-top:8px;border:1px solid #dcdcde;border-radius:6px;background:#fff;overflow:hidden}
.mh-social__preview-card img{display:block;width:100%;aspect-ratio:1.91/1;object-fit:cover}
.mh-social__preview-card img[hidden]{display:none}
.mh-social__preview-card span{display:block;padding:6px 10px;font-size:12px}
.mh-social__revise{display:flex;flex-wrap:wrap;align-items:flex-end;gap:6px;margin:0 0 8px}
.mh-social__revise label{display:flex;flex-direction:column;flex:1 1 180px;gap:2px;font-size:11px;color:#50575e}
.mh-social__meter{display:flex;align-items:center;gap:8px;margin:0 0 8px;font-size:11px;color:#646970;font-variant-numeric:tabular-nums}
.mh-social__meter-track{flex:1;height:4px;border-radius:2px;background:#e0e0e0;overflow:hidden}
.mh-social__meter-fill{display:block;height:100%;width:0;background:#2271b1;transition:width .15s}
.mh-social__meter.is-over .mh-social__meter-fill{background:#d63638}.mh-social__meter.is-over .mh-social__meter-num{color:#d63638;font-weight:600}
.mh-social__actions{display:flex;flex-wrap:wrap;gap:6px}
.mh-social__bsky,.mh-social__opts{margin:0 0 8px;font-size:12px}.mh-social__bsky summary,.mh-social__opts summary{cursor:pointer;color:#2271b1;margin:0 0 6px}
.mh-social__bsky label,.mh-social__opts label{display:flex;flex-direction:column;gap:2px;margin:0 0 6px;font-size:11px;color:#50575e}
.mh-social__bsky label.mh-social__bsky-check{flex-direction:row;align-items:center;gap:6px;font-size:12px}
.mh-social__bsky select,.mh-social__bsky input[type=text],.mh-social__bsky textarea,.mh-social__opts select,.mh-social__opts input,.mh-social__opts textarea{max-width:100%;width:100%}
.mh-social__media-buttons{display:flex;flex-wrap:wrap;gap:6px;align-items:center;margin:4px 0}
.mh-social__media-image,.mh-social__media-video{display:block;width:100%;height:auto;border:1px solid #dcdcde;border-radius:6px}
.mh-social__media img[hidden],.mh-social__media video[hidden],.mh-social__media button[hidden]{display:none}
.mh-social__posted{display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin:8px 0 0}
.mh-social__posted[hidden]{display:none}
.mh-social__saved{margin:0 0 6px;min-height:1.2em;font-size:12px;color:#50575e}
.mh-social__btn{display:inline-flex!important;align-items:center;gap:6px;padding:0 10px!important;min-height:30px}
.mh-social__btn .mh-social__ico{flex:none}
.mh-social__btn.is-busy{opacity:.6;pointer-events:none}
.mh-social__done{display:flex;align-items:center;gap:6px;margin:8px 0 0;font-size:12px;color:#1d6b2f}
.mh-social__hint{margin:8px 0 0!important}
.mh-social__status{margin:12px 0 0;min-height:1.4em;font-size:13px}
.mh-social__status.is-error{color:#b32d2e}.mh-social__status.is-ok{color:#1d6b2f}
.mh-social__tips{margin-top:10px}.mh-social__tips summary{cursor:pointer;color:#2271b1}
.mh-social__tips textarea{margin-top:8px;font:12px/1.5 ui-monospace,Menlo,monospace}
CSS);
    wp_register_script('mh-social-share', '', ['wp-util'], '2', true);
    wp_enqueue_script('mh-social-share');
    wp_localize_script('mh-social-share', 'mhSocialI18n', [
        'working' => __('Working…', 'sage'),
        'draftReady' => __('Draft ready.', 'sage'),
        'nothingToCopy' => __('Nothing to copy yet — generate or type a draft first.', 'sage'),
        /* translators: %s: network name. */
        'copied' => __('Copied the %s draft.', 'sage'),
        'clipboardBlocked' => __('Clipboard blocked — select and copy manually.', 'sage'),
        'confirmBluesky' => __('Post this to Bluesky now?', 'sage'),
        'confirmRepost' => __('This post is already on Bluesky. Post it a second time?', 'sage'),
        'confirmDelete' => __('Delete this post from Bluesky? This cannot be undone.', 'sage'),
        'reply' => __('Follow-up reply:', 'sage'),
        'firstComment' => __('First comment:', 'sage'),
        'readPost' => __('Read the full post:', 'sage'),
        'artWorking' => __('Making it… keep this tab open.', 'sage'),
        'artSaved' => __('Saved to the media library and set on this post.', 'sage'),
        'artNoVideo' => __('This browser cannot record MP4 video. Use a current Chrome or Edge.', 'sage'),
        'artFailed' => __('That did not work.', 'sage'),
        'artRemoved' => __('Removed from this post. The file stays in the media library.', 'sage'),
        'confirmFbSchedule' => __('Schedule this on the Facebook Page?', 'sage'),
        'confirmFbDraft' => __('Save this on the Page as an unpublished post?', 'sage'),
        'confirmFbPublish' => __('Publish this Page post now?', 'sage'),
        'confirmFbUpdate' => __('Replace the text of the live Page post with this?', 'sage'),
        'confirmFbDelete' => __('Delete this post from the Facebook Page? This cannot be undone.', 'sage'),
        'confirmFbForget' => __('Forget the link to this Page post? Do this only if you already removed it on Facebook.', 'sage'),
        'confirmFacebook' => __('Post this to the Facebook Page now?', 'sage'),
        'confirmDevto' => __('Publish this article to DEV.to now?', 'sage'),
        'networkError' => __('Network error', 'sage'),
        'requestFailed' => __('Request failed', 'sage'),
        'banned' => mh_social_banned_phrases(),
        'blueskyMax' => MH_BLUESKY_TEXT_MAX,
        'checkClean' => __('Passes your writing rules.', 'sage'),
        'checkFix' => __('Check before posting:', 'sage'),
        'writeFirst' => __('Generate or write the text first, then check the preview.', 'sage'),
        'askChange' => __('Type what you want changed.', 'sage'),
        'revised' => __('Draft revised. Check the preview.', 'sage'),
        'undone' => __('Previous draft restored.', 'sage'),
        'saved' => __('Draft saved.', 'sage'),
        'notSaved' => __('Draft not saved. Update the post to keep it.', 'sage'),
    ]);
    wp_add_inline_script('mh-social-share', mh_social_rules_script());
    wp_add_inline_script('mh-social-share', <<<'ART'
;(function () {
  const root = document.getElementById('mh-social-share')
  const box = root && root.querySelector('[data-mh-media]')
  if (!box || typeof ajaxurl === 'undefined') return
  const i18n = window.mhSocialI18n || {}
  const status = box.querySelector('.mh-social__media-status')
  const image = box.querySelector('.mh-social__media-image')
  const video = box.querySelector('.mh-social__media-video')
  const remove = box.querySelector('[data-mh-art-make="remove"]')
  const value = function (key) { return box.querySelector('[data-mh-art="' + key + '"]').value.trim() }

  async function loadFonts () {
    const list = [['MHInter', box.getAttribute('data-inter')], ['MHPlex', box.getAttribute('data-plex')]]
    await Promise.all(list.map(async function (f) {
      if (!f[1] || !window.FontFace) return
      try {
        const face = new FontFace(f[0], 'url(' + f[1] + ')', { weight: '100 900' })
        document.fonts.add(await face.load())
      } catch (e) {}
    }))
  }
  function loadPhoto () {
    return new Promise(function (resolve) {
      const src = box.getAttribute('data-photo')
      if (!src) return resolve(null)
      const img = new Image()
      img.crossOrigin = 'anonymous'
      img.onload = function () { resolve(img) }
      img.onerror = function () { resolve(null) }
      img.src = src
    })
  }
  function wrap (ctx, text, width, maxLines) {
    const lines = []
    let line = ''
    text.split(/\s+/).forEach(function (word) {
      const next = line ? line + ' ' + word : word
      if (line && ctx.measureText(next).width > width) { lines.push(line); line = word } else line = next
    })
    if (line) lines.push(line)
    if (lines.length > maxLines) { lines.length = maxLines; lines[maxLines - 1] += '…' }
    return lines
  }
  function rounded (ctx, x, y, w, h, r) {
    ctx.beginPath()
    ctx.moveTo(x + r, y); ctx.arcTo(x + w, y, x + w, y + h, r); ctx.arcTo(x + w, y + h, x, y + h, r)
    ctx.arcTo(x, y + h, x, y, r); ctx.arcTo(x, y, x + w, y, r); ctx.closePath()
  }
  function gradient (ctx, x, width, light) {
    const g = ctx.createLinearGradient(x, 0, x + width, 0)
    g.addColorStop(0, light ? '#1d5fd6' : '#3b82f6')
    g.addColorStop(0.52, light ? '#0e8fa8' : '#22d3ee')
    g.addColorStop(1, light ? '#4d7c0f' : '#a3e635')
    return g
  }
  // Everything is drawn from the time t (seconds), so a still image is just a late frame.
  function draw (ctx, W, H, t, art) {
    const light = art.style === 'light'
    const wide = W > H
    const pad = Math.round(W * 0.067)
    const ease = function (from) { const k = Math.min(1, Math.max(0, (t - from) / 0.9)); return 1 - Math.pow(1 - k, 3.2) }
    const bg = ctx.createLinearGradient(0, 0, W, H)
    bg.addColorStop(0, light ? '#f4f7fb' : '#0a1a33')
    bg.addColorStop(1, light ? '#e6edf7' : '#040b18')
    ctx.fillStyle = bg
    ctx.fillRect(0, 0, W, H)
    ctx.fillStyle = light ? 'rgba(29,95,214,.12)' : 'rgba(103,232,249,.13)'
    for (let y = (t * 4) % 34; y < H; y += 34) {
      for (let x = 17; x < W; x += 34) ctx.fillRect(x, y, 2, 2)
    }
    ctx.textBaseline = 'top'
    ctx.font = '900 ' + Math.round(W * 0.028) + 'px MHInter, system-ui, sans-serif'
    ctx.fillStyle = gradient(ctx, pad, W * 0.3, light)
    ctx.fillText('MATT HUMMEL', pad, pad)

    let top = pad + Math.round(W * 0.06)
    let textWidth = W - pad * 2
    if (art.photo) {
      // The whole picture is shown: featured images often carry text that cropping would cut.
      const maxW = wide ? W * 0.44 : W - pad * 2
      const maxH = wide ? H - top - pad * 2 : H * 0.36
      const scale = Math.min(maxW / art.photo.width, maxH / art.photo.height)
      const w = art.photo.width * scale
      const h = art.photo.height * scale
      const x = wide ? W - pad - w : (W - w) / 2
      const y0 = (wide ? top + (maxH - h) / 2 : top) + (1 - ease(0.1)) * 30
      ctx.save()
      ctx.globalAlpha = ease(0.1)
      rounded(ctx, x, y0, w, h, 22); ctx.clip()
      ctx.drawImage(art.photo, x, y0, w, h)
      ctx.restore()
      if (wide) textWidth = W - maxW - pad * 3
      else top += h + pad * 0.7
    } else if (!wide) top += H * 0.18

    let size = Math.round(wide ? W * 0.048 : W * 0.076)
    let lines = []
    for (; size > 30; size -= 4) {
      ctx.font = '900 ' + size + 'px MHInter, system-ui, sans-serif'
      lines = wrap(ctx, art.title, textWidth, 9)
      if (lines.length <= 4) break
    }
    lines = wrap(ctx, art.title, textWidth, 4)
    let y = top
    lines.forEach(function (text, i) {
      const k = ease(0.5 + i * 0.25)
      ctx.globalAlpha = k
      ctx.fillStyle = i === lines.length - 1 ? gradient(ctx, pad, textWidth * 0.8, light) : (light ? '#0f1623' : '#f1f5fb')
      ctx.fillText(text, pad, y + (1 - k) * 46)
      y += size * 1.08
    })
    const small = Math.round(wide ? W * 0.022 : W * 0.032)
    ctx.font = '400 ' + small + 'px MHPlex, system-ui, sans-serif'
    ctx.globalAlpha = ease(1.6)
    ctx.fillStyle = light ? '#3b475c' : '#b7c6dc'
    y += small * 0.6
    wrap(ctx, art.line, textWidth, 2).forEach(function (text) { ctx.fillText(text, pad, y); y += small * 1.45 })

    const pop = ease(2.6)
    const label = 'Read the guide'
    ctx.font = '800 ' + small + 'px MHInter, system-ui, sans-serif'
    const bw = ctx.measureText(label).width + small * 2.4
    const bh = small * 2.5
    const by = H - pad - bh
    ctx.globalAlpha = pop
    ctx.fillStyle = '#a3e635'
    rounded(ctx, pad, by + (1 - pop) * 24, bw, bh, bh / 2); ctx.fill()
    ctx.fillStyle = '#0a1a33'
    ctx.fillText(label, pad + small * 1.2, by + (bh - small) / 2 + (1 - pop) * 24)
    ctx.font = '500 ' + small + 'px MHPlex, system-ui, sans-serif'
    ctx.fillStyle = light ? '#3b475c' : '#7d8fb0'
    ctx.fillText('matthummel.com', pad + bw + small, by + (bh - small) / 2)
    ctx.globalAlpha = 1
    ctx.fillStyle = gradient(ctx, 0, W, light)
    ctx.fillRect(0, H - 8, W * Math.min(1, t / 8), 8)
  }

  async function send (file, name) {
    const body = new FormData()
    body.append('action', 'mh_social_facebook_media')
    body.append('nonce', document.getElementById('mh_social_share_nonce').value)
    body.append('post_id', document.getElementById('post_ID').value)
    if (file) body.append('file', file, name)
    try {
      const res = await fetch(ajaxurl, { method: 'POST', credentials: 'same-origin', body: body })
      const json = await res.json()
      return { ok: !!json.success, data: json.data || {} }
    } catch (e) { return { ok: false, data: {} } }
  }
  function show (url, isVideo) {
    image.hidden = !url || isVideo
    video.hidden = !url || !isVideo
    if (url && !isVideo) image.src = url
    if (url && isVideo) video.src = url
    remove.hidden = !url
    const attach = root.querySelector('[data-mh-fb="attach"]')
    // Removing an unused file leaves the chosen attachment alone.
    if (attach && (url || attach.value === 'media')) {
      attach.value = url ? 'media' : 'photo'
      attach.dispatchEvent(new Event('change', { bubbles: true }))
    }
  }
  function record (canvas, ctx, W, H, art, type) {
    return new Promise(function (resolve, reject) {
      const chunks = []
      const recorder = new MediaRecorder(canvas.captureStream(30), { mimeType: type, videoBitsPerSecond: 6000000 })
      recorder.ondataavailable = function (e) { if (e.data.size) chunks.push(e.data) }
      let timer = 0
      const stop = function () { clearInterval(timer); recorder.stream.getTracks().forEach(function (t) { t.stop() }) }
      recorder.onerror = function (e) { stop(); reject(e.error || new Error(i18n.artFailed)) }
      recorder.onstop = function () { stop(); resolve(new Blob(chunks, { type: 'video/mp4' })) }
      const start = performance.now()
      draw(ctx, W, H, 0, art)
      recorder.start()
      timer = setInterval(function () {
        const t = (performance.now() - start) / 1000
        draw(ctx, W, H, Math.min(t, 8), art)
        if (t >= 8) { clearInterval(timer); recorder.stop() }
      }, 33)
    })
  }
  async function make (kind, button) {
    const buttons = box.querySelectorAll('[data-mh-art-make]')
    const lock = function (on) { buttons.forEach(function (b) { b.disabled = on }) }
    if (kind === 'remove') {
      lock(true)
      const gone = await send(null)
      lock(false)
      if (!gone.ok) { status.textContent = gone.data.message || i18n.artFailed; return }
      show('', false); status.textContent = i18n.artRemoved
      return
    }
    const type = window.MediaRecorder && ['video/mp4;codecs=avc1.42E01E', 'video/mp4;codecs=avc1', 'video/mp4'].find(function (m) { return MediaRecorder.isTypeSupported(m) })
    if (kind === 'video' && !type) { status.textContent = i18n.artNoVideo; return }
    lock(true); status.textContent = i18n.artWorking
    try {
      await loadFonts()
      const size = value('shape').split('x').map(Number)
      const canvas = document.createElement('canvas')
      canvas.width = size[0]; canvas.height = size[1]
      const ctx = canvas.getContext('2d')
      const art = { title: value('title'), line: value('line'), style: value('style'), photo: await loadPhoto() }
      let blob
      if (kind === 'video') blob = await record(canvas, ctx, size[0], size[1], art, type)
      else {
        draw(ctx, size[0], size[1], 8, art)
        blob = await new Promise(function (resolve) { canvas.toBlob(resolve, 'image/png') })
      }
      // An empty file would read as "remove" on the server.
      if (!blob || !blob.size) throw new Error(i18n.artFailed)
      const res = await send(blob, 'facebook-' + document.getElementById('post_ID').value + (kind === 'video' ? '.mp4' : '.png'))
      if (!res.ok) throw new Error(res.data.message || i18n.artFailed)
      show(res.data.url, kind === 'video')
      status.textContent = i18n.artSaved
    } catch (e) {
      status.textContent = e.message || i18n.artFailed
    }
    lock(false)
    button.focus()
  }
  box.addEventListener('click', function (e) {
    const button = e.target.closest('[data-mh-art-make]')
    if (button) make(button.getAttribute('data-mh-art-make'), button)
  })
  // Enter in a box here must not submit the post form.
  box.addEventListener('keydown', function (e) { if (e.key === 'Enter' && e.target.matches('input')) e.preventDefault() })
})();
ART);
    wp_add_inline_script('mh-social-share', <<<'JS'
;(function () {
  const root = document.getElementById('mh-social-share')
  const status = document.getElementById('mh-social-status')
  const preview = document.getElementById('mh-social-preview')
  const nonce = document.getElementById('mh_social_share_nonce')
  if (!root || !status || !preview || !nonce || typeof ajaxurl === 'undefined') return

  const i18n = window.mhSocialI18n || {}
  const permalink = root.getAttribute('data-permalink') || ''
  const postTitle = root.getAttribute('data-title') || ''

  function postId () { const el = document.getElementById('post_ID'); return el ? el.value : '0' }
  function useAi () { const el = document.getElementById('mh-social-use-ai'); return !!(el && el.checked) }
  function field (network, which) {
    const sel = which === 'title' ? 'input[data-mh-text="' + network + '"]' : 'textarea[data-mh-text="' + network + '"]'
    return root.querySelector(sel)
  }
  function textOf (network) {
    const t = field(network, 'title'); const b = field(network, 'body')
    return [t && t.value, b && b.value].filter(Boolean).join('\n\n').trim()
  }
  function provider () { const el = document.getElementById('mh-social-provider'); return el ? el.value : '' }
  function model () { const el = document.getElementById('mh-social-model'); return el ? el.value : '' }
  function setStatus (msg, kind) {
    status.textContent = msg || ''
    status.className = 'mh-social__status' + (kind ? ' is-' + kind : '')
  }
  function setBusy (btn, on) { if (btn) btn.classList.toggle('is-busy', !!on) }
  function markDone (network, url) {
    const p = root.querySelector('[data-done-for="' + network + '"]')
    if (!p) return
    const a = p.querySelector('a')
    if (a && url) a.href = url
    p.hidden = !url
    const posted = root.querySelector('[data-posted-actions="' + network + '"]')
    if (posted) posted.hidden = !url
  }
  function meter (network) {
    const m = root.querySelector('[data-meter-for="' + network + '"]')
    const b = field(network, 'body')
    if (!m || !b) return
    const max = network === 'bluesky' ? bskyLimit() : parseInt(m.getAttribute('data-max'), 10) || 0
    const len = Array.from(b.value).length
    const fill = m.querySelector('.mh-social__meter-fill')
    const num = m.querySelector('.mh-social__meter-num')
    if (fill) fill.style.width = Math.min(100, (len / Math.max(max, 1)) * 100) + '%'
    if (num) num.textContent = len + ' / ' + max
    m.classList.toggle('is-over', max > 0 && len > max)
  }
  function check (network) {
    const box = root.querySelector('[data-check-for="' + network + '"]')
    if (!box || !window.mhSocialCheck) return
    const text = textOf(network)
    const issues = window.mhSocialCheck(text, i18n.banned)
    box.hidden = !text
    box.classList.toggle('is-clean', issues.length === 0)
    box.textContent = issues.length ? i18n.checkFix : i18n.checkClean
    if (!issues.length) return
    const list = document.createElement('ul')
    issues.forEach(function (issue) {
      const li = document.createElement('li')
      li.textContent = issue
      list.appendChild(li)
    })
    box.appendChild(list)
  }
  // Mirrors mh_bluesky_trim_text() and mh_bluesky_with_link(), so the preview is what gets posted.
  function bskyOptions () {
    const out = {}
    root.querySelectorAll('[data-mh-bsky]').forEach(function (el) {
      out[el.getAttribute('data-mh-bsky')] = el.type === 'checkbox' ? (el.checked ? '1' : '0') : el.value
    })
    return out
  }
  function fbOptions () {
    const out = {}
    root.querySelectorAll('[data-mh-fb]').forEach(function (el) { out[el.getAttribute('data-mh-fb')] = el.value })
    return out
  }
  // Mirrors mh_facebook_strip_link().
  function stripLink (text) {
    const escaped = permalink.replace(/\/+$/, '').replace(/[.*+?^${}()|[\]\\]/g, '\\$&')
    return text.replace(new RegExp('[ \\t]*' + escaped + '/?(\\?\\S*)?(?![A-Za-z0-9_/-])', 'g'), '').replace(/[ \t]+\n/g, '\n').replace(/\n{3,}/g, '\n\n').trim()
  }
  // Choosing one option can force the other: a link preview always carries the link.
  function matchLinkOptions (changed) {
    const where = root.querySelector('[data-mh-fb="link_in"]')
    const attach = root.querySelector('[data-mh-fb="attach"]')
    if (!where || !attach || where.value !== 'comment' || attach.value !== 'link') return
    if (changed === attach) where.value = 'post'
    else attach.value = 'photo'
  }
  function setWaiting (status) {
    const el = root.querySelector('[data-fb-waiting]')
    if (el) el.hidden = !(status === 'scheduled' || status === 'draft')
  }
  function bskyLimit () {
    return bskyOptions().embed === 'card' ? 300 : 300 - Array.from(permalink).length - 2
  }
  function postText (network) {
    const text = textOf(network)
    if (network === 'facebook' && text && fbOptions().link_in === 'comment') return stripLink(text)
    if (network !== 'bluesky' || !text) return text
    const max = bskyLimit()
    let body = text.replace(/[^\S\n]+/g, ' ').replace(/ ?\n ?/g, '\n').replace(/\n{3,}/g, '\n\n').trim()
    const length = window.Intl && Intl.Segmenter ? Array.from(new Intl.Segmenter().segment(body)).length : Array.from(body).length
    if (length > max) {
      body = Array.from(body).slice(0, max - 1).join('').replace(/\s+\S*$/, '').replace(/[.,;:!?]+$/, '').trim() + '\u2026'
    }
    return bskyOptions().embed === 'card' ? body : body + '\n\n' + permalink
  }
  // Read-only while a request runs, so a reply cannot overwrite new typing.
  const pending = {}
  function lock (network, on) {
    pending[network] = on
    root.querySelectorAll('[data-mh-text="' + network + '"]').forEach(function (el) { el.readOnly = on })
  }
  function showPreview (network) {
    const box = root.querySelector('[data-preview-for="' + network + '"]')
    if (!box) return
    let shown = postText(network)
    const followup = network === 'bluesky' ? (bskyOptions().followup || '').trim() : ''
    if (shown && followup) shown += '\n\n' + i18n.reply + '\n' + followup
    let comment = network === 'facebook' ? (fbOptions().comment || '').trim() : ''
    if (network === 'facebook' && fbOptions().link_in === 'comment') comment = (stripLink(comment) || i18n.readPost) + '\n' + permalink
    if (shown && comment) shown += '\n\n' + i18n.firstComment + '\n' + comment
    box.querySelector('.mh-social__preview-text').value = shown
    const card = box.querySelector('.mh-social__preview-card')
    if (!card) return
    card.hidden = !textOf(network) || (network === 'bluesky' && bskyOptions().embed !== 'card') || (network === 'facebook' && fbOptions().attach !== 'link')
    const image = root.getAttribute('data-image')
    const img = card.querySelector('img')
    img.hidden = !image
    if (image) img.src = image
    card.querySelector('span').textContent = postTitle + ' \u00b7 ' + window.location.hostname
  }
  function review (network) { meter(network); check(network); showPreview(network) }
  function filtersOf (network) {
    const out = {}
    root.querySelectorAll('[data-card="' + network + '"] [data-mh-filter]').forEach(function (s) {
      out['filters[' + s.getAttribute('data-mh-filter') + ']'] = s.value
    })
    root.querySelectorAll('[data-card="' + network + '"] [data-mh-reader]:checked').forEach(function (c, i) {
      out['filters[reader][' + i + ']'] = c.value
    })
    return out
  }
  // Put "For ...:" at the start of the draft, replacing any line added earlier.
  function addAudience (network) {
    const b = field(network, 'body')
    if (network === 'reddit' || !b) return
    const who = '(?:shop owners|developers|agencies|recruiters)'
    const old = new RegExp('^\\s*For ' + who + '(?:(?:, and |, | and )' + who + ')*:\\s*')
    const text = b.value.replace(old, '')
    const names = Array.from(root.querySelectorAll('[data-card="' + network + '"] [data-mh-reader]:checked')).map(function (c) { return c.getAttribute('data-plural') })
    if (!names.length || !text.trim()) { b.value = text; review(network); return }
    const last = names.pop()
    const list = names.length ? names.join(', ') + (names.length > 1 ? ',' : '') + ' and ' + last : last
    b.value = 'For ' + list + ':\n\n' + text
    review(network)
  }
  root.addEventListener('change', function (e) {
    if (e.target.matches('[data-mh-reader]')) {
      const n = e.target.closest('[data-card]').getAttribute('data-card')
      addAudience(n); queueSave(n)
    }
  })
  const previous = {}
  // Save a draft shortly after it changes. Saves for one card run in order.
  const timers = {}
  const saving = {}
  function savedNote (network, message) {
    const card = root.querySelector('[data-card="' + network + '"]')
    if (!card) return
    let note = card.querySelector('.mh-social__saved')
    if (!note) {
      note = document.createElement('p')
      note.className = 'mh-social__saved'
      note.setAttribute('role', 'status')
      card.querySelector('.mh-social__actions').before(note)
    }
    note.textContent = message
  }
  function queueSave (network) {
    if (!field(network, 'body')) return
    clearTimeout(timers[network])
    savedNote(network, '')
    timers[network] = setTimeout(function () {
      saving[network] = (saving[network] || Promise.resolve()).then(async function () {
        const extra = { network, body: field(network, 'body').value }
        const t = field(network, 'title')
        if (t) extra.title = t.value
        const res = await call('mh_social_save_draft', extra)
        savedNote(network, res.ok ? i18n.saved : i18n.notSaved)
      })
    }, 1200)
  }
  function setUndo (network, on) {
    const b = root.querySelector('[data-mh-act="undo"][data-network="' + network + '"]')
    if (b) b.hidden = !on
  }
  function fill (data) {
    if (!data || !data.network) return
    const n = data.network
    const t = field(n, 'title'); const b = field(n, 'body')
    if (t && data.title != null) t.value = data.title
    if (b && data.body != null) b.value = data.body
    review(n)
    const tips = Array.isArray(data.tips) ? data.tips.map(function (x) { return '• ' + x }).join('\n') : ''
    preview.value = (data.text || data.body || '') + (tips ? '\n\n— Tips —\n' + tips : '')
  }
  function shareUrl (network) {
    const text = textOf(network)
    const u = encodeURIComponent(permalink)
    if (network === 'facebook') return 'https://www.facebook.com/sharer/sharer.php?u=' + u + (text ? '&quote=' + encodeURIComponent(text) : '')
    if (network === 'linkedin') return 'https://www.linkedin.com/sharing/share-offsite/?url=' + u
    if (network === 'reddit') {
      const t = field('reddit', 'title')
      return 'https://www.reddit.com/submit?url=' + u + '&title=' + encodeURIComponent((t && t.value) || postTitle)
    }
    if (network === 'bluesky') {
      let body = text || postTitle
      if (body.indexOf(permalink) === -1) body = (body ? body + '\n\n' : '') + permalink
      return 'https://bsky.app/intent/compose?text=' + encodeURIComponent(body)
    }
    return ''
  }
  async function call (action, extra) {
    const body = new FormData()
    body.append('action', action)
    body.append('nonce', nonce.value)
    body.append('post_id', postId())
    body.append('use_ai', useAi() ? '1' : '0')
    body.append('provider', provider())
    body.append('model', model())
    const custom = field('bluesky', 'body')
    if (custom) body.append('custom_text', custom.value)
    const options = bskyOptions()
    Object.keys(options).forEach(function (k) { body.append('bsky[' + k + ']', options[k]) })
    const fb = fbOptions()
    Object.keys(fb).forEach(function (k) { body.append('fb[' + k + ']', fb[k]) })
    Object.keys(extra || {}).forEach(function (k) { body.append(k, extra[k]) })
    try {
      const res = await fetch(ajaxurl, { method: 'POST', body, credentials: 'same-origin' })
      const data = await res.json()
      if (!data || !data.success) {
        const d = (data && data.data) || {}
        if (d.network) fill(d)
        return { ok: false, message: d.message || i18n.requestFailed || 'Request failed', data: d }
      }
      return { ok: true, data: data.data }
    } catch (err) {
      return { ok: false, message: i18n.networkError || 'Network error' }
    }
  }
  async function devtoPublish () {
    const devNonce = document.getElementById('mh_devto_export_nonce')
    if (!devNonce) return call('mh_social_devto_publish')
    const body = new FormData()
    body.append('action', 'mh_devto_publish'); body.append('nonce', devNonce.value)
    body.append('post_id', postId()); body.append('use_ai', useAi() ? '1' : '0')
    body.append('provider', provider()); body.append('model', model())
    try {
      const res = await fetch(ajaxurl, { method: 'POST', body, credentials: 'same-origin' })
      const data = await res.json()
      return data && data.success ? { ok: true, data: data.data } : { ok: false, message: (data && data.data && data.data.message) || 'DEV.to publish failed' }
    } catch (err) { return { ok: false, message: i18n.networkError || 'Network error' } }
  }

  function optionChanged (e) {
    const network = e.target.matches('[data-mh-bsky]') ? 'bluesky' : (e.target.matches('[data-mh-fb]') ? 'facebook' : '')
    if (!network) return
    if (network === 'facebook') matchLinkOptions(e.target)
    review(network); queueSave(network)
  }
  root.addEventListener('input', optionChanged)
  root.addEventListener('change', optionChanged)
  root.addEventListener('keydown', function (e) {
    // Enter in an option box must not submit the post form.
    if (e.key === 'Enter' && e.target.matches('input[data-mh-bsky], input[data-mh-fb]')) e.preventDefault()
  })
  root.addEventListener('input', function (e) {
    const n = e.target && e.target.getAttribute && e.target.getAttribute('data-mh-text')
    if (n) { review(n); queueSave(n) }
  })
  root.addEventListener('keydown', function (e) {
    // Enter in the revision box revises; it must not submit the whole post form.
    const input = e.target.closest('[data-mh-revise]')
    if (!input || e.key !== 'Enter') return
    e.preventDefault()
    root.querySelector('[data-mh-act="revise"][data-network="' + input.getAttribute('data-mh-revise') + '"]').click()
  })
  root.querySelectorAll('[data-card]').forEach(function (c) { review(c.getAttribute('data-card')) })

  root.addEventListener('click', async function (e) {
    const btn = e.target.closest('[data-mh-act]')
    if (!btn || btn.disabled) return
    const act = btn.getAttribute('data-mh-act')
    const network = btn.getAttribute('data-network')

    if (act === 'open') {
      window.open(shareUrl(network) || btn.getAttribute('data-url') || '#', '_blank', 'noopener,width=640,height=560')
      return
    }
    if (act === 'copy') {
      const text = textOf(network)
      if (!text) { setStatus(i18n.nothingToCopy || 'Nothing to copy yet.', 'error'); return }
      try { await navigator.clipboard.writeText(text); setStatus((i18n.copied || 'Copied the %s draft.').replace('%s', network), 'ok') } catch (err) { setStatus(i18n.clipboardBlocked || 'Clipboard blocked.', 'error') }
      return
    }

    if (act === 'undo') {
      const b = field(network, 'body')
      if (b && previous[network] != null) { b.value = previous[network]; review(network); queueSave(network); setUndo(network, false); setStatus(i18n.undone, 'ok') }
      return
    }

    // One draft request per card at a time, so the lock holds until the reply lands.
    if ((act === 'revise' || act === 'generate') && pending[network]) return

    let change = ''
    if (act === 'revise') {
      const input = root.querySelector('[data-mh-revise="' + network + '"]')
      change = input ? input.value.trim() : ''
      const b = field(network, 'body')
      if (!b || !b.value.trim()) { setStatus(i18n.writeFirst, 'error'); return }
      if (!change) { setStatus(i18n.askChange, 'error'); return }
    }
    if ((act === 'post-bluesky' || act === 'post-facebook') && !textOf(network)) { setStatus(i18n.writeFirst, 'error'); return }

    setBusy(btn, true); setStatus(i18n.working || 'Working…')
    let res
    if (act === 'revise' || act === 'generate') lock(network, true)
    if (act === 'revise') {
      const b = field(network, 'body')
      const before = b.value
      res = await call('mh_social_revise', Object.assign({ network, instruction: change, draft: before }, filtersOf(network)))
      if (res.ok) { previous[network] = before; b.value = res.data.body; addAudience(network); queueSave(network); setUndo(network, true); setStatus(i18n.revised, 'ok') }
    } else if (act === 'generate') {
      const b = field(network, 'body')
      const before = b ? b.value : ''
      res = await call('mh_social_generate', Object.assign({ network }, filtersOf(network)))
      if (res.ok && before.trim() && res.data.body !== before) { previous[network] = before; setUndo(network, true) }
      if (res.ok) { fill(res.data); addAudience(network); queueSave(network); setStatus(res.data.message || i18n.draftReady || 'Draft ready.', 'ok') }
    } else if (act === 'post-bluesky') {
      const posted = root.querySelector('[data-posted-actions="bluesky"]')
      const question = posted && !posted.hidden ? i18n.confirmRepost : i18n.confirmBluesky
      if (!window.confirm(question + '\n\n' + postText('bluesky'))) { setBusy(btn, false); setStatus(''); return }
      res = await call('mh_social_bluesky_share')
      if (res.ok) { preview.value = res.data.text || ''; markDone('bluesky', res.data.url); setStatus(res.data.message || 'Posted to Bluesky.', 'ok') }
    } else if (act === 'stats-bluesky') {
      res = await call('mh_social_bluesky_stats')
      if (res.ok) setStatus(res.data.message, 'ok')
    } else if (act === 'delete-bluesky') {
      if (!window.confirm(i18n.confirmDelete)) { setBusy(btn, false); setStatus(''); return }
      res = await call('mh_social_bluesky_delete')
      if (res.ok) { markDone('bluesky', ''); setStatus(res.data.message, 'ok') }
    } else if (act === 'post-facebook') {
      const when = fbOptions().when
      const question = when === 'schedule' ? i18n.confirmFbSchedule : (when === 'draft' ? i18n.confirmFbDraft : i18n.confirmFacebook)
      if (!window.confirm((question || 'Post this to the Facebook Page now?') + '\n\n' + postText('facebook'))) { setBusy(btn, false); setStatus(''); return }
      res = await call('mh_social_facebook_share', { message: textOf('facebook') })
      if (res.ok) { markDone('facebook', res.data.url); setWaiting(res.data.status); setStatus(res.data.message || 'Posted to Facebook.', 'ok') }
    } else if (act.indexOf('fb-') === 0) {
      const task = act.slice(3)
      const ask = { publish: i18n.confirmFbPublish, update: i18n.confirmFbUpdate, delete: i18n.confirmFbDelete, forget: i18n.confirmFbForget }[task]
      if (ask && !window.confirm(ask + (task === 'update' ? '\n\n' + textOf('facebook') : ''))) { setBusy(btn, false); setStatus(''); return }
      res = await call('mh_social_facebook_manage', { task: task, message: textOf('facebook') })
      if (res.ok) {
        if (task === 'delete' || task === 'forget') markDone('facebook', '')
        if (res.data.status) setWaiting(res.data.status)
        setStatus(res.data.message, 'ok')
      }
    } else if (act === 'post-devto') {
      if (!window.confirm(i18n.confirmDevto || 'Publish this article to DEV.to now?')) { setBusy(btn, false); setStatus(''); return }
      res = await devtoPublish()
      if (res.ok) { markDone('devto', res.data.url); if (res.data.markdown) preview.value = res.data.markdown; setStatus(res.data.message || 'Published to DEV.to.', 'ok') }
    }
    lock(network, false)
    if (res && !res.ok) setStatus(res.message, 'error')
    setBusy(btn, false)
  })
})()
JS);
});

function mh_social_ajax_guard(): int
{
    if (! current_user_can('edit_posts')) {
        wp_send_json_error(['message' => 'Forbidden'], 403);
    }
    check_ajax_referer('mh_social_share', 'nonce');
    $postId = (int) ($_POST['post_id'] ?? 0);
    if ($postId <= 0 || ! current_user_can('edit_post', $postId)) {
        wp_send_json_error(['message' => 'Invalid post'], 400);
    }

    mh_social_ai_requested(sanitize_key((string) ($_POST['provider'] ?? '')));
    mh_social_ai_requested_model(sanitize_text_field(wp_unslash($_POST['model'] ?? '')));

    if (isset($_POST['custom_text'])) {
        $custom = sanitize_textarea_field(wp_unslash($_POST['custom_text']));
        if ($custom === '') {
            delete_post_meta($postId, '_mh_bluesky_custom_text');
        } else {
            update_post_meta($postId, '_mh_bluesky_custom_text', $custom);
        }
    }

    if (isset($_POST['bsky']) && is_array($_POST['bsky'])) {
        // mh_bluesky_options_clean() sanitizes each value.
        $options = mh_bluesky_options_clean(wp_unslash($_POST['bsky'])); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
        update_post_meta($postId, MH_BLUESKY_OPTIONS_META, $options);
    }

    if (isset($_POST['fb']) && is_array($_POST['fb'])) {
        // mh_facebook_options_clean() sanitizes each value.
        $options = mh_facebook_options_clean(wp_unslash($_POST['fb'])); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
        update_post_meta($postId, MH_FACEBOOK_OPTIONS_META, $options);
    }

    return $postId;
}

// Saves a generated image or video to the media library; with no file it unsets it.
add_action('wp_ajax_mh_social_facebook_media', function (): void {
    check_ajax_referer('mh_social_share', 'nonce');
    $postId = mh_social_ajax_guard();
    if (! current_user_can('upload_files')) {
        wp_send_json_error(['message' => __('You cannot upload files.', 'sage')], 403);
    }
    if (empty($_FILES['file'])) {
        delete_post_meta($postId, '_mh_facebook_media_id');
        wp_send_json_success(['url' => '']);
    }
    require_once ABSPATH.'wp-admin/includes/file.php';
    require_once ABSPATH.'wp-admin/includes/media.php';
    require_once ABSPATH.'wp-admin/includes/image.php';
    $id = media_handle_upload('file', $postId, [], ['test_form' => false, 'mimes' => ['png' => 'image/png', 'mp4' => 'video/mp4']]);
    if (is_wp_error($id)) {
        wp_send_json_error(['message' => $id->get_error_message()]);
    }
    update_post_meta($postId, '_mh_facebook_media_id', (int) $id);
    wp_send_json_success(['url' => (string) wp_get_attachment_url($id)]);
});

add_action('wp_ajax_mh_social_facebook_manage', function (): void {
    check_ajax_referer('mh_social_share', 'nonce');
    $postId = mh_social_ajax_guard();
    if (! current_user_can('publish_posts')) {
        wp_send_json_error(['message' => __('Only publishers can manage Page posts.', 'sage')], 403);
    }
    $result = mh_facebook_manage(
        $postId,
        sanitize_key((string) ($_POST['task'] ?? '')),
        sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''))
    );
    $result['ok'] ? wp_send_json_success($result) : wp_send_json_error($result);
});

add_action('wp_ajax_mh_social_bluesky_stats', function (): void {
    check_ajax_referer('mh_social_share', 'nonce');
    $result = mh_bluesky_stats(mh_social_ajax_guard());
    $result['ok'] ? wp_send_json_success($result) : wp_send_json_error($result);
});

add_action('wp_ajax_mh_social_bluesky_delete', function (): void {
    check_ajax_referer('mh_social_share', 'nonce');
    $postId = mh_social_ajax_guard();
    if (! current_user_can('publish_posts')) {
        wp_send_json_error(['message' => __('Only publishers can delete Bluesky posts.', 'sage')], 403);
    }
    $result = mh_bluesky_delete_share($postId);
    $result['ok'] ? wp_send_json_success($result) : wp_send_json_error($result);
});

add_action('wp_ajax_mh_social_generate', function (): void {
    check_ajax_referer('mh_social_share', 'nonce');
    $postId = mh_social_ajax_guard();
    $network = sanitize_key((string) ($_POST['network'] ?? ''));
    $useAi = ! empty($_POST['use_ai']);
    if (isset($_POST['filters'])) {
        // mh_social_filters_clean() keeps only known choices.
        mh_social_filters_save($postId, $network, wp_unslash($_POST['filters'])); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
    }
    $draft = mh_social_generate_draft($postId, $network, $useAi);
    if (! $draft['ok']) {
        wp_send_json_error($draft);
    }
    wp_send_json_success($draft);
});

// Keeps a draft as it is typed, without updating the whole post.
add_action('wp_ajax_mh_social_save_draft', function (): void {
    check_ajax_referer('mh_social_share', 'nonce');
    $postId = mh_social_ajax_guard(); // Saves the Bluesky box, sent with every request.
    $network = sanitize_key((string) ($_POST['network'] ?? ''));
    $metas = [
        'facebook' => ['body' => '_mh_social_facebook_text'],
        'linkedin' => ['body' => '_mh_social_linkedin_text'],
        'reddit' => ['title' => '_mh_social_reddit_title', 'body' => '_mh_social_reddit_text'],
    ];
    foreach ($metas[$network] ?? [] as $part => $meta) {
        if (! isset($_POST[$part])) {
            continue;
        }
        $value = sanitize_textarea_field(wp_unslash($_POST[$part]));
        if ($value === '') {
            delete_post_meta($postId, $meta);
        } else {
            update_post_meta($postId, $meta, $value);
        }
    }
    wp_send_json_success();
});

add_action('wp_ajax_mh_social_revise', function (): void {
    check_ajax_referer('mh_social_share', 'nonce');
    $postId = mh_social_ajax_guard();
    $network = sanitize_key((string) ($_POST['network'] ?? ''));
    if (isset($_POST['filters'])) {
        // mh_social_filters_clean() keeps only known choices.
        mh_social_filters_save($postId, $network, wp_unslash($_POST['filters'])); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
    }
    $result = mh_social_revise_draft(
        $postId,
        $network,
        sanitize_textarea_field(wp_unslash($_POST['draft'] ?? '')),
        sanitize_text_field(wp_unslash($_POST['instruction'] ?? ''))
    );
    if (! $result['ok']) {
        wp_send_json_error($result);
    }
    wp_send_json_success($result);
});

add_action('wp_ajax_mh_social_devto_publish', function (): void {
    $postId = mh_social_ajax_guard();
    if (! current_user_can('publish_posts')) {
        wp_send_json_error(['message' => __('Only publishers can publish to DEV.to.', 'sage')], 403);
    }
    $useAi = ! empty($_POST['use_ai']);
    if (! function_exists(__NAMESPACE__.'\\mh_devto_export_post')) {
        wp_send_json_error(['message' => 'DEV.to export is not available.']);
    }
    $result = mh_devto_export_post($postId, true, $useAi);
    if (! ($result['ok'] ?? false)) {
        wp_send_json_error(['message' => (string) ($result['message'] ?? 'Publish failed')]);
    }
    wp_send_json_success($result);
});

add_action('wp_ajax_mh_social_facebook_share', function (): void {
    $postId = mh_social_ajax_guard();
    if (! current_user_can('publish_posts')) {
        wp_send_json_error(['message' => __('Only publishers can post to the Page.', 'sage')], 403);
    }
    // phpcs:ignore WordPress.Security.NonceVerification.Missing -- mh_social_ajax_guard() ran check_ajax_referer() above.
    $message = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));
    $result = mh_facebook_post_to_page($postId, $message);
    if (! $result['ok']) {
        wp_send_json_error(['message' => $result['message']]);
    }
    wp_send_json_success($result);
});

add_action('wp_ajax_mh_social_bluesky_share', function (): void {
    $postId = mh_social_ajax_guard();
    if (! current_user_can('publish_posts')) {
        wp_send_json_error(['message' => __('Only publishers can post to Bluesky.', 'sage')], 403);
    }
    $useAi = ! empty($_POST['use_ai']);
    if (! function_exists(__NAMESPACE__.'\\mh_bluesky_share_post')) {
        wp_send_json_error(['message' => 'Bluesky share is not available.']);
    }
    $result = mh_bluesky_share_post($postId, $useAi, true);
    if (! ($result['ok'] ?? false)) {
        wp_send_json_error([
            'message' => (string) ($result['message'] ?? 'Share failed'),
            'text' => (string) ($result['text'] ?? ''),
        ]);
    }
    wp_send_json_success($result);
});

/**
 * Render frontend share button group markup (Blade calls this or builds URLs itself).
 *
 * @return array{bluesky: string, linkedin: string, facebook: string, reddit: string, url: string, title: string}
 */
function mh_post_share_context(int $postId = 0): array
{
    return mh_post_share_urls($postId);
}
