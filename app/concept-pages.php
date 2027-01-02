<?php

/**
 * On-site project pages for the Projects CPT (/projects/{slug}/).
 */

namespace App;

defined('ABSPATH') || exit;

// Product shop helpers + ThemeForest sidebar (loaded with project pages).
if (is_readable($mhShop = get_theme_file_path('app/shop.php'))) {
    require_once $mhShop;
}
if (is_readable($mhSidebar = get_theme_file_path('app/concept-sidebar.php'))) {
    require_once $mhSidebar;
}

/**
 * Path to bundled project narrative JSON (keyed by project slug).
 */
function mh_concept_pages_data_path(): string
{
    return get_theme_file_path('resources/data/concept-pages.json');
}

/**
 * @return array<string, array<string, mixed>>
 */
function mh_concept_pages_seed_data(): array
{
    static $data = null;
    if ($data !== null) {
        return $data;
    }

    $path = mh_concept_pages_data_path();
    if (! is_readable($path)) {
        $data = [];

        return $data;
    }

    $decoded = json_decode((string) file_get_contents($path), true);
    $data = is_array($decoded) ? $decoded : [];

    return $data;
}

/**
 * Public rewrite base for product singles.
 *
 * Product pages live under /themes/{slug}/. CPT has_archive is false, so a
 * normal page owns /themes/ and the singles own /themes/{slug}/. Plugin products
 * use /plugins/{slug}/ (mh_product_url_base). The old
 * /projects/{slug}/ URLs 301 to the new ones (mh_redirect_legacy_concept_urls).
 */
function mh_concept_rewrite_slug(): string
{
    return 'themes';
}

/**
 * The kinds of product the shop can list, keyed by the catalog `product_type`.
 *
 * `prefix` is the URL base for the product pages and for the listing page of that type
 * (/themes/, /plugins/, /documents/). Adding a kind of product later means adding an entry here
 * and a catalog item of that type; the shop tabs and URLs follow.
 *
 * @return array<string, array{singular: string, plural: string, prefix: string}>
 */
function mh_product_types(): array
{
    return [
        'theme' => ['singular' => __('Theme', 'sage'), 'plural' => __('Themes', 'sage'), 'prefix' => 'themes'],
        'plugin' => ['singular' => __('Plugin', 'sage'), 'plural' => __('Plugins', 'sage'), 'prefix' => 'plugins'],
        'document' => ['singular' => __('Document', 'sage'), 'plural' => __('Documents', 'sage'), 'prefix' => 'documents'],
    ];
}

/**
 * URL prefix for one product, from its type (see mh_product_types). Unknown types use /themes/.
 */
function mh_product_url_base(int $post_id): string
{
    $type = sanitize_key((string) get_post_meta($post_id, '_mh_project_product_type', true));

    return mh_product_types()[$type]['prefix'] ?? mh_concept_rewrite_slug();
}

/**
 * Point products at their type's prefix (the post type itself registers /themes/{slug}/).
 */
function mh_filter_product_type_permalink(string $link, \WP_Post $post): string
{
    if ($post->post_type !== mh_project_post_type() || $post->post_name === '') {
        return $link;
    }

    $base = mh_product_url_base($post->ID);
    if ($base === mh_concept_rewrite_slug()) {
        return $link;
    }

    return str_replace(
        '/'.mh_concept_rewrite_slug().'/'.$post->post_name,
        '/'.$base.'/'.$post->post_name,
        $link
    );
}

/** Serve /plugins/{slug}/, /documents/{slug}/ and so on from the same post type. */
function mh_add_product_type_rewrites(): void
{
    foreach (mh_product_types() as $type) {
        if ($type['prefix'] === mh_concept_rewrite_slug()) {
            continue;
        }
        add_rewrite_rule('^'.$type['prefix'].'/([^/]+)/?$', 'index.php?'.mh_project_post_type().'=$matches[1]', 'top');
    }
}

/**
 * Products that have their own sales page, keyed by product slug, valued by the templates that page can use.
 *
 * While a published page uses one of the templates, the product's own page (/themes/{slug}/) and its old URLs 301 there.
 *
 * @return array<string, list<string>>
 */
function mh_product_landing_templates(): array
{
    return [
        'cobbleandcandle' => ['template-cc-page.blade.php', 'template-cc-landing.blade.php'],
    ];
}

/**
 * ID of the published landing page for a product, or 0 when it has none.
 */
function mh_product_landing_id(string $slug): int
{
    $templates = mh_product_landing_templates()[sanitize_title($slug)] ?? [];
    if ($templates === []) {
        return 0;
    }

    $pages = get_posts([
        'post_type' => 'page',
        'post_status' => 'publish',
        'numberposts' => 1,
        'orderby' => 'ID',
        'order' => 'ASC',
        'fields' => 'ids',
        'no_found_rows' => true,
        'meta_key' => '_wp_page_template',
        'meta_value' => $templates,
        'meta_compare' => 'IN',
    ]);

    return (int) ($pages[0] ?? 0);
}

/**
 * Permalink of the published landing page for a product, or '' when it has none.
 */
function mh_product_landing_url(string $slug): string
{
    $id = mh_product_landing_id($slug);
    $link = $id > 0 ? get_permalink($id) : '';

    return is_string($link) ? $link : '';
}

/**
 * Permalink of a product's published plans page (child page "plans" of its landing page), or '' when it has none.
 */
function mh_product_plans_url(string $slug): string
{
    $id = mh_cc_plans_page_id(mh_product_landing_id($slug));
    $link = $id > 0 ? get_permalink($id) : '';

    return is_string($link) ? $link : '';
}

/**
 * Where a redirect for a product should land: its landing page if it has one, else its product page.
 */
function mh_product_redirect_target(string $slug): string
{
    $landing = mh_product_landing_url($slug);

    return $landing !== '' ? $landing : mh_concept_page_url($slug);
}

/**
 * Old shop product URLs (/product/{slug}/) 301 to the product page, whether or not a shop plugin is active.
 */
function mh_redirect_legacy_product_urls(): void
{
    if (is_admin() || wp_doing_ajax() || wp_doing_cron()) {
        return;
    }

    $uri = isset($_SERVER['REQUEST_URI']) ? esc_url_raw(wp_unslash($_SERVER['REQUEST_URI'])) : '';
    $path = trim((string) wp_parse_url($uri, PHP_URL_PATH), '/');
    $home = trim((string) wp_parse_url(home_url('/'), PHP_URL_PATH), '/');
    if ($home !== '' && str_starts_with($path, $home.'/')) {
        $path = substr($path, strlen($home) + 1);
    }
    if (! preg_match('#^product/([^/]+)$#', $path, $match)) {
        return;
    }

    $slug = sanitize_title($match[1]);
    if ($slug === '' || ! get_page_by_path($slug, OBJECT, mh_project_post_type())) {
        return;
    }

    $target = mh_product_redirect_target($slug);
    $query = (string) wp_parse_url($uri, PHP_URL_QUERY);
    wp_safe_redirect($query !== '' ? $target.'?'.$query : $target, 301);
    exit;
}

/**
 * A product opened under the wrong prefix (/themes/tocguide/) 301s to its own (/plugins/tocguide/).
 * A product with a landing page (mh_product_landing_templates) 301s to that page instead.
 */
function mh_redirect_wrong_product_prefix(): void
{
    if (! is_singular(mh_project_post_type()) || is_preview() || get_post_status() !== 'publish') {
        return;
    }

    $uri = isset($_SERVER['REQUEST_URI']) ? esc_url_raw(wp_unslash($_SERVER['REQUEST_URI'])) : '';
    $landing = mh_product_landing_url((string) get_post_field('post_name'));
    if ($landing !== '') {
        $query = (string) wp_parse_url($uri, PHP_URL_QUERY);
        wp_safe_redirect($query !== '' ? $landing.'?'.$query : $landing, 301);
        exit;
    }

    $expected = get_permalink();
    if (! is_string($expected) || $expected === '') {
        return;
    }

    $path = (string) wp_parse_url($uri, PHP_URL_PATH);
    $expectedPath = (string) wp_parse_url($expected, PHP_URL_PATH);
    if ($path === '' || $expectedPath === '' || untrailingslashit($path) === untrailingslashit($expectedPath)) {
        return;
    }

    $query = (string) wp_parse_url($uri, PHP_URL_QUERY);
    wp_safe_redirect($query !== '' ? $expected.'?'.$query : $expected, 301);
    exit;
}

/**
 * Absolute URL for a project page on this site.
 */
function mh_concept_page_url(string $slug = '', ?int $post_id = null): string
{
    if ($post_id && get_post_type($post_id) === mh_project_post_type()) {
        $link = get_permalink($post_id);
        if (is_string($link) && $link !== '') {
            return $link;
        }
    }

    $slug = sanitize_title($slug);
    if ($slug === '') {
        return home_url('/projects/');
    }

    $post = get_page_by_path($slug, OBJECT, mh_project_post_type());
    $base = $post instanceof \WP_Post ? mh_product_url_base($post->ID) : mh_concept_rewrite_slug();

    return home_url('/'.$base.'/'.$slug.'/');
}

/**
 * Live clickable demo URL (GitHub Pages / Netlify / subdomain), not the R&V case-study URL.
 */
function mh_project_demo_url(int $post_id): string
{
    $demo = trim((string) get_post_meta($post_id, '_mh_project_demo', true));
    if ($demo !== '') {
        return $demo;
    }

    return '';
}

/**
 * Split admin list meta into clean lines (newlines preferred; pipes as fallback).
 *
 * @return list<string>
 */
function mh_project_list_lines(string $raw): array
{
    $raw = trim($raw);
    if ($raw === '') {
        return [];
    }

    $parts = preg_split('/\r\n|\r|\n/', $raw) ?: [];
    $parts = array_values(array_filter(array_map('trim', $parts)));

    // Pipe-flattened admin/CLI values (avoid splitting FAQ "|||" rows).
    if (count($parts) === 1 && str_contains($parts[0], '|') && ! str_contains($parts[0], '|||')) {
        $parts = array_values(array_filter(array_map('trim', explode('|', $parts[0]))));
    }

    return $parts;
}

/**
 * Product type for a project landing: concept | theme | plugin.
 */
function mh_project_product_type(int $post_id): string
{
    $type = sanitize_key((string) get_post_meta($post_id, '_mh_project_product_type', true));
    if (! in_array($type, ['concept', 'theme', 'plugin'], true)) {
        return 'concept';
    }

    return $type;
}

/**
 * FAQ pairs from `Question|||Answer` lines.
 *
 * @return list<array{0: string, 1: string}>
 */
