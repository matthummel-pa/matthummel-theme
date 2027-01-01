<?php

/**
 * Theme filters.
 */

namespace App;

defined('ABSPATH') || exit;

/**
 * Add "… Continued" to the excerpt.
 *
 * @return string
 */
add_filter('excerpt_more', function () {
    return ' &hellip;';
});

add_filter('document_title_separator', function () {
    return '|';
});

/**
 * Pages get an mh-page-{slug} body class (e.g. mh-page-about) so page-specific
 * CSS does not depend on a post ID that changes between databases.
 */
add_filter('body_class', function (array $classes): array {
    if (is_page()) {
        $slug = (string) get_post_field('post_name', get_queried_object_id());
        if ($slug !== '') {
            $classes[] = 'mh-page-'.sanitize_html_class($slug);
        }
    }

    return $classes;
});

/**
 * Page templates that are utilities, not landing pages: keep them out of search results.
 * The contact form's thank-you page is a receipt. The payment recovery page is the card-update
 * screen that Freemius links from its failed-payment emails.
 *
 * @var list<string>
 */
const MH_NOINDEX_TEMPLATES = ['template-thankyou.blade.php', 'template-payment-recovery.blade.php'];

/**
 * Whether the page being viewed uses a utility template that must not be indexed.
 */
function mh_is_noindex_template(): bool
{
    return is_page() && in_array(page_template_key((int) get_queried_object_id()), MH_NOINDEX_TEMPLATES, true);
}

/**
 * Core prints the tag through wp_robots. Rank Math prints its own and exposes
 * rank_math/frontend/robots, where each directive is a string under its own key.
 *
 * @param  array<string, bool|string>  $robots  Directives for this request.
 * @return array<string, bool|string>
 */
function mh_noindex_utility_robots(array $robots): array
{
    if (! mh_is_noindex_template()) {
        return $robots;
    }
    unset($robots['index'], $robots['nofollow']);
    $robots['noindex'] = true;
    $robots['follow'] = true;

    return $robots;
}
add_filter('wp_robots', __NAMESPACE__.'\mh_noindex_utility_robots', 20);

add_filter('rank_math/frontend/robots', function (array $robots): array {
    if (! mh_is_noindex_template()) {
        return $robots;
    }
    $robots['index'] = 'noindex';
    $robots['follow'] = 'follow';

    return $robots;
}, 20);

/**
 * Landing pages that must be indexed whatever Rank Math's per-page robots setting says.
 *
 * @var list<string>
 */
const MH_FORCE_INDEX_TEMPLATES = ['template-cc-landing.blade.php'];

function mh_is_force_index_template(): bool
{
    return is_page() && in_array(page_template_key((int) get_queried_object_id()), MH_FORCE_INDEX_TEMPLATES, true);
}

add_filter('wp_robots', function (array $robots): array {
    if (! mh_is_force_index_template()) {
        return $robots;
    }
    unset($robots['noindex'], $robots['nofollow']);

    return $robots;
}, 30);

add_filter('rank_math/frontend/robots', function (array $robots): array {
    if (! mh_is_force_index_template()) {
        return $robots;
    }
    $robots['index'] = 'index';
    $robots['follow'] = 'follow';

    return $robots;
}, 30);

add_filter('document_title', __NAMESPACE__.'\\mh_filter_document_title', 99);
add_filter('wpseo_title', __NAMESPACE__.'\\mh_filter_document_title', 99);
add_filter('rank_math/frontend/title', __NAMESPACE__.'\\mh_filter_document_title', 99);
add_filter('aioseo_title', __NAMESPACE__.'\\mh_filter_document_title', 99);

add_filter('wpseo_metadesc', __NAMESPACE__.'\\mh_filter_meta_description', 99);
add_filter('rank_math/frontend/description', __NAMESPACE__.'\\mh_filter_meta_description', 99);
add_filter('aioseo_description', __NAMESPACE__.'\\mh_filter_meta_description', 99);

add_filter('rank_math/frontend/disable_breadcrumb', function ($disable) {
    if (function_exists(__NAMESPACE__.'\\mh_is_project_surface') && mh_is_project_surface()) {
        return true;
    }

    return $disable;
});
add_filter('rank_math/frontend/breadcrumb/items', function ($crumbs) {
    if (function_exists(__NAMESPACE__.'\\mh_is_project_surface') && mh_is_project_surface()) {
        return [];
    }

    return $crumbs;
});
add_filter('wpseo_breadcrumb_output', function ($html) {
    if (function_exists(__NAMESPACE__.'\\mh_is_project_surface') && mh_is_project_surface()) {
        return '';
    }

    return $html;
});

