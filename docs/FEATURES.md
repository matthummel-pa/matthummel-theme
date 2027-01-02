# Feature log

What the 3.x Sage theme does, and where it lives.

WooCommerce was removed in 3.12 and 3.13. Checkout is Freemius on the product page, and the shop listing is `template-shop.blade.php`. Notes below about the WooCommerce cart, checkout, My Account desk, shop archive and download delivery were removed with the code.

Freemius checkout colors live in `resources/css/freemius-checkout.css` (navy `#0d2e57`, blue `#2563eb`, a blue–teal–green stripe, Inter, IBM Plex, `html.mh-dark`). Text, buttons, fields, and links stay readable in the light checkout and in dark mode (3.58.4). Freemius loads that file by URL. It is not imported into `app.css`. The Payment recovery template (`template-payment-recovery.blade.php`) is the page for failed-payment emails and prints `https://checkout.freemius.com/js/v1/` when the page body does not already include it.

## Newsletter form block (3.99.0)

- `matthummel/newsletter-form` (`resources/blocks/newsletter-form/`, `resources/views/blocks/newsletter-form.blade.php`) prints the Mailchimp form. Settings: email only or profile, button text, small print, and a link to the profile form. The `.mhmc` styles and submit script still come from the footer widget (`docs/MAILCHIMP.md`).

## Cobble & Candle sales page in the site design (3.98.0)

- Template **Cobble & Candle sales page** (`template-cc-page.blade.php`): a block page in the site's own design plus Product data. The stand-alone landing template it replaced was removed in 3.100.0.
- `mh_product_landing_templates()` lists the templates whose page takes over a product's old URLs.
- `resources/js/sales-page.js` adds the `cta_click` and `demo_view` attributes to the page's core buttons and sends `cc_video_play` on the first play.

## Cobble & Candle plans page and video (3.93.0)

- A plans page for Cobble & Candle: a child page with the slug `plans` on the **Block page** template, in the site's own design (3.95.0). Once it is published, every "See plans" button and the Pricing link on the landing page go there. Without it they go to the plans section. The Cobble & Candle pricing block shows the site's plan picker on regular pages. On the sales page its "Get plan" buttons go to the plans page.
- A 91-second product video (`resources/images/products/cobbleandcandle/video/`), shown with the core Video block. Nothing downloads until a visitor presses play, and the first play sends `cc_video_play`.
- New pictures for 1.14.1: the five styles together, and Tonight's Menu. The style cards fit five in a row.
- Code: `mh_cc_plans_page_id()` in `app/concept-pages.php`, `resources/views/template-cc-page.blade.php`, `resources/js/sales-page.js`.

## Swiss scale layer

- White canvas, navy ink, hairline rules. Boxes, tints, rounded corners and lime button fills are gone.
- Much larger headlines, numbered sections with a sticky left track, and a facts row under page titles.
- Product images show in monochrome until hover, with figure captions.
- A ticker with location, time and availability, and a Show grid control in the footer.

## Design A: quiet, one loud accent

