<?php

/**
 * Theme setup.
 */

namespace App;

defined('ABSPATH') || exit;

use Illuminate\Support\Facades\Vite;

/**
 * Inject styles into the block editor.
 *
 * @return array
 */
add_filter('block_editor_settings_all', function ($settings) {
    $style = Vite::asset('resources/css/editor.css');

    $settings['styles'][] = [
        'css' => "@import url('{$style}')",
    ];

    return $settings;
});

/**
 * Inject scripts into the block editor.
 *
 * @return void
 */
add_action('admin_head', function () {
    if (! get_current_screen()?->is_block_editor()) {
        return;
    }

    if (! Vite::isRunningHot()) {
        $dependencies = json_decode(Vite::content('editor.deps.json'), true);

        if (is_array($dependencies)) {
            foreach ($dependencies as $dependency) {
                if (! wp_script_is($dependency)) {
                    wp_enqueue_script($dependency);
                }
            }
        }
    }
    echo Vite::withEntryPoints([
        'resources/js/editor.js',
    ])->toHtml();
});

/**
 * Use the generated theme.json file.
 *
 * @return string
 */
add_filter('theme_file_path', function ($path, $file) {
    return $file === 'theme.json'
        ? public_path('build/assets/theme.json')
        : $path;
}, 10, 2);

/**
 * Register the initial theme setup.
 *
 * @return void
 */
add_action('after_setup_theme', function () {
    /**
     * Disable full-site editing support.
     *
     * @link https://wptavern.com/gutenberg-10-5-embeds-pdfs-adds-verse-block-color-options-and-introduces-new-patterns
     */
    remove_theme_support('block-templates');

    /**
     * Register the navigation menus.
     *
     * @link https://developer.wordpress.org/reference/functions/register_nav_menus/
     */
    register_nav_menus([
        'primary_navigation' => __('Primary Navigation', 'sage'),
        'footer_navigation' => __('Footer Navigation', 'sage'),
        'footer_bottom_navigation' => __('Footer Bottom Navigation', 'sage'),
    ]);

    /**
     * Disable the default block patterns.
     *
     * @link https://developer.wordpress.org/block-editor/developers/themes/theme-support/#disabling-the-default-block-patterns
     */
    remove_theme_support('core-block-patterns');
    add_filter('should_load_remote_block_patterns', '__return_false');
    add_filter('should_load_separate_core_block_assets', '__return_true');

    /**
     * Enable plugins to manage the document title.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#title-tag
     */
    add_theme_support('title-tag');
    add_theme_support('automatic-feed-links');

    /**
     * Enable post thumbnail support.
     *
     * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
     */
    add_theme_support('post-thumbnails');

    /**
     * Enable responsive embed support.
     *
     * @link https://developer.wordpress.org/block-editor/how-to-guides/themes/theme-support/#responsive-embedded-content
     */
    add_theme_support('responsive-embeds');

    /**
     * Enable HTML5 markup support.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#html5
     */
    add_theme_support('html5', [
        'caption',
        'comment-form',
        'comment-list',
        'gallery',
        'search-form',
        'script',
        'style',
    ]);

    /**
     * Enable selective refresh for widgets in customizer.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#customize-selective-refresh-widgets
     */
    add_theme_support('customize-selective-refresh-widgets');
}, 20);

/**
 * Register the theme sidebars.
 *
 * @return void
 */