add_action('wp_head', __NAMESPACE__.'\\mh_print_meta_description', 1);

/**
 * Whether a known SEO plugin is active and will print its own meta description.
 *
 * @since 3.1.0
 */
function mh_seo_plugin_prints_description(): bool
{
    return defined('WPSEO_VERSION')
        || defined('RANK_MATH_VERSION')
        || defined('AIOSEO_VERSION')
        || defined('SEOPRESS_VERSION');
}

/**
 * Fallback title and meta description for known landing-page templates.
 *
 * @since 3.1.0
 *
 * @param  int|null  $post_id  Post ID to detect the active template; null uses the current query.
 * @return array{title: string, desc: string}
 */
function mh_seo_landing_defaults(?int $post_id = null): array
{
    $brand = trim((string) get_bloginfo('name', 'display')) ?: 'Matt Hummel';
    $key = '';
    if (is_front_page()) {
        $key = 'front-page.blade.php';
    } elseif ($post_id) {
        $key = page_template_key($post_id);
        if ((int) get_option('page_for_posts') === $post_id) {
            $key = 'index.blade.php';
        }
    }

    $map = [
        'front-page.blade.php' => [
            'title' => mh_home_hero_default('seo_title', $brand),
            'desc' => mh_home_hero_default('seo_desc'),
        ],
        'template-home.blade.php' => [
            'title' => mh_home_hero_default('seo_title', $brand),
            'desc' => mh_home_hero_default('seo_desc'),
        ],
        'template-services.blade.php' => [
            'title' => __('Acreline Services', 'sage').' | '.$brand,
            'desc' => __('Acreline install, setup, listings, content, and site care, plus custom WordPress builds when a theme alone will not cover what you need.', 'sage'),
        ],
        'template-portfolio.blade.php' => [
            'title' => __('WordPress Developer Portfolio & GitHub', 'sage').' | '.$brand,
            'desc' => __('Open-source WordPress themes, plugins, and web app repos on GitHub. Browse the code or say hello about a custom build.', 'sage'),
        ],
        'template-thankyou.blade.php' => [
            'title' => __('Message Received', 'sage').' | '.$brand,
            'desc' => __('Your note is in my inbox. I usually reply within one business day (ET).', 'sage'),
        ],
        'template-resources.blade.php' => [
            'title' => __('WordPress Starters, Tools & Stack', 'sage').' | '.$brand,
            'desc' => __('WordPress starters, tools I recommend, and the stack I use daily: Sage, Vite, Tailwind, GitHub, and deploy paths. See what I build with.', 'sage'),
        ],
        'template-affiliate-disclosure.blade.php' => [
            'title' => __('Affiliate Disclosure', 'sage').' | '.$brand,
            'desc' => __('Affiliate disclosure for links and products I mention. I only share tools I use in real WordPress work.', 'sage'),
        ],
        'template-projects.blade.php' => [
            'title' => mh_projects_listing_default('seo_title', $brand),
            'desc' => mh_projects_listing_default('seo_desc'),
        ],
        'template-changelog.blade.php' => [
            'title' => __('Theme Changelog', 'sage').' | '.$brand,
            'desc' => __('Changelog for the Matt Hummel WordPress theme: releases, fixes, and shipping notes.', 'sage'),
        ],
        'template-support.blade.php' => [
            'title' => __('Theme and Plugin Support Docs', 'sage').' | '.$brand,
            'desc' => __('Install guides, Customizer notes, FAQs, and support docs for the WordPress themes and plugins I publish: Acreline, WalkRidge, and TOCguide.', 'sage'),
        ],
        'template-accessibility.blade.php' => [
            'title' => __('Accessibility Statement', 'sage').' | '.$brand,
            'desc' => __('How I keep this WordPress site usable. Standards I aim for, and how to report an accessibility issue.', 'sage'),
        ],
        'template-privacy.blade.php' => [
            'title' => __('Privacy Policy', 'sage').' | '.$brand,
            'desc' => __('How this WordPress site handles privacy, contact data, and analytics. Plain language for visitors.', 'sage'),
        ],
        'template-terms.blade.php' => [
            'title' => __('Terms of Use', 'sage').' | '.$brand,
            'desc' => __('Terms of use for matthummel.com and related WordPress products. Read before you buy or reuse code.', 'sage'),
        ],
        'template-contact.blade.php' => [
            'title' => __('Contact WordPress Developer', 'sage').' | '.$brand,
            'desc' => __('Contact WordPress developer Matt Hummel about themes, plugins, or a site your shop can edit.', 'sage'),
        ],
        'template-about.blade.php' => [
            'title' => __('About Matt Hummel, WordPress Developer in Gettysburg, PA', 'sage'),
            'desc' => __('About Matt Hummel, a WordPress and full-stack developer in Gettysburg, PA. Sage themes, custom plugins, and accessible web apps for shops and agencies.', 'sage'),
        ],
        'template-start.blade.php' => [
            'title' => __('WordPress Project Brief', 'sage').' | '.$brand,
            'desc' => __('A short project brief for shops and agencies: what you need built, your stack, and how handoff should work. I read every one before our first call.', 'sage'),
        ],
        'index.blade.php' => [
            'title' => __('WordPress Development Journal', 'sage').' | '.$brand,
            'desc' => __('Notes on WordPress, plugins, web apps, and Power Platform. Practical posts for shops and developers.', 'sage'),
        ],
    ];

    return $map[$key] ?? ['title' => '', 'desc' => ''];
}

