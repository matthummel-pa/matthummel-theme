# WordPress 7.2 "Vince"

Source: <https://wordpress.org/news/2026/12/vince/> (released December 8, 2026).
Theme version that added this note: 3.73.0.

The release name is unrelated to the theme's "Vince treatment" (`resources/css/vince.css`, 3.67.0), which is a visual style named after the 7.2 release graphics. Nothing in 7.2 changes how that style renders.

## What 7.2 adds, and where the theme stands

| 7.2 change | Theme status |
| --- | --- |
| New default theme **Ipsum** (minimal; patterns, style variations) | Not adopted on purpose. The Vince treatment stays the design. Revisit only if Matt asks for an Ipsum-style variation. |
| `/?random` endpoint (optionally filtered by category, tag or author) | 404 page links to it (**Surprise me**, `rel="nofollow"`). Custom post types opt in through the query hooks; none do today. |
| Form styling in Global Styles (inputs, selects, buttons) | Not used. The theme styles forms in CSS (`site-extras.css`, `studio.css`), and this is a classic Blade theme with a slim `theme.json`. |
| Gradient text, text shadow, duotone editing, gallery grid toggle, swipe on mobile galleries | Editor features. Available to authors where the block supports them; no theme work. |
| State-aware block styling, responsive custom block controls | Not needed by the Summary box block today. Check when adding new custom blocks. |
| Entity Fields and Entity Actions APIs, Abilities API, Interactivity API, HTML API | No theme code depends on them. |
| PHP 8.6 support | Theme requires PHP 8.3 and sets no upper bound. Run `composer analyse` on 8.6 when the host offers it. |
| Accessibility: forced-colors focus, reduced-motion in Ipsum | The theme already has `forced-colors: active` rules (`studio.css`) and `prefers-reduced-motion` rules across its CSS files. |
| Admin icon refresh, Notes emoji reactions, admin script and style splitting | Admin only. No theme impact. |

## Checks before release

- `composer analyse` and `vendor/bin/pint --test` pass.
- `/?random` redirects to a published post on the local site.
- Details beyond the announcement are in the 7.2 Field Guide, which this note does not cover.