function mh_project_faq_pairs(int $post_id): array
{
    $raw = trim((string) get_post_meta($post_id, '_mh_project_faq', true));
    if ($raw === '') {
        return [];
    }

    $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
    $lines = array_values(array_filter(array_map('trim', $lines)));
    if (count($lines) === 1 && str_contains($lines[0], ' ;; ')) {
        $lines = array_values(array_filter(array_map('trim', explode(' ;; ', $lines[0]))));
    }

    $pairs = [];
    foreach ($lines as $line) {
        if (! str_contains($line, '|||')) {
            continue;
        }
        [$q, $a] = array_map('trim', explode('|||', $line, 2));
        if ($q === '' || $a === '') {
            continue;
        }
        $pairs[] = [$q, $a];
    }

    return $pairs;
}

/**
 * Narrative fields for a concept / product page.
 *
 * @return array{
 *   eyebrow: string,
 *   summary: string,
 *   challenge: string,
 *   approach: string,
 *   result: string,
 *   deliverables: list<string>,
 *   benefits: list<string>,
 *   faq: list<array{0: string, 1: string}>,
 *   metrics: list<array{0: string, 1: string}>,
 *   demo: string,
 *   story_url: string,
 *   product_type: string,
 *   is_product: bool,
 *   product: array<string, mixed>|null
 * }
 */
function mh_project_concept_narrative(int $post_id): array
{
    $defaults = [
        'eyebrow' => '',
        'summary' => '',
        'challenge' => '',
        'approach' => '',
        'result' => '',
        'deliverables' => [],
        'benefits' => [],
        'faq' => [],
        'metrics' => [],
        'demo' => '',
        'story_url' => '',
        'product_type' => 'concept',
        'is_product' => false,
        'product' => null,
    ];

    if ($post_id <= 0) {
        return $defaults;
    }

    $deliverables = mh_project_list_lines((string) get_post_meta($post_id, '_mh_project_deliverables', true));
    $benefits = mh_project_list_lines((string) get_post_meta($post_id, '_mh_project_benefits', true));

    $metrics = [];
    for ($i = 1; $i <= 3; $i++) {
        $value = trim((string) get_post_meta($post_id, "_mh_project_m{$i}_value", true));
        $label = trim((string) get_post_meta($post_id, "_mh_project_m{$i}_label", true));
        if ($value === '' && $label === '') {
            continue;
        }
        $metrics[] = [$value, $label];
    }

    $summary = trim((string) get_post_meta($post_id, '_mh_project_summary', true));
    if ($summary === '') {
        $summary = trim((string) get_post_meta($post_id, '_mh_project_blurb', true));
    }

    // Checkout lives on the product page (Freemius), so there is no shop product payload to read here.
    $productType = mh_project_product_type($post_id);
    $product = null;
    $isProduct = false;

    return [
        'eyebrow' => trim((string) get_post_meta($post_id, '_mh_project_eyebrow', true)),
        'summary' => $summary,
        'challenge' => trim((string) get_post_meta($post_id, '_mh_project_challenge', true)),
        'approach' => trim((string) get_post_meta($post_id, '_mh_project_approach', true)),
        'result' => trim((string) get_post_meta($post_id, '_mh_project_result', true)),
        'deliverables' => $deliverables,
        'benefits' => $benefits,
        'faq' => mh_project_faq_pairs($post_id),
        'metrics' => $metrics,
        'demo' => mh_project_demo_url($post_id),
        'story_url' => esc_url_raw(trim((string) get_post_meta($post_id, '_mh_project_story_url', true))),
        'product_type' => $productType,
        'is_product' => $isProduct,
        'product' => $product,
    ];
}

/**
 * Public eyebrow with leftover “concept” wording swapped for “project”.
 */
function mh_project_display_eyebrow(string $eyebrow): string
{
    $eyebrow = mh_project_public_prose(trim($eyebrow));

    return $eyebrow !== '' ? $eyebrow : __('Project', 'sage');
}

/**
 * Keep spec/concept wording on public project pages.
 *
 * Recruiters need to see that the gallery is spec work, not a client grid.
 */
function mh_project_public_prose(string $text): string
{
    return $text;
}

/**
 * First sentence of a paragraph, for case-study "what it demonstrates".
 */
function mh_first_sentence(string $text): string
{
    $text = trim(wp_strip_all_tags($text));
    if ($text === '') {
        return '';
    }
    if (preg_match('/^(.+?[.!?])(\s|$)/u', $text, $m)) {
        return $m[1];
    }

    return wp_trim_words($text, 28, '…');
}

/**
 * Recruiter-facing case-study facts for a project page.
 *
 * @param  array<string, mixed>  $card
 * @param  array<string, mixed>  $story
 * @return array{
 *   is_spec: bool,
 *   role: string,
 *   stack: string,
 *   demonstrates: string,
 *   demo: string,
 *   github: string,
 *   architecture: string,
 *   handoff: string,
 *   notice: string
 * }
 */
function mh_project_case_study(int $post_id, array $card, array $story): array
{
    $isProduct = ! empty($story['is_product']);
    $tech = $card['tech'] ?? [];
    if (! is_array($tech)) {
        $tech = [];
    }
    $tech = array_values(array_filter(array_map('strval', $tech)));
    $sidebar = mh_project_sidebar($post_id);
    $docs = mh_project_buyer_docs($post_id, $card);

    $demonstrates = mh_first_sentence((string) ($story['challenge'] ?? ''));
    if ($demonstrates === '') {
        $demonstrates = mh_first_sentence((string) ($docs['architecture'] ?? ''));
    }

    $stack = $tech !== []
        ? implode(' · ', $tech)
        : __('Sage 11 · Blade · Tailwind · Vite · PHP 8.3', 'sage');

    return [
        'is_spec' => mh_project_is_spec($card),
        'role' => $isProduct ? __('Theme author', 'sage') : __('Solo spec build', 'sage'),
        'stack' => $stack,
        'demonstrates' => $demonstrates,
        'demo' => (string) ($story['demo'] ?? ''),
        'github' => (string) ($sidebar['github'] ?? ''),
        'architecture' => (string) ($docs['architecture'] ?? ''),
        'handoff' => (string) ($docs['handoff'] ?? ''),
        'notice' => __(
            'This is sample work I built in public. It is not a client or employer site.',
            'sage'
        ),
    ];
}

/**
 * Screenshot slides for a project page: stored shots, catalog, then featured image.
 *
 * @param  array<string, mixed>  $card
 * @return list<array{src: string, alt: string}>
 */
function mh_project_page_slides(int $post_id, array $card): array
{
    $slides = [];
    $seen = [];
    $title = (string) ($card['title'] ?? '');

    $add = static function (string $src, string $alt) use (&$slides, &$seen, $title): void {
        $src = trim($src);
        if ($src === '') {
            return;
        }
        if (function_exists(__NAMESPACE__.'\\mh_product_media_url')) {
            $src = mh_product_media_url($src);
        } elseif (preg_match('#^(https?:)?//#', $src) !== 1) {
            $src = get_theme_file_uri('resources/images/'.$src);
        }
        if ($src === '') {
            return;
        }
        $key = md5($src);
        if (isset($seen[$key])) {
            return;
        }
        $seen[$key] = true;
        if ($alt === '') {
            $alt = $title !== ''
                ? sprintf(__('Screenshot of %s', 'sage'), $title)
                : __('Project screenshot', 'sage');
        }
        $slides[] = ['src' => $src, 'alt' => $alt];
    };

    foreach (mh_project_screenshot_pairs($post_id) as $pair) {
        $add((string) ($pair[0] ?? ''), (string) ($pair[1] ?? ''));
    }

    $add((string) ($card['image'] ?? ''), '');

    if ($slides === [] && $post_id > 0 && has_post_thumbnail($post_id)) {
        $thumbId = (int) get_post_thumbnail_id($post_id);
        $src = (string) wp_get_attachment_image_url($thumbId, 'large');
        $alt = trim((string) get_post_meta($thumbId, '_wp_attachment_image_alt', true));
        $add($src, $alt);
    }

    return $slides;
}

/**
 * Live GitHub facts for a project page (API first, stored sidebar as fallback).
 *
 * @param  array<string, mixed>  $card
 * @return array<string, mixed>
 */
function mh_project_github_facts(int $post_id, array $card): array
{
    $sidebar = mh_project_sidebar($post_id);
    $raw = (string) ($sidebar['github'] ?? '');
    if ($raw === '') {
        $raw = (string) ($card['github'] ?? $card['concept'] ?? '');
    }
    $parsed = mh_project_parse_github_repo($raw);

    $facts = [
        'url' => ($raw !== '' && str_starts_with($raw, 'http')) ? $raw : '',
        'owner' => '',
        'repo' => '',
        'desc' => '',
        'stars' => (int) ($sidebar['stars'] ?? 0),
        'forks' => 0,
        'watchers' => 0,
        'issues' => 0,
        'lang' => '',
        'license' => (string) ($sidebar['license'] ?? ''),
        'homepage' => (string) ($sidebar['homepage'] ?? ''),
        'topics' => is_array($sidebar['topics'] ?? null) ? $sidebar['topics'] : [],
        'languages' => is_array($sidebar['languages'] ?? null) ? $sidebar['languages'] : [],
        'pushed' => (string) ($sidebar['last_updated'] ?? ''),
        'pushed_label' => '',
        'release' => (string) ($sidebar['release_tag'] ?? ''),
        'release_url' => (string) ($sidebar['release_url'] ?? ''),
        'version' => (string) ($sidebar['version'] ?? ''),
        'compatible' => (string) ($sidebar['compatible'] ?? ''),
        'has_repo' => false,
    ];

    if ($parsed === null) {
        return $facts;
    }

    [$owner, $repo] = $parsed;
    $facts['owner'] = $owner;
    $facts['repo'] = $repo;
    $facts['has_repo'] = true;
    $facts['url'] = 'https://github.com/'.$owner.'/'.$repo;

    $meta = Github::fetchRepoMeta($owner, $repo);
    $combo = Github::fetch($owner, $repo);
    $langs = Github::fetchLanguages($owner, $repo);

    if (($meta['url'] ?? '') !== '') {
        $facts['url'] = (string) $meta['url'];
    } elseif (($combo['url'] ?? '') !== '') {
        $facts['url'] = (string) $combo['url'];
    }

    $facts['desc'] = (string) ($meta['desc'] ?? $combo['desc'] ?? '');
    $facts['stars'] = (int) ($meta['stars'] ?? $combo['stars'] ?? $facts['stars']);
    $facts['forks'] = (int) ($meta['forks'] ?? $combo['forks'] ?? 0);
    $facts['watchers'] = (int) ($meta['watchers'] ?? 0);
    $facts['issues'] = (int) ($meta['issues'] ?? 0);
    $facts['lang'] = (string) ($meta['lang'] ?? $combo['lang'] ?? '');
    if (($combo['license'] ?? '') !== '') {
        $facts['license'] = (string) $combo['license'];
    } elseif (($meta['license'] ?? '') !== '') {
        $facts['license'] = (string) $meta['license'];
    }
    if (($meta['homepage'] ?? '') !== '') {
        $facts['homepage'] = (string) $meta['homepage'];
    }
    $topics = $meta['topics'] ?? [];
    if (is_array($topics) && $topics !== []) {
        $facts['topics'] = array_values(array_filter(array_map('strval', $topics)));
    }
    if ($langs !== []) {
        $facts['languages'] = $langs;
    }

    $pushed = (string) ($meta['pushed'] ?? '');
    if ($pushed !== '') {
        $facts['pushed'] = $pushed;
        $ts = strtotime($pushed);
        $facts['pushed_label'] = $ts !== false ? date_i18n((string) get_option('date_format'), $ts) : '';
    } elseif ($facts['pushed'] !== '') {
        $ts = strtotime($facts['pushed']);
        $facts['pushed_label'] = $ts !== false ? date_i18n((string) get_option('date_format'), $ts) : $facts['pushed'];
    }

    if (($combo['release'] ?? '') !== '') {
        $facts['release'] = (string) $combo['release'];
    }

    return $facts;
}