add_action('widgets_init', function () {
    $config = [
        'before_widget' => '<section class="widget %1$s %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ];

    register_sidebar([
        'name' => __('Primary', 'sage'),
        'id' => 'sidebar-primary',
    ] + $config);

    // Footer columns (3.7.11). While an area is empty, its column falls back to
    // the theme's own output, see resources/views/sections/footer.blade.php.
    $footerConfig = [
        'before_widget' => '<div class="footer-widget %1$s %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h2 class="footer-nav-label">',
        'after_title' => '</h2>',
    ];

    $footerAreas = [
        'footer-about' => [
            __('Footer: About', 'sage'),
            __('Blurb under your name. The name, availability badge and social icons stay in the theme.', 'sage'),
        ],
        'footer-links' => [
            __('Footer: Site links', 'sage'),
            __('Replaces the Site link column. Use a Heading (class footer-nav-label) and a List (class footer-nav footer-nav--split).', 'sage'),
        ],
        'footer-updates' => [
            __('Footer: Updates (Hostinger Reach)', 'sage'),
            __('Optional signup column. Add a heading, a short line and your Hostinger Reach form. Leave empty to hide the column.', 'sage'),
        ],
        'footer-legal' => [
            __('Footer: Bottom bar', 'sage'),
            __('Replaces the legal links and "Built with" line. The copyright line stays in the theme.', 'sage'),
        ],
    ];

    foreach ($footerAreas as $id => [$name, $description]) {
        register_sidebar([
            'name' => $name,
            'id' => $id,
            'description' => $description,
        ] + $footerConfig);
    }
});

/**
 * Local hostnames that may override home/siteurl. Never includes production.
 *
 * @return list<string>
 */
function mh_local_dev_hosts(): array
{
    return [
        'matthummel-theme.local',
        'localhost',
        '127.0.0.1',
    ];
}

/**
 * Public URL for this request when it is a local-dev host, otherwise null.
 */
function mh_local_dev_public_url(): ?string
{
    $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    if ($host === '') {
        return null;
    }

    $name = explode(':', $host, 2)[0];
    if (! in_array($name, mh_local_dev_hosts(), true)) {
        return null;
    }

    $https = (! empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ((string) ($_SERVER['SERVER_PORT'] ?? '') === '443');
    $scheme = $https ? 'https' : 'http';

    return $scheme.'://'.$host;
}

add_filter('option_home', function ($value) {
    return mh_local_dev_public_url() ?? $value;
});

add_filter('option_siteurl', function ($value) {
    return mh_local_dev_public_url() ?? $value;
});

/**
 * Optional booking link. Empty hides the button.
 */
function mh_booking_url(): string
{
    if (! function_exists('get_theme_mod')) {
        return '';
    }

    return mh_sanitize_booking_url(get_theme_mod('mh_booking_url', ''));
}

function mh_sanitize_booking_url(mixed $value): string
{
    $value = is_string($value) ? trim(wp_unslash($value)) : '';
    if ($value === '') {
        return '';
    }

    $url = esc_url_raw($value);
    if ($url === '' || wp_http_validate_url($url) === false) {
        return '';
    }

    return $url;
}

/**
 * Privacy policy URL from the WordPress setting, then the theme template, then /privacy/.
 */
function mh_privacy_policy_url(): string
{
    if (function_exists('get_privacy_policy_url')) {
        $fromSetting = get_privacy_policy_url();
        if ($fromSetting !== '') {
            return $fromSetting;
        }
    }

    return mh_published_page_url('template-privacy.blade.php', 'privacy');
}

/**
 * Terms URL from the theme template, then /terms/.
 */
function mh_terms_url(): string
{
    return mh_published_page_url('template-terms.blade.php', 'terms');
}

/**
 * Permalink for a published page chosen by template file, then by slug.
 */
function mh_published_page_url(string $template, string $slug): string
{
    static $cache = [];

    $key = $template.'|'.$slug;
    if (isset($cache[$key])) {
        return $cache[$key];
    }

    $byTemplate = get_posts([
        'post_type' => 'page',
        'post_status' => 'publish',
        'posts_per_page' => 1,
        'no_found_rows' => true,
        'orderby' => 'ID',
        'order' => 'ASC',
        'suppress_filters' => true,
        'meta_key' => '_wp_page_template',
        'meta_value' => $template,
    ]);
    $url = mh_permalink_from_posts($byTemplate);
    if ($url === '') {
        $page = get_page_by_path(sanitize_title($slug));
        if ($page instanceof \WP_Post && $page->post_status === 'publish') {
            $url = get_permalink($page) ?: '';
        }
    }
    if ($url === '') {
        $url = home_url('/'.sanitize_title($slug).'/');
    }

    $cache[$key] = $url;

    return $url;
}

/**
 * @param  list<\WP_Post>|array<int, mixed>  $posts
 */
function mh_permalink_from_posts(array $posts): string
{
    $page = $posts[0] ?? null;
    if (! $page instanceof \WP_Post) {
        return '';
    }

    return get_permalink($page) ?: '';
}

/**
 * Google Tag Manager container. Every tag (GA4 included) loads through it; see .claude/rules/gtm-ga4-analytics.md.
 * Admins are skipped so their visits stay out of the data. Filter `mh_gtm_container_id` to change or disable (empty string).
 */
const MH_CONSENT_REGIONS = ['AT', 'BE', 'BG', 'HR', 'CY', 'CZ', 'DK', 'EE', 'FI', 'FR', 'DE', 'GR', 'HU', 'IE', 'IT', 'LV', 'LT', 'LU', 'MT', 'NL', 'PL', 'PT', 'RO', 'SK', 'SI', 'ES', 'SE', 'IS', 'LI', 'NO', 'GB', 'CH'];

/**
 * Placeholder switch for Google Ads. Off until the Ads account and its Tag Manager tags exist (docs/gtm/google-ads-setup.md).
 * Return true from the `mh_google_ads_enabled` filter to grant ad consent outside the consent regions and word the banner for ads.
 */
function mh_google_ads_enabled(): bool
{
    return (bool) apply_filters('mh_google_ads_enabled', false);
}

function mh_gtm_container_id(): string
{
    if (current_user_can('manage_options')) {
        return '';
    }

    return (string) apply_filters('mh_gtm_container_id', 'GTM-5H3KSG9X');
}

/**
 * Consent Mode v2 defaults first: analytics granted everywhere except the EEA, the UK and Switzerland (denied there until the visitor says yes); ads denied everywhere unless mh_google_ads_enabled() is on, then the container snippet. The marks keep LiteSpeed from delaying either script.
 */
add_action('wp_head', function (): void {
    $id = mh_gtm_container_id();
    if ($id === '') {
        return;
    }

    $ads = mh_google_ads_enabled() ? 'granted' : 'denied';
    $adsUpdate = $ads === 'granted' ? ',ad_storage:v,ad_user_data:v,ad_personalization:v' : '';
    $js = 'window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}
'
        ."gtag('consent','default',{ad_storage:'".$ads."',ad_user_data:'".$ads."',ad_personalization:'".$ads."',analytics_storage:'granted'});
"
        ."gtag('consent','default',{ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied',analytics_storage:'denied',region:".wp_json_encode(MH_CONSENT_REGIONS).',wait_for_update:500});
'
        ."try{var c=localStorage.getItem('mh-consent');if(c){var v=c==='granted'?'granted':'denied';gtag('consent','update',{analytics_storage:v".$adsUpdate.'})}}catch(e){}
'
        ."(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s);j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',".wp_json_encode($id).');';

    wp_print_inline_script_tag($js, ['data-no-optimize' => '1', 'data-no-defer' => '1', 'data-cfasync' => 'false']);
}, 1);

add_action('wp_body_open', function (): void {
    $id = mh_gtm_container_id();
    if ($id === '') {
        return;
    }

    printf(
        '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=%s" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>'."\n",
        esc_attr($id)
    );
});