/**
 * Post ID for the current request, including the static front page.
 *
 * @since 3.1.0
 */
function mh_seo_current_post_id(): int
{
    if (is_front_page()) {
        return (int) get_option('page_on_front');
    }

    // Only singular views and the posts page have a post ID. On term, author,
    // and other archives get_queried_object_id() returns a term or user ID.
    if (! is_singular() && ! is_home()) {
        return 0;
    }

    $object = get_queried_object();

    return $object instanceof \WP_Post ? (int) $object->ID : 0;
}

/**
 * Queried term on category, tag, and custom taxonomy archives.
 *
 * @since 3.6.41
 */
function mh_seo_current_term(): ?\WP_Term
{
    if (! is_category() && ! is_tag() && ! is_tax()) {
        return null;
    }

    $term = get_queried_object();

    return $term instanceof \WP_Term ? $term : null;
}

/**
 * Rank Math term meta value for a term archive.
 *
 * Returns a plain stored value, false when the value still has plugin
 * variables (let the plugin's processed string through), or an empty
 * string when nothing is set.
 *
 * @since 3.6.41
 */
function mh_seo_term_meta(\WP_Term $term, string $key): string|false
{
    $value = trim(wp_strip_all_tags((string) get_term_meta($term->term_id, $key, true)));
    if ($value === '') {
        return '';
    }
    if (str_contains($value, '%')) {
        return false;
    }

    return $value;
}

/**
 * Title for a term archive: Rank Math term title, else "Term name | Brand".
 *
 * @since 3.6.41
 */
function mh_seo_term_title(\WP_Term $term): string
{
    $meta = mh_seo_term_meta($term, 'rank_math_title');
    if ($meta === false) {
        return '';
    }
    if ($meta !== '') {
        return $meta;
    }

    $name = trim(wp_specialchars_decode(wp_strip_all_tags($term->name), ENT_QUOTES));
    if ($name === '') {
        return '';
    }
    $brand = trim((string) get_bloginfo('name', 'display')) ?: 'Matt Hummel';
    /* translators: %s: category or tag name. */
    $built = sprintf(__('%s articles and notes', 'sage'), $name).' | '.$brand;

    return mh_seo_len($built) > 60 ? mh_seo_clip($built, 60) : $built;
}

/**
 * Description for a term archive: Rank Math term description, else the term description.
 *
 * @since 3.6.41
 */
function mh_seo_term_description(\WP_Term $term): string
{
    $meta = mh_seo_term_meta($term, 'rank_math_description');
    if ($meta === false) {
        return '';
    }

    $desc = $meta !== ''
        ? $meta
        : trim(wp_specialchars_decode(wp_strip_all_tags($term->description), ENT_QUOTES));
    if ($desc === '') {
        $name = trim(wp_specialchars_decode(wp_strip_all_tags($term->name), ENT_QUOTES));
        if ($name === '') {
            return '';
        }
        /* translators: %s: category or tag name. */
        $desc = sprintf(__('Posts about %s from Matt Hummel, a WordPress developer in Gettysburg, PA. Code, lessons, and tools from real projects.', 'sage'), $name);
    }

    return mh_seo_len($desc) > 155 ? mh_seo_clip($desc, 155) : $desc;
}