/**
 * Extra buyer-facing sections for a project page.
 *
 * Stored meta wins. Category defaults fill empty keys so every public
 * project page has architecture, handoff, and FAQ copy.
 *
 * @param  array<string, mixed>  $card
 * @return array{
 *   audience: string,
 *   architecture: string,
 *   handoff: string,
 *   specs: list<array{0: string, 1: string}>,
 *   faq: list<array{q: string, a: string}>
 * }
 */
function mh_project_buyer_docs(int $post_id, array $card): array
{
    $cat = (string) ($card['cat'] ?? '');
    $slug = (string) ($card['slug'] ?? '');
    $title = (string) ($card['title'] ?? '');
    $tech = $card['tech'] ?? [];
    if (! is_array($tech)) {
        $tech = [];
    }
    $tech = array_values(array_filter(array_map('strval', $tech)));
    $defaults = mh_project_buyer_defaults($slug, $cat, $title);

    $audience = mh_project_public_prose($post_id > 0 ? trim((string) get_post_meta($post_id, '_mh_project_audience', true)) : '');
    $architecture = mh_project_public_prose($post_id > 0 ? trim((string) get_post_meta($post_id, '_mh_project_architecture', true)) : '');
    $handoff = mh_project_public_prose($post_id > 0 ? trim((string) get_post_meta($post_id, '_mh_project_handoff', true)) : '');

    $demo = mh_project_demo_url($post_id);
    if ($demo === '') {
        $demo = (string) ($card['demo'] ?? '');
    }

    $specs = [];
    $specs[] = [__('CMS', 'sage'), 'WordPress'];
    $theme = 'Custom WordPress theme';
    foreach ($tech as $item) {
        if (strcasecmp($item, 'Sage') === 0) {
            $theme = 'Sage 11';
            break;
        }
    }
    $specs[] = [__('Theme', 'sage'), $theme];
    if ($tech !== []) {
        $specs[] = [__('Stack', 'sage'), implode(' · ', $tech)];
    }
    if ($demo !== '') {
        $specs[] = [__('Live demo', 'sage'), $demo];
    }

    return [
        'audience' => $audience !== '' ? $audience : $defaults['audience'],
        'architecture' => $architecture !== '' ? $architecture : $defaults['architecture'],
        'handoff' => $handoff !== '' ? $handoff : $defaults['handoff'],
        'specs' => $specs,
        'faq' => $defaults['faq'],
    ];
}

/**
 * Feature list for the What you get section.
 *
 * Deliverables first, then benefits. Two items count as the same feature when
 * the shorter one's content words (stop words dropped, plurals trimmed) are
 * at least three-quarters covered by the longer one. The longer item stays.
 *
 * @param  array<string, mixed>  $story  from mh_project_concept_narrative()
 * @return list<string>
 */
function mh_project_feature_items(array $story): array
{
    $rows = [];
    foreach (['deliverables', 'benefits'] as $key) {
        $list = is_array($story[$key] ?? null) ? $story[$key] : [];
        foreach ($list as $item) {
            $item = trim((string) $item);
            $tokens = mh_project_feature_tokens($item);
            if ($item === '' || $tokens === []) {
                continue;
            }
            $rows[] = ['text' => $item, 'tokens' => $tokens];
        }
    }

    $out = [];
    foreach ($rows as $i => $row) {
        $isDupe = false;
        foreach ($rows as $j => $other) {
            if ($i === $j) {
                continue;
            }
            $shared = count(array_intersect_key($row['tokens'], $other['tokens']));
            $mine = count($row['tokens']);
            $theirs = count($other['tokens']);
            $covered = $mine >= 3 && $shared / $mine >= 0.75;
            $otherWins = $theirs > $mine || ($theirs === $mine && $j < $i);
            if ($covered && $otherWins) {
                $isDupe = true;
                break;
            }
        }
        if (! $isDupe) {
            $out[] = $row['text'];
        }
    }

    return $out;
}

/**
 * Content words of a feature line, keyed for array_intersect_key().
 *
 * @return array<string, true>
 */
function mh_project_feature_tokens(string $text): array
{
    static $stop = ['a', 'an', 'and', 'as', 'at', 'by', 'for', 'from', 'in', 'into', 'is', 'it', 'of', 'on', 'or', 'so', 'that', 'the', 'their', 'to', 'with', 'without', 'you', 'your', 'plus', 'more'];

    $norm = strtolower(remove_accents($text));
    $words = preg_split('/[^a-z0-9]+/', $norm) ?: [];
    $tokens = [];
    foreach ($words as $word) {
        if ($word === '' || in_array($word, $stop, true)) {
            continue;
        }
        if (strlen($word) > 3 && str_ends_with($word, 's')) {
            $word = substr($word, 0, -1);
        }
        $tokens[$word] = true;
    }

    return $tokens;
}

/**
 * Proof facts for the project hero.
 *
 * Stored metrics win. Otherwise three facts the page can stand behind:
 * screenshot count, feature count, and the GitHub license or language.
 *
 * @param  list<array{0: string, 1: string}>  $metrics
 * @param  list<array{src: string, alt: string}>  $slides
 * @param  list<string>  $features
 * @param  array<string, mixed>  $gh
 * @return list<array{0: string, 1: string}>
 */
function mh_project_proof_facts(array $metrics, array $slides, array $features, array $gh): array
{
    $clean = [];
    foreach ($metrics as $metric) {
        $value = trim((string) ($metric[0] ?? ''));
        $label = trim((string) ($metric[1] ?? ''));
        if ($value !== '' && $label !== '') {
            $clean[] = [$value, $label];
        }
    }
    if ($clean !== []) {
        return array_slice($clean, 0, 4);
    }

    $facts = [];
    if (count($slides) > 1) {
        $facts[] = [number_format_i18n(count($slides)), __('Screenshots', 'sage')];
    }
    if (count($features) > 2) {
        $facts[] = [number_format_i18n(count($features)), __('Features', 'sage')];
    }
    $license = trim((string) ($gh['license'] ?? ''));
    $lang = trim((string) ($gh['lang'] ?? ''));
    if ($license !== '') {
        $facts[] = [$license, __('License', 'sage')];
    } elseif ($lang !== '') {
        $facts[] = [$lang, __('Language', 'sage')];
    }

    return array_slice($facts, 0, 3);
}

/**
 * Release label for the spec table: a semver tag, else the stored version.
 *
 * @param  array<string, mixed>  $gh
 */
function mh_project_release_label(array $gh): string
{
    $release = trim((string) ($gh['release'] ?? ''));
    $version = trim((string) ($gh['version'] ?? ''));
    if ($release !== '' && function_exists(__NAMESPACE__.'\\mh_project_is_semverish') && mh_project_is_semverish($release)) {
        return $release;
    }

    return $version !== '' ? $version : $release;
}

/**
 * Rows for the Under the hood spec table.
 *
 * Type and place already sit in the hero. GitHub counts show only when above zero.
 *
 * @param  array<string, mixed>  $card
 * @param  array<string, mixed>  $gh  from mh_project_github_facts()
 * @return list<array{label: string, value: string, href: string, pills: list<string>}>
 */
function mh_project_spec_rows(array $card, array $gh, string $demo, string $github, array $docs = []): array
{
    $rows = [];
    $add = static function (string $label, string $value, string $href = '', array $pills = [], string $kind = '') use (&$rows): void {
        if ($value === '' && $pills === []) {
            return;
        }
        $rows[] = ['label' => $label, 'value' => $value, 'href' => $href, 'pills' => $pills, 'kind' => $kind];
    };

    $tech = is_array($card['tech'] ?? null) ? array_values(array_filter(array_map('strval', $card['tech']))) : [];
    $add(__('Stack', 'sage'), implode(' · ', $tech), '', $tech, 'stack');

    $languages = is_array($gh['languages'] ?? null) ? array_slice(array_map('strval', $gh['languages']), 0, 6) : [];
    $add(__('Languages', 'sage'), implode(' · ', $languages), '', $languages, 'languages');
    $add(__('Compatible', 'sage'), trim((string) ($gh['compatible'] ?? '')));
    $add(__('License', 'sage'), trim((string) ($gh['license'] ?? '')));
    $add(__('Release', 'sage'), mh_project_release_label($gh), (string) ($gh['release_url'] ?? ''));
    $add(__('Updated', 'sage'), trim((string) ($gh['pushed_label'] ?? '')));

    $stars = (int) ($gh['stars'] ?? 0);
    if (! empty($gh['has_repo']) && $stars > 0) {
        $add(__('GitHub stars', 'sage'), number_format_i18n($stars));
    }

    $topics = is_array($gh['topics'] ?? null) ? array_slice(array_map('strval', $gh['topics']), 0, 8) : [];
    $add(__('Topics', 'sage'), implode(', ', $topics));

    $repoLabel = (($gh['owner'] ?? '') !== '' && ($gh['repo'] ?? '') !== '') ? $gh['owner'].'/'.$gh['repo'] : '';
    if ($github !== '' && str_starts_with($github, 'http')) {
        $add(__('Repository', 'sage'), $repoLabel !== '' ? $repoLabel : $github, $github);
    }

    // Docs links saved on the project (Label|||URL pairs), e.g. Owner guide and Support guide.
    foreach ($docs as $pair) {
        $url = (string) ($pair[1] ?? '');
        if (! str_starts_with($url, 'http')) {
            continue;
        }
        $add((string) ($pair[0] ?? ''), __('Read online', 'sage'), $url, [], 'doc');
    }

    return $rows;
}

/**
 * Split stored or default prose on blank lines for template paragraphs.
 *
 * @return list<string>
 */
function mh_project_prose_paragraphs(string $text): array
{
    $text = trim($text);
    if ($text === '') {
        return [];
    }

    $parts = preg_split('/\R{2,}/', $text) ?: [];

    return array_values(array_filter(array_map('trim', $parts)));
}

/**
 * Break one long paragraph into short, scannable pieces (3.58.0).
 *
 * Splits on sentence ends, then groups so no piece runs past about two sentences
 * or $max characters. Nothing is rewritten: the words stay exactly as stored.
 *
 * @return list<string>
 */
