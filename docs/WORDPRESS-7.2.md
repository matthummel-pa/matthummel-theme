# WordPress 7.2 "Vince"

Source: <https://wordpress.org/news/2026/12/vince/> (released December 8, 2026).
Theme version that added this note: 3.73.0.

The release name is unrelated to the theme's "Vince treatment" (`resources/css/vince.css`, 3.67.0), which is a visual style named after the 7.2 release graphics. Nothing in 7.2 changes how that style renders.

## What 7.2 adds, and where the theme stands

| 7.2 change | Theme status |
| --- | --- |
| New default theme **Ipsum** (minimal; patterns, style variations) | Not adopted on purpose. The Vince treatment stays the design. Revisit only if Matt asks for an Ipsum-style variation. |
| Random redirects: `/random/` (base set in Permalink Settings) and `/?random`, optionally by category, tag or author | 404 page links to `/?random` (**Surprise me**, `rel="nofollow"`) only when `wp_is_random_content_redirect_enabled()` is true. Custom post types opt in with `randomable` in `register_post_type()`; the Project post type (`app/portfolio.php`) does not set it, so projects are never picked. Turn the feature off with the `wp_enable_random_content_redirect` filter (flush rewrite rules after). |
| Form styling in Global Styles (inputs, selects, buttons) | Not used. The theme styles forms in CSS (`site-extras.css`, `studio.css`), and this is a classic Blade theme with a slim `theme.json`. |
| Gradient text, text shadow, duotone editing, gallery grid toggle, swipe on mobile galleries | Editor features. Available to authors where the block supports them; no theme work. |
| State-aware block styling, responsive custom block controls | Not needed by the Summary box block today. Check when adding new custom blocks. |
| Entity Fields and Entity Actions APIs, Abilities API, Interactivity API, HTML API | No theme code depends on them. |
| PHP 8.6 support | Theme requires PHP 8.3 and sets no upper bound. Run `composer analyse` on 8.6 when the host offers it. |
| Accessibility: forced-colors focus, reduced-motion in Ipsum | The theme already has `forced-colors: active` rules (`studio.css`) and `prefers-reduced-motion` rules across its CSS files. |
| Admin menu and bar use inline SVG, not Dashicons glyphs | The Projects menu (`menu_icon => 'dashicons-portfolio'`, `app/portfolio.php`) and Hummel Ops (`dashicons-controls`, `app/modules/hummel-ops/hummel-ops.php`) use Dashicons names, which core still maps. `hummel-ops/assets/admin.css` styles `.dashicons` inside its own screen, not the menu. Look at both menu icons in wp-admin once. |
| Cross-origin isolation: `wp_start_cross_origin_isolation_output_buffer()` and `wp_add_crossorigin_attributes()` deprecated | Not used anywhere in the theme. |
| jQuery Migrate 3.6.0 (jQuery 4 is not in 7.2; tentatively 7.3) | The theme's jQuery use is small: `app/featured-image.php` (inline script on `jquery-core`) and `app/rank-math-fields.php` (`jquery` dependency). Test both in the 7.3 beta. |
| Editor: `__experimentalGroup` removed from `InspectorControls`; Emotion to SCSS Modules; Animate, Divider, Elevation, ResponsiveWrapper, Scrollable, Surface, Tip, ZStack deprecated (removal 7.4) | Not used in `resources/js`, `resources/blocks` or `resources/custom-blocks`. |
| REST: comments `status` is an array; revisions return only revisioned meta; `rest_allowed_cors_methods` filter | The theme does not alter those requests. |
| Interactivity API: `data-wp-ignore` removed | Not used. |
| Database: `NO_BACKSLASH_ESCAPES` disabled for the WordPress session | No theme impact. |
| Text shadow presets (`settings.typography.textShadowPresets`) | Not defined; core's Light and Strong presets apply to Paragraph and Heading. |
| Notes emoji reactions, admin script and style splitting | Admin only. No theme impact. |

## Checks before release

- `composer analyse` and `vendor/bin/pint --test` pass.
- `/?random` redirects to a published post on the local site, and the 404 link disappears when the filter returns false.
- Sources: the announcement above and the [7.2 Field Guide](https://make.wordpress.org/core/2026/11/20/wordpress-7-2-field-guide/). Individual developer notes were not read.