- New look across the site: solid ink headings, one lime accent, hairline rows, flat cards, and a navy closing band.
- Inner pages: left-aligned heroes with breadcrumbs and eyebrows, two-column service rows, "Built with" on project rows, and a journal grid with the newest post large.
- Lime marker under key words in a page H1 (the editor's Highlight).
- Fixed: journal category labels and related-post excerpts showed HTML entities as text.
- Removed about 59 KB of unused selectors from older stylesheets.


## Compact headers and less clutter (3.90.0)

- Inner and article headers are plain titles on white with no badge. Home keeps its hero.
- Article share buttons are only at the end. The sidebar is the summary and popular posts.
- Section line drawings and the small labels above section headings are hidden (CSS in `labs-refresh.css`).
- Project cards show one tag and one link. The Projects grid has no search, sort, view or tool filters.
- Journal cards are two across with no "Read more", code badge or updated date. No sort, view or feed tools.
- The Support page opens with a product picker.
- Support lists every product with `for_sale` or a `freemius` entry in the catalog.
- Product guides (`app/support-docs.php`): `mh_docs_sources()` maps a product to a public repository (Markdown or HTML). A source with `files`/`dirs` publishes only those, so internal notes stay out. WP-Cron (`mh_docs_sync`, hourly) compares file hashes and writes child pages of Support using `template-support-doc.blade.php`. A removed file becomes a draft. Edits made in WordPress are overwritten. Since 3.99.0 the HTML is saved as core blocks (`mh_docs_to_blocks()`), and a guide with no featured image takes its hub page's. Raise `MH_DOCS_RENDERER` when the output changes, so the next sync rewrites every guide. Run by hand with `wp mh docs-sync [--force]`. Uses `league/commonmark`.

## "On this page" bar (off since 3.89.0)

`partials/page-nav.blade.php` renders nothing, so no page shows the bar. Older notes below describe how it worked.

## Download dialog and PageSpeed scores (3.85.0)

- `App\mh_download_dialog_attrs()` (`app/shop.php`) adds `data-download-*` attributes to a free download link and queues `partials/download-dialog.blade.php` once in `wp_footer`, so the dialog prints only on pages with a download. `resources/js/download-dialog.js` opens it on click without stopping the download.
- Catalog `free_edition.installer_url` (https only) shows the installer link; `free_edition.newsletter_tag` (numeric Mailchimp tag ID) tags dialog signups. Both are empty for Acreline until the installer ships and the tag ID is known.
- `App\mh_newsletter_form()` holds the Mailchimp hosted-form host and IDs (the same public values as the footer form). Filter: `mh/newsletter_form`. The dialog submits by JSONP like the footer script and falls back to a normal submit in a new tab.
- `App\mh_project_pagespeed()` reads the catalog's `pagespeed` entry (`url`, `tested`, `report`, and `mobile`/`desktop` scores for performance, accessibility, best_practices, seo, whole numbers 0–100). `partials/project-pagespeed.blade.php` renders it after "What you get" on the product page. Re-run PageSpeed Insights and update the numbers and date in the JSON when the demo changes.

## Acreline screenshots (3.84.0)

- `resources/images/products/acreline/` holds new 1280 × 800 stills from https://acreline.matthummel.com/ (19 Dec 2026), copied from `wp-acreline` `docs/marketplace/screenshots/shop/`. `featured.webp` is 1400 × 875.
- Catalog refresh `mh_product_catalog_v27` (`app/concept-pages.php`) upserts only TOCguide: version 1.8.0, WordPress 6.6+, new screenshots.
- Catalog refresh `mh_product_catalog_v25` (`app/concept-pages.php`) upserts only Acreline: version 1.5.14, 32 blocks, factual captions.
- `App\mh_project_free_edition_url()` (`app/shop.php`) reads a product's `free_edition` from the catalog and returns the GitHub release asset URL only when a cached `wp_remote_head` finds it (transient `mh_free_edition_{md5}`). `mh_shop_items()` uses it as the card's download when there is no Freemius plan yet, or as `free_edition_url` beside "Choose a plan". `content-single-project.blade.php` shows the same button in the hero.
- WalkRidge sells the same way since `mh_product_catalog_v28`. Its `free_edition.release` is a version tag (`v1.10.0`), because that repo has no `theme-latest` release.
- Acreline sells through Freemius like Cobble & Candle: catalog `freemius` (store, product, paid plan id, public key, three tiers). With a `freemius` entry and a `free_edition`, cards and project pages show **Buy now** and **Download for free**; `mh_apply_product_catalog_v26` refreshes the stored price (3.85.5).
- Labs look (3.86.0): `resources/css/labs-refresh.css` loads last in `app.css`. It holds the contrast tokens, section gap, the 1920px wide frame (`--wide-max`, `--wide-gutter`, scoped to `.main` and the footer), the shared button shape, table styling, and brand colors for `.soc-link`, `.post-share-btn` and skill icons (per-icon `--bi` ink, `--bb` fill, `--bf` glyph). studio.css forces `.soc-link` to navy with `!important`, so those rules use `!important` and `:not(#mh-none)`.

## Journal topics, Labs and project stories (3.83.0)

- `App\mh_journal_filter_categories()` (`app/filters.php`) feeds the Journal topic pills and the post sidebar. It lists categories with at least one published, indexable post, skips `dev-to`, `archived` and `uncategorized`, and caches counts in a transient keyed by a generation token (`mh_journal_filter_cats_{token}`; every flush writes a new UUID to the `mh_journal_filter_cats_ver` option when a post, its categories, or its `rank_math_robots` meta change). Empty categories stay hidden until their first post goes live; Rank Math's "Noindex Empty Category and Tag Archives" keeps their archives out of search.
- `matthummel/lab-card` (`resources/blocks/lab-card`, `resources/views/blocks/lab-card.blade.php`): a data block for the Labs page. Sidebar fields: name, summary, status, stack (comma-separated), what I'm testing, demo, GitHub and Journal URLs. Put cards in a Group block set to Grid.
- Project browser cards (Projects page) print `card_problem`, `card_built` and `journal_path` from `resources/data/product-catalog.json`. Only shipped work goes on Projects; experiments go on Labs.

## Editor’s notes (3.72.0 Summary box)

- Custom blocks live in `resources/custom-blocks/`, one folder each (see its README).
- Summary box: **Fill from the post headings** lists each H2 as a jump link; **Include H3 subheadings** adds H3s. A heading reading "At a glance" is skipped. With no headings to list, the box shows its typed points.

## Editor’s notes (3.69.1 type scale)

- Type scale lives in `resources/css/vince.css` under "Typography pass": hero and page h1 `clamp(2.25rem, 1.55rem + 3vw, 3.75rem)`, section h2 `clamp(1.75rem, 1.35rem + 1.9vw, 3rem)`. Keep the h1 larger than any h2 on the page.
- Body text in sections and FAQ answers is capped at `70ch`. Labels and pills do not go under `.8125rem`.
- Procedural files in `app/`, plus `functions.php`, `index.php`, `comments.php` and `mu-plugins/`, start with `defined('ABSPATH') || exit;`. Autoloaded classes in `app/Providers` and `app/View` do not, because Composer scripts load outside WordPress.

## Editor’s notes (3.69.0 navbar)

- Header and main navigation styles are in `resources/css/vince.css` under "Navbar and main navigation". Desktop links mark hover, focus and the current page with a gradient rule (`a::after`), not a filled block. The sliding indicator from `nav-indicator.js` is hidden in the header; the "On this page" pills still use it.
- The mobile menu numbers its rows with a CSS counter, so adding or reordering menu items in wp-admin renumbers them.

## Editor’s notes (3.68.0 light heroes)

- Heroes (`.h-hero`, `.page-header`, `.post-hero`) are light: white-to-`#f4f7fb` background, dark text, no dot grid, glow or faded photo. Styles are in `resources/css/vince.css` under "Light heroes".
- The header prints `is-scrolled` in its markup and `resources/js/brand-ui.js` keeps it on, so the header is always the light bar. Rules for `.site-header:not(.is-scrolled)` no longer apply.
- Notes further down about navy or photo heroes, the dot grid and `.page-header__media` describe versions before 3.68.0.

## Editor’s notes (3.67.0 Vince treatment)

- One palette: blue, cyan and lime. The `--violet-*` tokens still exist but hold blues, so do not reach for violet in new styles.
- Shared card frame, tinted alternate bands, mono tag pills and the small-control focus ring live in `resources/css/vince.css`, loaded last. A section with `pf-section--navy` keeps its navy background and is skipped by the tinted bands.
- The footer signup form (`.footer-follow`, `.mhmc`) and the legal row use dark gray text and the accent blue for links. Mobile menu rows (`.mh-popout-menu a`) turn white-on-blue on hover and focus (3.67.1).
- The Mailchimp form (`.mhmc`), signup card (`.mhmc--card`) and popup (`dialog.mhmc-pop`) are light since 3.68.1: `resources/css/vince.css` re-points the widget's `--mc-*` variables and restyles fields, chips and the popup. The widget's own inline styles are still navy, so the theme rules are what make it light. The popup markup sits inside the footer, so footer text rules exclude `.mhmc-pop`.
- Stand-alone links in the footer, legal row, sidebar topics, author bio and hero facts are 28px tall. The footer is a light surface: focus rings there use `--color-accent`, not cyan.

## Editor’s notes (3.66.0 post pages)

- Light only since 3.66.0. Notes further down this file about `html.mh-dark`, the header toggle, or "dark is the default" describe versions before 3.66.0. The old rules are in `docs/archive/dark-mode-3.65.css`.
- One contact CTA per post: end the post body with a single `Say hello` link to `/contact/`. A post with no such link gets the end card instead. Nothing else on the post page links to Contact except the site menus.
- The post body styles itself from normal blocks. Name the summary heading "At a glance" to get the summary card, and name the FAQ heading "Questions about …" or "FAQ" to get Q badges on its H3s. Tables and Image blocks become cards on their own.
- Post graphics: rules in `.claude/rules/journal-graphics.md`, generator in `.claude/skills/post-graphics/`.

## Editor’s notes (3.65.0 home hero and section drawings)

- Home hero drawing: Pages → Home → Page hero block → sidebar → Background → "Calm gradient + desk drawing (Home layout)". The drawing is theme artwork (`resources/views/partials/hero-stack.blade.php`); the words stay in the block.
- Section drawings: select a Section block → sidebar → Drawing. Auto follows the anchor (`inside`, `journal-posts`, `newsletter`, `uses`, `write`, `now`, `questions` everywhere; `story`, `build`, `work`, `resume`, `code` on About only). Any picked drawing works on any page. Drawings hide under 900px.
- Fonts: `resources/css/fonts.css` and `resources/fonts/`. `App\mh_font_stylesheet()` still returns the Google Fonts URL but nothing prints it.

## Editor’s notes (Live site check block)

- `matthummel/site-check` is a data block: `resources/blocks/site-check/block.json`, view `resources/views/blocks/site-check.blade.php`, styles at the end of `resources/css/site-extras.css`. Logic is in `app/blocks.php`: `mh_site_check_run()` runs the checks, `mh_site_check_results()` returns the stored copy, `mh_robots_blocks_agent()` reads robots.txt.
- Results live in the `mh_site_check` option (not autoloaded). Rendering the block books the `twicedaily` cron event `mh_site_check_refresh`; no visitor waits on the HTTP requests. Until the first run finishes the block says the first check is running. To run it now: `wp cron event run mh_site_check_refresh`.
- The checks request the home page, `robots.txt` and the sitemap with a 6 second timeout, using an OAI-SearchBot user agent. A request that fails shows "Not checked", never a false pass or fail.
- Pages that show the block are remembered in `mh_site_check_pages`. After each run the theme fires `litespeed_purge_post` for them so the cached page picks up the new result.

## Editor’s notes (3.60.0 Mailchimp newsletter)

- `app/mailchimp-share.php` adds a **Mailchimp newsletter** meta box to the journal post editor. Create draft → Send me a test → Send to subscribers, each a separate click. The theme never sends on publish or save. Sending needs `publish_posts`, a confirmation, and a ready Mailchimp send checklist, and is blocked a second time by `_mh_mailchimp_sending` / `_mh_mailchimp_sent_at` post meta.
- Credentials are `wp-config.php` constants only (`MH_MAILCHIMP_API_KEY` ending in the data center such as `-us12`, `MH_MAILCHIMP_LIST_ID`). No Customizer field, no option, nothing in the repo. The site's own signup form is still Hostinger Reach (3.7.15); this box only sends to the Mailchimp audience.
- The email HTML is built in `mh_mailchimp_email_html()` (table layout, inline styles, one button). Filters: `mh/mailchimp_from_name`, `mh/mailchimp_reply_to`, `mh/mailchimp_button_label`.

## Editor’s notes (3.57.0 motion pass)

- `resources/css/motion.css` is the motion layer and is imported in `app.css` just before `polish.css`. Add new transitions there rather than in portfolio.css/studio.css. Transform and opacity only; the FAQ `block-size` tween is the one opt-in exception (`interpolate-size: allow-keywords`). Every rule has a counterpart in the `prefers-reduced-motion` block at the bottom.
- `resources/js/nav-indicator.js` mounts one sliding capsule per rail listed in `RAILS`. To give another rail the effect, add a row (list selector, item selector, active selector, `followHover`) and style `.your-rail .mh-nav-indicator` in motion.css. The rail gets `.has-nav-indicator` so the static active styles can be turned off only when the capsule exists.
- Press states use `--press-scale` (.97). Cards press on `(hover: none)` only.

## Editor’s notes (3.7.15 newsletter is Hostinger Reach)

- The newsletter is the Hostinger Reach plugin, used as it ships. The theme has no list code: `app/newsletter.php` (theme footer list, 3.6.20 to 3.7.14) and `plugins/matthummel-newsletter/` (self-hosted plugin, 3.6.38 to 3.7.14) are gone, with their pack script, workflow, CI step, PHPStan baseline entries, and docs.
- Signup surfaces: the Reach form block in the **Footer: Get updates** widget area (styled by `mh_reach_form_block_html()`, 3.7.13) and in the body of the Get updates page. On staging that page is block-built (Block page template, checked 3.18.4): the hero and the form are blocks, and `template-get-updates.blade.php` only serves a copy of the page that has not been converted. If the plugin is off, `mh_reach_form_fallback()` (`render_block`, `app/blocks.php`, 3.18.4) prints a short message with a Say hello button and an RSS link wherever the form block sits, so the page and the footer are never blank. When the footer widget area is empty, the column prints the label, the lede, and a Sign up link to that page; there is no theme form.
- The end-of-post signup, the `mhn_*` CSS hooks, and the `newsletter_issue` post type special cases (block patterns, SEO panel) are removed. Posts end with the author bio and the Say hello band.
- Copy no longer claims "I keep the address on this site". `upd_lede` and the journal subscribe lede defaults changed; `mh_f_write_subscribe_lede` rewrites the old defaults in `app/bespoke.php`.
- Live data: `wp_mh_newsletter` and the `wp_mhn_*` tables stay on the server until the old plugin is deleted. Export them into Reach first (`docs/INSTALL.md`).

## Editor’s notes (3.7.13 footer Reach form)

- Footer signup is the Hostinger Reach plugin's block in the **Footer: Get updates** widget area. Two modes: a *builder* form (`formBuilderId` set) is `<div data-reach-form>` → cross-origin iframe, unstyleable from the theme; the *classic* form (no builder id) is `form.hostinger-reach-block-subscription-form` posting to `hostinger-reach/v1/contact` via the plugin's `view.js`. Use the classic one.
- `mh_reach_form_block_html()` (`render_block_hostinger-reach/subscription`, `app/blocks.php`) swaps the plugin's button classes for `.btn.mh-reach-submit` in widget areas and on block pages — the same places the theme maps core buttons to `.btn` — and, inside a widget area, adds `.footer-follow__email` to the inputs. Elsewhere the block keeps the plugin's own classes. Keep the `hostinger-reach-block-subscription-form` form class and `.reach-subscription-message`; the plugin script keys on them. Since 3.7.20 `.btn.mh-reach-submit` wears the Get updates pill look (navy fill, brand ring, lime text on hover; last block of `studio.css`). Since 3.7.27 every `.btn`, core button block link, and the search submit wears that pill (last block of `site-extras.css`); outline/ghost keep the ring on the page surface.
- `mh_in_widget_area()` (dynamic_sidebar before/after counts) gates the core-block class filter. Anything that should not restyle footer widgets goes behind it.
- Styles: end of `studio.css` ("Footer signup via Hostinger Reach"). Light-mode footer colors are the violet set, dark is lime on navy, same as the rest of the footer.

## Editor’s notes (3.8.1 home hero code collage)

- The hero block’s `background` attribute has a third value, `collage` (block.json enum: `photo`, `scene`, `collage`). On the Home layout the Blade view prints `partials/hero-collage` in place of `.h-hero__media` + photo, adds `.h-hero--collage`, and forces `.h-hero--center` (the collage is symmetrical; Customize → Home hero → alignment is ignored for it). On the page layout `collage` behaves like `scene`.
- Styles live in `resources/css/hero-collage.css`, imported last by `app.css` so its centred-copy rules win over the hero rounds in `studio.css`. Cards, watermarks, and dots are positioned in percentages of the hero; `.is-optional` cards hide under 1100px and only `--php` and `--today` stay under 760px.
- Colours are the brand tokens (`--blue-*`, `--cyan-300/400`, `--lime-300`) with `color-mix()` for the watermark tints. No new hex beyond the card surface. Headings stay one solid white (3.6.62) — the gradient word from the social cover was not carried over.
- The role paragraph (second, non-lead paragraph) is styled as the mono tagline (uppercase, letter-spaced, cyan rules). Set its text in the editor, e.g. “Code. Ship. Automate.”
- The partial is markup only and `aria-hidden`; the snippets are set dressing, not copy. Do not put real words or links in it.

## Editor’s notes (3.7.0 page blocks)

- A page is "block-built" when it uses the Block page template or has the `_mh_block_page` meta (`App\mh_page_uses_blocks()`). Converted templates render `partials.block-page` for those pages and keep their field markup for the rest.
- A page block is three files: `resources/blocks/<name>/block.json`, `resources/views/blocks/<name>.blade.php`, and an edit component in `resources/js/blocks/page/index.jsx`. Add the slug to the list in `app/blocks.php`. Blocks save only their inner blocks; all wrapper markup is PHP, so changing it never invalidates stored content.
- Reuse existing theme classes in the Blade view (the Card block prints `.about-svc-card`). Do not write a second set of card or button styles for blocks.
- Core blocks get theme classes from the `render_block` filter in `app/blocks.php`, on block pages only. A new mapping goes there and in the `themeClassFor()` table in `resources/js/editor-theme.jsx`, which adds the same classes on the editor canvas.
- Core block styles (every block WordPress ships) live in `resources/css/blocks.css`, loaded last by `app.css` and `editor.css`. Colors are the `--mh-*` tokens at the top of that file (light at `:root`, dark under `html.mh-dark`). Do not restyle a core block in `editor.css`; the canvas reads `blocks.css`.
- The editor canvas follows the visitor's light/dark choice (`mh-theme` in localStorage, dark by default) and has a "Dark mode" item in the options menu. This relies on the iframed canvas (WordPress 6.3+ with API v3 blocks; always on 7.1+): `html.mh-dark` rules apply inside the iframe. Tailwind `@theme` tokens are in `resources/css/theme-tokens.css`, shared by both stylesheets; `vite.config.js` still reads them from `app.css` (compiled, imports inlined) for `theme.json`.
- Data sections (project grid, journal list, GitHub, résumé, contact form) become PHP-rendered blocks in the PR that converts their page. No Custom HTML blocks.
- Converting a page: build markup with the `mh_blocks_*` helpers from the page's saved fields, call `mh_save_page_blocks()`, leave the `mh_f_*` meta in place as the backup.
- Retiring a template: once a converted page is confirmed on live, move its old `template-*.blade.php` to `resources/archive/views/` (outside `resources/views/`, so WordPress stops listing it as a page template) in the next PR. Switch the page to the Block page template in the same conversion, or it loses its template when the file moves. The archive folder is deleted when every page is done.

## Editor’s notes (3.6.62 polish)

- Small type was raised in place across the stylesheets. Do not add sizes under `.8125rem`; card copy is `1rem`.
- Cards have one even border. Do not add a thicker edge on one side; hover is the lift and lime ring in the 3.6.62 block of `studio.css`.
- `resources/js/list-transition.js` animates any list that changes in place: `swapWithMotion(list, mutate, { rich })`. Use `rich: true` for clicks, leave it off for per-keystroke updates.
- Projects filter: every card is in the HTML with `data-cat`; `?cat=` hides the rest server-side and `work-tools.js` does the same in place.
- Journal: the home, archives, and search wrap their results in `[data-journal]` with `data-journal-region` parts (`topics`, `results`, `count`, `sort`). `writing-tools.js` fetches the normal page and swaps those regions. A new journal template needs the same regions and `partials/journal-results`.
- Unused CSS was removed by checking every class against the views, PHP, and JS. `journal-blocks.css`, `product-landing.css`, and `code-blocks.css` were left alone because they style markup typed into posts and products.

## Editor’s notes (3.6.59 contrast and gaps)

- Grid gaps come from three tokens set at the end of `studio.css`: `--card-gap` (cards), `--card-gap-tight` (tiles, rows, button rows) and `--card-gap-roomy` (two-up lists). A new grid picks one of them; do not hard-code a gap.
- In `html.mh-dark` rules, text uses `--color-text` / `--color-text-secondary` / `--color-text-muted` and fills use `--color-surface` or `--color-surface-raised`. Dark text on a bright chip uses `--blue-900`. `--gray-*` is flipped in dark mode, so a dark-scoped rule that names it is almost always wrong.
- Dark-mode cards share one recipe (3.6.60, last blocks of `studio.css`): lime border, lime counts, and lighter copy through scoped `--color-text-secondary` / `--color-text-muted`. A new card class goes in those `:is()` lists.
- Link hover color is the `--color-accent-hover` token. A container that is dark in light mode, or an element that fills on hover, sets the token on itself instead of fighting the global `a:hover` rule.
- Heroes (`.page-header`, `.post-hero`) are dark in both modes. Text inside them needs a light color that is not scoped to `html.mh-dark`.
- Footer links to wp-admin pages go through `\App\mh_is_published_path()` so they cannot ship before the page does.

## Editor’s notes (3.6.51 dark brand)

- Dark is the default. `layouts/app.blade.php` has an inline script that adds `html.mh-dark` before paint unless `localStorage['mh-theme'] === 'light'`. `resources/js/brand-ui.js` owns the switcher (`[data-theme-toggle]` in `sections/header.blade.php`), the `.site-header.is-scrolled` class (scrollY > 24), and the extra `data-reveal` marks; it runs before `initPresenceReveal()` so the existing observer picks them up.
- Dark tokens live under `html.mh-dark` in the last `studio.css` block (canvas `#050d1c`, cards `#0b1b35`, borders `#1c3358`, copy `#c3d0e6`). `--white` is remapped to the card color in dark mode, so anything that must stay white uses the literal `#fff`.
- Header is `position: fixed`; `brand-ui.js` writes the measured header height to `--header-h`, and `body` padding, the heroes, and `.h-page-nav` read it. **Never give `.site-header` or `.site-header-inner` a size that reads `--header-h`** — that feeds the ResizeObserver back on itself and the header grows every frame (3.6.51 hotfix). A new template that does not start with one of those needs its own top spacing.
- Dark-mode surfaces for the About › Code blocks live in `studio.css` (3.6.52). `code-page.css` mixes `--gray-900` for its own dark rules, but the dark skin flips the gray scale, so never build a dark surface from `--gray-*` — mix `--blue-800` / `--violet-900` instead.
- "On this page" sub-nav colors live in **one** block at the end of `studio.css` (3.6.57). Change colors there only; never add another `.h-page-nav__pill` rule earlier in the file — the block has no `!important` and relies on being last.
- Headings are one solid color (3.6.62): white on dark and on heroes, navy on light. The two-tone script and `.hd-accent` are gone; do not put a gradient back on headings.
- Reveal delays go to `data-reveal-delay="6"`. Do not animate `.site-header`, `.h-page-nav`, or anything inside the hero panel.

- The brand layer is the last block in `resources/css/studio.css` (tokens on `:root` / `html.mh-dark`, then component overrides). Change colors there, not in `portfolio.css`. Signal blue is `--blue-500` (#1d6fe0); navy is `--blue-800` / `--blue-900`. Do not reintroduce `#0d2e57` as the accent.
- Heroes: `.page-header` / `.h-hero` carry the dark navy gradient; the photo is `mix-blend-mode: luminosity` at ~50% under `.page-header__wash` (dot grid + two gradients). The panel (`.page-header__panel` / `.h-hero__panel`) has no background, border, or radius — only the blue glow `::before`; headings are white and copy `#c9d9ef`, forced with `!important` on `.page-header__panel` / `.h-hero__panel` descendants because `portfolio.css` sets them at (0,3,0). `.hero-wave` is `display: none` and the hero ends in a 4px blue `::after` edge. Do not restore the white panel or the waves.
- One card treatment: the long selector list under "Cards" in the brand block. Add new card classes there instead of writing a second shadow recipe.
- Footer is navy (`.site-footer` gradient); every footer link color is set in the brand block. Keep `.footer-avail` green.
- `.header-avail__label` shows from 900px (brand block overrides the 1080px rule in `portfolio.css`).

## Editor’s notes (3.6.50 Now joins About)

- `/now/` → `/about/#now` (same `template_redirect` as Hire/Code). The Now section reads `now_h1`, `now_lede`, `now_updated`, `now_items`, `now_life_p1`, `now_posts_empty` as About page fields; defaults in `mh_now_items_defaults()`. `mh_now_updated()` uses About's edit date, then the old Now page. Do not recreate `template-now`, `partials/now-activity`, `partials/now-note`, or `resources/js/now-desk.js`.
- Menu items whose path is `hire`, `code`, `now`, or `uses` are hidden by a `wp_nav_menu_objects` filter (portfolio.php, priority 21; `footer_bottom_navigation` renders via `wp_get_nav_menu_items()` and is not covered); `mh_sync_nav_menus()` no longer seeds them. The items may still exist in Appearance → Menus until Matt deletes them.
- Header: one CTA. Since 3.7.18 it is the **Get updates** pill (`partials/header-updates.blade.php`: mail icon, navy fill, blue→cyan→lime brand ring, → `/get-updates/`) with a hover/chevron preview panel of what a subscriber gets (`resources/js/updates-preview.js`, `aria-expanded`, Escape closes; ≥900px only). It shows for everyone; `.btn-hire` Say hello (→ `/contact/`) is added only while GitHub says not hireable. The mobile menu CTA mirrors it; the footer pill (`.footer-avail`) was removed in 3.7.21. The pulse dot (`partials/avail-mark`) no longer appears in the header or footer; it stays in the availability blocks. Do not show both. Resources and Contact are primary menu items (`mh_primary_menu_resources_contact_v1` appends them once with an `add_option()` claim; `mh_sync_nav_menus` includes them). Footer `.footer-avail` matches.
- `mh_retire_merged_pages_v1` drafts the published Hire/Code/Now/Uses pages after the two copy one-shots have run. Never delete them.
- `/uses/` → `/resources/#uses`. `template-resources.blade.php` renders `mh_resources_catalog()` then `mh_uses_sections()` (app/affiliate.php). `uses_intro_h2` / `uses_intro_p` are Resources page fields. Do not recreate `template-uses`. Footer Work column is Projects, For agencies, Handoff checklist, Support; Site column has no Now.
- "Studio" is gone from visitor copy (Projects intro, thank-you, project archive, Resources, resume defaults, Now checklist). `mh_studio_*` function names and the `.mh-slip` cart ("Studio slip") are internal and unchanged.

## Editor’s notes (3.6.49 one About page)

- `template-about.blade.php` is About + Hire + Code. Nav pills are story, now, build, hire, resume, process, code, faq, elsewhere (nine); `approach` and `stack` render without a pill. Section ids: `story`, `now`, `build`, `hire`, `resume`, `glance`, `process`, `fit`, `approach`, `code`, `stack`, `faq`, `elsewhere`. `/hire/` → `/about/#hire` and `/code/` → `/about/#code` live in `app/filters.php` (`template_redirect`, priority 3). Do not recreate `template-hire` / `template-code` or the Hire page seed.
- Resume, GitHub, and Stack copy are About page fields (`hire_cv_*`, `code_gh_*`, `code_pin_*`, `code_repos`, `code_live_*`, `code_lang_*`, `code_sk_*`, `code_skills`). `mh_code_page_resume()` and `mh_code_page_id()` read About first, then the retired Hire/Code pages.
- 3.64.0: the resume timeline prints each role's range as a line in the card (`<time>` elements, `startDate`/`endDate`) and keeps one year chip on the rail. `App\mh_resume_period()` (in `app/portfolio.php`) parses `Mon YYYY – Mon YYYY`, `Mon YYYY – Current`, or `Current`.
- GitHub data on About is the hourly snapshot (`mh_code_gh_snapshot()`): pulse stats, pinned, recent pushes, languages. Calendar, activity feed, community, watching, practice, and docs are not rendered; the snapshot still stores them.
- No studio card or studio copy on About. The LinkedIn aside card (`.about-aside-card--linkedin`, `studio.css`) replaced it. FAQ is `partials/about-faq.blade.php`; `about-hire-sections` is glance + process + fit only.

## Editor’s notes (3.6.48 project grid)

- Listing and related cards use `.work-grid--roomy` (two columns, larger type and shot). Do not put the projects FAQ back in `.svc-faq-layout` / `.svc-faq-aside`. Ask me stays in `.work-faq__head`.
- Project heroes (`.page-header--project`) keep a left copy panel (`max-width: 38rem` from 960px) so the screenshot reads on the right. Do not stretch that panel to the full container again.
- `.project-stage--landing` is full container width. Gallery frame and thumbs are scoped to `.project-page` so the shop gallery stays as it is.

## Editor’s notes (3.6.47 social share cards)

- `app/social-share.php` renders one `.mh-social__card` per network. Buttons are `mh_social_button()` with `data-mh-act` = `generate` | `post-bluesky` | `post-facebook` | `post-devto` | `open` | `copy`. Add a network by adding a card array, not more ids.
- Facebook posting: `mh_facebook_post_to_page()` → Graph API `POST /{page}/feed` with `message` + `link`. Credentials are `MH_FACEBOOK_PAGE_ID` / `MH_FACEBOOK_PAGE_TOKEN` in wp-config, else theme mods `mh_facebook_page_id` / `mh_facebook_page_token`. Result meta: `_mh_facebook_post_id`, `_mh_facebook_url`, `_mh_facebook_shared_at`. The token is never printed. With `MH_FACEBOOK_APP_SECRET` (or theme mod `mh_facebook_app_secret`) set, every call from `mh_facebook_api()` also sends `appsecret_proof` (HMAC-SHA256 of the token), which Meta requires when the app has "Require App Secret" on.
- Share dialog URLs are built in JS from the current draft (`quote` for Facebook, intent text for Bluesky, title for Reddit), so what you see in the card is what opens.
- Posting needs `post_status = publish`; drafts can still be generated and copied.
- Field names and the `save_post_post` map are unchanged (`mh_bluesky_custom_text`, `mh_social_facebook_text`, `mh_social_reddit_title`, `mh_social_reddit_text`, `mh_social_linkedin_text`).

## Editor’s notes (3.6.46 site audit)

- Security headers live in `app/cache-headers.php` (`send_headers`, priority 2). HSTS is `max-age` only — demo subdomains are not asserted. `X-Frame-Options` is skipped on `/slug/embed/` so oEmbed keeps working; no `payment=()` because express checkout uses the Payment Request API. Add a CSP only with a nonce plan for Site Kit, gtag, and LiteSpeed inline scripts. These headers do not reach wp-admin, REST, or static files; that would be a root `.htaccess`.
- Hardening block at the end of `app/filters.php`: `wp_generator` off, `xmlrpc_enabled` false plus pingback methods and the `X-Pingback` header removed, `/wp/v2/users*` removed from `rest_endpoints` for visitors (authenticated clients keep them — auth runs before `rest_endpoints`), any `?author=` value 301s home. Do not add a login-lockout plugin here; the host rate-limits.
- Term archives: `mh_seo_term_title()` falls back to “{Term} articles and notes | Brand”; `mh_seo_term_description()` falls back to a written sentence, clipped at 155.
- `partials/page-nav-track.blade.php`: no `role="list"` / `listitem`. The `<nav aria-label="On this page">` is the landmark.
- `<aside>` is for content outside `<main>`. Inside a page section use a `<div>` (contact aside, code practice aside, GitHub profile card).
- TOCguide override in `studio.css` (3.6.46) is a stopgap; the size and color fix belongs in the TOCguide plugin.
- `pack-theme.sh` excludes lock files and build configs. `composer.json` ships because Acorn reads it.
- `/journal/` → `/blog/` lives in `app/filters.php` (`template_redirect`, 404 only). Do not create a Journal page.
- Footer “Work” and “Site” columns carry the sitemap pages that had no inbound link (agency page, handoff checklist, support, resources, changelog). Keep every sitemap page reachable from the footer or a nav.
- Catalog `seo_title` / `seo_description` exist for all four projects. They seed Rank Math's title and description once (`mh_product_catalog_v13`); wp-admin edits win.
- Shop: `template-shop.blade.php` renders /shop/, /themes/, /plugins/ from `mh_shop_items()`; product kinds live in `mh_product_types()`. Catalog `coming_soon` hides Buy and shows a badge.
- Product URLs: themes at `/themes/{slug}/`, plugins at `/plugins/{slug}/` (`mh_product_url_base()`); old `/projects/{slug}/` URLs 301. Free products with a catalog `download` get a Download free button (`mh_project_free_download_url()`).
- Cobble & Candle copy refreshes once on update (`mh_product_catalog_v14`, that product only).
- Cobble & Candle's copy leads with AI search and refreshes once on update (`mh_product_catalog_v22`, that product only). The landing page (`/cobble-and-candle/`) is core blocks in post_content; only its plans come from the catalog, through the `matthummel/cc-pricing` block. Screenshots refresh once on update (`mh_product_catalog_v23`).
- Not in the theme: `robots.txt` is a host-edge 404 (needs a physical file in the web root with a `Sitemap:` line), the `http://www` → `/wp-admin/` host redirect, LiteSpeed Guest Mode, the `admin` username, schema types on static pages (plugin), and featured-image alt text (Notion: matthummel.com — Site audit notebook).

## Editor’s notes (3.6.45 feature lists)

- `product-catalog.json` deliverables = box contents, benefits = outcomes. Do not restate a deliverable in benefits; the shop product page prints both lists separately.
- `mh_project_feature_items()` drops a line when ≥ 75% of its content tokens (`mh_project_feature_tokens()`: lowercase, stop words out, trailing `s` trimmed, min 3 tokens) sit inside a longer line. Exact repeats keep the earlier one. Tune the threshold there, not in Blade.
- Catalog bump is `mh_product_catalog_v12` (force re-applies catalog meta, same as v9–v11).

## Editor’s notes (3.6.44 project landing page)

- `partials/content-single-project.blade.php` is in landing order: hero, `#screenshots`, `#project-what-you-get`, `#project-story`, `#project-under-hood`, `#project-faq`, `#project-feedback`. Keep that order; do not move specs back above the story.
- Hero actions are one `.btn` + one `.btn-outline` + `View code`. Copy link sits in the Feedback head. Do not put five actions back in the hero.
- Hero proof strip is `mh_project_proof_facts()`: stored `_mh_project_m{n}` metrics win; otherwise screenshot count, feature count, and license or language. No invented numbers.
- Features come from `mh_project_feature_items()` (deliverables then benefits, case and prefix de-duplicated). First ten render, the rest sit in `<details class="project-feat-more">`. Keep them in the DOM.
- Under the hood is `mh_project_spec_rows()` in `.project-spec-block` (stack pills, languages, compatible, license, release, updated, stars only when > 0, topics, repository, live demo) beside `.project-arch-list`, then handoff and `.project-hood__palette`. `.project-stat-grid` tiles are no longer on this page; the CSS stays for other surfaces.
- Section chrome is `.project-section` + `.project-section__head` (eyebrow + `h2.display-title.is-section`). Headings are UI chrome (`__()`), not page fields.
- `partials/work-card.blade.php` shows four tech pills and a `.pill--more` count.

## Editor’s notes (3.6.42 Now page)

- `/now/` keeps the hero, on-this-page pills, focus blocks, sidebar, and closing band.
- Right now lists real GitHub events and recently updated repos, three journal posts, and profile links. DEV.to and Bluesky rows come from public feeds and disappear when a feed is empty.
- Send a note posts through `mh_contact` (nonce, honeypot, the same mail path as Contact). Text me is an `sms:` link and stays hidden until `now_sms` or the `mh_now_sms` theme mod has a number. No cell number ships in the theme.

## Editor’s notes (3.6.40 public fatal log)

- `mh-last-fatal.txt` is no longer in the theme. It was publicly readable and included server paths.
- The theme does not write that file. PHP errors stay in the host error log.
- `*fatal*.txt` and `*.log` stay out of git and out of the theme zip.

## Editor’s notes (3.6.38 – 3.6.39 Get updates)

- The self-hosted newsletter plugin and the theme's own footer list from these releases were removed in 3.7.15. The newsletter is Hostinger Reach; see the 3.7.15 note at the top.
- Visitor hero copy for the Get updates page was `upd_kicker`, `upd_h1`, `upd_lede` on `template-get-updates.blade.php`. On staging the page is now block-built, so that copy is block content in the page editor; the fields apply only to a copy still on the old template. The page body holds the Reach form block.

## Editor’s notes (3.6.37 projects listing)

- Do not pass `featured` on `partials/work-card.blade.php` from `template-projects.blade.php`. Every live project, including TOCguide, is a same-size grid card.
- The Projects listing hero uses `useScene` so it does not pull the first project screenshot. Project singles still pass catalog slides into `page-hero`.
- `mh_project_card_image_url()` prefers `_mh_project_image` (catalog WebP). Featured image is fallback only.
- `mh_project_page_slides()` leads with stored / catalog screenshots. WP thumbnail is last-resort.
- Feature list items are plain `li.project-feat` text. The blue check is CSS `::before` only (`studio.css` 3.6.37 last-win). Do not add `.project-feat__icon` back.
- Hide Rank Math / Yoast crumbs on project CPT and the Projects template (`mh_is_project_surface()`).

## Editor’s notes (3.6.36 screenshot URLs)

- `_mh_project_screenshots` stores theme-relative paths (`products/slug/file.webp|caption`). Do not write full site URLs at seed time.
- `mh_product_media_url()` and `mh_project_page_slides()` rewrite baked `/themes/{folder}/resources/images/` URLs so local and Hostinger hosts both work.
- Catalog bump is `mh_product_catalog_v11` (adds Cobble & Candle; seeds `seo_title` / `seo_description` into Rank Math meta when empty).

## Editor’s notes (3.6.35 project feedback)

- Project singles (`partials/content-single-project.blade.php`) include like/star (`partials/project-react.blade.php` + `mh_project_react` AJAX), `comments_template()`, and compact `partials/contact-form.blade.php`. Do not add a form plugin.
- Visitor counts are `_mh_visitor_likes` / `_mh_visitor_stars`. GitHub `_mh_project_stars` stays separate.
- TOCguide is the catalog key and project slug. Keep `tocflow` aliases, SKU `plugin-tocflow`, and the 301 from `/projects/tocflow/`.
- Catalog bump is `mh_product_catalog_v9` (force upsert). Contact page reuses the shared form partial.

## Editor’s notes (3.6.34 page hero padding)

- `.page-header--photo` padding-block is `clamp(3.75rem, 9vh, 6rem) 6.25rem`. Home `.h-hero--viewport` is `clamp(5.25rem, 11vh, 7.25rem) 6.25rem`. Bottom stays above the wave (`clamp(3.4rem, 8vw, 5.75rem)`). Do not drop back to `4.5rem` bottom.

## Editor’s notes (3.6.33 On this page padding)

- `.h-page-nav__inner` is `.7rem` padding-block by default, `1rem` from `901px` up. Do not match the header’s `1rem` on small screens — the jumper is sticky there and should stay compact.

## Editor’s notes (3.6.31 featured-image heroes)

- `partials/page-hero.blade.php` is a full-bleed photo hero: featured image, white wash, white copy panel, wavy bottom. Do not restore `$split` / `$aside` snapshot cards.
- Home uses `.h-hero--photo.h-hero--viewport` (`min-height: calc(100dvh - header)`). The white `.h-hero__panel` / `.page-header__panel` is full width of `container.wide` (`--page-max`). Do not cap it at `42rem`.
- Photo URL is `mh_hero_background_url()`: work featured image if it is not a headshot, else a page-matched studio screenshot (`mh_hero_scene_url()`). Never GitHub avatars, Gravatar, or `matt-hummel.jpg`.

## Editor’s notes (3.6.30 no hero availability pill)

- Marketing page heroes (About, Hire, Code, Contact) do not print `.hire-avail` in the copy column. Do not put the Open for work pill back under the lede. Header, footer, Hire snapshot status, and the About availability section stay.

## Editor’s notes (3.6.29 split hero photos / current nav hover)

- `partials/page-hero.blade.php` renders `$split` / `$aside` again. Do not hide `.page-header-split__aside` or `.h-hero-illu`. Glow/orbs stay off.
- Snapshot photos use `.h-hero-illu__photo` in `partials/hero-panel.blade.php`. About is square (`--square`); work/journal shots are 16×10. Empty `alt` when the card title already names the image.
- Current header nav hover is white on `--blue-800`, not `--blue-400` on navy. Last-win lives at the end of `studio.css`. Same for `.filter-pill.is-active` and `.h-page-nav__pill.is-active`. Exclude those from the 3.6.21 site-wide blue hover.

## Editor’s notes (3.6.28 footer bottom on mobile)

- Last-win in `studio.css`: `.footer-bottom` is a column with `align-items: center` under 860px. Do not leave `justify-content: space-between` on that breakpoint.

## Editor’s notes (3.6.27 heading scale)

- Body stays `--type-body`. Content headings use `--type-h2` … `--type-h6` in `portfolio.css` (`:root`) plus last-win in `studio.css`. Do not set content `h2` back to `clamp(1.15rem, 2vw, 1.35rem)`.
- Card titles (work cards, who-cards, glance) keep their own `font-size`.

## Editor’s notes (3.6.26 project header / journal cats)

- Pill labels come from `mh_project_type_row_labels()`. Do not print Type/Place again in `mh_project_buyer_docs()` specs.
- Combined cat strings (`Themes · Real estate`) split; type-plural cats stay off the row. Place stays a separate pill.
- Journal cards: unique cats on the meta row. Skip `uncategorized`. Do not render a second cat line under the date.

## Editor’s notes (3.6.25 project type pills)

- Shared chrome is `partials/project-type-row.blade.php`. Do not put a second plain-text `pf-meta` cat line on project heroes or work cards.
- Skip category when it is the type label or its plural (`Theme` / `Themes`). Keep industry cats (`Tours`) and place pills.
- Screenshot disclaimer is `.project-stage__note`, not a muted caption.

## Editor’s notes (3.6.24 footer social / green hover)

- Footer social lives in `.footer-brand-social` under Open for work. Do not put `.soc-list` back in `.footer-bottom`.
- Open for work hover is white on `#14532d`, never `--blue-400`. Keep it excluded from the last-win `a:hover` blue rule in `studio.css`.

## Editor’s notes (3.6.23 shared On this page)

- Sticky jumper chrome is only `partials/page-nav.blade.php` (`.h-page-nav` + `page-nav-track` + `initSectionNav()`). Do not add a second TOC pattern (sidebar details, `.pf-product-toc`, About `<details>`).
- Add the include after the hero when a page has two or more in-page sections. Pass `nested => true` only inside an existing column (product gallery).
- Account desk “Next steps” is not the jumper. 404 stays without a row (one block).

## Editor’s notes (3.6.22 footer signup / simple heroes)

- Footer signup was first-party (`app/newsletter.php`) from 3.6.22 to 3.7.14. Removed in 3.7.15; the footer form is Hostinger Reach.
- Copy keys: `footer_signup_label`, `footer_signup_lede`, `footer_signup_button` on Home. Button chrome default is **Sign up**. Heading default is **Get updates**.
- `partials/page-hero.blade.php` renders `$split` / `$aside` again (3.6.29). Keep glow/orbs off.
- Keep On this page arrows (`page-nav-track` + `initPageNavTrack()`). Do not restore a visible scrollbar or the About mobile `<details>` dropdown.
- Hover/focus color for links and primary buttons is `--blue-400` (`#4f8fd4`), not `--blue-700`.

## Editor’s notes (3.6.21 visible hover)

- `--color-accent-hover` is `--blue-400` (`#4f8fd4`), not `--blue-700`. Do not set link/button hover back to navy (`#0a2446` / `#0d2e57`) — it fails as a perceivable state change.
- Footer and site-wide `a:hover` / `.btn:hover` last-win lives at the end of `studio.css`. Exclude `.header-avail` / `.footer-avail` so Open for work stays green.

## Editor’s notes (3.6.20 on this page arrows)

- Overflow on `.h-page-nav` / `.pf-product-toc` is driven by `partials/page-nav-track.blade.php` + `initPageNavTrack()` in `section-nav.js`. Do not restore a visible scrollbar or the About mobile `<details>` dropdown unless Matt asks.
- Arrow buttons stay `hidden` when the row fits. Disabled at the start/end when it overflows.

## Editor’s notes (3.6.19 footer social / hover)

- Footer social lives in `.footer-brand-social` (under the blurb; the footer Get updates pill was removed in 3.7.21). Since 3.7.19 every `.soc-link` (icon-only, labeled, cards) shares the Get updates CTA look: navy fill, blue→cyan→lime ring, cyan glyph, lime glyph + glow on hover (last block of `studio.css`).
- Follow / RSS is the last footer column (`footer-follow`), not the brand column.
- Hover for `.btn` and `a` must change `color` (and keep `:focus-visible`). Do not restore filled social circles.

## Editor’s notes (3.6.18 split heroes / RSS)

- `partials/page-hero.blade.php` is a featured-image hero (3.6.31). Do not restore `$split` / `$aside` snapshot cards.
- Journal subscribe is `\App\field('write_subscribe_*')` via `partials/write-subscribe.blade.php`.

## Editor’s notes (3.6.17 kicker gap)

- Kicker → heading is `margin-top: 12px` in `studio.css`. Do not restore `-0.22em` flush or the `1.85em` mid-flow `p + h2` on `.h-section-label`.

## Editor’s notes (3.6.16 local hostname)

- `mh_local_dev_hosts()` in `app/setup.php` is `matthummel-theme.local`, `localhost`, `127.0.0.1` only. Do not add `matthummel.com`. `option_home` / `option_siteurl` follow `HTTP_HOST` for those names so Cloud `:8080` and `.local` both work.
- Preferred local URL: `http://matthummel-theme.local:8080` plus a hosts line. PHP `wp server` is not Herd HTTPS on 443.

## Editor’s notes (3.6.15 kicker → heading)

- Last-win in `studio.css`: `.eyebrow`, `.h-section-label`, `.h-hero__kicker` use `margin-bottom: 0`. Headings after those kickers use `margin-top: 12px` (not `-0.22em`).
- Mid-flow `p + h2` (`1.85em`) must exclude `.h-section-label` / `.h-hero__kicker` / `.eyebrow` or **Projects** / **Selected projects.** gets a full heading gap. Do not restore that on kickers.
- Keep heading → lede spacing (`.lead`, `.h-work-intro`). Do not tighten `.h-about-who__label` (list, not a heading).

## Editor’s notes (3.6.14 list checkboxes)

- Content `ul` and `.project-feat` markers are `1.2rem` circles (`border-radius: 50%`) filled with `--color-spark` (`#1a6bb5`), white check. Dark mode uses `--blue-400` on `--color-surface`.
- Align to the first line (`1lh` offset or flex `align-items: flex-start` on feature tiles). Nested `ul ul` stays an open circle; `ul ul ul` stays a dash.
- `.project-arch-list` uses the same circles and first-line alignment, with `border-bottom` hairlines and `background: transparent` (not `.project-feat` grey tiles). Nested architecture rows match circle/dash.
- Do not put these markers on spec lists, GitHub stats, FAQs, or nav.

## Editor’s notes (3.6.13 project info headings)

- Info-column blocks on `/projects/{slug}/` sit in `.project-info-section` with `h2.display-title.is-section`. Copy is UI chrome (`Build notes`, `Theme details`, `Runs on`, `Theme tags`) — not page fields. Skip the heading when the block is empty.

## Editor’s notes (3.6.12 project stats)

- `/projects/{slug}/` GitHub facts stay `.project-stat-grid` / `.project-stat` grey tiles (`--gray-50` / `--color-surface`). Last-win layout is in `studio.css` (4 columns, then 2 on phones). Do not wrap the aside in a silver card.
- Labels (`.project-stat dt`) are `font-weight: 700`. Values (`.project-stat dd`) are `400`. Do not bold the number under the label.
- Spec rows live in `.project-spec-block` (one grey tile, not a 4-col grid). Labels (`.project-spec-label`) are `font-weight: 700`. Values (`.project-spec-value`) are `400`. Hairlines between rows. Do not wrap values in `<strong>`. Do not stretch `.pill` chips.

## Editor’s notes (3.6.11 FAQ toggles)

- Project Questions are `<details class="project-faq">` inside `.faq-list`. Do not restore always-open `<h3>` / `<p>` pairs.
- Since 3.7.23 every `.faq-list details`, `.project-faq`, and `.h-faq__item` is a brand-recipe card (hairline border, cyan hover, blue→cyan→lime ring when open, cyan icon box that turns lime) via the last block of `studio.css`. The 3.6.x grey-tile rules above it zero the border with `!important`, so that block repeats `border` with `!important` on purpose; edit it there rather than adding a third generation.
- Grey tile: `background: var(--gray-50)` (dark: `--color-surface`), `border: 0`, `box-shadow: none`. Override lives in `studio.css` so `portfolio.css` hover shadows stay off.
- Chevron is `summary::after`. Keep native details (no JS accordion).

## Editor’s notes (3.6.11 architecture list)

- Architecture on `/projects/{slug}/` is `.project-arch-list` (`ul` / `li`), split by `mh_project_prose_list_items()`. Do not dump it as paragraphs again.
- Dividers are `border-bottom` hairlines on `li:not(:last-child)`. Round spark checkboxes match content lists. Rows stay `background: transparent` — not grey tiles. Do not wrap the block in a silver card or add `box-shadow`.

## Editor’s notes (3.6.10 list markers)

- Content `ul` / `ol` markers live in `studio.css` (front) and `journal-blocks.css` (editor). Do not restore disc/decimal `::marker` on `.post-prose .wp-block-list`.
- Do not put checkbox `::before` on chrome lists (`.mh-tool-grid`, `.mh-ship-pipe`, TOC, comments, process/svc cards).
- Project sample items use `.project-feat::before` checkboxes; keep the 2-col grid.
- Glance/stat grid tiles (`.concept-metric`, `.project-stat`, `.h-glance__fact`) use grey fill. Still no silver frame.

## Editor’s notes (3.6.9 grey heroes / features)

- Heroes use `--color-hero` (`--gray-50` in light, `#172233` in `html.mh-dark`). Do not force `#fff` on `.h-hero` / `.page-header`.
- `.project-feat` keeps a grey fill. Do not add silver `border` / `box-shadow`.
- Info tiles (`.concept-metric`, `.project-stat`, `.h-glance__fact`, `.hire-li-stat`, `.code-gh-stat`) match that fill. Do not grey `.project-detail-block` story copy.

## Editor’s notes (3.6.8 whitespace)

- Content sections use padding/gap, not `border` + `box-shadow`. Do not wrap architecture / GitHub facts in a card again.
- `.pf-section--alt` stays white. Do not restore `page-header::before` gradients.

## Editor’s notes (3.6.7 project column)

- Project singles are one column: gallery, then details, then story. Do not restore the 2-col `project-stage` sidebar.

## Editor’s notes (3.6.6 project story type)

- `.concept-story` is a column with `gap`. Do not flatten those blocks into sibling `p + h2` without keeping the gap.
- Content headings use line-height 1.2. Keep 0.98 on `h1` / `.display-title` only.

## Editor’s notes (3.6.5 pill width)

- Hero and project pills use `width: fit-content` so flex-column parents do not stretch the chip. Do not set those chips to `width: 100%` or `align-items: stretch` without an explicit exception.

## Editor’s notes (3.6.4 type rhythm)

- Mid-flow headings use adjacent-sibling top margin (`p + h2`, block classes). Exclude `.eyebrow`, `.h-section-label`, and `.h-hero__kicker` from that rule. Do not put large `margin-top` on every heading.
- Canonical journal spacing lives in the later `.post-prose` block in `portfolio.css` (not the short layout shell earlier in the file).
- Keep `.eyebrow + h2` tight on legal/a11y shells.

## Editor’s notes (3.6.3 projects mobile)

- Featured work cards on small screens are a stacked 16:9 screenshot + body. Do not restore `height: 100%` on `.work-shot` without an explicit parent height.
- Project gallery stage uses in-flow screenshots (`width: 100%` + aspect-ratio). Do not put `grid-area: gallery` on bare `.pf-product-gallery` — that shop rule hid project galleries under 860px. Scope it to `.pf-product-layout`.

## Editor’s notes (3.6.2 project pages)

- Page heroes are single-column copy on a solid light gray band. Do not restore the stats panel / split hero-illu.
- Project singles use `mh_project_page_slides()` + `mh_project_github_facts()`. Keep architecture and handoff visible — do not hide them in `<details>`.
- Availability chips use solid `#15803d`. Do not go back to pastel `#f0fdf4`.

## Editor’s notes (3.6.1 grey heroes)

- Heroes are flat light grey (`--color-hero`). Do not restore blue radial blobs, mesh, or hero images (home gallery, About profile photo, illustration orbs).
- Body and non-hero sections stay white. Tinted bands (`h-band--tint`) are white, not blue-50.
- Customizer “accent band” is the same grey as the hero. Do not map it back to `--blue-50`.
- Do not fade hero copy or About facts in from opacity 0.

## Editor’s notes (3.6.0 decluttered portfolio)

- Home order is hero → Projects CPT → journal → What I do. Do not put project cards back in the hero.
- Hero copy/layout: Customizer **Home hero** wins when set; otherwise Page content (theme) / `mh_home_hero_default()`.
- No CSS gradients on the home surface. Solid gray hero band; optional Customizer accent stays a flat fill.
- `mh_public_shop_enabled()` stays false. Do not restore shop, cart, or buy CTAs on Home, header, or footer.
- Featured home cards come from `mh_home_featured_projects()` (live Projects CPT first).

## Editor’s notes (3.5.33 production site)

- Canonical WordPress is `https://matthummel.com`. WPVibe `site_url` defaults there. `hummelwp.com` is a separate install — do not use it as the default for content, theme update, or deploy notes.

## Editor’s notes (3.5.31 minimal blue)

- Visual system is cool paper + navy/blue accents (`#0d2e57` family). Edit `resources/css/studio.css` for the skin; `portfolio.css` owns layout.
- Home keeps hero + **What I do** + projects + journal + CTA. Process, fit, FAQ, principles, and recruiter glance live in `partials/about-hire-sections.blade.php` on About. Do not restore the long Home hire funnel unless Matt asks.
- GitHub repos, activity, and stack detail stay on Code — not Home.
- Copy voice stays plain and first-person. Prefer short sentences over CRO jargon (“without guesswork”, “Pick the door”).
- `mh_minimal_blue_copy_v2` rewrites exact prior home/about/code field defaults once (includes What I do heading).

## Editor’s notes (3.5.30 studio skin)

- Superseded by 3.5.31 for palette. Historical note: 3.5.30 was warm paper + tomato/amber pops.

## Editor’s notes (3.5.29 readable project pages)

- Projects listing copy lives in `mh_projects_listing_default()`. Keep sentences short (grade 6–8). Do not restore the four audience cards or dual closing CTAs unless Matt asks.
- Single-project story headings stay Why I built it / What I did / What you can use. Developer notes (architecture, handoff) stay on the page, not in an accordion.
- Catalog `summary` / `challenge` / `approach` / `result` are the single-page hero and story. Refresh live posts with `mh_projects_readable_copy_v1` (already ran once).

## Editor’s notes (3.5.28 Projects CPT)

- Public work lives on the **Projects** CPT (`/projects/`). Product pages moved to `/themes/{slug}/` and `/plugins/{slug}/` in 3.10.
- Convert theme/plugin/app products once (`mh_products_synced_to_projects_v1`). Skip service add-ons. Do not re-import the old studio demo set unless Matt asks.
- Copy is standard portfolio (I/my, Hire me / Say hello).
- Home secondary CTA is Browse projects → `/projects/`.

## Editor’s notes (3.5.27 portfolio home)

- Home is the hireable portfolio. `mh_home_hero_default()` restores the name marque, Hire me → `/hire/`, and Browse projects → `/projects/`.
- Keep one primary home button (hero Hire me, closing Say hello). Do not restore the pathway trio, discovery brief, or extra Browse products bars unless Matt asks.
- Do not reintroduce a product-offer H1 or Buy Acreline as the primary home CTA unless Matt asks.
- `mh_home_sales_hero_v1` / `v2` are no-ops. `mh_home_portfolio_hero_v1` rewrites only the 3.5.26 sales strings.

## Editor’s notes (3.5.26 shop-first sales)

- Superseded by 3.5.27 for the homepage. Product guarantee copy: catalog `guarantee` or `mh_product_guarantee_copy()`. Do not invent testimonials or “limited time” language.

## Editor’s notes (3.5.25 About story WYSIWYG)

- About story body is one `about_story` WYSIWYG (`mh_f_about_story`). Do not restore `about_p1`–`about_p4` inputs. Legacy meta migrates into the new field on theme load, then those four keys are removed from the edit screen.
- Front end renders with `mh_about_story_html()` (`wpautop` + `wp_kses_post`). Style paragraphs via `.about-story__body`, not four hardcoded `<p>` tags.

## Editor’s notes (3.5.21 About section nav)

- About page sticky pills use `partials/page-nav.blade.php` (same as Home). Do not restore `.about-jump-band` without matching sticky + scrollspy behavior.

## Editor’s notes (3.5.20 shop-first marketing)

- Marketing pages (Home, Hire, Shop, Start, Journal topics) stay outcome-led for shops and agencies. Named stack (Sage, Blade, Vite, Tailwind, PHP 8.3) belongs on **About**, Uses, and light product tech tags.
- Home `#help` uses `home_build_*` fields. Do not restore the old multi-group skill grid without Matt asking.
- Recruiter glance defaults in `mh_recruiter_glance()` must stay shop-first; empty meta falls through to those PHP defaults, not the old Sage parade.
- Portfolio and Code stay developer-facing, but ledes point stack depth at About instead of naming every tool in the hero.

## Editor’s notes (3.5.19 home first impression)

- Hero name is deliberately smaller so role + CTAs clear the first viewport; proof strip uses `home_proof_*` fields.
- If an old long `home_h1` is saved in Page content (theme), clear it so the shorter default (`Matt Hummel`) applies — or edit it in wp-admin.
- Pathways (`#start`) and Receive (`#receive`) are field-driven. Optional `home_receive_video` swaps the mock walkthrough for a real captioned clip.
- Work case cards prefer Acreline → WalkRidge → TOCflow via `mh_home_case_study_cards()`, pulling `challenge` / `approach` / screenshots from the catalog card shape.

## Editor’s notes (3.5.17 home section pills)

- Home “On this page” is sticky with scrollspy pills via `partials/page-nav.blade.php` (`section-nav.js`).

## Editor’s notes (3.5.16 product gallery column)

- “On this page” pills and the long-form article live in the same content box as the screenshot gallery (same width), directly underneath — not a separate narrower column.

## Editor’s notes (3.5.15 product page readability)

- Product H1 uses the global smaller `.display-title.is-hero` scale. Do not bump product titles back to 5rem+ for “impact.”
- Section pills are sticky under the site header (`--header-h`). Keep `scroll-margin-top` on article sections so jump links clear chrome.
- Blog body is `.pf-product-article` / `.container.narrow` (~42rem). Keep long copy there — not in the buy box.
- Hero gallery is the screenshot surface; lightbox still opens from thumbs. Do not restore the full `#screenshots` grid without Matt asking.

## Editor’s notes (3.5.9 product shop UI)

- Gallery JS is `resources/js/product-gallery.js`. Lightbox is a native `<dialog>`. Honor `prefers-reduced-motion` on the sticky bar (show it; skip the slide).

## Editor’s notes (3.5.7 dark glossy blue)

- Accent is `#0d2e57` (`#1a5cad` halfway to black). Navy matches. Shine/highlight is `#4f8fd4` on buttons only. Baby blues stay atmosphere.
- Type is Inter 900 on display, larger fluid scale, more section/card air. Do not shrink it back to the 3.5.6 clamps without Matt asking.
- Later home type rules use `!important` around `.h-hero__name` / `.h-section__title` — edit those, not only the early utilities.
- Header brand is the “Matt Hummel” wordmark only. The MH mark stays in the footer (`mh_logo_uri()`, `resources/images/logo-mark.svg`).
- Motion lives in `resources/js/app.js` (`initMagneticButtons`, `initCardTilt`, `initHeroParallax`, `initPresenceReveal`). Honor `prefers-reduced-motion`. No Framer / GSAP.
- Spark teal stays decorative. Primary CTA remains Say hello → `/contact/`.

## Editor’s notes (3.5.6 token lockstep)

- 3.5.6 locked `--color-navy` to `#173e70` (not `--blue-700` / accent-hover `#154a8a`). 3.5.7 remaps navy and accent together to `#0d2e57` in `portfolio.css`, `@theme`, and Gutenberg.
- Home ticker fades must use `--ticker-edge-start` / `--ticker-edge-end` matching the wash, not a leftover `--gray-50` cap.

## Editor’s notes (3.5.5 contrast + polish)

- Light UI stays light. Chrome (`--color-canvas` `#f6f8fc`) is lighter than `#main` (`--color-bg` `#d8e2ed`). Page heroes inherit the panel. Do not flip to dark mode.
- Accent is richer `#1a5cad`. Navy stays `#173e70`. Spark teal `#0e8a7c` is decorative only.
- Tokens live in `resources/css/portfolio.css` `:root`; keep `app.css` `@theme` and `tailwind.config.js` in lockstep.
- `mh_portfolio_polish_copy_v1` only rewrites exact prior home/hire/services field defaults.

## Editor’s notes (3.5.4 hire traction)

- Work listing lives at `/projects/` (301s to `/shop/` via `mh_redirect_legacy_concept_urls`). Do not add `/work/` hrefs.
- One-shot `mh_hire_traction_copy_v1` rewrites stored `/work/` hrefs and exact prior Now/Hire/SLA meta only.
- Services pricing is `svc_price*` Page content fields. Edit ranges in wp-admin; defaults are floors, not a menu.
- Catalog refresh `mh_product_catalog_v8` pushes the TOCflow Plugins install path.

## Editor’s notes (3.1.66 projects catalog)

- `/projects/` is the SEO catalog for themes and plugins for sale (demos + buy). `/shop/` is checkout for the same packs — do not merge the URLs.
- Drop visitor-facing “concept / example gallery” language. Badges are Theme / Plugin / Demo.
- One-shot `mh_projects_catalog_seo_v1` only writes empty or exact prior meta (plus legacy FAQ/fit/how arrays that still say concept).

## Public site

| Feature | Notes | Code |
| --- | --- | --- |
| Marketplace files | `screenshot.png`, `readme.txt`, `CREDITS.md` for Theme Check / Appearance. **Do not** upload this theme to WordPress.org or ThemeForest — see `docs/MARKETPLACE.md` | `docs/MARKETPLACE.md` |
| Vite assets | Hashed files in `public/build/`; deploys keep old hashes so cached HTML does not 404 CSS | `.github/scripts/preserve-vite-assets.py`, `app/cache-headers.php` |
| Profile photo | Customizer upload → GitHub avatar → bundled headshot → Gravatar | `mh_profile_photo_url()`, `partials/profile-photo.blade.php` |
| Home | Full-viewport featured-image hero (white copy panel + wave); recruiter glance; section anchors; skills ticker; audience cards; Hire me primary CTA | `resources/views/partials/home.blade.php`, `partials/recruiter-glance.blade.php`, `App\Github` |
| Marketing pages | Featured-image hero, white copy panel, wavy blend via `partials/page-hero.blade.php` | `template-*.blade.php`, `partials/page-hero.blade.php`, `mh_hero_background_url()` |
| About | Story body is one Page content WYSIWYG (`about_story`); other About sections stay discrete fields | `template-about.blade.php`, `mh_about_story_html()`, `app/page-fields.php` |
| SEO | Per-template `mh_seo_landing_defaults()` titles/descriptions; page fields for overrides | `app/filters.php`, `app/page-fields.php` |
| Shared CTA | Sitewide closing band above the footer on marketing + utility pages: mesh/grid atmosphere, high-contrast type, primary + ghost action, trust note, light scroll reveal | `partials/cta-band.blade.php`, `.cta-band` in `portfolio.css` |
| Typography | Fluid Inter display + IBM Plex body, optical letter-spacing, pretty wrapping, comfortable long-form measure | `resources/css/portfolio.css`, `app.css` @theme |
| Now | Section on About (3.6.50): checklist, life note, last-updated date, three recent posts. `/now/` redirects there | `template-about.blade.php` (`#now`), `mh_now_items_defaults()`, `mh_now_updated()`, `mh_latest_posts()` |
| Projects | Featured project, search, type counts, Grid/List; context + audience + how-to + FAQ; **View details** + **Live demo**; **Projects CPT**; singles have screenshot lightbox, palette, like/star, visitor notes, compact contact | `template-projects.blade.php`, `partials/content-single-project.blade.php`, `partials/project-react.blade.php`, `partials/contact-form.blade.php`, `mh_work_page_fit/how/faq()`, `partials/work-card.blade.php`, `resources/js/work-tools.js`, `resources/js/project-feedback.js` |
| Uses | Stack section on Resources (3.6.50); `/uses/` redirects there | `template-resources.blade.php` (`#uses`), `mh_uses_sections()` |
| Resources | Catalog with Page content fields; disclosed affiliate links | `template-resources.blade.php`, `mh_resources_catalog()`, `app/page-fields.php` |
| Services | Theme + demo links, shorter custom/hire floors, FAQ | `template-services.blade.php`, `mh_services_pricing()` |
| Code | Open-source GitHub showcase (profile, followers + stargazers thank-you, earned badges, 90-day contrib grid + tips, activity feed, featured/recent repos), practice cards, skills panel, docs cards, hire CTA | `template-code.blade.php`, `App\Github`, `partials/repo-card.blade.php` |
| Hire | Conversion page with LinkedIn profile panel, resume timeline, skills, process, handoff | `template-hire.blade.php`, `App\LinkedIn`, `partials/resume-timeline.blade.php` |
| Journal | Hero search, newest/oldest sort, Grid/List (`data-post-list` on `.post-list`), topics, years, tags, most discussed, numbered pagination, RSS; unique Read more links; source posts in `docs/posts/` as Gutenberg block markup; single-post hero shows featured image beside title/meta; **Tool Blocks** (`matthummel/tool-grid` + `tool-card` with icon/mark/labels) plus `ship-pipe` / `ship-step` | `index.blade.php`, `archive.blade.php`, `partials/content-single.blade.php`, `resources/js/blocks/`, `app/blocks.php`, `resources/css/journal-blocks.css`, `resources/css/editor.css`, `docs/posts/` |
| Single post | Reading progress bar, hero/bottom share (Bluesky, LinkedIn, Facebook, Reddit, copy link), “What changed” collapsible separator (closed by default), inline TOC, desktop sidebar, tags, author bio, post-end CTA (WordPress/full-stack or Power Platform), prev/next, related posts | `single.blade.php`, `partials/content-single.blade.php`, `partials/post-sidebar.blade.php`, `app/social-share.php`, `mh_enhance_what_changed()` |
| Contact | Split form + square elsewhere cards; what to send / what happens next; POST `mh_contact` → n8n CRM webhook (`wp_mail` fallback); same form compact on project pages | `template-contact.blade.php`, `partials/contact-form.blade.php`, `app/contact.php` |
| Search titles / meta | Rank Math title/description win when set (skill-first WordPress wording, no city stuffing); theme page fields and `mh_seo_landing_defaults()` are fallbacks; optional Page content overrides | `app/filters.php`, `seo_title` / `seo_desc`, Rank Math |
| Rank Math page scores | Field-driven pages sync analysis HTML into `post_content` (not shown on the front) and feed fields via the Rank Math Content Analysis API so marketing scores can reach ~80+ | `app/rank-math-fields.php`, `resources/js/admin-rank-math-fields.js` |
| Light mode | Light-only design; `color-scheme: light`; no dark mode toggle | `resources/css/portfolio.css`, `app.css` |
| Site header | Sticky on all viewports; wordmark; primary nav + availability + Say hello; current page underline | `sections/header.blade.php` |
| Mobile menu | Slide-over dialog (`#mh-popout`): Home + primary links, scroll lock, focus trap, Escape close, Menu label | `sections/header.blade.php`, `resources/js/app.js` |
| Project brief | `/start/` stepped discovery form for agencies/shops; CTA on Home + Services process; POST `mh_discovery` → n8n CRM webhook (`wp_mail` fallback) | `template-start.blade.php`, `partials/discovery-cta.blade.php`, `app/contact.php` |
| Update requests | `matthummel/request-form` block on `/request/` (seeded once as a draft); POST `mh_request` sent in the contact payload shape, subject "Update request: …" (`wp_mail` fallback) | `app/request.php`, `resources/views/blocks/request-form.blade.php`, `resources/blocks/request-form/` |
| Comments | ASCII markdown, preview, reply notices; `wptexturize` off so punctuation stays typed; project CPT uses Leave feedback + visitor like/star | `app/comments.php`, `partials/comments.blade.php`, `partials/project-react.blade.php` |
| Code snippets | VS Code Dark+ windows, highlight.js, copy button on post `pre` and `.snippet` | `resources/js/code-blocks.js`, `resources/css/code-blocks.css` |
| Block editor off on pages | Gutenberg disabled on pages; posts keep the block editor; core patterns stripped | `app/bespoke.php` |
| SVG icons | `mh_svg_icon()` — inline SVG with `currentColor` for brand icons | `app/icons.php` |
| Shop | `/shop/`, `/themes/`, `/plugins/` from `template-shop.blade.php`; cards show who it is for, two catalog facts, two benefits, the price line, version and compatibility, one action and demo and docs links; Available now and Coming soon groups; a compare table for themes; a trust row; blue-to-green gradient headings and borders; section drawings reused from the other pages; Home-style Questions layout with the accordion; a Docs and sharing block (guides from the catalog, share buttons from `mh_post_share_urls()`); CollectionPage, ItemList and FAQPage JSON-LD (`mh_shop_jsonld()`); Freemius plan picker on paid theme pages; free zip download for plugins; Coming soon state; product kinds in `mh_product_types()`. WooCommerce (cart, checkout, My Account, product sync, download delivery) was removed in 3.12 and 3.13 | `template-shop.blade.php`, `partials/shop-card.blade.php`, `partials/freemius-buy.blade.php`, `app/shop.php`, `app/concept-pages.php` |
| Gradient headings | Site-wide: `heading-gradients.css` paints `.display-title`, `.h-section__title`, hero and post H1s as gradient text (dark blue to blue to green on light, white to blue to green on dark); forced-colors falls back to plain text | `resources/css/heading-gradients.css`, `resources/css/app.css` |

## Editor’s notes (3.1.52 AI comparison UX)

- Cards use a 1px grey border and a letter chip (`data-mark`). Do not add a left accent stripe. Blue stays on chips, pills, and links.
- Pipeline (`.mh-ship-pipe`) is numbered cards, not a left timeline bar.
- After merge, Matt must paste `docs/posts/what-actually-gets-faster-with-ai.html` into the live WP post (or publish it — `https://matthummel.com/what-actually-gets-faster-with-ai/` 404s as of this change). Rank Math title: `What AI Speeds Up in WordPress | Matt Hummel`.

## Editor’s notes (3.1.51 AI comparison post)

- New journal post lives in `docs/posts/`, not Blade. Local import: `.github/scripts/import-docs-posts.py`. Production still needs a wp-admin paste (this repo cannot publish matthummel.com).
- Infographic is HTML+CSS in the post body. Classes: `mh-tool-grid`, `mh-tool-card`, `mh-ship-pipe`, `mh-ship-note`. FAQ reuses `.faq-list`.
- Tools named (current list; the dated comparison post keeps its Cursor card as history) are only ones already on Uses / Home / contact: ChatGPT, Claude, Gemini, VS Code, n8n, MCP, GitHub Actions, Vite. No fake time savings.

## Editor’s notes (3.1.50 adjacent work)

- One sentence from `mh_adjacent_range_copy()`. Glance, About intro, Hire, and the home FAQ use it. Do not paraphrase into a skill cloud.
- FAQ question is **Do you only do WordPress?** — tighten that item; do not add a second FAQ.
- One-shot `mh_adjacent_work_copy_v1` is exact-string only (old About services intro).

## Editor’s notes (3.1.49 contrast and layout)

- Tokens: muted/body text is gray-600/800, not gray-500. One blue accent family.
- Glance keeps the hire story; About/Now/footer use the same Power Platform sentence and concept-gallery wording. Do not add a public demo or email.
- Home extra CTAs (about avail card, fit/principles mini-CTAs, FAQ avail card) stay off — glance + header + closing band cover hire.
- One-shot `mh_hireability_visual_v1` is exact-string only.

## Editor’s notes (3.1.48 recruiter hireability)

- Glance sits under the ticker. Named employers and Power Platform copy come from `/hire/` — do not invent extra companies, a demo, a public email, or a resume PDF.
- GitHub featured list is theme-hardcoded: pressroot, matthummel-theme, tocflow, ridgesandvalleys, keepary. Pin those on github.com too. tocflow is not claimed as a WordPress.org listing.
- Work cards use **Theme / Plugin / Demo** badges. Projects is the catalog; Shop is checkout.
- Homepage about strip should not repeat glance facts (years, availability types, Power Platform).
- One-shot `mh_hireability_recruiter_v1` only writes empty or exact prior meta.

## Editor’s notes (3.1.47 home hero SEO)

- H1 keeps the name and adds the primary phrase (`WordPress developer`).
- Role line carries stack + audience (shops / agencies).
- Lede: ownership benefit, stack proof, open-for-work close — three short sentences.
- Empty fields restore via `mh_home_hero_default()` (Blade + `mh_seo_landing_defaults`). Do not pass older H1/role/lede strings into `field()`.
- One-shot `mh_home_hero_seo_copy_v1` only writes empty or exact prior home meta.

## Editor’s notes (3.1.41 home hero)

Above-the-fold is copy left + illustration right. Stats (repos, followers, Remote, Full stack) sit in the illustration only — not under the CTAs. Availability is a status pill on the card. Keep the left column to kicker, name, role, lede, and two actions.

## Editor’s notes (3.1.40 home hero)

- First viewport: name, role, short lede, Hire me + Browse work (+ quiet GitHub). Stats live in the right-column viz panel, not under the CTAs.

## Editor’s notes (3.1.39 hireable + affiliate)

- Portfolio stays primary (Work / Hire / Code / Journal). Shop is Themes only in footer. Resources holds free starters + disclosed affiliates.
- Compensated links: visible Affiliate badge + page disclosure + `rel="sponsored noopener"`.

## Content helpers

| Feature | Behavior |
| --- | --- |
| Page seed | Creates the standard pages and Primary menu once (`mh_portfolio_seeded_v2`) |
| Projects CPT | Restored in 3.5.28. Theme/plugin/app products sync once (`mh_products_synced_to_projects_v1`). Listing page owns `/projects/`; product singles live at `/themes/{slug}/` and `/plugins/{slug}/` (3.10). Admin fields, On site toggle, category/place filters. `/concept/` 301s to Projects. Old `/product/{slug}/` URLs 301 to the product page. Service add-ons stay out of the list. Sync playbook: `.claude/rules/product-theme-sync.md` |
| Support docs | `/support/` hub (`template-support.blade.php`) lists sellable products with **HTML-viewable** guides (jsDelivr CDN of GitHub `docs/marketplace/*.html`, same files as the seller Documentation pack); footer link; Acreline catalog docs point at the rendered hub |
| Social defaults | GitHub, LinkedIn, DEV.to, Bluesky, Reddit, RSS |
| DEV.to | RSS cached 3 hours; Journal sidebar thanks followers (API key or curated list); `DEV.to` category; hourly auto-import; export journal → Markdown / DEV.to draft (`wp mh devto-export`) |
| Content assistant | Prompt box on the post editor: suggested text and Rank Math changes, applied one at a time (3.78.0) | `app/post-assistant.php` |
| Social share | Post editor drafts (Bluesky / Facebook / Reddit / LinkedIn / DEV.to tips); auto-post Bluesky + DEV.to; frontend share intents; per-card Reader/Angle/Length filters, writing-rules check, preview and revision box (3.77.0); Bluesky link card or featured image, reply and quote limits, topic tags, language, follow-up reply, engagement numbers and delete (3.81.0); Facebook photo or link posts, scheduling, unpublished drafts, first comment, edit, delete, numbers and connection check (3.82.0); blog link in an automatic first comment, and generated post image or video with preview (3.85.4) | `app/social-share.php`, `app/social-rules.php`, `app/bluesky-share.php`, Customizer → Bluesky |
| Featured image AI | Post + **Projects** editor **Generate featured image** (DALL·E 3 → Media Library → set thumbnail; Projects also fill Work card screenshot URL); same OpenAI key as DEV.to | `app/featured-image.php` |
| Bluesky | Auto-share journal posts on publish (AI or pasted summary + link); `wp mh bluesky-share` | `app/bluesky-share.php` |
| GitHub | Transients; `MH_GITHUB_TOKEN` constant or environment, then the `mh_gh_token` fallback saved from the Update Theme screen (the Customizer field was removed in 3.73.2); `hireable` + GraphQL status emoji/message drive availability badges |
| LinkedIn | Hire page profile card; optional `mh_li_token` / `MH_LINKEDIN_TOKEN` for OpenID `/v2/userinfo`; soft OG scrape + field/GitHub fallbacks; share URL helper |

## Intentionally not included

- Page builders, Kadence, theme-options admin
- Gutenberg pattern library on pages (posts still use the block editor)
- Fake testimonials or “3x revenue” style landing modules

## Editor’s notes (3.1.36 SEO)

- Marketing and SEO copy is skill-first (WordPress, plugins, web apps). City names are not required on landings.
- Demo Work card places may still name a town; titles/meta/kickers should not stuff location.
- One-time meta reset: `mh_seo_global_copy_v1` clears saved `mh_f_*` fields that still contain Gettysburg / Adams County.

## Editor’s notes (3.1.x Projects CPT)

- Home hero stays short; kicker leads with craft, not a city.
- Dropped “client” on agency cards and overflow FAQ; kept the agency relationship meaning.
- Did not copy the live About title’s “15+ years” claim into the theme.

## Editor’s notes (3.0.19 copy)

- Split services lede so the Power Platform aside is one sentence, not two.
- Swapped “clients” for “shops” on services fit copy and the Work band (glossary).
- Subject–verb on the contact hint: “sentences are.”
- Combined the two fragment closers on About into one sentence.
- Hero CTAs: filled button is the contact action; GitHub is a text link, not a third button.

## Dev tools

| Command | What it does | Code |
| --- | --- | --- |
| `wp mh theme-update` | Download and install the `theme-latest` GitHub Release zip over HTTPS | `app/theme-updater.php` |
| `wp mh theme-build` | Trigger a new CI build (dispatch `deploy.yml`) | `app/theme-updater.php` |
| `wp mh db-pull` | Export prod DB via SSH → import locally → search-replace URLs | `app/db-migrate.php` |
| `wp mh db-push` | Export local DB → upload to prod via SSH → import + search-replace (requires `--yes`) | `app/db-migrate.php` |
| `bash .github/scripts/db-pull.sh` | Shell-only db-pull (no WP bootstrap required) | `.github/scripts/db-pull.sh` |
| `vendor/bin/pint --test` | Check PHP code style (Laravel Pint) | `pint.json` |
| `npm run build` | Build Vite assets into `public/build/` (gitignored) | `vite.config.js` |
| `wp acorn view:clear` | Clear compiled Blade views (run after any template edit) | — |

SSH credentials for `db-pull` / `db-push` resolve in this order:
1. `--ssh-*` WP-CLI flags (`--ssh-host`, `--ssh-user`, `--ssh-path`, `--ssh-identity`, …)
2. `MH_SSH_HOST`, `MH_SSH_PORT`, `MH_SSH_USER`, `MH_SSH_WP_PATH`, `MH_SSH_IDENTITY_FILE`, `MH_SSH_KEY_PASSPHRASE` constants in wp-config.php
3. Env vars: `MH_SSH_HOST` / `SERVER_IP`, `MH_SSH_PORT` / `SERVER_SSH_PORT`, `MH_SSH_USER` / `SERVER_USER`, `SERVER_DESTINATION_PATH` / `LIVE_WP_PATH`, `SERVER_SSH_IDENTITY_FILE`, `SERVER_SSH_PRIVATE_KEY_PASSPHRASE`

Production hosting is Hostinger (`matthummel.com`). Prefer hPanel backups and WPVibe / `wp mh theme-update` over SSH db-push. Legacy `SITEGROUND_*` env names are not used for deploy.

Passphrase-protected keys need `SERVER_SSH_PRIVATE_KEY_PASSPHRASE` (or an unencrypted deploy key). Cloud Agents often write the key to `~/.ssh/id_ed25519_sg` — that path is auto-detected.

## Stack

Sage 11.2.1 · PHP 8.3 · Tailwind v4 · Vite 8 · Acorn 6 · WordPress 6.6+ · Inter + IBM Plex Sans

## Editor’s notes (3.7.24 glass surfaces)

- `--glass-*` tokens (`:root` light, `html.mh-dark` dark) at the end of `studio.css` feed the scrolled header, `.mh-popout`, `.h-page-nav` and its pills, the header chips, the Get updates preview (`.header-updates__panel`), and the FAQ cards (`--glass-card`, `--glass-card-top`, `--glass-card-blur` read by the 3.7.23 block). Tune opacity, blur or tint there, not per element.
- `@media (prefers-reduced-transparency: reduce)` and `@supports not (backdrop-filter)` reset the tokens to opaque. Keep both when touching the block; the header over photo heroes relies on the translucent surface for readability only after `.is-scrolled`.
- Do not add `backdrop-filter` to large content cards (post/work cards): it is costly on long grids and the effect is meant for chrome.

## Editor’s notes (3.7.25 section illustrations)

- The home section drawings are inline SVG from `resources/views/partials/section-illustration.blade.php`, included by `blocks/section.blade.php` when the Section block's anchor is one of `inside`, `journal-posts`, `newsletter`, `uses`, `write`, `now`, `questions` (the list lives in the block view and the partial). Rename an anchor in the editor and the drawing goes away; add a case to the partial to give a new section one.
- Layout and motion live in `resources/css/illustrations.css` (imported last in `app.css`). The section gets `.mh-block-section--illus` (`position: relative; isolation: isolate`); the SVG is `z-index: -1`, right-aligned to the content edge, `height: calc(100% - 2.5rem)` with `preserveAspectRatio="xMaxYMin meet"` so it never spills into the next section. The FAQ one is bottom-left with `xMinYMax`.
- Colors are `--il-a/-b/-c` (blue, cyan, lime), `--il-card` (card fill) and `--il-bar` (text bars) on `:root` and `html.mh-dark`; gradient stops read them through `.il-s1/2/3`. Do not put hex back in the markup.
- Animations are CSS classes inside the SVG (`il-draw`, `il-type`, `il-float`, `il-letter`, `il-plane`, `il-hand--min/--hour`, `il-today`, `il-chev`, …) using `transform-box: fill-box` (or `view-box` with a fixed origin for the pencil and clock hands). Every keyframe starts from the undrawn state and the default CSS is the finished drawing, so `prefers-reduced-motion` (`animation: none`) shows the complete still image.
- Decorative only: `aria-hidden="true"`, `pointer-events: none`, hidden under 900px (FAQ under 1025px). Checked in Chromium mocks at 1440 / 1024 / 390 in light and dark; a manual pass over the live home page is still needed to confirm text contrast where headings cross the faded edge.

## Editor’s notes (3.7.33 About drawings)

- About's Story, What I build, Selected work, Experience, and Open source drawings are inline SVG cases in `partials/section-illustration.blade.php` (class `mh-illus--about`), rendered by `blocks/section.blade.php` only when `is_page('about')`. They replaced the 3.7.31 CSS-mask `::before` drawings, which could not animate their parts.
- Size and placement live in `resources/css/about-page.css` (top-right, fixed 360:250 box). Motion lives in `resources/css/illustrations.css`: `il-march`, `il-milestone`, `il-ping`, `il-check`, `il-cursor`, `il-click`, `il-ripple`, with `il-step-2/3/4` (1s / 2s / 3s) sequencing on a shared 9s beat.
- Keep the stagger helpers at the end of `illustrations.css`. Any `animation:` shorthand after them resets the delay.

## Editor’s notes (3.7.34 About portrait)

- About's profile photo prints in `blocks/section.blade.php` for the `story` anchor, wrapped with the drawing in `.about-story-aside`. It only shows when the page's `matthummel/hero` block has **Show profile photo** on; the caption comes from that block's **Photo caption**. `blocks/hero.blade.php` skips the portrait on `is_page('about')`.
- Rename the Story anchor and the photo disappears from About (the hero will not bring it back). Layout lives in `resources/css/about-page.css`.

## Reader widget (3.74.0)

Block `matthummel/reader-widget` (`resources/custom-blocks/reader-widget/`), server code `app/reader.php`, behaviour `resources/js/reader.js`, editor panel `resources/js/reader-editor.jsx`.

- **Turn on:** add the block to a post, or Appearance → Customize → Reader widget → Show on all posts.
- **AI setup:** connect OpenAI or Google under Settings → Connectors. Without it, Listen uses the browser voice and Translate links to Google Translate.
- **Make audio or a translation:** edit the post, open Reader audio and translations, press the button. Editing the title or text retires the saved copy until you regenerate.
- **Analytics:** `reader_action` dataLayer event (`listen`, `focus`, `translate`, `share`, `copy_link`). Add a GTM trigger and GA4 tag to record it.
- **Other services:** filters `mh_reader_pre_speech` and `mh_reader_pre_translate`.

**Voices (3.75.0):** Customize → Reader widget sets the narration voice and speaking style; each post can override them and play a sample. Lists live in `mh_reader_voices()` and `mh_reader_styles()`. Press Regenerate to re-record with a new voice.