function mh_project_chunk_text(string $text, int $max = 190): array
{
    $text = trim(preg_replace('/\s+/u', ' ', $text) ?? '');
    if ($text === '') {
        return [];
    }

    $sentences = preg_split('/(?<=[.!?])\s+(?=[A-Z0-9"\x{201C}\x{2018}(])/u', $text) ?: [$text];
    $chunks = [];
    $current = '';
    $count = 0;
    foreach ($sentences as $sentence) {
        $sentence = trim($sentence);
        if ($sentence === '') {
            continue;
        }
        if ($current !== '' && ($count >= 2 || mb_strlen($current.' '.$sentence) > $max)) {
            $chunks[] = $current;
            $current = '';
            $count = 0;
        }
        $current = $current === '' ? $sentence : $current.' '.$sentence;
        $count++;
    }
    if ($current !== '') {
        $chunks[] = $current;
    }

    return $chunks;
}

/**
 * Numbered install and setup steps for a product, from its own docs (3.58.0).
 * Only products whose steps are written down in their getting-started guide are listed here.
 *
 * @return list<array{title: string, text: string}>
 */
function mh_project_setup_steps(string $slug): array
{
    if ($slug !== 'cobbleandcandle') {
        return [];
    }

    return [
        [
            'title' => __('Check the basics', 'sage'),
            'text' => __('You need WordPress 6.6 or newer and PHP 8.3 or newer; most hosts offer 8.3. Set Post name permalinks and your city timezone in Settings → General. Make sure your site can send email. WP Mail SMTP helps if your host’s mail is unreliable.', 'sage'),
        ],
        [
            'title' => __('Upload and activate the theme', 'sage'),
            'text' => __('In WordPress, go to Appearance → Themes → Add New → Upload Theme. Choose cobbleandcandle.zip, then Install and Activate.', 'sage'),
        ],
        [
            'title' => __('Enter your license key', 'sage'),
            'text' => __('The first time you activate the theme, enter the key from your purchase email on the license screen. Updates and support come with an active license. If it expires, your site keeps working.', 'sage'),
        ],
        [
            'title' => __('Let Cobble & Candle Core install', 'sage'),
            'text' => __('The core plugin is bundled inside the theme and installs itself the first time you open the dashboard. It holds your locations, menus, events, rooms and bookings, so they survive a theme change. If your host blocks the automatic install, click Install & activate Cobble & Candle Core.', 'sage'),
        ],
        [
            'title' => __('Run the setup wizard', 'sage'),
            'text' => __('Settings → Theme Settings walks you through Brand, Look, Fonts, Content, Pages & menus and a Checklist. Import the demo to see everything working, or start with your own location. You can stop and come back; re-running a step never duplicates pages.', 'sage'),
        ],
        [
            'title' => __('Make it yours', 'sage'),
            'text' => __('Set opening hours for each location, import your menu from a spreadsheet, upload your logo, and send a test email from Tools → Cobble & Candle status. Then replace the demo photos and delete the demo content you do not need.', 'sage'),
        ],
    ];
}

/**
 * Turn stored handoff prose into numbered guide steps: one step per sentence group.
 *
 * @return list<array{title: string, text: string}>
 */
function mh_project_guide_steps(string $handoff): array
{
    $steps = [];
    foreach (mh_project_prose_paragraphs($handoff) as $para) {
        foreach (mh_project_chunk_text($para, 160) as $bit) {
            $steps[] = ['title' => $bit, 'text' => ''];
        }
    }

    return $steps;
}

/**
 * Hero video for a project page: the stored URL, else a video attached to the
 * project, else a video in the media library named after the project slug.
 *
 * @return array{src: string, type: string}|array{}
 */
function mh_project_video(int $post_id): array
{
    $url = trim((string) get_post_meta($post_id, '_mh_project_video_url', true));
    if ($url === '') {
        $cache = 'mh_project_video_'.$post_id;
        $cached = get_transient($cache);
        if (is_string($cached)) {
            $url = $cached;
        } else {
            $query = [
                'post_type' => 'attachment',
                'post_status' => 'inherit',
                'post_mime_type' => 'video',
                'numberposts' => 1,
                'orderby' => 'date',
                'order' => 'DESC',
                'no_found_rows' => true,
            ];
            $found = get_posts($query + ['post_parent' => $post_id]);
            if ($found === []) {
                $slug = (string) get_post_field('post_name', $post_id);
                $found = $slug === '' ? [] : get_posts($query + ['s' => $slug]);
            }
            $url = $found !== [] ? (string) wp_get_attachment_url($found[0]->ID) : '';
            set_transient($cache, $url, HOUR_IN_SECONDS);
        }
    }
    if ($url === '' || ! str_starts_with($url, 'http')) {
        return [];
    }
    $type = wp_check_filetype((string) strtok($url, '?'))['type'] ?: 'video/mp4';

    return ['src' => $url, 'type' => $type];
}

/**
 * Split architecture notes into list items without inventing copy.
 *
 * Prefers one item per blank-line paragraph (then single newlines).
 * If the source is still one blob, splits on sentence endings.
 *
 * @return list<string>
 */
function mh_project_prose_list_items(string $text): array
{
    $chunks = [];
    foreach (mh_project_prose_paragraphs($text) as $para) {
        $lines = preg_split('/\R+/u', $para) ?: [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $chunks[] = $line;
        }
    }

    if (count($chunks) !== 1) {
        return $chunks;
    }

    $sentences = preg_split('/(?<=[.!?])\s+(?=\S)/u', $chunks[0]) ?: [];
    $sentences = array_values(array_filter(array_map('trim', $sentences)));

    return count($sentences) > 1 ? $sentences : $chunks;
}

/**
 * Category (and slug) defaults for buyer documentation.
 *
 * @return array{audience: string, architecture: string, handoff: string, faq: list<array{q: string, a: string}>}
 */
function mh_project_buyer_defaults(string $slug, string $cat, string $title): array
{
    $key = strtolower($cat);
    $name = $title !== '' ? $title : __('this project', 'sage');

    $audience = __('Shops and agencies who want a WordPress site they can edit — not a page-builder mockup. The layout is a starting point; I map it onto your pages, fields, and hosting.', 'sage');
    $architecture = __('Built as a Sage 11 WordPress theme: Blade templates, Tailwind v4, Vite for CSS and JS. Visitor copy lives in wp-admin fields, not hardcoded templates. No page builder, no extra options screen.', 'sage');
    $handoff = __('You own the theme, the fields, and the repo. I document what to edit in wp-admin so another developer can extend it without reverse-engineering CSS.', 'sage');

    if (str_contains($key, 'real')) {
        $audience = __('Brokerages, land offices, and independent agents who need listings that are not a generic home-search plugin. The same pattern fits farms, acreage, and historic inventory anywhere you already run them.', 'sage');
        $architecture = __('Listings are a queryable collection: grid plus map, with filters as URL query args (acreage, township, lot type). Financing widgets are vanilla JavaScript, so they run without a page builder or shortcode pack. The WordPress handoff is a Sage 11 theme. Listings can be a custom post type or an imported feed — the UI does not care as long as the fields exist.', 'sage');
        $handoff = __('You own the theme, the listing fields, and the repo. Listing copy, photos, and filters edit in wp-admin. I document the listing schema so another developer can add a filter without touching the template. Rank Math or Yoast owns titles and schema.', 'sage');
    } elseif (str_contains($key, 'tour')) {
        $audience = __('Licensed guides, tour operators, and visitor-facing shops that sell dated tickets instead of a static “call us” page. Built for walking, bus, and lantern tours; the booking pattern ports to other destinations.', 'sage');
        $architecture = __('Tours are structured content (not a pile of pages): catalog, filters, and a booking path that can later sit on WooCommerce or a booking plugin. Maps, when present, are a real map library rather than a screenshot. Sage 11 is the WordPress handoff so the same Blade templates keep working after launch.', 'sage');
        $handoff = __('You get tour fields, the catalog, and the booking labels in wp-admin. Adding a tour should not require a developer. I leave notes for anything that is not obvious, plus the repo if you want another developer on the theme.', 'sage');
    } elseif (str_contains($key, 'retail') || str_contains($key, 'shop')) {
        $audience = __('Independent shops that need a catalog, cart, and checkout they can actually run — not a brochure with a Shop button that goes nowhere.', 'sage');
        $architecture = __('Catalog, filters, and cart are designed as WooCommerce surfaces. Category and product copy stay in WordPress. The theme is Sage 11 so product templates stay in Git, not in a page builder. Wishlist or filter JS stays small and explicit.', 'sage');
        $handoff = __('Products, prices, and photos edit in WooCommerce. I document the product fields and any custom taxonomies. You own the theme zip and can point another developer at the repo.', 'sage');
    } elseif (str_contains($key, 'restaurant') || str_contains($key, 'cafe') || str_contains($key, 'food')) {
        $audience = __('Restaurants, taverns, and cafes that need a menu people can scan on a phone, plus a clear path to order or book a table.', 'sage');
        $architecture = __('The menu is structured content (sections, items, dietary flags) so it can filter without a PDF. Ordering or reservations hook to a form or a specialist plugin — not a third-party iframe that owns your SEO. Sage 11 keeps the templates in version control.', 'sage');
        $handoff = __('Menu items, hours, and photos edit in wp-admin. I document the menu fields so a manager can add a special without calling me. You own the theme and the content.', 'sage');
    } elseif (str_contains($key, 'hotel') || str_contains($key, 'inn') || str_contains($key, 'b&b') || str_contains($key, 'bed')) {
        $audience = __('Inns, B&Bs, and small hotels that want direct bookings instead of sending every stay to a third-party listing site.', 'sage');
        $architecture = __('Rooms are structured content: photos, amenities, and a booking path that can sit on a booking plugin or a simple request form. The marketing pages stay in WordPress so SEO is yours. Sage 11 is the theme layer.', 'sage');
        $handoff = __('Room copy, photos, and rates edit in wp-admin. I document the room fields and the booking handoff. You own the theme; another developer can extend availability without rebuilding the front end.', 'sage');
    }

    if (in_array($slug, ['keystone-homes', 'acreline'], true)) {
        $audience = __('Real estate offices, brokerages, and agents who need a WordPress starting point for listings, map, and showing requests — not a suburban MLS skin. Acreline is built for that inventory.', 'sage');
        $architecture = __('Marketing pages use twenty-one Core Gutenberg blocks with ServerSideRender previews. Listings render as a grid and a map, with type, price, acreage, and area filters as query args. Agents and bookings use classic metaboxes. Stack is Sage 11 + Vite 8; optional Acreline Core keeps inventory after a theme switch. No Elementor, no ACF, no IDX chrome unless we wire a real feed later.', 'sage');
        $handoff = __('You own the theme zip, child theme, and Core plugin. Edit marketing pages in the block editor. Brokers edit listings, photos, and agent fields in wp-admin. I document the listing schema so the next developer can extend filters without rebuilding the front end.', 'sage');
    }

    $faq = [
        [
            'q' => sprintf(__('Can I start from %s?', 'sage'), $name),
            'a' => __('Yes. Say which project and what you would change. I map the layout onto your WordPress site — pages you can edit, a theme you own, no page builder.', 'sage'),
        ],
        [
            'q' => __('What do I edit in WordPress after launch?', 'sage'),
            'a' => __('Copy, photos, hours, and listings live in wp-admin. I add fields for anything that needs to change on a regular basis, and I write a short note for the rest.', 'sage'),
        ],
        [
            'q' => __('Do I get the source theme?', 'sage'),
            'a' => __('Yes. A production build is a Sage theme you own, plus the field map. Public demos stay examples; the paid build is yours to host and extend.', 'sage'),
        ],
        [
            'q' => __('Is this a live client site?', 'sage'),
            'a' => __('No. It is an example project on matthummel.com. Hire me to adapt it for your shop, or use it as the brief for an agency overflow job.', 'sage'),
        ],
    ];

    return [
        'audience' => $audience,
        'architecture' => $architecture,
        'handoff' => $handoff,
        'faq' => $faq,
    ];
}