function mh_seo_document_title(): string
{
    if (is_singular(mh_project_post_type())) {
        $post_id = (int) get_queried_object_id();
        $pluginTitle = mh_seo_plugin_meta($post_id, ['rank_math_title', '_yoast_wpseo_title']);
        if ($pluginTitle === false) {
            return '';
        }
        if ($pluginTitle !== '') {
            return $pluginTitle;
        }

        $title = trim(get_the_title());
        $place = trim((string) get_post_meta($post_id, '_mh_project_place', true));
        $brand = trim((string) get_bloginfo('name', 'display')) ?: 'Matt Hummel';
        if ($title === '') {
            return '';
        }
        $built = $place !== ''
            ? $title.' — '.$place.' | '.$brand
            : $title.' | '.$brand;

        return mh_seo_len($built) > 60 ? mh_seo_clip($built, 60) : $built;
    }

    $term = mh_seo_current_term();
    if ($term) {
        return mh_seo_term_title($term);
    }

    $post_id = mh_seo_current_post_id();
    if ($post_id) {
        $pluginTitle = mh_seo_plugin_meta($post_id, ['rank_math_title', '_yoast_wpseo_title']);
        if ($pluginTitle === false) {
            return '';
        }
        if ($pluginTitle !== '') {
            return $pluginTitle;
        }
    }

    $guide = $post_id ? mh_docs_seo($post_id) : null;
    if ($guide) {
        return $guide['title'];
    }

    $defaults = mh_seo_landing_defaults($post_id);
    $custom = $post_id ? trim(field('seo_title', '', $post_id)) : '';
    $title = $custom !== '' ? $custom : $defaults['title'];
    if ($title === '') {
        return '';
    }
    if ($custom !== '') {
        return $title;
    }

    return mh_seo_len($title) > 60 ? mh_seo_clip($title, 60) : $title;
}

/**
 * Multi-byte character length of a string.
 *
 * @since 3.1.0
 *
 * @param  string  $s  Input string.
 */
function mh_seo_len(string $s): int
{
    return mb_strlen($s);
}

/**
 * Clip a string to at most $max characters, appending an ellipsis.
 *
 * @since 3.1.0
 *
 * @param  string  $s  Input string.
 * @param  int  $max  Maximum character length including the trailing ellipsis.
 */
function mh_seo_clip(string $s, int $max): string
{
    return mb_substr($s, 0, max(1, $max - 1)).'…';
}

/**
 * Rank Math / Yoast title or description for a post.
 *
 * Returns a plain stored value, false when the stored value still has
 * plugin variables (let the plugin's already-processed string through),
 * or an empty string when nothing is set.
 *
 * @param  array<int, string>  $keys  Post meta keys to check in order.
 */
function mh_seo_plugin_meta(int $post_id, array $keys): string|false
{
    foreach ($keys as $key) {
        $value = trim((string) get_post_meta($post_id, $key, true));
        if ($value === '') {
            continue;
        }
        if (str_contains($value, '%')) {
            return false;
        }

        return $value;
    }

    return '';
}

/**
 * Resolved meta description for the current page, clipped to 155 characters.
 *
 * @since 3.1.0
 *
 * @return string Empty string when no description is available.
 */