/**
 * Related live projects in the same category (excludes current).
 *
 * @return list<array<string, mixed>>
 */
function mh_related_concept_cards(array $project, int $limit = 3): array
{
    $cat = (string) ($project['cat'] ?? '');
    $slug = (string) ($project['slug'] ?? '');
    $all = mh_query_project_cards(['live_only' => true]);
    $same = array_values(array_filter(
        $all,
        fn ($p) => ($p['slug'] ?? '') !== $slug && ($p['cat'] ?? '') === $cat
    ));
    if ($same === []) {
        $same = array_values(array_filter(
            $all,
            fn ($p) => ($p['slug'] ?? '') !== $slug
        ));
    }

    return array_slice($same, 0, max(0, $limit));
}

/**
 * Apply narrative seed data to one project post (does not overwrite non-empty fields).
 */
function mh_seed_project_concept_narrative(int $post_id, array $seed, bool $force = false): void
{
    if ($post_id <= 0 || $seed === []) {
        return;
    }

    $map = [
        '_mh_project_eyebrow' => (string) ($seed['eyebrow'] ?? ''),
        '_mh_project_summary' => (string) ($seed['summary'] ?? ''),
        '_mh_project_challenge' => (string) ($seed['challenge'] ?? ''),
        '_mh_project_approach' => (string) ($seed['approach'] ?? ''),
        '_mh_project_result' => (string) ($seed['result'] ?? ''),
        '_mh_project_audience' => (string) ($seed['audience'] ?? ''),
        '_mh_project_architecture' => (string) ($seed['architecture'] ?? ''),
        '_mh_project_handoff' => (string) ($seed['handoff'] ?? ''),
        '_mh_project_demo' => (string) ($seed['demo'] ?? ''),
        '_mh_project_story_url' => esc_url_raw((string) ($seed['story_url'] ?? '')),
    ];

    foreach ($map as $key => $value) {
        if ($value === '') {
            continue;
        }
        $existing = (string) get_post_meta($post_id, $key, true);
        if ($force || $existing === '') {
            update_post_meta($post_id, $key, $value);
        }
    }

    $deliverables = $seed['deliverables'] ?? [];
    if (is_array($deliverables) && $deliverables !== []) {
        $text = implode("\n", array_map('strval', $deliverables));
        $existing = (string) get_post_meta($post_id, '_mh_project_deliverables', true);
        if ($force || $existing === '') {
            update_post_meta($post_id, '_mh_project_deliverables', $text);
        }
    }

    $metrics = $seed['metrics'] ?? [];
    if (is_array($metrics)) {
        $i = 1;
        foreach ($metrics as $pair) {
            if ($i > 3 || ! is_array($pair)) {
                break;
            }
            $value = (string) ($pair[0] ?? '');
            $label = (string) ($pair[1] ?? '');
            $vKey = "_mh_project_m{$i}_value";
            $lKey = "_mh_project_m{$i}_label";
            if ($force || (string) get_post_meta($post_id, $vKey, true) === '') {
                update_post_meta($post_id, $vKey, $value);
            }
            if ($force || (string) get_post_meta($post_id, $lKey, true) === '') {
                update_post_meta($post_id, $lKey, $label);
            }
            $i++;
        }
    }
}

/**
 * The published Cobble & Candle plans page, or 0 when there is none.
 *
 * It is the child page of the landing page with the slug "plans".
 */
function mh_cc_plans_page_id(int $landingId): int
{
    if ($landingId <= 0) {
        return 0;
    }

    $found = get_posts([
        'post_type' => 'page',
        'post_status' => 'publish',
        'post_parent' => $landingId,
        'name' => 'plans',
        'numberposts' => 1,
        'fields' => 'ids',
        'no_found_rows' => true,
    ]);

    return (int) ($found[0] ?? 0);
}

/** One-time: enrich CPT projects with on-site concept narrative + flush rewrites. */
/**
 * Give the Cobble & Candle landing page its block content once.
 *
 * The page copy is core blocks in post_content (edited in the block editor). This copies resources/data/cc-landing.html into the
 * page that uses the landing template, only when that page has no content yet, so Matt's edits are never overwritten.
 */
function mh_seed_cc_landing_content(): void
{
    if (get_option('mh_cc_landing_seeded_v1') === '1') {
        return;
    }

    $pages = get_posts([
        'post_type' => 'page',
        'post_status' => ['publish', 'draft', 'private'],
        'numberposts' => 5,
        'no_found_rows' => true,
        'meta_key' => '_wp_page_template',
        'meta_value' => 'template-cc-landing.blade.php',
    ]);
    if ($pages === []) {
        return;
    }

    $file = get_theme_file_path('resources/data/cc-landing.html');
    $markup = is_readable($file) ? (string) file_get_contents($file) : '';
    if ($markup === '') {
        return;
    }

    // The seed is theme-owned markup, so keep the post filters (kses) from stripping classes when no administrator is signed in.
    kses_remove_filters();
    foreach ($pages as $page) {
        if (trim((string) $page->post_content) === '') {
            wp_update_post(['ID' => $page->ID, 'post_content' => wp_slash($markup)]);
        }
    }
    kses_init();
    update_option('mh_cc_landing_seeded_v1', '1', false);
}
add_action('init', __NAMESPACE__.'\\mh_seed_cc_landing_content', 30);

function mh_seed_concept_pages_v1(): void
{
    if (get_option('mh_concept_pages_seeded_v1')) {
        return;
    }

    mh_import_studio_projects_to_cpt();
    mh_import_concept_fields_from_seed(false);

    update_option('mh_concept_pages_seeded_v1', true);
    update_option('mh_project_rewrite_flushed_v2', false);
}

/**
 * Import concept-page custom fields from bundled JSON onto matching project posts.
 *
 * @return int Number of projects touched.
 */
function mh_import_concept_fields_from_seed(bool $force = false): int
{
    $seeds = mh_concept_pages_seed_data();
    $count = 0;

    foreach ($seeds as $slug => $seed) {
        if (! is_array($seed)) {
            continue;
        }
        $posts = get_posts([
            'post_type' => mh_project_post_type(),
            'name' => sanitize_title((string) $slug),
            'post_status' => 'any',
            'posts_per_page' => 1,
            'fields' => 'ids',
            'no_found_rows' => true,
        ]);
        if ($posts === []) {
            continue;
        }
        mh_seed_project_concept_narrative((int) $posts[0], $seed, $force);
        $count++;
    }

    return $count;
}

/** Fill any still-empty concept fields (eyebrow, metrics, narrative) from JSON. */
function mh_seed_concept_fields_admin_v1(): void
{
    if (get_option('mh_concept_fields_admin_v1') || wp_installing()) {
        return;
    }

    mh_import_concept_fields_from_seed(false);
    update_option('mh_concept_fields_admin_v1', true);
}

/** Flush rewrite rules once after the product URL prefixes change (/themes/, /plugins/, /documents/). */
function mh_maybe_flush_concept_rewrites(): void
{
    if (get_option('mh_project_rewrite_flushed_v4')) {
        return;
    }
    flush_rewrite_rules(false);
    update_option('mh_project_rewrite_flushed_v4', true);
}

/**
 * 301 redirects for retired URL prefixes.
 *
 * - /concept/         → /projects/
 * - /concept/{slug}/  → /themes/{slug}/ (or /plugins/{slug}/ for plugins)
 * - /projects/{slug}/ → the same (product pages moved; /projects/ stays the Projects page)
 */
function mh_redirect_legacy_concept_urls(): void
{
    if (is_admin() || wp_doing_ajax() || wp_doing_cron()) {
        return;
    }

    $uri = (string) ($_SERVER['REQUEST_URI'] ?? '');
    $requestPath = trim((string) (parse_url($uri, PHP_URL_PATH) ?? ''), '/');
    $homePath = trim((string) (parse_url(home_url('/'), PHP_URL_PATH) ?? ''), '/');
    if ($homePath !== '') {
        if ($requestPath === $homePath || ! str_starts_with($requestPath, $homePath.'/')) {
            return;
        }
        $requestPath = substr($requestPath, strlen($homePath) + 1);
    }

    $isProjectSingle = str_starts_with($requestPath, 'projects/')
        && substr_count(trim($requestPath, '/'), '/') === 1;
    if ($requestPath !== 'concept' && ! str_starts_with($requestPath, 'concept/') && ! $isProjectSingle) {
        return;
    }

    if ($isProjectSingle) {
        $slug = sanitize_title(substr(trim($requestPath, '/'), strlen('projects/')));
        if ($slug === '' || ! get_page_by_path($slug, OBJECT, mh_project_post_type())) {
            return;
        }
        $target = mh_product_redirect_target($slug);
        $query = (string) (parse_url($uri, PHP_URL_QUERY) ?? '');
        if ($query !== '') {
            $target .= '?'.$query;
        }
        wp_safe_redirect($target, 301);
        exit;
    }

    $rest = $requestPath === 'concept' ? '' : trim(substr($requestPath, strlen('concept/')), '/');
    $aliases = [
        'wordpress-theme-real-estate-agents' => 'acreline',
        'real-estate-wordpress-theme-acreline' => 'acreline',
        'hallowed-ground' => 'walkridge',
        'hallowed-ground-battlefield-tours' => 'walkridge',
        'wordpress-tour-theme-walkridge' => 'walkridge',
        'tocflow' => 'tocguide',
    ];
    if ($rest !== '' && isset($aliases[$rest])) {
        $rest = $aliases[$rest];
    }

    $target = $rest === ''
        ? home_url('/projects/')
        : mh_product_redirect_target($rest);
    $query = (string) (parse_url($uri, PHP_URL_QUERY) ?? '');
    if ($query !== '') {
        $target .= (str_contains($target, '?') ? '&' : '?').$query;
    }
    wp_safe_redirect($target, 301);
    exit;
}

/** Hide non-live project pages from the public site (editors can still preview). */
function mh_gate_concept_page_access(): void
{
    if (is_admin() || ! is_singular(mh_project_post_type())) {
        return;
    }

    $post_id = (int) get_queried_object_id();
    if ($post_id <= 0) {
        return;
    }

    if (mh_project_is_live($post_id)) {
        return;
    }

    if (current_user_can('edit_post', $post_id)) {
        return;
    }

    global $wp_query;
    $wp_query->set_404();
    status_header(404);
    nocache_headers();
}

/**
 * Resolve a bundled product/work image path to a public URL.
 */
function mh_product_image_url(string $rel): string
{
    $rel = trim($rel);
    if ($rel === '') {
        return '';
    }
    if (function_exists(__NAMESPACE__.'\\mh_product_media_url')) {
        return mh_product_media_url($rel);
    }
    if (preg_match('#^https?://#i', $rel)) {
        return esc_url_raw($rel);
    }

    return mh_studio_project_image_url(['image' => $rel]);
}

/**
 * Path to sellable product catalog JSON (Acreline, TOCflow, …).
 */
function mh_product_catalog_data_path(): string
{
    return get_theme_file_path('resources/data/product-catalog.json');
}

/**
 * @return array<string, array<string, mixed>>
 */
function mh_product_catalog_seed_data(): array
{
    static $data = null;
    if ($data !== null) {
        return $data;
    }

    $path = mh_product_catalog_data_path();
    if (! is_readable($path)) {
        $data = [];

        return $data;
    }

    $decoded = json_decode((string) file_get_contents($path), true);
    $data = is_array($decoded) ? $decoded : [];

    return $data;
}

/**
 * Format FAQ pairs for project meta storage.
 *
 * @param  list<array{0: string, 1: string}>  $pairs
 */
function mh_product_faq_meta_text(array $pairs): string
{
    $lines = [];
    foreach ($pairs as $pair) {
        if (! is_array($pair) || count($pair) < 2) {
            continue;
        }
        $q = trim((string) $pair[0]);
        $a = trim((string) $pair[1]);
        if ($q === '' || $a === '') {
            continue;
        }
        $lines[] = $q.'|||'.$a;
    }

    return implode("\n", $lines);
}

/**
 * Format screenshot pairs (theme-relative or absolute) for project meta.
 *
 * @param  list<array{0: string, 1: string}>  $pairs
 */
function mh_product_screenshots_meta_text(array $pairs): string
{
    $lines = [];
    foreach ($pairs as $pair) {
        if (! is_array($pair) || count($pair) < 1) {
            continue;
        }
        $src = trim((string) ($pair[0] ?? ''));
        $caption = trim((string) ($pair[1] ?? ''));
        $rel = function_exists(__NAMESPACE__.'\\mh_product_theme_image_rel')
            ? mh_product_theme_image_rel($src)
            : '';
        if ($rel !== '') {
            $src = $rel;
        } elseif (preg_match('#^https?://#i', $src) === 1) {
            $src = esc_url_raw($src);
        }
        if ($src === '') {
            continue;
        }
        $lines[] = $caption !== '' ? $src.'|'.$caption : $src;
    }

    return implode("\n", $lines);
}

/**
 * Format docs Label|||URL lines.
 *
 * @param  list<array{0: string, 1: string}>  $pairs
 */
function mh_product_docs_meta_text(array $pairs): string
{
    $lines = [];
    foreach ($pairs as $pair) {
        if (! is_array($pair) || count($pair) < 2) {
            continue;
        }
        $label = trim((string) $pair[0]);
        $url = trim((string) $pair[1]);
        if ($label === '' || $url === '') {
            continue;
        }
        $lines[] = $label.'|||'.$url;
    }

    return implode("\n", $lines);
}

/**
 * Create or update one sellable catalog product from JSON.
 *
 * @param  array<string, mixed>  $seed
 */
function mh_upsert_catalog_product(string $slug, array $seed, bool $force = true): int
{
    $slug = sanitize_title($slug);
    if ($slug === '' || $seed === []) {
        return 0;
    }

    $title = (string) ($seed['title'] ?? $slug);
    $postType = mh_project_post_type();
    $postId = 0;

    $slugCandidates = [$slug];
    if ($slug === 'acreline') {
        $slugCandidates = ['acreline', 'wordpress-theme-real-estate-agents', 'real-estate-wordpress-theme-acreline'];
    }
    if ($slug === 'tocguide') {
        $slugCandidates = ['tocguide', 'tocflow'];
    }

    foreach ($slugCandidates as $candidate) {
        $posts = get_posts([
            'post_type' => $postType,
            'name' => $candidate,
            'post_status' => ['publish', 'draft', 'private', 'pending'],
            'posts_per_page' => 1,
            'fields' => 'ids',
            'no_found_rows' => true,
        ]);
        if ($posts !== []) {
            $postId = (int) $posts[0];
            break;
        }
    }

    // Last resort: match an existing Acreline project by title so we never
    // create a second live copy during catalog reseed.
    if ($postId <= 0 && $slug === 'acreline') {
        $byTitle = get_posts([
            'post_type' => $postType,
            'post_status' => ['publish', 'draft', 'private', 'pending'],
            'posts_per_page' => 5,
            'fields' => 'ids',
            'no_found_rows' => true,
            's' => 'Acreline',
        ]);
        foreach ($byTitle as $candidateId) {
            $candidateId = (int) $candidateId;
            $candidateTitle = (string) get_the_title($candidateId);
            if ($candidateId > 0 && stripos($candidateTitle, 'Acreline') !== false) {
                $postId = $candidateId;
                break;
            }
        }
    }

    if ($postId <= 0) {
        $inserted = wp_insert_post([
            'post_type' => $postType,
            'post_status' => 'publish',
            'post_title' => $title,
            'post_name' => $slug,
            'comment_status' => 'open',
        ], true);
        if (is_wp_error($inserted)) {
            return 0;
        }
        $postId = (int) $inserted;
        if ($postId <= 0) {
            return 0;
        }
    } elseif ($force) {
        $update = ['ID' => $postId];
        if ($title !== '') {
            $update['post_title'] = $title;
        }
        // Canonicalize the Acreline project slug after marketplace SEO experiments.
        if ($slug === 'acreline') {
            $update['post_name'] = 'acreline';
            $update['post_status'] = 'publish';
        }
        if ($slug === 'tocguide') {
            $update['post_name'] = 'tocguide';
            $update['post_status'] = 'publish';
        }
        $update['comment_status'] = 'open';
        wp_update_post($update);
    }

    $tech = $seed['tech'] ?? [];
    $techText = is_array($tech) ? implode(', ', array_map('strval', $tech)) : (string) $tech;

    $cardMap = [
        '_mh_project_cat' => (string) ($seed['cat'] ?? ''),
        '_mh_project_place' => (string) ($seed['place'] ?? ''),
        '_mh_project_blurb' => (string) ($seed['blurb'] ?? ''),
        '_mh_project_tech' => $techText,
        '_mh_project_image' => (string) ($seed['image'] ?? ''),
        '_mh_project_demo' => (string) ($seed['demo'] ?? ''),
        '_mh_project_github' => (string) ($seed['github'] ?? ''),
        '_mh_project_product_type' => sanitize_key((string) ($seed['product_type'] ?? 'theme')),
        '_mh_project_price' => (string) ($seed['price'] ?? ''),
        '_mh_project_version' => (string) ($seed['version'] ?? ''),
        '_mh_project_compatible' => (string) ($seed['compatible'] ?? ''),
        '_mh_project_license' => (string) ($seed['license'] ?? ''),
        '_mh_project_support' => function_exists(__NAMESPACE__.'\\mh_github_html_doc_url')
            ? mh_github_html_doc_url((string) ($seed['support'] ?? ''))
            : (string) ($seed['support'] ?? ''),
        '_mh_project_topics' => (string) ($seed['topics'] ?? ''),
        '_mh_project_languages' => (string) ($seed['languages'] ?? ''),
        '_mh_project_brand_tagline' => (string) ($seed['brand_tagline'] ?? ''),
        '_mh_project_brand_palette' => (string) ($seed['brand_palette'] ?? ''),
    ];

    foreach ($cardMap as $key => $value) {
        if ($value === '' && ! $force) {
            continue;
        }
        if ($force || (string) get_post_meta($postId, $key, true) === '') {
            update_post_meta($postId, $key, $value);
        }
    }

    update_post_meta($postId, mh_project_live_meta_key(), ! empty($seed['live']) ? '1' : '0');
    update_post_meta($postId, '_mh_project_for_sale', ! empty($seed['for_sale']) ? '1' : '0');

    $files = $seed['files_included'] ?? [];
    if (is_array($files) && ($force || (string) get_post_meta($postId, '_mh_project_files_included', true) === '')) {
        update_post_meta($postId, '_mh_project_files_included', implode("\n", array_map('strval', $files)));
    }

    $docs = $seed['docs'] ?? [];
    if (is_array($docs) && ($force || (string) get_post_meta($postId, '_mh_project_docs', true) === '')) {
        $normalized = [];
        foreach ($docs as $pair) {
            if (! is_array($pair) || count($pair) < 2) {
                continue;
            }
            $label = trim((string) $pair[0]);
            $url = function_exists(__NAMESPACE__.'\\mh_github_html_doc_url')
                ? mh_github_html_doc_url(trim((string) $pair[1]))
                : trim((string) $pair[1]);
            if ($label === '' || $url === '') {
                continue;
            }
            $normalized[] = [$label, $url];
        }
        update_post_meta($postId, '_mh_project_docs', mh_product_docs_meta_text($normalized));
    }

    $screens = $seed['screenshots'] ?? [];
    if (is_array($screens) && ($force || (string) get_post_meta($postId, '_mh_project_screenshots', true) === '')) {
        update_post_meta($postId, '_mh_project_screenshots', mh_product_screenshots_meta_text($screens));
    }

    $benefits = $seed['benefits'] ?? [];
    if (is_array($benefits) && ($force || (string) get_post_meta($postId, '_mh_project_benefits', true) === '')) {
        update_post_meta($postId, '_mh_project_benefits', implode("\n", array_map('strval', $benefits)));
    }

    $faq = $seed['faq'] ?? [];
    if (is_array($faq) && ($force || (string) get_post_meta($postId, '_mh_project_faq', true) === '')) {
        update_post_meta($postId, '_mh_project_faq', mh_product_faq_meta_text($faq));
    }

    mh_seed_project_concept_narrative($postId, $seed, $force);

    // Search title and description for Rank Math. Seeded once: edits made in wp-admin are never overwritten.
    foreach (['seo_title' => 'rank_math_title', 'seo_description' => 'rank_math_description'] as $field => $metaKey) {
        $value = trim((string) ($seed[$field] ?? ''));
        if ($value !== '' && trim((string) get_post_meta($postId, $metaKey, true)) === '') {
            update_post_meta($postId, $metaKey, sanitize_text_field($value));
        }
    }

    return $postId;
}