function mh_seo_meta_description(): string
{
    if (is_singular(mh_project_post_type())) {
        $post_id = (int) get_queried_object_id();
        $pluginDesc = mh_seo_plugin_meta($post_id, ['rank_math_description', '_yoast_wpseo_metadesc']);
        if ($pluginDesc === false) {
            return '';
        }
        if ($pluginDesc !== '') {
            return $pluginDesc;
        }

        $summary = trim((string) get_post_meta($post_id, '_mh_project_summary', true));
        if ($summary === '') {
            $summary = trim((string) get_post_meta($post_id, '_mh_project_blurb', true));
        }
        if ($summary === '') {
            $summary = 'WordPress project example. See the demo or say hello to adapt it for your shop.';
        }
        if ($summary !== '' && ! str_ends_with($summary, '.')) {
            $summary .= '.';
        }

        return mh_seo_len($summary) > 155 ? mh_seo_clip($summary, 155) : $summary;
    }

    $term = mh_seo_current_term();
    if ($term) {
        return mh_seo_term_description($term);
    }

    $post_id = mh_seo_current_post_id();
    if ($post_id) {
        $pluginDesc = mh_seo_plugin_meta($post_id, ['rank_math_description', '_yoast_wpseo_metadesc']);
        if ($pluginDesc === false) {
            return '';
        }
        if ($pluginDesc !== '') {
            return $pluginDesc;
        }
    }

    $guide = $post_id ? mh_docs_seo($post_id) : null;
    if ($guide) {
        return $guide['desc'];
    }

    $defaults = mh_seo_landing_defaults($post_id);
    $custom = $post_id ? trim(field('seo_desc', '', $post_id)) : '';
    $desc = $custom !== '' ? $custom : $defaults['desc'];
    if ($desc === '' && is_singular('post')) {
        $desc = wp_trim_words(wp_strip_all_tags(get_the_excerpt() ?: get_the_title()), 28, '');
        if ($desc !== '' && ! str_ends_with($desc, '.')) {
            $desc .= '.';
        }
    }
    if ($desc === '') {
        return '';
    }
    if ($custom !== '') {
        return $desc;
    }

    return mh_seo_len($desc) > 155 ? mh_seo_clip($desc, 155) : $desc;
}

/**
 * Replace the document title with the theme's custom SEO title when one is available.
 *
 * Hooked to document_title, wpseo_title, rank_math/frontend/title, and aioseo_title.
 *
 * @since 3.1.0
 *
 * @param  mixed  $title  Original title string passed by the filter.
 * @return mixed Custom title string, or the original value when no override exists.
 */
function mh_filter_document_title($title)
{
    if (is_admin() || ! is_string($title)) {
        return $title;
    }
    $custom = mh_seo_document_title();

    return $custom !== '' ? esc_html($custom) : $title;
}

/**
 * Replace the SEO plugin meta description with the theme's custom value when available.
 *
 * Hooked to wpseo_metadesc, rank_math/frontend/description, and aioseo_description.
 *
 * @since 3.1.0
 *
 * @param  mixed  $desc  Original description string passed by the filter.
 * @return mixed Custom description string, or the original value when no override exists.
 */
function mh_filter_meta_description($desc)
{
    if (is_admin() || ! is_string($desc)) {
        return $desc;
    }
    $custom = mh_seo_meta_description();

    return $custom !== '' ? $custom : $desc;
}

/**
 * Output the <meta name="description"> tag when no SEO plugin is active.
 *
 * Hooked to wp_head at priority 1. Skips output when a plugin already handles the tag.
 *
 * @since 3.1.0
 */
function mh_print_meta_description(): void
{
    if (is_admin() || mh_seo_plugin_prints_description()) {
        return;
    }
    $desc = mh_seo_meta_description();
    if ($desc === '') {
        return;
    }
    echo '<meta name="description" content="'.esc_attr($desc).'">'."\n";
}

/*
|--------------------------------------------------------------------------
| Hardening (site audit 3.6.46)
|--------------------------------------------------------------------------
| No version in the generator tag, no XML-RPC, no user listing for visitors,
| and no `?author=N` enumeration. Logged-in users keep every REST route.
*/

remove_action('wp_head', 'wp_generator');
add_filter('the_generator', '__return_empty_string');
add_filter('xmlrpc_enabled', '__return_false');

// xmlrpc.php sets XMLRPC_REQUEST before WordPress loads, so this answers 403 before any method runs.
// Nothing on this site uses XML-RPC: WPVibe and the block editor use the REST API.
if (\defined('XMLRPC_REQUEST') && \constant('XMLRPC_REQUEST')) {
    status_header(403);
    nocache_headers();
    header('Content-Type: text/plain; charset=utf-8');
    exit('XML-RPC is disabled on this site.');
}

// The RSD link in <head> only advertises xmlrpc.php.
remove_action('wp_head', 'rsd_link');