/**
 * Apply the bundled product catalog: demote non-catalog projects off the shop,
 * then force-upsert every catalog entry (copy and screenshots).
 *
 * @return bool True when every catalog slug was processed.
 */
function mh_apply_product_catalog(bool $demoteNonCatalog = true): bool
{
    $catalog = mh_product_catalog_seed_data();
    if ($catalog === []) {
        return false;
    }

    if ($demoteNonCatalog) {
        // Concept demos are hire-only — not ThemeForest packs.
        foreach (mh_query_project_cards(['live_only' => false]) as $card) {
            $id = (int) ($card['post_id'] ?? 0);
            $slug = (string) ($card['slug'] ?? '');
            if ($id <= 0) {
                continue;
            }
            if (isset($catalog[$slug])) {
                continue;
            }
            update_post_meta($id, '_mh_project_for_sale', '0');
            $type = sanitize_key((string) get_post_meta($id, '_mh_project_product_type', true));
            if ($type === '' || $type === 'theme') {
                update_post_meta($id, '_mh_project_product_type', 'concept');
            }
        }
    }

    $processed = 0;
    foreach ($catalog as $slug => $seed) {
        if (! is_array($seed)) {
            continue;
        }
        if (mh_upsert_catalog_product((string) $slug, $seed, true) > 0) {
            $processed++;
        }
    }

    return $processed === count($catalog);
}

/**
 * One-time: seed Acreline + TOCflow as sellable products, pull concept demos off the shop,
 * and apply marketplace-ready copy + screenshots.
 *
 * V2 waits for the bundled catalog to be readable before recording completion. This
 * matters during an in-place theme update, where a request can arrive mid-swap.
 */
function mh_apply_product_catalog_v2(): void
{
    if (get_option('mh_product_catalog_v2') || wp_installing()) {
        return;
    }

    if (mh_apply_product_catalog(true)) {
        update_option('mh_product_catalog_v2', true);
    }
}

/**
 * Refresh catalog docs/support URLs to HTML-viewable CDN links (and Support page meta).
 */
function mh_apply_product_catalog_v3(): void
{
    if (get_option('mh_product_catalog_v3') || wp_installing()) {
        return;
    }

    if (mh_apply_product_catalog(false)) {
        update_option('mh_product_catalog_v3', true);
    }
}

/**
 * One-time: refresh catalog products from product-catalog.json (Acreline Gutenberg
 * blocks / 1.2.3, TOCflow, HTML-viewable docs, and any future sellable themes).
 * Force upsert so buyer-facing copy matches the product repos after a theme update.
 */
function mh_apply_product_catalog_v4(): void
{
    if (get_option('mh_product_catalog_v4') || wp_installing()) {
        return;
    }

    if (mh_apply_product_catalog(false)) {
        update_option('mh_product_catalog_v4', true);
    }
}

/**
 * One-time: relabel Acreline as a Real estate theme (not Land & farms) and
 * refresh catalog meta and copy after theme update.
 */
function mh_apply_product_catalog_v5(): void
{
    if (get_option('mh_product_catalog_v5') || wp_installing()) {
        return;
    }

    if (mh_apply_product_catalog(false)) {
        update_option('mh_product_catalog_v5', true);
    }
}

/**
 * One-time: keep Acreline labeled Real estate after marketplace copy drift,
 * and refresh project meta from product-catalog.json.
 */
function mh_apply_product_catalog_v6(): void
{
    if (get_option('mh_product_catalog_v6') || wp_installing()) {
        return;
    }

    if (mh_apply_product_catalog(false)) {
        update_option('mh_product_catalog_v6', true);
    }
}

/**
 * One-time: Acreline 1.3.0 setup wizard copy on the product page.
 */
function mh_apply_product_catalog_v7(): void
{
    if (get_option('mh_product_catalog_v7') || wp_installing()) {
        return;
    }

    if (mh_apply_product_catalog(false)) {
        update_option('mh_product_catalog_v7', true);
    }
}

/**
 * One-time: TOCguide rename + Acreline 1.5.9 / WalkRidge 1.7.2 catalog refresh.
 */
function mh_apply_product_catalog_v9(): void
{
    if (get_option('mh_product_catalog_v9') || wp_installing()) {
        return;
    }

    if (mh_apply_product_catalog(false)) {
        update_option('mh_product_catalog_v9', true);
    }
}

/**
 * One-time: store screenshot meta as theme-relative paths (no baked host).
 */
function mh_apply_product_catalog_v10(): void
{
    if (get_option('mh_product_catalog_v10') || wp_installing()) {
        return;
    }

    if (mh_apply_product_catalog(false)) {
        update_option('mh_product_catalog_v10', true);
    }
}

/**
 * One-time: add the Cobble & Candle project (not for sale yet) with SEO title/description.
 */
function mh_apply_product_catalog_v11(): void
{
    if (get_option('mh_product_catalog_v11') || wp_installing()) {
        return;
    }

    if (mh_apply_product_catalog(false)) {
        update_option('mh_product_catalog_v11', true);
    }
}

/**
 * One-time: deliverables and benefits no longer restate each other (Acreline, WalkRidge, TOCguide).
 */
function mh_apply_product_catalog_v12(): void
{
    if (get_option('mh_product_catalog_v12') || wp_installing()) {
        return;
    }

    if (mh_apply_product_catalog(false)) {
        update_option('mh_product_catalog_v12', true);
    }
}

/**
 * One-time: SEO title and description for Acreline, WalkRidge, TOCguide (seeded only where empty).
 */
function mh_apply_product_catalog_v13(): void
{
    if (get_option('mh_product_catalog_v13') || wp_installing()) {
        return;
    }

    if (mh_apply_product_catalog(false)) {
        update_option('mh_product_catalog_v13', true);
    }
}

/**
 * One-time: Cobble & Candle goes on sale through Freemius (pricing copy, public docs links).
 * Upserts only that product so edits to the other catalog entries are left alone.
 */
function mh_apply_product_catalog_v14(): void
{
    if (get_option('mh_product_catalog_v14') || wp_installing()) {
        return;
    }

    $seed = mh_product_catalog_seed_data()['cobbleandcandle'] ?? null;
    if (! is_array($seed)) {
        return;
    }

    if (mh_upsert_catalog_product('cobbleandcandle', $seed, true) > 0) {
        update_option('mh_product_catalog_v14', true);
    }
}

/**
 * One-time: Cobble & Candle's version in the catalog was 0.1.0; the released theme is 1.0.0. Upserts only that product.
 */
function mh_apply_product_catalog_v16(): void
{
    if (get_option('mh_product_catalog_v16') || wp_installing()) {
        return;
    }

    $seed = mh_product_catalog_seed_data()['cobbleandcandle'] ?? null;
    if (! is_array($seed)) {
        return;
    }

    if (mh_upsert_catalog_product('cobbleandcandle', $seed, true) > 0) {
        update_option('mh_product_catalog_v16', true);
    }
}

/**
 * One-time: Acreline, WalkRidge and TOCguide drop "Sample" from their eyebrows. Upserts only those three.
 */
function mh_apply_product_catalog_v15(): void
{
    if (get_option('mh_product_catalog_v15') || wp_installing()) {
        return;
    }

    $catalog = mh_product_catalog_seed_data();
    $slugs = ['acreline', 'walkridge', 'tocguide'];
    $done = 0;
    foreach ($slugs as $slug) {
        if (is_array($catalog[$slug] ?? null) && mh_upsert_catalog_product($slug, $catalog[$slug], true) > 0) {
            $done++;
        }
    }

    if ($done === count($slugs)) {
        update_option('mh_product_catalog_v15', true);
    }
}

/**
 * One-time: Acreline and WalkRidge pick up the FAQ wording that matches Coming soon, and Acreline gets its
 * "Read the story" docs link (3.17.5). Upserts only those two.
 *
 * @since 3.17.6
 */
function mh_apply_product_catalog_v17(): void
{
    if (get_option('mh_product_catalog_v17') || wp_installing()) {
        return;
    }

    $catalog = mh_product_catalog_seed_data();
    $slugs = ['acreline', 'walkridge'];
    $done = 0;
    foreach ($slugs as $slug) {
        if (is_array($catalog[$slug] ?? null) && mh_upsert_catalog_product($slug, $catalog[$slug], true) > 0) {
            $done++;
        }
    }

    if ($done === count($slugs)) {
        update_option('mh_product_catalog_v17', true);
    }
}

/**
 * One-time: Acreline gets its "Read the full story" link under the story steps (3.18.1). Upserts only Acreline.
 *
 * @since 3.18.1
 */
function mh_apply_product_catalog_v18(): void
{
    if (get_option('mh_product_catalog_v18') || wp_installing()) {
        return;
    }

    $catalog = mh_product_catalog_seed_data();
    if (is_array($catalog['acreline'] ?? null) && mh_upsert_catalog_product('acreline', $catalog['acreline'], true) > 0) {
        update_option('mh_product_catalog_v18', true);
    }
}

/**
 * One-time: Cobble & Candle's version in the catalog is 1.0.1, the release now in Freemius (3.48.2). Upserts only Cobble & Candle.
 *
 * @since 3.48.2
 */
function mh_apply_product_catalog_v19(): void
{
    if (get_option('mh_product_catalog_v19') || wp_installing()) {
        return;
    }

    $catalog = mh_product_catalog_seed_data();
    if (is_array($catalog['cobbleandcandle'] ?? null) && mh_upsert_catalog_product('cobbleandcandle', $catalog['cobbleandcandle'], true) > 0) {
        update_option('mh_product_catalog_v19', true);
    }
}

/**
 * One-time: Cobble & Candle's tier prices match the Freemius plan ($59.99, $99.99 and $199.99 a year). Upserts only Cobble & Candle.
 *
 * @since 3.48.3
 */
function mh_apply_product_catalog_v20(): void
{
    if (get_option('mh_product_catalog_v20') || wp_installing()) {
        return;
    }

    $catalog = mh_product_catalog_seed_data();
    if (is_array($catalog['cobbleandcandle'] ?? null) && mh_upsert_catalog_product('cobbleandcandle', $catalog['cobbleandcandle'], true) > 0) {
        update_option('mh_product_catalog_v20', true);
    }
}

/**
 * One-time: Cobble & Candle's page matches release 1.5.1 (33 blocks, version) and its audience line speaks to buyers only. Upserts only Cobble & Candle.
 *
 * @since 3.55.1
 */
function mh_apply_product_catalog_v21(): void
{
    if (get_option('mh_product_catalog_v21') || wp_installing()) {
        return;
    }

    $catalog = mh_product_catalog_seed_data();
    if (is_array($catalog['cobbleandcandle'] ?? null) && mh_upsert_catalog_product('cobbleandcandle', $catalog['cobbleandcandle'], true) > 0) {
        update_option('mh_product_catalog_v21', true);
    }
}

/**
 * One-time: Cobble & Candle's product copy leads with AI search (llms.txt, assistant tools, AI crawler rules) and its catalog version is 1.6.0. Upserts only Cobble & Candle.
 *
 * @since 3.61.0
 */
function mh_apply_product_catalog_v22(): void
{
    if (get_option('mh_product_catalog_v22') || wp_installing()) {
        return;
    }

    $catalog = mh_product_catalog_seed_data();
    if (is_array($catalog['cobbleandcandle'] ?? null) && mh_upsert_catalog_product('cobbleandcandle', $catalog['cobbleandcandle'], true) > 0) {
        update_option('mh_product_catalog_v22', true);
    }
}

/**
 * One-time: Cobble & Candle's screenshots are the fresh 1.5.1 captures (resources/images/products/cobbleandcandle/new/). Upserts only Cobble & Candle.
 *
 * @since 3.63.0
 */
function mh_apply_product_catalog_v23(): void
{
    if (get_option('mh_product_catalog_v23') || wp_installing()) {
        return;
    }

    $catalog = mh_product_catalog_seed_data();
    if (is_array($catalog['cobbleandcandle'] ?? null) && mh_upsert_catalog_product('cobbleandcandle', $catalog['cobbleandcandle'], true) > 0) {
        update_option('mh_product_catalog_v23', true);
    }
}

/**
 * One-time: Cobble & Candle 1.11.0, WordPress 6.9+, the source repo link and the named
 * accessibility tools reach sites that already ran v23. Upserts only Cobble & Candle.
 *
 * @since 3.64.0
 */
function mh_apply_product_catalog_v24(): void
{
    if (get_option('mh_product_catalog_v24') || wp_installing()) {
        return;
    }

    $catalog = mh_product_catalog_seed_data();
    if (is_array($catalog['cobbleandcandle'] ?? null) && mh_upsert_catalog_product('cobbleandcandle', $catalog['cobbleandcandle'], true) > 0) {
        update_option('mh_product_catalog_v24', true);
    }
}

/**
 * One-time: Acreline 1.5.14, the 32-block count, and factual captions for the screenshots
 * recaptured from the live demo (Dec 2026) reach sites that already ran earlier catalog
 * migrations. Upserts only Acreline.
 *
 * @since 3.84.0
 */
function mh_apply_product_catalog_v25(): void
{
    if (get_option('mh_product_catalog_v25') || wp_installing()) {
        return;
    }

    $catalog = mh_product_catalog_seed_data();
    if (is_array($catalog['acreline'] ?? null) && mh_upsert_catalog_product('acreline', $catalog['acreline'], true) > 0) {
        update_option('mh_product_catalog_v25', true);
    }
}

/**
 * One-time: Acreline goes on sale (Freemius product, 1/5/unlimited-site plans), so its stored card price
 * moves from the old $79 placeholder to the lowest plan price. Upserts only Acreline.
 *
 * @since 3.85.5
 */
function mh_apply_product_catalog_v26(): void
{
    if (get_option('mh_product_catalog_v26') || wp_installing()) {
        return;
    }

    $catalog = mh_product_catalog_seed_data();
    if (is_array($catalog['acreline'] ?? null) && mh_upsert_catalog_product('acreline', $catalog['acreline'], true) > 0) {
        update_option('mh_product_catalog_v26', true);
    }
}

/**
 * One-time: TOCguide 1.8.0 copy, version, requirements and new screenshots. Upserts only TOCguide.
 *
 * @since 3.91.1
 */
function mh_apply_product_catalog_v27(): void
{
    if (get_option('mh_product_catalog_v27') || wp_installing()) {
        return;
    }

    $catalog = mh_product_catalog_seed_data();
    // Wait for the new catalog file: an in-place theme swap can serve a request mid-copy.
    if (($catalog['tocguide']['version'] ?? '') !== '1.8.0') {
        return;
    }

    if (mh_upsert_catalog_product('tocguide', $catalog['tocguide'], true) > 0) {
        update_option('mh_product_catalog_v27', true);
    }
}

/**
 * One-time: Cobble & Candle facts corrected to match 1.12.0. Upserts only Cobble & Candle.
 *
 * @since 3.92.1
 */
function mh_apply_product_catalog_v29(): void
{
    if (get_option('mh_product_catalog_v29') || wp_installing()) {
        return;
    }

    $catalog = mh_product_catalog_seed_data();
    // Wait for the new catalog file: an in-place theme swap can serve a request mid-copy.
    if (($catalog['cobbleandcandle']['version'] ?? '') !== '1.12.0') {
        return;
    }

    if (mh_upsert_catalog_product('cobbleandcandle', $catalog['cobbleandcandle'], true) > 0) {
        update_option('mh_product_catalog_v29', true);
    }
}

/**
 * One-time: TOCflow plugin install path (Plugins, not Appearance → Themes).
 */
function mh_apply_product_catalog_v8(): void
{
    if (get_option('mh_product_catalog_v8') || wp_installing()) {
        return;
    }

    if (mh_apply_product_catalog(false)) {
        update_option('mh_product_catalog_v8', true);
    }
}

/**
 * Beat Rank Math and old-slug redirects for retired Acreline SEO paths.
 *
 * Rank Math still has an auto-redirect from the retired project slug to
 * /shop/wordpress-theme-real-estate-agents, which then lands on a blog post.
 * Run on `wp` priority 1 (Rank Math redirections use priority 11).
 */
function mh_redirect_acreline_legacy_paths(): void
{
    if (is_admin() || wp_doing_ajax() || wp_doing_cron()) {
        return;
    }

    $uri = (string) ($_SERVER['REQUEST_URI'] ?? '');
    $requestPath = trim((string) (parse_url($uri, PHP_URL_PATH) ?? ''), '/');
    $homePath = trim((string) (parse_url(home_url('/'), PHP_URL_PATH) ?? ''), '/');
    if ($homePath !== '') {
        if ($requestPath === $homePath || ! str_starts_with($requestPath, $homePath.'/')) {
            return;
        }
        $requestPath = substr($requestPath, strlen($homePath) + 1);
    }

    $legacyPaths = [
        'projects/wordpress-theme-real-estate-agents',
        'projects/real-estate-wordpress-theme-acreline',
        'shop/wordpress-theme-real-estate-agents',
        'shop/real-estate-wordpress-theme-acreline',
        'product/wordpress-theme-real-estate-agents',
        'product/real-estate-wordpress-theme-acreline',
        'products/real-estate-wordpress-theme-acreline',
        'products/wordpress-theme-real-estate-agents',
    ];

    $legacyWalkridgePaths = [
        'projects/hallowed-ground',
        'projects/hallowed-ground-battlefield-tours',
        'product/hallowed-ground',
        'product/hallowed-ground-battlefield-tours',
        'shop/hallowed-ground',
    ];

    $legacyTocguidePaths = [
        'projects/tocflow',
        'product/tocflow',
        'shop/tocflow',
        'products/tocflow',
    ];

    if (in_array($requestPath, $legacyWalkridgePaths, true)) {
        $target = mh_concept_page_url('walkridge');
        $query = (string) (parse_url($uri, PHP_URL_QUERY) ?? '');
        if ($query !== '') {
            $target .= (str_contains($target, '?') ? '&' : '?').$query;
        }
        wp_safe_redirect($target, 301);
        exit;
    }

    if (in_array($requestPath, $legacyTocguidePaths, true)) {
        $target = mh_concept_page_url('tocguide');
        $query = (string) (parse_url($uri, PHP_URL_QUERY) ?? '');
        if ($query !== '') {
            $target .= (str_contains($target, '?') ? '&' : '?').$query;
        }
        wp_safe_redirect($target, 301);
        exit;
    }

    if (! in_array($requestPath, $legacyPaths, true)) {
        return;
    }

    $target = mh_concept_page_url('acreline');

    $query = (string) (parse_url($uri, PHP_URL_QUERY) ?? '');
    if ($query !== '') {
        $target .= (str_contains($target, '?') ? '&' : '?').$query;
    }

    wp_safe_redirect($target, 301);
    exit;
}

// Catalog reseed hooks (the project CPT may still exist on older DBs).
add_action('init', __NAMESPACE__.'\\mh_apply_product_catalog_v5', 40);
add_action('init', __NAMESPACE__.'\\mh_apply_product_catalog_v6', 41);
add_action('init', __NAMESPACE__.'\\mh_apply_product_catalog_v7', 42);
add_action('init', __NAMESPACE__.'\\mh_apply_product_catalog_v8', 43);
add_action('init', __NAMESPACE__.'\\mh_apply_product_catalog_v9', 44);
add_action('init', __NAMESPACE__.'\\mh_apply_product_catalog_v10', 45);
add_action('init', __NAMESPACE__.'\\mh_apply_product_catalog_v11', 46);
add_action('init', __NAMESPACE__.'\\mh_apply_product_catalog_v12', 46);
add_action('init', __NAMESPACE__.'\\mh_apply_product_catalog_v13', 46);
add_action('init', __NAMESPACE__.'\\mh_apply_product_catalog_v14', 46);
add_action('init', __NAMESPACE__.'\\mh_apply_product_catalog_v15', 46);
add_action('init', __NAMESPACE__.'\\mh_apply_product_catalog_v16', 46);
add_action('init', __NAMESPACE__.'\\mh_apply_product_catalog_v17', 46);
add_action('init', __NAMESPACE__.'\\mh_apply_product_catalog_v18', 46);
add_action('init', __NAMESPACE__.'\\mh_apply_product_catalog_v19', 46);
add_action('init', __NAMESPACE__.'\\mh_apply_product_catalog_v20', 46);
add_action('init', __NAMESPACE__.'\\mh_apply_product_catalog_v21', 46);
add_action('init', __NAMESPACE__.'\\mh_apply_product_catalog_v22', 46);
add_action('init', __NAMESPACE__.'\\mh_apply_product_catalog_v23', 47);
add_action('init', __NAMESPACE__.'\\mh_apply_product_catalog_v24', 48);
add_action('init', __NAMESPACE__.'\\mh_apply_product_catalog_v25', 48);
add_action('init', __NAMESPACE__.'\\mh_apply_product_catalog_v26', 48);
add_action('init', __NAMESPACE__.'\\mh_apply_product_catalog_v27', 48);
add_action('init', __NAMESPACE__.'\\mh_apply_product_catalog_v29', 48);
add_action('init', __NAMESPACE__.'\\mh_add_product_type_rewrites', 11);
add_filter('post_type_link', __NAMESPACE__.'\\mh_filter_product_type_permalink', 10, 2);
add_action('init', __NAMESPACE__.'\\mh_maybe_flush_concept_rewrites', 99);
add_action('wp', __NAMESPACE__.'\\mh_redirect_acreline_legacy_paths', 1);
add_action('template_redirect', __NAMESPACE__.'\\mh_redirect_legacy_concept_urls', 0);
add_action('template_redirect', __NAMESPACE__.'\\mh_redirect_legacy_product_urls', 1);
add_action('template_redirect', __NAMESPACE__.'\\mh_redirect_wrong_product_prefix', 5);
add_action('template_redirect', __NAMESPACE__.'\\mh_gate_concept_page_access');