/*
|--------------------------------------------------------------------------
| Theme internals are not web assets (3.69.2)
|--------------------------------------------------------------------------
| Composer's manifests list every dependency and version, and Blade templates
| are source. The host does not read the theme folder's .htaccess, so the rules
| go in the site root file through core's own writer: WordPress prints them
| inside its "# BEGIN WordPress" block and keeps them there on every flush.
| https://developer.wordpress.org/reference/hooks/mod_rewrite_rules/
*/
add_filter('mod_rewrite_rules', function (string $rules): string {
    $marker = '# Theme internals (matthummel)';
    if (str_contains($rules, $marker)) {
        return $rules;
    }

    // Path of the themes folder as the root .htaccess sees it, e.g. "wp-content/themes".
    $themes = trim((string) wp_parse_url(get_theme_root_uri(), PHP_URL_PATH), '/');
    $home = trim((string) wp_parse_url(home_url('/'), PHP_URL_PATH), '/');
    if ($home !== '' && str_starts_with($themes, $home.'/')) {
        $themes = substr($themes, strlen($home) + 1);
    }
    if ($themes === '' || preg_match('#^[A-Za-z0-9_/-]+$#', $themes) !== 1) {
        return $rules;
    }

    $block = $marker."\n"
        .'RewriteRule ^'.$themes.'/[^/]+/vendor(/|$) - [F,L]'."\n"
        .'RewriteRule ^'.$themes.'/[^/]+/composer\.(json|lock)$ - [F,L]'."\n"
        .'RewriteRule ^'.$themes.'/.+\.blade\.php$ - [F,L]'."\n";

    // After RewriteBase, before the first WordPress rule. No RewriteBase line means an unfamiliar layout: leave it alone.
    $patched = preg_replace('/^(RewriteBase .*\R)/m', '$1'.addcslashes($block, '\\$'), $rules, 1, $count);

    return ($count === 1 && is_string($patched)) ? $patched : $rules;
});

// Write the rules once per rule set. A hard flush only saves .htaccess inside wp-admin.
add_action('admin_init', function (): void {
    $version = '1';
    if (! current_user_can('manage_options') || get_option('mh_htaccess_rules') === $version) {
        return;
    }
    // If the file could not be written, try again in an hour instead of on every admin page.
    if (get_transient('mh_htaccess_rules_retry')) {
        return;
    }

    flush_rewrite_rules();

    // The flush does not report whether .htaccess was saved, so read the file back.
    $file = function_exists('get_home_path') ? get_home_path().'.htaccess' : '';
    $saved = $file !== '' && is_readable($file) && str_contains((string) file_get_contents($file), '# Theme internals (matthummel)');
    if (! $saved) {
        set_transient('mh_htaccess_rules_retry', 1, HOUR_IN_SECONDS);

        return;
    }

    update_option('mh_htaccess_rules', $version, false);
});

add_filter('rest_endpoints', function (array $endpoints): array {
    if (is_user_logged_in()) {
        return $endpoints;
    }

    unset($endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'], $endpoints['/wp/v2/users/me']);

    return $endpoints;
});

// Core strips non-digits from ?author= ("1abc" is author 1), so any value at all is an enumeration probe.
add_action('template_redirect', function (): void {
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only guard; nothing is written.
    $author = isset($_GET['author']) ? sanitize_text_field(wp_unslash($_GET['author'])) : '';
    if ($author !== '') {
        wp_safe_redirect(home_url('/'), 301);
        exit;
    }
}, 1);

// Pingbacks are the XML-RPC amplification vector; nothing here consumes them.
add_filter('xmlrpc_methods', fn (array $methods): array => array_diff_key($methods, ['pingback.ping' => 1, 'pingback.extensions.getPingbacks' => 1]));
add_filter('wp_headers', fn (array $headers): array => array_diff_key($headers, ['X-Pingback' => 1]));

// /journal/ is what the nav calls the blog; catch type-ins and send them to /blog/.
add_action('template_redirect', function (): void {
    if (! is_404()) {
        return;
    }

    $uri = sanitize_text_field(wp_unslash((string) ($_SERVER['REQUEST_URI'] ?? '')));
    $path = trim((string) (wp_parse_url($uri, PHP_URL_PATH) ?? ''), '/');
    if ($path === 'journal') {
        wp_safe_redirect(home_url('/blog/'), 301);
        exit;
    }
}, 2);

// Hire, Code, and Now (3.6.49–3.6.50) live on About; Uses lives on Resources. The old URLs keep working.
add_action('template_redirect', function (): void {
    if (is_admin() || is_preview()) {
        return;
    }

    $uri = sanitize_text_field(wp_unslash((string) ($_SERVER['REQUEST_URI'] ?? '')));
    $path = trim((string) (wp_parse_url($uri, PHP_URL_PATH) ?? ''), '/');
    $targets = [
        'hire' => ['template-about.blade.php', '/about/'],
        'code' => ['template-about.blade.php', '/about/'],
        'now' => ['template-about.blade.php', '/about/'],
        'uses' => ['template-resources.blade.php', '/resources/'],
    ];
    if (! isset($targets[$path])) {
        return;
    }

    [$template, $fallback] = $targets[$path];
    $pageId = mh_page_id_by_template($template);
    $base = $pageId > 0 ? (string) get_permalink($pageId) : home_url($fallback);
    $query = (string) (wp_parse_url($uri, PHP_URL_QUERY) ?? '');
    wp_safe_redirect($base.($query !== '' ? '?'.$query : '').'#'.$path, 301);
    exit;
}, 3);

/**
 * The category to show for a post: the Rank Math primary category when set, otherwise the
 * first category that is not a cross-post source label (DEV.to), otherwise the first.
 *
 * get_the_category() sorts by name, so without this "DEV.to" wins on cross-posted posts.
 *
 * @param  array<int, \WP_Term>  $cats  Categories from get_the_category().
 * @param  int  $postId  Post ID.
 */
function mh_primary_category(array $cats, int $postId): ?\WP_Term
{
    if ($cats === []) {
        return null;
    }
    $primaryId = (int) get_post_meta($postId, 'rank_math_primary_category', true);
    foreach ($cats as $cat) {
        if ($cat instanceof \WP_Term && $primaryId > 0 && (int) $cat->term_id === $primaryId) {
            return $cat;
        }
    }
    foreach ($cats as $cat) {
        if ($cat instanceof \WP_Term && $cat->slug !== 'dev-to') {
            return $cat;
        }
    }

    return $cats[0] instanceof \WP_Term ? $cats[0] : null;
}

/**
 * Updated date for a post card, or null when the edit is too close to publishing to matter.
 *
 * Edits within 14 days of the publish date are treated as proofreading, not a revision.
 *
 * @return array{iso: string, label: string}|null
 */
function mh_post_updated(int $postId): ?array
{
    $published = (int) get_post_time('U', true, $postId);
    $modified = (int) get_post_modified_time('U', true, $postId);
    if ($published <= 0 || $modified - $published < 14 * DAY_IN_SECONDS) {
        return null;
    }

    return [
        'iso' => (string) get_post_modified_time('c', true, $postId),
        'label' => (string) get_the_modified_date('', $postId),
    ];
}

/**
 * Meta query that leaves out posts marked noindex in Rank Math (the archived Power Apps notes).
 *
 * @return array<int|string, mixed>
 */
function mh_exclude_noindex_meta_query(): array
{
    return [
        'relation' => 'OR',
        ['key' => 'rank_math_robots', 'compare' => 'NOT EXISTS'],
        ['key' => 'rank_math_robots', 'value' => 'noindex', 'compare' => 'NOT LIKE'],
    ];
}

/** Categories that group posts for the theme's own use and never show as a Journal topic. */
const MH_HIDDEN_JOURNAL_CATEGORIES = ['dev-to', 'archived', 'uncategorized'];

/**
 * Categories for the Journal topic filter, each with its count of visible posts.
 *
 * A category shows only when at least one published, indexable post is in it, so a new
 * category (or one whose posts are all noindex) never becomes a pill that opens an empty page.
 * The count matches what the archive lists, because both leave out noindex posts.
 *
 * @return list<\WP_Term> Terms with ->count set to the visible post count.
 */
function mh_journal_filter_categories(): array
{
    // The key carries a generation token. Every flush writes a new random token (never one derived
    // from an earlier read), so a rebuild that started before a flush writes under a token no reader
    // uses any more, and overlapping flushes can't bring an old generation back.
    $cacheKey = 'mh_journal_filter_cats_'.sanitize_key((string) get_option('mh_journal_filter_cats_ver', '0'));
    $cached = get_transient($cacheKey);
    if (is_array($cached)) {
        $ids = array_map('intval', array_keys($cached));
        $terms = $ids === [] ? [] : get_categories(['include' => $ids, 'hide_empty' => false, 'orderby' => 'include']);
        $out = [];
        foreach ($terms as $term) {
            if (isset($cached[$term->term_id])) {
                $term->count = (int) $cached[$term->term_id];
                $out[] = $term;
            }
        }

        return $out;
    }

    $visible = get_posts([
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'fields' => 'ids',
        'no_found_rows' => true,
        'suppress_filters' => false,
        'meta_query' => mh_exclude_noindex_meta_query(), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Same filter the archive uses, so counts match; cached below.
    ]);
    $visible = array_map('intval', $visible);

    $counts = [];
    $terms = get_categories(['hide_empty' => true]);
    foreach ($terms as $term) {
        if (in_array($term->slug, MH_HIDDEN_JOURNAL_CATEGORIES, true)) {
            continue;
        }
        $inTerm = get_objects_in_term((int) $term->term_id, 'category');
        $count = is_array($inTerm) ? count(array_intersect($visible, array_map('intval', $inTerm))) : 0;
        if ($count > 0) {
            $counts[(int) $term->term_id] = $count;
        }
    }

    // Sort by visible count, busiest topic first, then by name for a stable order.
    $byId = [];
    foreach ($terms as $term) {
        if (isset($counts[$term->term_id])) {
            $term->count = $counts[$term->term_id];
            $byId[$term->term_id] = $term;
        }
    }
    uasort($byId, static fn (\WP_Term $a, \WP_Term $b): int => [$b->count, $a->name] <=> [$a->count, $b->name]);

    $ordered = [];
    foreach ($byId as $id => $term) {
        $ordered[$id] = $term->count;
    }
    set_transient($cacheKey, $ordered, 12 * HOUR_IN_SECONDS);

    return array_values($byId);
}

/** Rebuild the Journal topic counts when posts, their categories, or their robots meta change. */
function mh_flush_journal_filter_categories(): void
{
    $generation = sanitize_key((string) get_option('mh_journal_filter_cats_ver', '0'));
    delete_transient('mh_journal_filter_cats_'.$generation);
    update_option('mh_journal_filter_cats_ver', wp_generate_uuid4(), false);
}
add_action('save_post_post', __NAMESPACE__.'\\mh_flush_journal_filter_categories');
add_action('deleted_post', static function ($postId, $post = null): void {
    if ((($post instanceof \WP_Post) ? $post->post_type : get_post_type($postId)) === 'post') {
        mh_flush_journal_filter_categories();
    }
}, 10, 2);
add_action('set_object_terms', static function ($objectId, $terms, $ttIds, $taxonomy): void {
    if ($taxonomy === 'category') {
        mh_flush_journal_filter_categories();
    }
}, 10, 4);
// wp_remove_object_terms() fires this instead of set_object_terms.
add_action('deleted_term_relationships', static function ($objectId, $ttIds, $taxonomy): void {
    if ($taxonomy === 'category') {
        mh_flush_journal_filter_categories();
    }
}, 10, 3);
add_action('created_category', __NAMESPACE__.'\\mh_flush_journal_filter_categories');
add_action('edited_category', __NAMESPACE__.'\\mh_flush_journal_filter_categories');
add_action('delete_category', __NAMESPACE__.'\\mh_flush_journal_filter_categories');
add_action('updated_post_meta', static function ($metaId, $postId, $metaKey): void {
    if ($metaKey === 'rank_math_robots') {
        mh_flush_journal_filter_categories();
    }
}, 10, 3);
add_action('added_post_meta', static function ($metaId, $postId, $metaKey): void {
    if ($metaKey === 'rank_math_robots') {
        mh_flush_journal_filter_categories();
    }
}, 10, 3);
add_action('deleted_post_meta', static function ($metaIds, $postId, $metaKey): void {
    if ($metaKey === 'rank_math_robots') {
        mh_flush_journal_filter_categories();
    }
}, 10, 3);

/**
 * Keep noindexed posts out of the Journal list, category and tag lists, and site search. Their URLs still work.
 */
add_action('pre_get_posts', function (\WP_Query $query): void {
    if (is_admin() || ! $query->is_main_query()) {
        return;
    }
    if (! $query->is_home() && ! $query->is_search() && ! $query->is_category() && ! $query->is_tag()) {
        return;
    }
    $meta = $query->get('meta_query');
    $meta = is_array($meta) ? $meta : [];
    $meta[] = mh_exclude_noindex_meta_query();
    $query->set('meta_query', $meta);
});

/**
 * Author archives are noindex and show a username in the URL (/author/admin/).
 * There is one author, so send them to About.
 */
add_action('template_redirect', function (): void {
    if (! is_author()) {
        return;
    }
    $aboutId = mh_page_id_by_template('template-about.blade.php');
    wp_safe_redirect($aboutId > 0 ? (string) get_permalink($aboutId) : home_url('/about/'), 301);
    exit;
}, 4);
