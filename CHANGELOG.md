# Changelog

## Unreleased

- **WalkRidge is on sale.** Its Freemius product and plans are in `product-catalog.json` (1 site $59.99, 5 sites $99.99, unlimited $199.99, a year each). The Coming soon badge is gone, and the free edition has its own download button.
- The WalkRidge page matches release 1.10.0: 22 blocks, a Tour details tab, home pages for ghost, food and city tours. Bookings, Field Map and the Block Generator are part of Pro, not sold separately.
- New WalkRidge screenshots. The old shop picture showed a broken product grid. A dead Buyer guide link is removed.
- One-time `mh_product_catalog_v28` refreshes only WalkRidge.

## 3.100.1 — Cobble & Candle free download, and a card overlap fix

- Cobble & Candle has a "Download for free" button in the shop and under its plans, with a line saying what the free edition covers. It links to the 1.14.1 release zip; update `free_edition.release` in the catalog with each release.
- "Choose a plan" for Cobble & Candle, on the shop card and in the compare table, opens its plans page.
- Screenshot cards on the Cobble & Candle sales page keep their title and text inside the card. Tailwind's `size-full` utility was stretching WordPress's "full size" image blocks to the height of the card.

## 3.100.0 — Old Cobble & Candle landing code removed

- Removed the stand-alone Cobble & Candle landing template with its layout, CSS, script, two fonts and starter copy. The live page moved to the "Cobble & Candle sales page" template on January 2, 2027, so nothing uses them. Visitors see no change.
- The Cobble & Candle pricing block has one look, the site's own plan picker.

## 3.99.0 — Guides and sign-up forms as blocks

- Product guides under Support are saved as core blocks: headings, paragraphs, lists, tables, images, quotes and code. Before, each guide was one Classic chunk, so the editor could not work with its parts. The source is still GitHub, and edits made in WordPress are still overwritten.
- The first sync after the update rewrites every guide once. The text does not change.
- A guide with no featured image uses the image of its product's guide hub.
- New Newsletter form block (`matthummel/newsletter-form`), email only or the longer profile form. It replaces the Mailchimp forms that were pasted in as Custom HTML. The pages are changed in WordPress after the update.
- Guide images still load lazily, and lists, tables and code keep their link targets, captions, numbering and order.
- Tables on phones no longer split words in the middle. A table that is still too wide scrolls sideways.
- The strip at the bottom of every page is a named landmark, so screen reader users can find it or skip it.

## 3.98.0 — Cobble & Candle sales page in the site design

- New page template "Cobble & Candle sales page": the whole sales page in the matthummel.com design, with the site header, footer and styles and the copy as page blocks. Old product URLs redirect to it, and it prints the Product data for search engines. The page keeps its current look until it is switched to this template.
- The Cobble & Candle pricing block says "Get plan" and links to the plans page on any page that has a published child page `plans`.
- Card grids have two classes for sales pages: `mh-cards--thirds` (three across on desktop) and `mh-cards--shots` (screenshots at one shape). Card titles under a group heading look like other card titles.

## 3.96.0 — Cobble & Candle plans section in the site design

- The plans section on the Cobble & Candle landing page wears the matthummel.com look (white, navy, Inter). Its buttons say "Get plan" and go to the plans page, where checkout is. If the plans page is not published, they open checkout on the landing page.
- Links to `#buy` on the landing page land on that section. `#pricing` still works.
- The landing page copy can group its feature cards under headings and use the core Table block (classes `cc-group`, `cc-table`).

## 3.95.0 — Cobble & Candle plans page in the site design

- The Cobble & Candle plans page uses the normal matthummel.com header, type, colors and footer (Block page template). The Cobble & Candle pricing block shows the site's own plan picker there, and keeps the product look on the landing page.
- The heading in the closing red band is readable in light mode. It was dark text on dark red.
- Closing bands have side space on phones and tablets again; the text used to touch the screen edge.
- The message shown when checkout can't load points to the Contact page, which every page links to.

## 3.93.0 — Cobble & Candle plans page and video

- A plans page for Cobble & Candle: a child page with the slug `plans` on the landing template. Once it is published, every "See plans" button and the Pricing link go there, and its menu links lead back to the landing page. Without it they go to the pricing section, as before.
- A 91-second product video (`resources/images/products/cobbleandcandle/video/`), shown with the core Video block. Nothing downloads until a visitor presses play, and the first play sends `cc_video_play`.
- New pictures for 1.14.1: the five styles together, and Tonight's Menu. The style cards fit five in a row.

## 3.92.1 — Cobble & Candle facts

- Cobble & Candle facts corrected to match the released code (1.12.0): WordPress 6.9 or newer, six setup steps, eight assistant tools with two off by default, the optional AI helpers, what the free edition does, and what happens when a license ends. "White-label" is now "unlimited client sites".
- The lime rule under a headline phrase no longer runs through the next line, and it follows the phrase when it wraps on phones.
- The ticker clock shows Eastern Time instead of UTC.
- Section numbers line up with the headings on phones and tablets.

## 3.92.0 — Swiss scale

### Design A, second pass: Swiss scale

- White canvas, navy ink, hairline rules. Boxes, tints, rounded corners and lime button fills are gone.
- Much larger headlines, numbered sections with a sticky left track, and a facts row under page titles.
- Product images show in monochrome until hover, with figure captions.
- A ticker with location, time and availability, and a Show grid control in the footer.

## 3.91.1 — TOCguide 1.8.0 product page

- TOCguide page shows release 1.8.0: style editor, letter and Roman numbering, section read times, WordPress 6.6+.
- Seven new screenshots from the plugin repository.
- Fixed the "Is TOCguide really free?" answer, which still described a checkout.

## 3.91.0 — Quiet design A

### Design A, quiet with one loud accent

- New look across the site: solid ink headings, one lime accent, hairline rows, flat cards, and a navy closing band.
- Inner pages: left-aligned heroes with breadcrumbs and eyebrows, two-column service rows, "Built with" on project rows, and a journal grid with the newest post large.
- Removed the old shadows, gradients and gradient headings; old blue and teal tokens now use the design A palette.
- Restored the footer signup messages; fixed focus outlines on navy bands, button text, heading backgrounds and a double-decoded related title.
- Home hero shows a project screenshot with a short proof strip under it; older resume roles collapse; tidier grids, section bands, card text and social icons.
- Lime marker under key words in a page H1 (the editor's Highlight).
- Fixed: journal category labels and related-post excerpts showed HTML entities as text.
- Removed about 59 KB of unused selectors from older stylesheets.
- Projects: on wide screens, project cards show as alternating image and text rows.

## 3.90.1 — TOCguide 1.8.0 on the shop cards

- The TOCguide card on Shop and Plugins shows version 1.8.0 and WordPress 6.6+ (it said 1.6.15 and 6.4+). Data only, in `product-catalog.json`.

## 3.90.0 — Compact page headers

- Inner page headers are shorter: no badge pill, smaller headline, less space.
- Article headers lose the timeline rail and the image no longer runs off the page.
- Share buttons are only at the end of the article.
- Section line drawings and the small labels above section headings are hidden.
- The article sidebar keeps the summary and popular posts only.
- Project cards show one tag and one link. Live demos stay on each project page.
- Journal: posts come first in two columns, the toolbar is search and topics, more posts load on request.
- Journal category pills have more padding and a clearer hover and keyboard focus.
- Support: a product picker at the top, tighter product panels, and fewer buttons.
- Cobble & Candle, Acreline, WalkRidge and TOCguide guides are pages under Support, synced hourly from their public repositories (`wp mh docs-sync`).
- Support lists Cobble & Candle, and every product has guide cards with a line about each. Fixes two dead WalkRidge links on that page.
- Contact: "Rather not use a form?" has call and text buttons and a link grid with readable names.
- Projects page: type filter only, two columns, and cards with image, tag, title, summary and one link.
- About: "How I work" sits beside the profile card on desktop, one point per row, with no overlap.
- Inner and article headers are plain page titles on white, not heroes.
- The first section after a header starts sooner.
- Shop: the four promises moved from the header to below the products.
- Fixed `&amp;` showing in article breadcrumbs and related cards.

## 3.89.0 — Wider Home hero

- The Home hero (desk drawing layout) gives the text more room, sizes the headline to two lines on desktop, and caps the content at 1360px.
- The sticky "On this page" bar is turned off on every page.

## 3.88.0 — New Home hero drawing

- The Home hero shows a developer setting the last of three blocks in place (websites, apps, automation), replacing the desk drawing. Inline SVG and CSS only; still under reduced motion.
- `partials/hero-desk.blade.php` stays in the theme, so switching back is a one-line change in `blocks/hero`.

## 3.87.0 — Service boxes: button links, detail copy, 4 across

- A card that holds a list now turns its closing links into buttons (first one filled green to blue, the rest outlined), the same as cards with a single link.
- New card class `mh-cards--services`: 4 across from 1200px, 2 on tablets, 1 on phones. List cards read left to right, with a "Good for" line (`mh-card__fit`) and a "You get" line.
- The Services page boxes got fuller descriptions (page content, edited in wp-admin).

## 3.86.2 — Green-to-blue boxes, and a background that deepens on big screens

- Boxes (services, repo, resource and theme cards) share one look: a green-to-blue ring and a green-tinted to blue-tinted fill, replacing the lilac fill and grey line. Lists sit as a centred block, and the link button sits on the bottom edge so a row of boxes lines up.
- The page background steps darker at 1440px, 1920px and 2400px wide (page, alternate bands and the area behind), so an ultra-wide monitor no longer reads as a white sheet. Text contrast stays 7:1 or better on the darkest step. Under 1440px only the box fill changes.

## 3.86.1 — Nav bar matches the page width

- The header content (logo, links, Get updates) now uses the same 1920px frame and gutter as the page content from 1100px up, so both edges line up. Menu behavior and markup are unchanged.

## 3.86.0 — Labs look: contrast, space, tables and brand icons

Styles only, in one new last-loaded file, `resources/css/labs-refresh.css`. Markup, copy, the header and the menu are unchanged.

- **Contrast.** Darker body, muted and gray text, stronger card and table lines, a firmer 3px focus ring, 4:1 form-field edges, and a more visible tint on alternate bands.
- **Space.** Roomier sections (`--section-gap` up to 10.5rem) and a slightly wider reading column (800px).
- **Full-screen look.** On large desktops the wide content frame grows to 1920px with a gutter of 5vw (1.5rem to 6rem), so content is never closer than the gutter to the screen edge. Posts and the header keep their own width.
- **Readability.** Balanced headings, no one-word last lines in paragraphs, link underlines in prose (links are not told apart by color alone), 44px tap targets for footer and list links.
- **Buttons.** Every button-like control is the same 48px pill with a heavy label and the same lift on hover. Fill colors are unchanged.
- **Tables.** Navy header row, striped rows, column rules, a hover row and a rounded frame, on block tables, post tables, product tables and the cookie table.
- **Brand colors.** Footer and header social links are filled brand badges (GitHub, LinkedIn, Bluesky, DEV.to, Reddit, RSS and the rest). Labeled links and post share buttons show the brand icon and fill on hover. Coding-app icons (skill chips, tiles, repo cards) use brand colors. Every icon color is at least 3:1 on white and every glyph on a brand fill is at least 4.5:1; dark bands are left alone.

## 3.85.5 — Acreline: Buy now, or download for free

- **Acreline is on sale.** Its Freemius product and plans are in `product-catalog.json` (1 site $59.99, 5 sites $99.99, unlimited $199.99, a year each, same as Cobble & Candle). The "coming soon" flag is gone.
- **Two buttons:** **Buy now** opens the plan picker, **Download for free** saves the free edition. Both show on the shop card, the project hero and the offer band.
- One-time `mh_product_catalog_v26` moves Acreline's stored price from the old $79 placeholder to $59.99, the lowest plan.

## 3.85.4 — Facebook link in the first comment, and post images and videos

- **The blog link now goes in the first comment** by default, added automatically, including for scheduled posts. Choose "In the post" to keep the old way.
- **Generate image** or **Generate video** (8 seconds) from the headline and featured image, in navy or light, with a preview. The file is saved to the media library and attached to the Page post.

## 3.85.3 — Installer link in the download dialog

- **Download dialog** — Acreline's low-upload-limit note now links to the Acreline Installer (`acreline-installer.zip` on the latest wp-acreline release, from v1.6.3). Set in `product-catalog.json` → `acreline.free_edition.installer_url`.

## 3.85.2 — Facebook app secret

- **Fix:** posting to a Page no longer fails with "API calls from the server require an appsecret_proof argument". Add the Meta app secret under Appearance → Social & AI (or `MH_FACEBOOK_APP_SECRET` in wp-config) and each call is signed. Leave it blank if the app does not require it.

## 3.85.0 — Download dialog and PageSpeed scores

- **Download dialog** — Clicking a free download (Acreline Free, TOCguide) still saves the zip right away, and now also opens a "… is downloading" dialog: a "Download it again" link, the three upload steps (Appearance → Themes → Add New Theme → Upload Theme, or Plugins for a plugin), and a note for hosts with a low upload limit. When a product's `free_edition.installer_url` is set, that note links to the installer plugin; until then it points to the host or the contact page. Native `<dialog>`: focus moves to the heading, Escape and the backdrop close it, and focus returns to the button. With JS off the link just downloads.
- **Optional newsletter in the dialog** — An unticked "Email me setup tips and updates" box. Ticking it shows the email field; the download never waits on it. It posts to the same Mailchimp audience and form as the footer signup, adds the product's `free_edition.newsletter_tag` (a Mailchimp tag ID) when set, and sends a `sign_up` event with `signup_source` `acreline_download`. If Mailchimp can't be reached or asks for a captcha, the form finishes in a new tab.
- **PageSpeed scores** — Product pages can show PageSpeed Insights scores for the live demo from the catalog's `pagespeed` entry: mobile and desktop performance rings, plus accessibility, best practices and SEO, the test date, a link to the report and a "Test it yourself" link. Acreline's numbers are from a run on 19 Dec 2026 (mobile 92, desktop 98). Nothing shows if a score is missing or out of range.

## 3.84.0 — Fresh Acreline screenshots

- **Shop** — The Acreline product page has new screenshots from the live demo (home, listings, a listing, agents, contact, book a showing, and the card image). Captions say what each screen shows; the old "land and farm" and "acreage" captions are gone. Version reads 1.5.14 and the block count reads 32, matching the theme's `main`.
- **Catalog** — One-time `mh_product_catalog_v25` refreshes only the Acreline project on sites that already ran earlier catalog migrations.
- **Download free** — Freemium products can list a `free_edition` (GitHub repo, release tag, zip name) in `product-catalog.json`. Acreline points at `acreline-free.zip` on its `theme-latest` release. The shop card and product page show a "Download free" button once that zip exists (a cached HEAD check, 12 hours when found, 1 hour when not; no button if GitHub can't be reached). While Pro is not on sale the card reads Free; once Freemius plans are set, the free zip sits beside "Choose a plan".

## 3.83.0 — Journal topics, Labs cards, project stories

- **Journal topic filter** shows only categories with at least one visible post. Theme-only groups (DEV.to, Archived, Uncategorized) never show, and counts match what the archive lists. A category whose posts are all noindex no longer opens an empty page. Same list in the post sidebar.
- **Lab card block** (`matthummel/lab-card`) for the new Labs page: name, summary, stack badges, "What I'm testing", a status badge (Prototype, In Progress, Live Experiment, Coming Soon), and optional demo, GitHub and Journal links. Every value is edited in the block sidebar.
- **Projects page cards** show a short "Problem / What I built" pair and a Journal post link, from new `card_problem`, `card_built` and `journal_path` keys in `product-catalog.json`.
- Category names with an ampersand ("Business Apps & Automation") print as "&", not "&amp;", in topic pills, post cards, the sidebar and archive breadcrumbs.
- Journal seed copy lists the five new topics, each linking to its archive. Post sidebar role line reads "Full-stack web developer".

## 3.82.0 — More Facebook Page options

- **Attach:** link preview (the default), the featured image as a photo with alt text, or text only.
- **When:** publish now, schedule (10 minutes to 30 days), or save unpublished on the Page.
- Optional button on the link preview, country limit and first comment.
- After posting: publish now, show reactions, comments and shares, update the text, delete, or forget a post already removed on Facebook.
- **Check connection** says plainly when the Page token has expired.

## 3.81.0 — Social buttons work again, and more Bluesky options

- **Bluesky post options:** link card with image (the default), or featured image with alt text; who can reply; quote posts on or off; topic tags; language; and a follow-up reply.
- Links, @mentions and #tags typed in the text are clickable.
- After posting: **Show likes and replies** and **Delete from Bluesky**.
- Line breaks are kept, and long links no longer push a post past Bluesky's 300 limit.
- Fixes **Generate** and every other button in the social box. A missing semicolon stopped the editor script, starting in 3.77.0.
- Each card has a separate **Post preview** box that shows exactly what gets posted.

## 3.80.0 — Social drafts save as you write

- Drafts now save on their own after you generate, revise, undo, or type. No post update needed.
- **Generate** on Bluesky writes a new draft into the box. **Undo** brings back your old text.

## 3.79.2 — Content assistant finishes long posts

- Fixes “The AI request failed” on **Easier to read** and other suggestions. Claude’s thinking and long replies were using up the output limit.
- A cut-off or declined reply now says why.

## 3.79.1 — Claude uses the WordPress connector key

- Social drafts and the Content assistant now use the Anthropic key saved under Settings, then Connectors. The theme’s own Claude field is only a backup.
- Fixes “HTTP 401: invalid x-api-key” caused by an outdated key in the theme field.

## 3.79.0 — Say who a social post is for

- **Who it is for** now takes more than one reader per card.
- Drafts open with a matching line, such as “For shop owners and agencies:”. Reddit drafts skip it.

## 3.78.0 — Content assistant on the post editor

- A **Content assistant** box takes a plain request, such as boosting the content or the SEO score.
- It suggests title, text, new-section and Rank Math field changes. Nothing changes until you apply it.
- Basic SEO checks show what passes. They are not the Rank Math score.

## 3.77.0 — Social drafts follow your writing rules

- Each social card on the post editor has **Reader**, **Angle**, and **Length** filters. Choices are saved per post.
- AI drafts now get your writing rules, and each card flags banned phrases, em dashes, hashtags, “we”, and long sentences.
- A **preview** on each card shows the text before you post. The post confirmation repeats it, and empty drafts can no longer be posted.
- A **Revision request** box rewrites the draft the way you ask, with Undo.

## 3.76.0 — Request page for updates and fixes

- New **Update request form** block for asking about a change or fix on an existing site. Requests reach the same inbox as the contact form, with the subject "Update request".
- A **/request/** page is created once as a **draft**. Read it, edit the copy in the block editor, then publish it.
- The thank-you page says "Request received" after a request.
- A comma in a sender's name can no longer add a second reply address to form emails.

## 3.75.0 — More human narration voices

- Customize → Reader widget now has a voice picker (OpenAI Marin, Cedar and others; Google Gemini voices) and a speaking style. Each post can override both, with a **Play sample** button.
- With no voice picked, narration uses Marin, or Sulafat when only Google is connected, instead of the provider’s default.
- Posts read by the browser now start with its most natural voice, and visitors can choose another.
- Existing recordings keep their old voice until you press Regenerate.

## 3.74.0 — Reader widget on posts

- New **Reader widget** block above post text: Listen (with back, forward, speed), Translate, Focus mode, Text size, Share, and Comments, with WordPress core icons.
- Appearance → Customize → **Reader widget** turns it on for every post, and sets the translation languages and AI voice. Each post can hide the automatic widget.
- The post sidebar has a **Reader audio and translations** panel that makes narration and translations with the WordPress AI Client and saves them. Visitors never trigger an AI request. Posts without narration use the browser’s voice; languages without a saved translation link to Google Translate.
- Narration made by the official WordPress “AI” plugin is played too.
- Posts whose widget has Share no longer repeat the share row in the post header.

## 3.73.2 — No GitHub token field in the Customizer

- Removed the GitHub section from Appearance → Customize. Set `MH_GITHUB_TOKEN` in `wp-config.php`, or use the Save token form on Appearance → Update Theme. A token already saved in theme settings is still read as a fallback. Update Theme shows a **Remove saved token** button while one is saved, so it can be replaced or cleared.

## Unreleased

- Docs: `docs/gtm/random-post-click.md` lists the GTM steps for the 404 page's Surprise me link (`random_post_click`).

## 3.73.1 — Update Theme shows when the zip was built

- Appearance → Update Theme now shows the age of the zip itself, not the date the `theme-latest` release was first published. After a build it no longer says "4 months ago".
- `.cursor/` and `.cursorignore` are ignored by Git.

## 3.73.0 — Ready for WordPress 7.2 "Vince"

- Tested up to WordPress 7.2 (`style.css`, `readme.txt`). The design is unchanged.
- The 404 page has a **Surprise me** link to the new `/?random` endpoint, which opens a random published post. The link is `nofollow` and only shows when core has random redirects (WordPress 7.2 or newer) and they are turned on.
- New `docs/WORDPRESS-7.2.md` lists what 7.2 changes and what the theme already covers.

## 3.72.3 — Cobble & Candle landing page loads again

- The landing page template no longer breaks Blade: a comment containing the php directive word was paired with the later PHP block, so the page returned a critical error.

## 3.72.2 — Heading ids never reuse a block anchor

- A generated heading id no longer takes an id already used by another element, such as a Summary box anchor.

## 3.72.1 — Summary box links work on pages

- The links made by **Fill from the post headings** now jump to their sections on pages, not only on posts. Page content is otherwise left as it is.
- A heading id typed in the editor is never taken by another heading's generated id.

## 3.72.0 — Summary box can list the post headings

- New **Fill from the post headings** option on the Summary box: each H2 becomes a link that jumps to its section, with an optional setting for H3 subheadings.

## 3.71.0 — Summary box block, and a folder for custom blocks

- **Summary box:** a new block for key points, with sidebar controls for header and accent colours, background, border, corner radius, padding, text size and shadow, plus three ready-made styles.
- **`resources/custom-blocks/`:** new custom blocks go here, one folder each, and register themselves.

## 3.70.1 — A clearer "At a glance" box

- The summary box in Journal posts has a navy header with a lightning mark, a white checklist with lime check marks, and a divider between points.

## 3.70.0 — One design for every Journal post

- **Answer box:** the first paragraph of every post now sits in a blue rounded box. Nothing to set in the editor.
- **Step style:** a Group block has a new "Step" style (blue rule down the side) for how-to steps, and images inside a step get the same card look as other post images.

## 3.69.2 — Block theme internals from the site root

- **Dependency list hidden:** `vendor/`, `composer.json` and Blade templates in theme folders now return 403. The server does not read the theme folder's `.htaccess` (the 3.69.1 rules had no effect), so the theme adds three rules to the WordPress block of the site root `.htaccess` through the `mod_rewrite_rules` filter. They are written the first time an administrator loads wp-admin after the update. If the file cannot be written, the theme retries once an hour.
- To remove them: delete the filter and save Settings → Permalinks.

## 3.69.1 — Review pass: type scale, line length, small text, hardening

- **Heading scale:** the page title (h1) is now the largest heading on every page. Section titles (h2) had been bigger than it: 56px against 42px on desktop, 37px against 30px on phones. The h1 now runs 36px to 60px and section h2s 28px to 48px.
- **Line length:** section intros and FAQ answers stop at about 70 characters a line. Some ran 96 to 126.
- **Small text:** pills, badges, eyebrows and meta lines that sat at 11.5px to 12.5px are 13px.
- **Line height:** two compact headings get more room.
- **Home headline:** stays on three lines beside the artwork (42px to 52px from 901px wide). At 60px it wrapped to four.
- **XML-RPC off:** `xmlrpc.php` now answers 403, and the RSD link that advertised it is gone from `<head>`. It answered 200 before, even with every method switched off.
- **Dependency list:** the theme `.htaccess` now refuses `vendor/`, `composer.json` and Blade templates with rewrite rules. The older `FilesMatch` block was not being honoured on the live server, so `vendor/composer/installed.json`, `composer.json` and Blade source were readable. Check all three return 403 after install; if they do not, the rule has to go in the site root `.htaccess`.
- **Hardening:** procedural theme PHP files (`functions.php`, `index.php`, `comments.php`, `app/*.php`, `mu-plugins/`) exit when requested directly instead of throwing a 500. Autoloaded classes in `app/Providers/` and `app/View/Composers/` have no guard, because Composer loads them outside WordPress. Archive titles and descriptions pass through `wp_kses_post()`. Three JSON-LD and gallery encoders use `wp_json_encode()`.

## 3.69.0 — Navbar and main navigation, Vince treatment

- **Header bar:** white, with the blue-cyan-lime rule across the top and a cool gray line below. The soft tinted gradient and the drop shadow are gone.
- **Desktop links:** no more filled blocks. Hover and keyboard focus draw the short gradient rule under the label, and the current page keeps that rule with a bolder, darker label.
- **Mobile menu:** a white panel with numbered rows (01 to 07), mono caps "Menu" and "Elsewhere" labels behind the gradient rule, and a white close button. Hover and focus keep the navy-to-blue fill with white text from 3.67.1.
- **Menu button:** a white square with the cool gray line, matching the cards.
- Get updates stays the navy pill.

## 3.68.1 — Light newsletter form and popup

- **Form fields are light.** The Mailchimp email field (footer, Get updates page, popup) is white with dark text instead of navy. Its border is dark enough to see, and the placeholder is readable.
- **The popup is light.** White card, dark heading and text, blue links, and a lighter dim behind it. The signup card on Get updates matches.
- The Join and Subscribe buttons stay the navy pill, like Get updates in the header.

## 3.68.0 — Light heroes

- **No navy hero background.** The Home hero, page heroes and post heroes sit on a white-to-light-gray canvas with dark text. Headings use the green-to-blue gradient already used on light sections.
- **No dot animation.** The dot grids, the drifting and glinting dots, the corner glows and the faded photo behind page heroes are gone. The three-colour rule along the bottom edge stays.
- **Header:** it always wears its light look (dark links on a pale bar) instead of starting white-on-navy and switching on scroll.
- **Hero controls:** secondary buttons, fact chips, share buttons and the eyebrow pill are white pills with a cool gray line and dark labels. Links in a hero are the accent blue, and keyboard focus is a 3px blue ring.
- **Lighter pages:** the hero background photo is no longer printed on Home or on page heroes. It used to load on every page that had one.
- The CTA band, contact aside, newsletter popup and project stat cards are still navy panels.

## 3.67.3 — Readable text in the newsletter popup

- The newsletter popup is a navy panel, but its eyebrow, intro and fine print came out dark gray and its links dark blue, because light-theme and footer text colours were winning inside it. They are light again: cyan eyebrow and links, soft blue-gray text.
- The popup and the signup card on Get updates no longer pick up the white card frame from 3.67.0.

## 3.67.2 — Mobile header buttons on the right

- On phones and tablets (900px and under) the Get updates button and the menu button sat next to the "Matt Hummel" brand. They now sit at the right edge, with the menu button last. Desktop is unchanged.

## 3.67.1 — Readable footer signup form and mobile menu states

- **Footer signup form:** the "Get updates" lede, the Mailchimp fine print and its Privacy link were pale text meant for a navy footer, on a footer that is now light. They are dark gray, and the Privacy link is blue and underlined. The Privacy, Terms and Cookie choices row is darker too.
- **Mobile menu:** hovering or tabbing to a menu row filled it blue while the label stayed blue, so the label vanished. The label and arrow now turn white on a navy-to-blue fill, with a 3px focus ring.
- Checked at 390px and 1280px against the live pages with the new stylesheet swapped in.

## 3.67.0 — Vince treatment across the site, accessibility pass

- **One palette: blue, cyan, lime.** The light theme's violet accents are gone. Card shadows, lavender borders, the purple sidebar labels, FAQ question gradients and the last stop of the brand gradient now use the blues from the WordPress 7.2 "Vince" graphics. The `--violet-*` tokens keep their names but hold blues, so older rules pick up the change without edits.
- **One card frame.** Service cards, post cards, sidebar cards, repo cards, résumé cards, skill tiles, shop extras and the author bio share a white fill, a 1.5px cool gray line (`#d5dde8`) and a 20px radius. Hover and keyboard focus tint the line blue.
- **Tinted bands.** Every second section on a block page sits on `#f4f7fb`, so the white cards read as cards.
- **Tag pills** (theme, plugin, category, skill and count pills) are mono caps, like the tags on the graphics.
- **Accessibility:** stand-alone links in the footer, the legal row, sidebar topics, the author bio and hero facts are 28px tall instead of 24px. Pills and small controls get one clear 3px focus ring, in the darker accent blue on the light footer.
- Styles: `resources/css/vince.css`, loaded last. Cobble & Candle's landing page is untouched.

## 3.66.0 — Light only, bold post hero, one contact CTA per post, infographic post body

- **The site is light only.** Dark mode is gone: the sun/moon button in the header, the early script that switched the page to dark before paint, the `mh-theme` saved choice, the "Dark mode" item in the editor's options menu, and every `html.mh-dark` and `prefers-color-scheme: dark` rule (about 75 KB of source CSS across 19 files). Dark used to be the default, so most visitors will see the light design for the first time. Heroes, the footer and the post CTA card stay navy; that is part of the light design. The removed rules are kept in `docs/archive/dark-mode-3.65.css`, which is not imported or built. The Cobble & Candle landing page keeps its own light/dark switch (`cc-theme`), which is separate. The privacy page no longer lists `mh-theme`.
- **Section eyebrows** across the site use the mono caps and short gradient rule from the WordPress 7.2 graphics. Hero pills and eyebrows on navy bands are unchanged.
- **Post hero:** the featured image is now a wide glowing card beside the title (about 2.5 times its old width on a desktop), and it bleeds past the text column on wide screens. The breadcrumb is a mono eyebrow behind a gradient rule, the title is larger, and the author, date and read time sit on a timeline rail with one node each, the last one lit. A dot grid sits behind it all. These pieces come from the WordPress 7.2 graphics. Phones stack title, image, share. Styles: the end of `polish.css`.
- **One contact CTA per post.** A post page had up to six: a note under the post, two links in the author bio, the end card (with a second "Hire me" button), a sidebar button and a sidebar "Open for work" card. Now there is one. If the post body links to `/contact/`, that link is it and the end card is not printed. If the body has none, the end card shows with a single "Say hello" button. The header and footer "Contact" links are site navigation and stay. The "Note under each post" field (`write_share_note`) no longer prints on posts.
- **Post body reads like an infographic, with the same HTML.** The first paragraph is a larger lead with a gradient bar. Each H2 gets a mono section number and a short gradient rule. An "At a glance" heading and its list join into one summary card. Tables are cards with a navy header and zebra rows, and scroll sideways on phones. Image blocks are rounded cards with a mono caption. Questions under a "Questions…" or "FAQ" heading get a Q badge. Nothing in post content changes, so headings, lists, tables and links are exactly what search engines read before.
- **Rules and a build skill for post graphics:** `.claude/rules/journal-graphics.md` sets what every post gets (a dark featured image, at least two light cards, one CTA) and the rule that a card never replaces text. `.claude/skills/post-graphics/` holds the generator (`lib.mjs`) that draws both styles from the theme's own fonts.

## 3.65.0 — Home hero desk drawing, section drawings you pick, self-hosted fonts

- **Page hero → Background → "Calm gradient + desk drawing (Home layout)":** an animated line drawing of a developer at a desk beside the hero copy, in the same blue to cyan to lime line style as the section drawings. The screen types code, a block card and a "deploy passed" pill float, the speed gauge sweeps, the coffee steams. Inline SVG and CSS (`partials/hero-desk.blade.php`, `illustrations.css`), `aria-hidden`, no image request, and the finished drawing is the still frame under `prefers-reduced-motion`. It sits in a fixed 480:380 box, so it can't shift the layout. On phones it shows smaller under the buttons. The "Featured theme" option is still there.
- **Section block → Drawing:** pick any of the line drawings (browser and cursor, git branch, site/plugin/app layers, posts, envelope, and the rest) for any section on any page, or None. "Auto" keeps the old behaviour, where the drawing follows the section's anchor, so existing pages don't change. A picked drawing sits top right in a fixed box and the section intro stays clear of it.
- **Fonts are self-hosted.** Inter and IBM Plex Sans (variable, latin and latin-ext) and IBM Plex Mono 400/500 ship in `resources/fonts/` (OFL 1.1, licenses included) through `resources/css/fonts.css`, imported by `app.css` and `editor.css`. The Google Fonts stylesheet and its two extra connections are gone from the front end and the editor. The two latin files every page paints with first are preloaded.
- **The main stylesheet starts downloading earlier.** A `<link rel="preload">` for `app.css` now comes before `wp_head()`, which prints about 45 KB of inline block and global styles first. The stylesheet itself keeps its place in the cascade.

## 3.64.0 — Résumé dates you can read, Cobble & Candle source link

- **Product links:** shop cards, the home page's featured theme and other product cards now link straight to a product's own sales page when it has one (Cobble & Candle: `/wordpress/restaurants/cobble-candle/`), instead of `/themes/cobbleandcandle/` and its 301.
- **Résumé timeline:** each role now shows its dates as one line in the card ("Mar 2025 – Jul 2026 · 1 yr 5 mos"), printed as `<time>` elements with `startDate` and `endDate` on the role. The rail keeps one chip: the year the role ended, or "Now". The old start chip sat at the bottom of the card, so a role read "Jul 2026 … Mar 2025" with the card in between, and screen readers heard "Current, Now, Current" on the freelance row. The freelance role now starts Aug 2026. `App\mh_resume_period()` parses the period and works out the length. A year-only period ("2019 – 2021") prints as years with no month count, and a period it can't read ("2019-2021") prints exactly as saved.
- **Freelance entry** leads with the 2026 work: three themes with public repos and live demos (Cobble & Candle, Walkridge, Acreline), the Cobble & Candle 1.11.0 block editor and Interactivity API rebuild, the PR and CI process, and TOCguide.
- **Cobble & Candle:** the landing page footer links the theme's source repo (now public). The catalog entry has the repo, version 1.11.0, "WordPress 6.9+", and names the tools behind the WCAG 2.2 AA line (axe-core and Lighthouse). A one-time `mh_product_catalog_v24` refresh brings those fields to sites that already ran v23. The source link carries `data-track="social_or_repo_click"` and the owner guide link `data-track="docs_view"` for GTM.
- **Footer:** a "For hiring teams" link (`/hiring/`) shows once that page is published (pages only: `mh_is_published_path()` no longer matches a post with the same slug), in the fallback list and the first-load Footer menu seed. On a site that already has a Footer menu, add the item in Appearance → Menus.

## Unreleased — Cobble & Candle redirects to its landing page

- The old Cobble & Candle product page (`/themes/cobbleandcandle/`) now 301s to the landing page at `/wordpress/restaurants/cobble-candle/`, and so do its older addresses (`/projects/cobbleandcandle/`, `/product/cobbleandcandle/`, `/concept/cobbleandcandle/`) in one hop. The target is whichever published page uses the Cobble & Candle landing template, so moving that page later needs no code change. Query strings are kept. `mh_product_landing_templates()` lists products that have a landing page.
- The landing page's Product structured data printed a stray PHP fragment where `"@context"` belonged (Blade read the key as its `@context` directive). The JSON-LD is now built in a `@php` block, so `@context` is `https://schema.org` again.

## Unreleased — Footer reads your settings

- The footer social icons now use the **Profile links** fields on Appearance → Social & AI (GitHub, LinkedIn, DEV.to, Bluesky, Reddit). Bluesky follows the handle on that screen unless you set a URL. A blank field keeps the old default.
- The footer Site column now reads **Appearance → Menus → Footer Navigation**. The Footer widget area still wins when it has widgets, and the old list shows only if no menu is assigned. On first load the Footer menu is filled with the full link list (once, `mh_footer_menu_v1`), unless it already has more than 4 items.

## Unreleased — Code blocks in the brand colours

- Code windows drop the grey VS Code look for the site's own: a navy panel, a blue to cyan to lime stripe, and matching dots. Syntax colours follow the same palette (keywords cyan, strings lime, functions blue).
- Code blocks on block pages now get the same window as posts, with the language label and a Copy button.
- Long code scrolls inside the window (30rem tall at most), and the scroll area can be reached by keyboard. Markdown and plain text wrap instead of scrolling sideways.
- Inline code is a blue chip on light pages and a cyan chip in dark mode. It was orange on near-black in both.

## Unreleased — Live site check block

- New **Live site check** block (`matthummel/site-check`) for block pages. It shows a pass or fail row for ten checks on this site: five on whether Google and AI tools can read it (search engines allowed, Googlebot and ChatGPT search not blocked in robots.txt, home page indexable, sitemap answers) and five on basic security (HTTPS, HSTS, nosniff, a framing header, XML-RPC closed). A sidebar switch hides the security group.
- The site runs the checks itself and stores the result. Visitors always get the stored copy; a cron event refreshes it twice a day and purges the page's LiteSpeed cache, and the block shows when it last ran. Every check reads something visible from outside the site, so nothing private is published.

## Unreleased — AI search checklist in the footer

- The footer's Site column links to the new AI Search Checklist page (`/ai-search-checklist/`). Like the handoff checklist link, it shows only while that page is published.

## Unreleased — Project feature lists open by default

- Project pages showed the first ten features and kept the rest behind a closed "Show all features" toggle. The list now opens by default, so every feature is readable without a click. Visitors can still collapse it with "Show fewer".

## Unreleased — Freemius legal wording

- The Privacy and Terms page templates now carry the wording Freemius asks sellers to publish. Privacy names Freemius, Inc. as Merchant of Record, lists the data it collects (name, email address, billing details, transaction information), says why (payments, subscriptions and licenses, billing support), and links its privacy policy. Terms say Freemius handles payment, billing and sales taxes, that its checkout terms also apply, and that I stay responsible for the theme and its support. "Last updated" is now November 27, 2026.
- The live Privacy and Terms pages are block content. Paste the same wording into them in the editor; these templates are the fallback.

## 3.63.1 — Cobble & Candle landing page: screenshot viewer, even spacing, light and dark

- Every screenshot on the landing page opens a larger version in a popup. The popup shows the whole image (the tiles crop it), has previous and next buttons and a counter, closes with Esc, the Close button or a click outside the picture, and returns focus to the screenshot you opened. Arrow keys move between screenshots. Without JavaScript the images stay plain. Each open sends `cc_screenshot_open` (the image name only) to Tag Manager.
- Spacing: WordPress's block-gap margin and an over-strong reset were flattening the page's own spacing, so cards sat at uneven heights and parts of sections bunched together. The page's spacing rules now apply, with more room between headings, intros and grids, between tiles and their captions, and in the hero. Phones get full-width buttons and larger gaps, and the header "See plans" button no longer wraps.
- A Light / Dark switch in the header. It follows the visitor's system setting until they choose, saves the choice in the browser (no cookie), and applies it before first paint. The light palette keeps text and accents above 4.5:1 contrast; the pricing panel and closing band keep their colours in both modes, and the header logo swaps to the light version.

## 3.63.0 — Cobble & Candle landing page rebuilt from core blocks

- The landing page copy is now block content, built from core blocks (Group, Heading, Paragraph, Image, Buttons, List and Details) and edited in the block editor on the live site. The Blade template only draws the header, the sticky price bar and the footer around `the_content()`.
- The plans and the Freemius checkout are one dynamic block, `matthummel/cc-pricing`, which reads prices from the product catalog. A price change is still one edit there.
- First install seeds the page once from `resources/data/cc-landing.html`, only when the page's content is empty, so later edits in the editor are never overwritten (option `mh_cc_landing_seeded_v1`).
- Updated copy covers what 1.5.x added: the Journal, newsletter sign-ups and 21 social networks, payments accepted, event tickets and sign-ups, the menu search, allergen filter and print view, and plain edit forms.
- New sections: **The look** (four styles and the pages in them) and **Theme settings** (the Brand, Look, Blocks, Connect services, Newsletter and Social tabs), plus **What owners see in the dashboard**.
- Fresh screenshots from Cobble & Candle 1.5.1 are in `resources/images/products/cobbleandcandle/new/` (the front, the Theme Settings tabs, the plain edit forms, bookings and Status). The product catalog's screenshot list now points at them, so product pages and the landing page show the current theme. Cobble & Candle's product entry refreshes once on update (`mh_product_catalog_v23`), the same way as the last copy refresh, so edits made to that entry on the live site are replaced. The October images stay in place and are no longer used by the landing page.
- Button clicks in the content are tracked from a `cc-track-<name>` class on the Button block (`cc_cta_click`), as the header and sticky buttons are from `data-cc-track`.

## 3.62.0 — Google Ads switch for the Cobble & Candle landing page (off)

- Added a placeholder switch for Google Ads, `mh_google_ads_enabled()`, **off by default**. While it is off, nothing changes for visitors: ad storage stays denied everywhere and the banner says "Analytics cookies".
- When Ads is ready, return `true` from the `mh_google_ads_enabled` filter. Ad storage, ad user data and ad personalization are then granted outside the EEA, UK and Switzerland and denied inside until the visitor says yes, and the banner covers analytics and Google Ads in one answer.
- The Cobble & Candle landing page is forced to `index, follow` through `wp_robots` and `rank_math/frontend/robots`, overriding the `noindex` set in Rank Math on that page. If the page is still missing from `sitemap_index.xml`, clear the page's Robots Meta in Rank Math, because the sitemap reads that saved setting.
- The landing page footer has a "Cookie choices" button that reopens the banner, as the main site footer does.
- Google Ads conversion tags go inside the Tag Manager container, not in the theme. Steps: `docs/gtm/google-ads-setup.md`. The privacy policy page must mention Google Ads cookies before the switch goes on.

## 3.61.2 — Product names with "&" read correctly in checkout and email

- The Freemius checkout title for Cobble & Candle was sent as "Cobble &amp;amp; Candle", and the "Ask about" form on its page put "Note about Cobble &amp;amp; Candle" in the subject. Both now carry a plain "&".
- Same fix for screenshot alt text on the Cobble & Candle landing page, product card labels and alt text, the project video labels, and the thank-you page images. Each ran `esc_attr()` inside `{{ }}`, which escapes twice.

## 3.61.1 — Screenshot thumbnails carry their captions as alt text

- On product pages, each gallery thumbnail now has its screenshot caption as its alt text. Before, the caption was only an `aria-label` on the button and the image's alt was empty, so search engines and AI crawlers read 19 unlabeled images on the Cobble & Candle page.
- The text is not in the template. It comes from each product's **Screenshots (url|caption per line)** field, which is seeded from `resources/data/product-catalog.json`. Edit a caption there and the alt text follows. A screenshot with no caption falls back to "Screenshot of [product]".
- Fixes captions with an ampersand showing as `&amp;` ("Ember &amp; Arch"): the gallery attributes were escaped twice.

## 3.60.4 — Old privacy template matches the live page

- The Privacy Policy page template no longer lists HubSpot, Bing / Microsoft UET or the Meta Pixel. None of them run on the site. The page text, cookie table, sharing list and opt-out cards now say Google Analytics (through Tag Manager, with the consent banner) and Google Fonts. The live Privacy page is block content and was edited in the editor; this keeps the fallback template from showing the old claims.

## 3.61.0 — Cobble & Candle: built for AI search

- Cobble & Candle's product page, shop listing, landing page and search title now lead with what the theme does for AI search: an llms.txt file built from live hours, menus, rooms and events; read-only tools for AI assistants (WordPress 6.9+, through the MCP Adapter); and robots.txt rules for the published AI crawlers. Three new FAQs say plainly what it is not (it does not call an AI service or write content), which services it works with, and what the assistant tools need.
- The landing page gets three AI cards at the front of the feature grid.
- Refreshes once on update (`mh_product_catalog_v22`, Cobble & Candle only). Rank Math titles and descriptions edited in wp-admin win.
- The catalog version is now 1.6.0, the Cobble & Candle release with these features (Core 1.6.0, which theme 1.6.0 requires). Release it in Freemius before this goes live.

## 3.60.3 — Shorter footer credit

- The footer credit now reads "Built with WordPress, planned with Claude Code." The Sage and PHP mentions are gone. Claude Code still links to its product page.

## 3.60.2 — Cookie choices sits in the footer menu

- The Cookie choices button is now part of the footer legal menu, after the last link, at the same size and color as Privacy and Terms (it also follows a custom Footer bottom menu). It still reopens the consent banner.

## 3.60.1 — Footer newsletter box holds its contents

- The Get updates box in the footer was cut short: the form, button and the "Sent with Mailchimp" line spilled out below the panel and over the bottom bar. Cause: Tailwind scans the whole repo, found the footer widget id `block-12` in `docs/MAILCHIMP.md`, and built a real `.block-12 { block-size: 3rem }` rule. Docs, rules and the changelog are no longer scanned, and a footer widget is always as tall as its content.
- The Mailchimp form in the box is one full-width email field and button, and the fine print sits inside the panel in a readable color.

## 3.60.0 — Mailchimp newsletter from the post edit screen

- A **Mailchimp newsletter** box on the journal post editor (side column). Three steps, all by hand: **Create draft**, **Send me a test**, **Send to subscribers**. Nothing is sent when a post is published or saved. Send asks for a confirmation, runs Mailchimp's send checklist first, and a post can only be sent once.
- The draft is a short, plain email: featured image, title, a summary, and one button to the post, with the unsubscribe link and address Mailchimp requires. The subject is the post title.
- Set up in `wp-config.php`: `MH_MAILCHIMP_API_KEY` and `MH_MAILCHIMP_LIST_ID`. Optional: `MH_MAILCHIMP_FROM_NAME`, `MH_MAILCHIMP_REPLY_TO`, `MH_MAILCHIMP_SERVER`. The key is never stored in the database or the repo. Without the two required constants the box says it is not set up.
- The site's own newsletter signup is still Hostinger Reach. The Mailchimp audience has to be the list you want to email.

## 3.59.2 — Roomier footer signup

- The footer signup box has more padding inside (2.25rem on desktop, 1.5rem on phones), more space between the field, the button and the text above them, and the Subscribe button sits above anything near it.
- No feed link or feed address box can render inside the signup box. The footer social row already had no RSS icon from 3.58.6.

## 3.59.1 — Consent banner only in Europe

- Analytics is denied until the visitor agrees only in the EEA, the UK and Switzerland (Consent Mode region defaults, set by Google from the IP address). Everywhere else it is granted, with no banner. Ads stay denied everywhere.
- The banner shows automatically only when the browser's time zone is European. A European visitor it misses stays denied and untracked. The footer Cookie choices button works for everyone, and a saved answer is applied on every visit.

## 3.59.0 — Google Tag Manager container

- The site loads one Google Tag Manager container (GTM-5H3KSG9X) from `app/setup.php`: the head script at `wp_head` priority 1 and the noscript frame at `wp_body_open`. Logged-in administrators get neither. Consent Mode v2 defaults (all denied) print before the container. Change or switch it off with the `mh_gtm_container_id` filter.
- GA4 now goes through the container (Google tag plus 11 event tags; the import file is `docs/gtm/matthummel-gtm-container.json`). Turn off Site Kit's Analytics tag placement when this ships, or each pageview is counted twice.
- A consent banner (`partials/consent-banner.blade.php`, `resources/js/consent.js`) asks once: Allow analytics or No thanks, same size and weight. The answer is saved in localStorage (`mh-consent`, no cookie) and sent to Tag Manager as a consent update; a saved yes is re-applied before the container loads. A Cookie choices button in the footer reopens it. Ads stay denied.
- New rule `.claude/rules/gtm-ga4-analytics.md` and skill `.claude/skills/gtm-setup`.

## 3.58.6 — Footer signup panel, no footer RSS icon

- The Get updates form in the footer sits in its own panel with more padding, a clearer heading and intro, a larger label, a full-width pill email field, and a full-width Subscribe button. The success and error message use the same panel style. Contrast stays above 4.5:1 for text and 3:1 for the field border.
- The footer social row no longer shows the RSS icon. The feed is still linked in the header and on posts.

## 3.58.5 — Payment recovery page stays out of search

- The Payment recovery page is a card-update screen that Freemius links from failed-payment emails. It was indexable, in the sitemap, and linked from nowhere on the site. It now gets `noindex, follow` the same way the thank-you page does, through core `wp_robots` and Rank Math's `rank_math/frontend/robots`. The two templates share one list, `MH_NOINDEX_TEMPLATES`, in `app/filters.php`, and the old `mh_noindex_thankyou_robots()` is now `mh_noindex_utility_robots()`.

## 3.58.4 — Checkout text is readable

- Freemius checkout type, buttons, fields, and links keep WCAG 2.2 AA contrast in the light checkout and in dark mode. The dark scheme was painting near-white words on a white page, because one token is both the page color and the text on a dark panel.
- The form uses navy, blue, Inter, and IBM Plex. The pay button is blue with white type. A thin blue-to-teal-to-green stripe sits on the button. Teal and green are not used as text colors, because white type on those fills fails contrast.
- Checkout tells the buyer it is a yearly license, that Freemius emails the receipt and key, and that the renewal total and the existing 30-day defect refund are shown. Prices, trials, and the success redirect are unchanged.
- The payment recovery page says the charge failed, that a new card is saved, and that Freemius retries and emails the result. A saved card shows a short confirmation. The fallback email is hello@matthummel.com.

## 3.58.3 — Payment recovery script is not delayed

- LiteSpeed was rewriting the Freemius checkout script on the payment recovery page into a delayed tag, so the card form would not open on load. The script now uses the same `data-no-optimize` and `data-no-defer` marks as the dark-mode script.

## 3.58.2 — Payment recovery page no longer hangs

- The Payment recovery template called `the_post()` with `@php()` and then opened a second `@php` block. Blade left the loop pointer unmoved, so the public page never finished. One `@php` block now advances the post and decides the copy.

## 3.58.1 — Freemius checkout colors and a payment recovery template

- Checkout custom CSS for the Cobble & Candle plan lives in `resources/css/freemius-checkout.css`. Freemius loads that file from an HTTPS URL (Plans → Customization). It is not part of the site bundle. Colors follow the navy, blue, and gray palette. Headings use Inter and body text uses IBM Plex Sans. Dark colors apply under `html.mh-dark` and, on the Freemius checkout host, when the operating system is in dark mode.
- New page template, Payment recovery. Assign it to the page Freemius uses for failed-payment emails. The template loads `https://checkout.freemius.com/js/v1/` so the card form can open. The words on the page stay in the page body.
- Checkout success redirection stays off.

## 3.58.0 — Project pages: Home-style hero, commercial video, shorter reading blocks

- The project hero now uses the same calm gradient as the Home hero, with the framed media beside the copy. The media also shows on phones, under the copy.
- A project can show a commercial in the hero: a poster with a play button inside a frame with a slow animated gradient ring. It never autoplays and nothing downloads until the visitor presses play; then the native controls (keyboard, fullscreen) take over. Reduced-motion visitors get a still ring.
- The video comes from the new "Hero video URL" field on the project, else a video attached to the project, else a video in the media library whose name contains the project slug. No video means the screenshot shows as before.
- Story steps now read as a one-line lead plus short points. The Handoff text is split the same way. The words are not rewritten, only broken at sentence ends.
- Reading width is capped near 62 characters, with more space between sections.
- The at-a-glance stats moved out of the hero copy into a box under the video.
- All section headings are centred, including Feedback, Ask, Comments and More projects.
- Round three: more space under the hero and the page nav, and the "On this page" buttons no longer clip on hover. Plan cards lead with a big site count. The call-to-action band has new copy and type. Every button icon sits on the right in a round blue badge, and button arrows are round too. Story and architecture numbers are circles, and the story steps are laid out side by side on phones. Less bold text (intros, spec values, box text), and larger section headings with a green-to-blue gradient. The architecture list lost its connector lines. Handoff is now a numbered "Install and set up" guide; Cobble & Candle has six steps taken from its getting-started guide, and other projects turn their handoff text into numbered steps. The palette boxes are back, with a note that the colors can be changed in the theme settings. Visitor notes and Visitor feedback are one box, and "Copy link" is a "Share project" button.
- Comments: gradient rule under the head with a speech-bubble badge, a pill-shaped "Leave feedback" link and sort control, a graphic empty state, gradient-edged comment cards with ringed avatars, pill-shaped reply and copy-link buttons, replies on a green-to-blue connector line, and the comment form in one gradient-edged box with a clear focus ring. The name and email fields in the contact box are stacked at full width.
- Specs: "Live demo" is no longer a spec (it is a button under the video). The spec container has no fill, only the gradient boxes do. Architecture boxes lose the grey bottom rule, get bigger numbers, and show "Label: detail" as a bold label over its detail. Handoff boxes have more room around the dot, and the palette has no boxes. Under "Questions before you buy" there is a gradient line, then the blurb and the Copy link link side by side. The "Ask about..." heading in the contact box is smaller.
- The Owner guide and Support guide links are outline buttons labelled "Owner guide" and "Support" under the spec tiles, instead of tiles that said "Read online".
- "Already bought? Open your account" under the plans is an outline button instead of a text link.
- Specs only have a background on the boxes themselves (the Stack and Languages rows are a label above square boxes). Handoff boxes have more padding. The palette has no box or fill, just swatch, name and code.
- Specs: Stack and Languages are rows of square tiles with the icon above the name. The other facts are compact tiles in a grid, and repository and demo links get double-width tiles.
- Under the hood loses its extra backgrounds, so only the individual boxes show. Architecture points are numbered boxes joined by a thin line. The small labels above headings are green-to-blue gradient text, and the pills above the hero title (type, category, place) are filled with the gradient.
- "Choose a plan" is three cards: plan name, who it fits, a large price, the per-site price worked out from the plan, what every plan includes (a year of updates, email support, the 30-day refund the page already promised), and a full-width Buy button. The plan with the lowest price per site is labelled; nothing is labelled "popular". The intro is plainer. All buttons on the project page now share one look: a green-to-blue gradient pill that shifts on hover, gradient-edged outline buttons, and a clear focus ring.
- The project hero is a two-column grid with the copy and the video box centred against each other, and the space above and below matches (the wave is allowed for). The screenshot description under the gallery has a gradient bar, a tinted box and heavier type.
- Check circles and bullet dots are brighter (lime to cyan to blue, with a soft glow). Story steps have numbered boxes joined by a green-to-blue line: it draws in as the section scrolls into view, badges pop in one after another, and a light pulse keeps travelling along it. Reduced motion shows it still; phones get a vertical line.
- Every box on the project page (features, story, specs, architecture, handoff, palette, pricing tiers, FAQ, screenshots, stats, call-to-action band) now has the same green-to-blue gradient border. Under the hood is rebuilt as separate boxes: spec tiles with the label above the value, and one box per architecture or handoff point.
- "Live demo" and "Ask about this" moved from the hero copy to directly under the video; the copy keeps the one primary action (buy or download) and "View code".
- Screenshots: the thumbnails sit in a scrolling rail to the left of the big image (under it on phones), with a green-to-blue scrollbar. Firefox gets a flat green one, since it cannot draw a gradient scrollbar.
- Lower sections follow a landing-page rhythm: centred section heads, features as three-column cards with a check badge, one dark call-to-action band (same wording as the hero button) before the story, alternating full-width bands, lifted story and spec cards, and a plus/minus FAQ accordion.
- New `resources/css/project-redesign.css` (imported just before `polish.css`) and `resources/js/project-video.js`.

## 3.57.0 — Motion pass: sliding nav indicators, press states, FAQ tween

- New `resources/css/motion.css` (drawer stagger, press states, FAQ open/close) and `resources/js/nav-indicator.js`. One sliding capsule per rail moves between items in the header nav (follows hover, rests on the current page) and the sticky "On this page" pills (follows the active section).
- Transform and opacity only; the FAQ `block-size` tween is the one opt-in exception. Every rule has a `prefers-reduced-motion` counterpart, and the script does not run for those visitors, so they keep the static styles.
- `motion.css` is imported just before `polish.css`, which stays last.

## 3.56.1 — Pause button removed, no bar under hero titles

- The pause-animations button is gone from the header, along with its script and styles. With the button gone, the phone header has more room, and the "Get updates" icon-only range is back to 901 to 1099px.
- Hero titles no longer have the short blue bar under them (page headers, product and project heroes). Section headings keep theirs.

## 3.56.0 — Page polish: green-to-blue edges and easier reading

- New `resources/css/polish.css`, imported last in `app.css`. It adds colors, edges and small type only; nothing moves except a 1px hairline.
- Privacy and Terms: section headings (`.legal-prose > h2`) take the same green-to-blue gradient as the section titles and page titles, with a short gradient rule under them that stretches when the heading is the jump target. They were flat black beside gradient page titles. Print and high-contrast modes fall back to plain text.
- Privacy and Terms: the card gets a gradient top edge in light and dark mode, the dash markers become green-to-blue dots, and "Last updated" is a quiet pill.
- Jumps from the "On this page" rail now land with the card's top edge and eyebrow in view (`scroll-margin-top: 5.5rem` on legal headings). They cleared the sticky bars by 8px before, with the card's top cut off.
- Alternate sections (`.pf-section--alt`) get a faded green-to-blue hairline on their top edge, using `border-image` so the light and dark fills are untouched.
- Supporting lines (`.pf-meta`, `.cta-band__note`, `.gh-panel__note`, `.code-sync`) go from 14px to 15px with a little more leading.
- Not changed on purpose: the violet accents (quotes, chips, link hover) are part of the lime-and-violet system in `studio.css`, so they stay. Card hover shadows stay as they are because `shop-pages.css` sets its own at higher specificity.

## 3.55.3 — Plainer copy on the Resources page

- Every tool card and stack line on the Resources page is rewritten in plain language for site owners: what the tool does and why I use it, without jargon like CI, IoC container, or cache-busting. Tool names, links and affiliate flags are unchanged.
- Stack group names are friendlier ("Where I write code", "Hosting and going live", "Design and fonts"), and the jump link reads "More tools" instead of "Stack groups".
- The page intro, section leads and call-to-action text (block content on the Resources page) were reworded to match.

## 3.55.2 — Resources stack list matches what ships

- Search and analytics: Google Tag Manager is replaced by Site Kit by Google, which is what loads GA4 today (`resources/js/track.js` says there is no Tag Manager container). The GA4 line no longer says it runs through Tag Manager and mentions the product page events from 3.51.0.
- "Microsoft Clarity / Bing" is now "Bing Webmaster Tools". Nothing in the theme loads Clarity or the UET tag, so the line no longer names them.
- Hosting and shipping: adds Freemius, the checkout and license keys for the themes for sale (3.12 onward).
- AI and automation: adds WPVibe, the WordPress connection for posts, pages and settings.
- Links that redirected now point at the final address: Vite, WP-CLI, Laravel Pint, Power Apps, Power Automate, and Google Analytics.

## 3.55.1 — Cobble & Candle page speaks to buyers

- A product on sale no longer shows the "sample work I built in public" note in its hero. Projects that are not for sale keep it.
- On a product on sale, the Feedback heading is "Questions before you buy", the form heading names the product, and the closing band offers a setup instead of "Hire me".
- Like and star buttons hide their number while it is 0, on every project page. The number appears with the first like or star.
- Cobble & Candle catalog entry matches release 1.5.1: 33 blocks (was 28), 13 patterns, 15 templates, version 1.5.1 (was 1.0.1). The audience line no longer mentions hiring managers. One-time reseed `mh_product_catalog_v21` updates only this product.

## 3.55.0 — Signup card under the home post grid

- Home "What's new": the email signup under the post grid now sits in its own card, well spaced from the posts. The card has the brand gradient border (lime, cyan, blue, violet), a soft lime-to-blue background, a gradient heading, a pill email field and a lime-to-cyan Subscribe button. On wide screens the text is on the left and the form on the right.
- The card is added when the section renders (`blocks/section.blade.php`), so page content is unchanged, and it reuses the Journal newsletter form styles.

## 3.54.0 — Spinning frame on the home hero theme card

- Home hero "Newest theme" card: the gradient frame around the screenshot now spins like the About photo ring (one turn every 6 seconds) and shifts to blue, violet and lime on hover or keyboard focus. With reduced motion it stays still.
- The card has the same lime-to-blue gradient background as the About photo card, with a dark-mode version.

## 3.53.0 — Spinning photo ring and card gradient

- About profile photo: the green-to-blue ring now spins around the photo (one turn every 6 seconds) and still shifts to blue, violet and lime on hover or keyboard focus. With reduced motion it stays still.
- The photo card has a soft gradient background: a lime tint at the top left fading through the card color to a blue tint at the bottom right, with a deeper navy version in dark mode.

## 3.52.0 — About profile photo card

- The About profile photo (the Image block with the `about-portrait-inline` class) sits in a card: a green-to-blue gradient ring around the photo, a centered caption, and the social icons under it in the same box. On hover or keyboard focus the ring turns and shifts to blue, violet and lime; with reduced motion the colors change without the turn.
- The ring and icons are added when the block renders (`app/blocks.php`), so the page content is unchanged.

## 3.51.2 — About page card hierarchy

- About page only: glance facts, past resume roles and skill tiles now use a quiet hairline border that turns lime on hover. Lime stays on the main cards (services, How I work, the current role, skill groups), so the page has a clear focus and skill tiles no longer show a lime border inside a lime group.

## 3.51.1 — Marketing events wait for gtag

- The GA4 events from 3.51.0 are held in memory until gtag() exists. The cache plugin delays Site Kit's gtag.js until the first tap or scroll, so an event at page load (view_item) found no gtag and was lost. Events now wait up to 30 seconds, then are dropped; nothing is stored in the browser.

## 3.51.0 — Marketing events and a phone call-to-action bar

- GA4 ecommerce events from the Freemius checkout on every product page and the Cobble & Candle landing page: `view_item` (priced at the cheapest plan), `begin_checkout` (the plan clicked) and `purchase` (the plan's list price, with the Freemius subscription or license ID as the transaction ID), sent before the buyer is moved to `/account/?purchase=complete`. They go to gtag() when Site Kit's gtag.js is on the page and no Tag Manager container is, and to the dataLayer for a container. Nothing is stored in the browser.
- The landing page's `cc_cta_click` and `cc_buy_click` events now reach GA4 as well as the dataLayer.
- Landing page on phones: a bar with the price and a "See plans" button appears once the hero scrolls away and hides again at the pricing.

## 3.50.0 — Cobble & Candle landing page

- New page template, "Cobble & Candle landing page": a stand-alone marketing page for the theme with no matthummel.com header or footer, built for ad traffic. It uses the theme's own palette (lamp-black, brass, parchment, oxblood) and Bodoni Moda and Mulish fonts, loads its own small stylesheet and script, and reads its copy, prices and screenshots from the product catalog and the Freemius plan.
- Sections: hero with price and two calls to action, quality strip, six feature cards, screenshots, the four styles, three setup steps, who it is for, pricing with Buy buttons (Freemius overlay), FAQ, closing band and a footer with the legal links, support email and seller line.
- Cobble & Candle logo set (SVG): crest, horizontal and stacked lockups for dark and light backgrounds, and an app icon. Fonts are bundled with their licenses.
- Click events for Google Tag Manager: `cc_cta_click` (with `cc_cta`) and `cc_buy_click` (with `cc_plan` and `cc_licenses`).
- After a finished Freemius checkout, every product page now sends the buyer to `/account/?purchase=complete`, so ad and analytics tags can count a purchase.

## 3.49.1 — Footer fallback links

- The built-in footer legal links (used when no Footer Bottom Navigation menu is assigned) now include License and Refunds, so a fresh install matches the site.

## 3.49.0 — Theme purchase terms and privacy

- Terms of use has a "Theme purchases" section: who you are dealing with (Freemius as merchant of record), the license key, what updates and support cover (replies within one business day, ET), compatibility, no warranty and a 12-month liability cap. It links to the new License and Refunds pages.
- Privacy policy names Freemius: a new "Theme purchases & licenses" card, a line in "Who sees your data", and the two statements that said the site had no checkout or accounts now say card details go to Freemius and buyers sign in there.
- Both pages say "Last updated: November 2, 2026". Have a lawyer read the Terms and Privacy changes before they go live.

## 3.48.3 — Cobble & Candle prices

- The Cobble & Candle product page and shop card show the Freemius prices: $59.99, $99.99 and $199.99 a year (they said $59, $99 and $199, which did not match what checkout charges).

## 3.48.2 — Cobble & Candle version

- The Cobble & Candle product page shows release 1.0.1, the version now in Freemius.

## 3.48.1 — Home review

- Theme cards (the Home hero card, the themes grid and the Shop list) show a short blurb that ends on a whole sentence, instead of being cut off mid-sentence with an ellipsis.
- The Home hero and closing band use the same buttons as the inner page heroes: a solid lime-to-cyan main button and an outline second button.
- Page copy on staging: the Questions section is in the "On this page" bar as FAQ, the full-stack card in What I do has a button to Services, and the Home buttons use relative links.

## 3.48.0 — Questions section

- Every question list (Home, Services, About) has round numbered gradient badges beside each question.
- The Home "Hiring a WordPress developer" section fills its left column with four check chips (one price per project, written scope first, you own the site, reply within one business day) and a "Not on the list?" card with an "Ask me a question" button and a "See the services" button. The drawing that used to sit there is hidden when the card is present.
- On wide screens the left column keeps its spacing when the question list is long, and on phones the card comes after the questions.
- Page copy on staging: the list went from 6 to 10 questions (cost, how long, taking over a site, agencies) with links to the contact form, handoff checklist and Projects page.

## 3.47.0 — Page heroes

- Page heroes (every page except Home): the small label above the heading is a pill with a gradient dot, the main button is a solid lime-to-cyan button and the second one an outline so the two read as different, the intro is a little larger, and a list with the class `hero-facts` becomes a row of check chips under the buttons (stacked on phones). Pages built from Blade (Support) and older arrow links get the same two button looks.

## 3.46.3 — GitHub panels on small phones

- The GitHub contribution panel on the About page no longer runs past the edge on a 320px screen.

## 3.46.2 — GitHub tiles on small phones

- The GitHub stat tiles on the About page no longer run past the edge on a 320px screen, and the corner icon is hidden on very narrow tiles so long numbers do not run under it.

## 3.46.1 — Card links

- A card paragraph with several links (the Welcome page cards) keeps them as text. Before, everything from the first link to the last turned into one long button. Only a link that starts a sentence or a paragraph becomes the button under a card.

## 3.46.0 — Arrow chips

- The round arrow chip in the pill buttons is a little bigger, with a soft highlight and a ring, and the arrow is bolder. On hover the circle grows slightly and the arrow slides out and back in from the other side (not with reduced motion).

## 3.45.0 — Affiliate note buttons

- The link in every affiliate note (the Resources page, tool lists, and posts that use affiliate links) is a gradient pill button with an arrow, beside the note text.

## 3.44.0 — Card fact labels

- The labels on the starter and tool cards (I use it for, Good fit if, What you get, Good for) have a small round gradient chip with a spark or check icon and a brighter green label, with the answer indented under it.

## 3.43.2 — Centred group numbers

- The number in each stack group circle sits in the middle of the circle instead of a few pixels high.

## 3.43.1 — Stack item marker

- The gradient dot beside each stack item lines up with the item name.
- The count on each stack group is the same solid round gradient number as in "Pick what you need".

## 3.43.0 — The rest of the stack

- Each stack group has a round gradient icon, a gradient title with a one-line description, a round numbered count, and a chevron in a circle. Group names are plainer: Building WordPress, Editor and terminal, Hosting and shipping, Search and analytics, AI and automation, Testing and accessibility, Design and type, Power Platform.
- Items inside a group have a gradient marker and more space, and the subheading above the groups is a gradient heading.

## 3.42.1 — Card icon spacing

- The round icon on the starter and tool cards has more space above it and a bigger gap before the name.

## 3.42.0 — Tools and stack in one section

- The Stack list block has a "Hide the tools shown as cards" setting that leaves out entries already shown as tool cards, so Tools I use every week and the stack no longer repeat each other.
- A Resources section can hold both the tool cards and the folded stack list.

## 3.41.1 — Bigger Resources group headings

- The starters and tools headings are the same size as the other section headings, and their intro text is a little larger.

## 3.41.0 — Starter cards and spacing

- The starters are the same cards as the tools: a larger round gradient icon, a tag, a name, a one-line tagline, what you get, who it is good for, and a button. The heading is no longer the link.
- The round icon is bigger, with a glow ring that grows a little on hover.
- The Resources sections have their normal space between them again (the starters and tools sections had none).

## 3.40.0 — Resources cards under the text

- On the Resources page, the starters and tools cards sit under their heading and text at full width, three to a row on wide screens, two on tablets, one on phones.

## 3.39.1 — Tool headings and tagline design

- The tools group is named "Tools I use every week", and each tool has a new short tagline.
- The tagline is a headline with a gradient rule beside it, and a paragraph with the class `resources-note` becomes a small callout (used for the affiliate note).

## 3.39.0 — Tools I recommend

- The tools group shows richer cards: an icon, what the tool is, what I use it for, who it suits, and a Visit button. Affiliate links keep their label and sponsored rel.
- The list now has six tools: Claude Code, Hostinger, n8n, GitHub, WordPress Studio, and Rank Math.

## 3.38.1 — Resources eyebrow rows

- With an eyebrow above each Resources heading, the jump list and the card lists span the extra grid row, so the count stays under the intro and the eyebrow no longer leaves a gap.

## 3.38.0 — Resources polish

- The Resources jump list rows are cards with a round gradient number, and the last card of an odd-numbered row spans the full width instead of leaving a gap.
- Resource cards lift a little on hover.
- The first group is named "Free starters and open source", since it holds the GitHub profile and the playbook as well as starter themes.

## 3.37.1 — Band main button

- The main button on the dark closing band panel is now the solid lime-to-cyan button it was meant to be.

## 3.37.0 — Resources page

- The stack groups fold open and shut, with the first one open and a count on each.
- Resource link groups can show only the first few links, with the rest behind a Show more button (new "Links to show up front" setting).
- On the dark closing band panel, the main button is a solid lime-to-cyan button so it stands apart from the outline one.

## 3.36.0 — Closing band with steps

- A CTA band block with the class `cta-band--panel` shows an ordered list with the class `cta-band__steps` as three numbered steps, and puts its buttons in a frosted panel.

## 3.35.2 — Upcoming card spacing

- The title on the short upcoming-theme cards sits close to the pills instead of a wide gap below them.

## 3.35.1 — Upcoming card pills

- The Theme and Coming soon pills on the short upcoming-theme cards use the theme card pill, and sit close to the title.

## 3.35.0 — Short upcoming-theme cards

- The "Only themes in progress" setting of the Latest themes block now shows short cards (thin image, status, one line, Get updates button) instead of full shop cards.

## 3.34.1 — Step lines reach the next number

- The line between process steps now draws over the next card, so it runs from one number to the next.

## 3.34.0 — Process steps and what is next

- Numbered card grids (How a project runs, agency overflow) show a round gradient number, a line that links the steps on wide screens, and an optional "You get" line at the bottom of each card (give a paragraph the class `mh-card__get`).
- The Latest themes block has an "Only themes in progress" setting that shows just the themes marked Coming soon.

## 3.33.4 — Section links as buttons

- The links that end a section ("Browse all themes", "All posts", "Browse all" projects, and the post page's "All posts") are now gradient pill buttons with an arrow chip, like the card buttons. The RSS link next to the journal is a pill too.

## 3.33.3 — Theme without the flash

- The small script that sets light or dark is marked so the cache plugin runs it right away. Before, the cache plugin held it until the first tap, scroll or mouse move, so pages showed in light first and flipped to dark after.

## 3.33.2 — Boxes fit on phones

- A box with a long link at its end (Get updates, Welcome, Start here, Services) no longer stretches wider than the phone screen. Long words and links break, and the gradient link buttons wrap their label on phones.

## 3.33.1 — Cards, the rest

- Project cards (Projects page), repo cards and resource cards take the theme card's green-to-blue title, pills and gradient link buttons ("Open project", "Live demo", "Open repo"). The resource cards' arrows are round gradient chips.
- The "Theme" pill on the project cards in the Services and About pages is the theme card's pill, not gray.

## 3.33.0 — One card system

- Every content card matches the theme cards: the same frame, a green-to-blue title with the hover underline, and a gradient pill button for its link. This covers the Journal (Home and the Journal page), the project cards, the "What I do" style boxes, and the repo and resource cards.
- Journal cards on Home are now the same card as on the Journal page, with a "Read more" button, a single tidy date row and three lines of text, so they line up.
- The "What I do" boxes have a big round gradient icon with centered copy. A link that ended the box's text ("See theme development") now shows as a button under it.
- The "Concept builds and plugins" section is removed from Home.

## 3.32.1 — Updates arrow removed

- The small arrow next to the envelope in the header (the "Get updates" button) is gone, along with the "What you get" preview it opened. The "Get updates" button itself stays and goes to the sign-up page.

## 3.32.0 — Header overlap

- The first line of content on most pages (the small label above a title, the breadcrumb, the hero label) sat underneath the fixed header's logo and buttons. The page now starts below the header, as the layout intends.

## 3.31.2 — Pause button removed

- The pause and play button is gone from the header, with its script, styles and icons. The early script that re-applied a saved "paused" choice is gone too, so nobody stays stuck still after an earlier pause. Visitors whose device asks for reduced motion still get no looping animation.

## 3.31.1 — Anchor jumps on desktop

- On wide screens, a section link (such as "Buy" on a product page) no longer scrolls the section's heading under the sticky header and the "On this page" bar. It already worked on phones.

## 3.31.0 — On this page bar

- The "On this page" bar has a green-to-blue label, section pills 36px tall with a soft gradient edge that brightens on hover, a filled green-to-blue pill for the section you are in, matching scroll arrows, and a thin gradient line along the bar's lower edge. It replaces the violet colors.

## 3.30.0 — Gradient prices

- Prices use the same gradient as the headings (green to blue on light surfaces; lime, cyan and light blue on dark ones and on the navy product header): on the theme and plugin cards, in the Home hero, in the compare table, on the product page's price line and on its three pricing tiers.

## 3.29.2 — Blog posts on phones

- Long links, italic or bold runs and inline code in a post break instead of running past the screen edge (a long URL link, inline code snippets and an italic run were wider than a phone). Code blocks still scroll sideways.
- Breadcrumb links such as "Journal › AI" are at least 24px wide.

## 3.29.1 — Small labels

- The small capital labels on the theme cards and the Home hero ("Best for", "Newest theme", "From", "Theme" and "Coming soon") were 9.9 to 10.9px. They are 11.5 to 12px now.

## 3.29.0 — Price and the Home hero's newest theme

- Prices show "From" as a small label, the amount large and "per year" small, on the theme cards and in the Home hero.
- The Home hero's newest-theme card has a gradient "Newest theme" pill, a gradient frame around the screenshot, a larger green-to-blue title with the hover underline, a three-line description, and a gradient "See the theme" pill. That link was pale blue text (about 1.9:1 on the white card).

## 3.28.0 — Theme card title and pills

- The theme name on a card is larger display type with tighter spacing, balanced line breaks and a green-to-blue gradient, with a gradient underline that draws in on hover or focus.
- The category pills have a small gradient dot, a tinted fill and a navy label ("Theme"); "Coming soon" is amber with an amber dot, so type and status read differently.

## 3.27.2 — Best for tag, wrapped

- When the audience in a card's "Best for" tag is long enough to wrap onto a second line (small phones), the tag is a softly rounded rectangle instead of a tall capsule. One-line tags look the same as before.

## 3.27.1 — Best for tag

- On the theme cards, "Best for" is a compact tag: a green-to-blue mini label beside the audience in bold, on a softly tinted rounded strip. It hugs its text and wraps under the label if the audience is long.

## 3.27.0 — Gradient link pills

- The Live demo, Owner guide, Open demo, See the full details and docs links are pills with a multi-color gradient border (lime, cyan, blue, violet) that slides on hover, a soft glow, and a sharper arrow in a green-to-blue chip that nudges forward on hover. They keep their size and wrapping on phones; reduced-motion visitors get no movement.

## 3.26.2 — Tap targets on phones

- The logo link, the two comment-form checkboxes, the comments link and comment timestamps on posts, and a few links on About and Projects were 18 to 23px tall. They are at least 24px now (the logo link is 44px).
- On product pages at 320px, the steps list no longer runs 32px past the screen edge.
- On the Accessibility page at 320px, the "Send accessibility feedback" button wraps instead of pushing the contact block 30px past the screen edge. Buttons on phones under 400px wide can wrap their label.

## 3.26.1 — Hover hint on the info button

- The info button on a theme card shows a small "More details" pill beside it on mouse hover and keyboard focus. Escape dismisses it. Touch screens don't show it (there is no hover); the button works the same.

## 3.26.0 — Card details in a centered popup

- A theme card's details now open in a standard popup in the middle of the screen, over a dimmed, blurred backdrop, instead of a box tied to the card. Open it with the info button (click, tap or keyboard). Close it with the ✕ button, a click on the backdrop or Escape; focus goes back to the button and the page behind it is locked. It keeps the green-to-blue edge, glow and fade-and-rise animation.

## 3.25.2 — Card details open above everything

- A theme card's details panel now opens in the browser's top layer: it sits above neighboring cards, the sticky header and the page menu, is never clipped by the card, and is always placed inside the visible screen (above the button when there is more room there, scrolling inside itself if it is taller than the screen). It follows the card if you scroll while it is open.

## 3.25.1 — Details link size

- The "See the full details" link in a theme card's details panel is the same size as the card's other links (it was about twice as large).

## 3.25.0 — Theme card details behind an info button

- On Home and the Themes page, a theme card's feature chips, checklist, quality tiles and version line moved into a details panel. An info button on the screenshot's corner opens it on hover, keyboard focus or click (Escape closes it). The panel fades and rises in with a green-to-blue edge and a soft glow. Cards are about 640px tall instead of 1,130px. "Coming soon" cards have no panel.

## 3.24.0 — Shorter theme cards on Home

- The Home page's "Themes" cards no longer carry the full product detail (feature chips, checklist, quality tiles, version line). Each shows the screenshot, name, badges, "Best for", a three-line description, the price and the button with its demo links. The buy card was about 1,130px tall; the three now line up at a fraction of that. The Themes page keeps the full cards.

## 3.23.5 — Social button focus rings

- In light mode, the social buttons in the footer and the open mobile menu have a blue focus ring (5.7:1) instead of cyan (1.7:1 on the light surface).

## 3.23.4 — Mobile menu focus rings

- In light mode, the social buttons in the open mobile menu have a blue focus ring (5.7:1) instead of cyan (1.8:1 on the white panel).

## 3.23.3 — Light mode focus rings

- In light mode, the keyboard focus ring on FAQ questions, the white header's "Get updates" pill, the theme toggle and other controls on light surfaces is blue, 5.3:1 or better. It was cyan or light violet, 1.8 to 2.7:1. Rings on the navy header, hero, closing band and footer are unchanged.

## 3.23.2 — Narrow phones

- At 320 to 360px wide, the Home hero's "Themes, notes, and client work" label no longer stretches the hero past the screen and cuts off the heading, and the footer's social buttons wrap instead of pushing the footer wider than the screen.

## 3.23.1 — Outline buttons stay outlined in light mode

- The "Get updates" buttons on coming-soon theme cards turned charcoal with dark text in 3.23.0. Any button that is an outline button now keeps its outline style.

## 3.23.0 — Light mode: charcoal buttons, neutral surfaces

- In light mode, outside the navy headers and bands, solid buttons are charcoal instead of navy, spec badges are neutral gray instead of blue, the compare table's buy column tint is neutral, and the page background and grays lose their blue tint. Dark mode is unchanged.

## 3.22.4 — Logo runs green to blue

- The logo wordmark now goes green to blue like the headings: lime to cyan to blue on navy and in dark mode, and green to blue on the white header and footer once scrolled.

## 3.22.3 — Headings run green to blue

- Section headings, hero headings and shop headings now go green to blue (they ran dark blue or white to blue to green). On navy: bright green to sky blue. On light sections: green (5.0:1) to blue (5.7:1) on white.

## 3.22.2 — Navy headers, green-to-blue headings

- Page headers and the Home hero are navy again in light mode, with the original white text, nav and buttons (this undoes the pale headers from 3.22.0 and 3.22.1). The featured-theme hero uses the same navy backdrop.
- Headings now run from green to blue. On navy they go lime to cyan to blue; on light sections, a deeper green to blue.

## 3.22.1 — Light mode post headers

- On blog posts in light mode, the author, date, read time, "Share" label and share buttons were pale text on the new pale header. They are now dark and measure 8.9:1 or better.

## 3.22.0 — Light mode headers

- In light mode, page headers and the Home hero are pale and neutral with dark text, instead of navy with white text. The header's logo, links, Menu button and toggles turn dark while it floats over a pale hero. Hero buttons are charcoal. Badges and stat chips in product headers are neutral gray. The text in these headers measured 4.5:1 or better. Dark mode is unchanged.

## 3.21.3 — Header fits on phones

- On phones the header ran off the right edge and clipped the Menu button, since the pause button joined it. Under 480px the "Menu" word is dropped (the button is still named for screen readers), the dark mode and pause buttons are 36px, spacing is tighter, and the logo scales down on the smallest screens. Checked at 320, 360, 390 and 412px.
- Shop card links ("Live demo", "Owner guide") are now at least 24px tall.

## 3.21.2 — Coming soon themes in the Latest themes block

- The Latest themes block has a new "Show coming soon themes" switch (off by default). When it is on, themes marked Coming soon follow the ones on sale.

## 3.21.1 — Shop page accessibility and layout pass

From a browser and screen reader check of the shop pages on staging.

- Copy link: the button no longer has an `aria-label` that hid the "Copied!" text change. A status region now announces "Link copied" (or "Copy failed") after it. Same fix on posts and project pages.
- Jump links on the shop pages land below the fixed header and the "On this page" bar instead of under them (desktop; phones already did).
- The active "On this page" pill keeps white text on hover and focus. A global link-hover color was turning it blue on its own gradient.
- Quick answers: the "Still have a question?" card now comes after the questions in the page source. On wide screens it still sits under the intro on the left.
- Header "Get updates" no longer runs off the right edge between 900px and 1140px. It shows only the icon there, and the nav is a little tighter. The link now has an accessible name at every width (it had none on phones).
- Compare table: each column header reads the theme name first, then its state ("WalkRidge, Coming soon"). The state label now sits under the name.

## 3.21.0 — Featured theme hero and a latest-themes block

- New hero background for the Home layout, "Calm gradient + featured theme": a quiet gradient with a card for the newest theme (screenshot, name, one-line blurb, price and link) beside the heading. The code collage is still there as an option.
- New "Latest themes" block: the newest themes from the shop as cards, with an optional link to all themes. Nothing on the live page uses either yet.

## 3.20.2 — Drifting dot wash removed

- The slowly drifting dot pattern behind the hero and page headers, and the matching layers inside the home collage, are gone. The glint layer and the collage cards are unchanged.

## 3.20.1 — Calmer paused state

- With animations paused, the hero no longer jumps to a brighter frame. The drifting dot washes and glint are hidden (the same as for reduced motion), the collage layers rest at the middle of their range, and the pulsing collage dots are hidden.

## 3.20.0 — Pause animations button

- A pause button sits next to the dark mode toggle in the header. It stops the looping animations (the illustrations, hero collage and pulsing dots), which WCAG 2.2.2 asks for when motion runs on its own for more than 5 seconds. The choice is saved in this browser. Visitors whose system asks for reduced motion already got this; the button is for everyone else.

## 3.19.8 — Shop trust list has a group role

- The shop's "What you can count on" box had an `aria-label` on a plain `div`, which screen readers ignore. It is now a `role="group"`, so the label is announced.

## 3.19.7 — Fixes from an axe pass on staging

- In-sentence links (the Freemius buy note, the shop intro, the subscribe box, the comment form's "logged in as" line) were set apart by color only. They are now underlined.
- Code blocks: the `@return`-style doc tags and regex/meta tokens were 4.08:1 on the code background. They are now 5.17:1.
- The shop compare table's scroll region had the same name as its section, so two landmarks shared a label. It now has its own ("Comparison table").
- Post headers no longer carry an `aria-labelledby` that a plain `header` can't use.

## 3.19.6 — Footer links meet the 24px target size

- Footer list links (Site column, Footer: links widget, and the Sage / Claude Code credit links) measured 18–20px tall, under the WCAG 2.2 minimum of 24px (2.5.8). They now have a 24px minimum height.

## 3.19.5 — Project hero copy no longer runs under the screenshot

- On staging at 1600px wide, the intro paragraph in the 3.19.4 project hero ran about 45px under the screenshot. The copy column now stops short of the figure on screens 960px and wider.

## 3.19.4 — Project hero shows the theme and the price

- The project hero put its first screenshot behind a 95% dark scrim, so a buyer saw almost none of the theme above the fold. On screens 960px and wider, the hero now shows that screenshot in a framed figure beside the copy. Phones are unchanged.  `partials/page-hero` takes an optional `aside` slot for it.
- Freemius products show "From $59 per year" beside the Buy button. It reads the cheapest plan from the catalog, so a price change in `product-catalog.json` updates it.

## 3.19.3 — Post follow line is smaller

- The follow line added in 3.19.2 rendered at body-text size (22px) under the share buttons. It now sits on its own row at .95rem in the muted text color, so it reads as a quiet prompt, not a second heading.

## 3.19.2 — Journal cards name the post, posts end with a follow prompt, shop count and footer links

- The "Read article" button on journal cards read "Read article: WordPress" or "Read article: AI" because the card's category loop reused the `$name` variable that `partials/read-more` treats as the post title. The loop now uses `$catName`, so the hidden link text names the post again.
- Each post now ends with one line under the share buttons: "Want the next one? Get new posts by email or follow the RSS feed." The email link goes to Get updates, where the form lives.
- The Shop page's product count sat under "Available now" but counted the coming-soon cards too ("4 products" with two on sale). It now counts only what is on sale.
- The default footer "Site" list now links to Services and Shop. This default only shows when the Footer: links widget area is empty. On staging that widget is hand-built, so add the two links there.

## 3.19.1 — Changelog page shows product versions, not rolling tags

- The "Latest releases" list on the Changelog page showed Acreline as "theme-latest", because its GitHub release is replaced in place. A rolling release now shows the version from the catalog (for example v1.5.9) and no date. Releases with a real tag are unchanged.

## 3.19.0 — The changelog page updates itself

- Two new blocks for the Changelog page. **Theme changelog** (`matthummel/changelog-feed`) reads the theme's own `CHANGELOG.md`, which ships in the zip, and shows the newest releases with their notes. A new release appears on the page by itself. **GitHub activity** (`matthummel/github-activity`) lists my recent public activity across every repo, plus the latest release of each product in the catalog. GitHub calls are cached and fail soft.
- The old Changelog template was a hardcoded list that stopped at 3.1.x. It stays in the theme for now, and the page moves to the Block page template with these blocks.
- Helpers: `mh_theme_changelog()`, `mh_changelog_inline()`, `mh_github_activity()`, `mh_product_latest_releases()` in `app/blocks.php`. Public events only, so nothing from a private repo can show.

## 3.18.5 — Footer links to Your account

- The default footer "Site" list now has a "Your account" link to `/account/` (licenses, downloads and invoices in the Freemius portal), after Support. This default only shows when the Footer: links widget area is empty. On staging that widget already has the link, added by hand.

## 3.18.4 — Signup fallback works where the form really is

- 3.18.3 put the fallback in the old Get updates template, but the page now uses the block template, so it never showed. The fallback now lives in a `render_block` filter (`mh_reach_form_fallback()` in `app/blocks.php`). If the Hostinger Reach plugin is off, any place that holds its form block (the Get updates page and the footer column) shows a short message, a "Say hello" button and an RSS link instead of nothing. With the plugin on, nothing changes.
- The old template is back to what it was before 3.18.3.

## 3.18.3 — Get updates still works without the Reach form

- `/get-updates/` used to show only its heading if the Hostinger Reach plugin was off or its form had been removed from the page. It now shows a short message with a "Say hello" button and an RSS link instead. When the form is there, nothing changes.
- The RSS link in the blog sidebar and the feed `<link>` in the page head were already in place, so no change there.

## 3.18.2 — /start/ speaks in first person

- The project brief page heading is now "Send me your project brief" (was "Prepare for our first meeting"). The intro, the step 1 line, the notes placeholder, the thank-you page and the form callout (shared partial) no longer say "we" or "our": the site speaks as I.
- These are the code defaults for the frozen Start fields. A value saved in Page content (theme) would still win; staging has none.

## 3.18.1 — Acreline links to its story

- The Acreline product page shows a "Read the full story" link under the "How it came together" steps, pointing to the post about why I built it. It works while the theme is Coming soon. Any product can use it with an optional `story_url` in `product-catalog.json`.
- A one-time refresh (`mh_product_catalog_v18`) updates Acreline only.

## 3.18.0 — Motion pass: drawer, nav indicators, press states, FAQ

- The mobile menu opens with a spring curve and its rows (title, pages, Elsewhere, Get updates) land one after another instead of arriving as a block. The overlay blurs the page behind it. On phones under 480px the panel rises from below rather than sliding in from the side, so nothing can push the page sideways. Closing is faster than opening.
- The header nav and the sticky "On this page" pills get a sliding indicator: one capsule moves between items instead of each item switching its background on and off. In the header it follows the pointer and settles back on the current page; on the pills it follows the active section as you scroll. Without JavaScript, or with reduced motion on, the old static highlight stays.
- Buttons, pills, the menu rows, the theme and menu toggles press down slightly (scale .97) on click and tap. Cards get the same press on touch screens only; hover devices already lift them.
- FAQ answers slide open and fade in instead of popping. The height tween uses `::details-content` where the browser has it (Chromium 131+); other browsers still get the fade.
- All of it is in one new file, `resources/css/motion.css` (loaded last), plus `resources/js/nav-indicator.js`. Nothing in portfolio.css or studio.css changed. Everything is off under prefers-reduced-motion.

## 3.17.6 — Catalog refresh for Acreline and WalkRidge

- Fix: the 3.17.5 catalog edits (FAQ wording on Acreline and WalkRidge, the Acreline "Read the story" link) did not show on existing product pages. Product pages are seeded from `product-catalog.json` once per version, and nobody bumped the version. A one-time refresh (`mh_product_catalog_v17`) now upserts Acreline and WalkRidge only, the same way v15 did.
- Other products and the shop pages are not touched.


## 3.17.5 — Acreline and WalkRidge: FAQ matches Coming soon, one story link

- The Acreline FAQ no longer promises an "Instant download after checkout" while the theme is Coming soon. It now reads "When Acreline goes on sale, you get an instant download after checkout."
- The WalkRidge FAQ had the same promise and now reads "When WalkRidge goes on sale, you get an instant download after checkout."
- The Acreline page lists a "Read the story" link to the journal post, which now links back to the theme page.


## 3.17.4 — Shop pages: plainer default copy

- Six default lines on /shop/, /themes/ and /plugins/ are plainer and name who is acting: the shop lede ("I build these so…"), the Coming soon intro, the Compare intro, the plugins lede, buying step 4, and the "How it works" eyebrow (was "Simple steps").
- These are defaults only. A value saved in Page content (theme) for any of these keys still wins, so a page that has its own text will not change.
- Page titles and meta descriptions are not touched: Rank Math owns them.

## 3.17.3 — About: heading levels in the GitHub section

- Fix: the panel titles in the GitHub section (Last 90 days, What the contributions are, Recent activity, Most starred) were H4s straight under an H2, which skips a level. They are H3s now. They look the same: the titles are sized by class, not by tag.

## 3.17.2 — Shop cards: no duplicate TOCguide link

- Fix: the TOCguide card showed "Docs and demo" and "Docs site", both pointing to the same page. The card's docs link now skips any docs entry that matches its demo link, so TOCguide shows one docs link and the Support entry stays in the docs list.

## 3.17.1 — Shop cards: vertical again, two columns, tabs above the cards

- Product cards are vertical again (image on top). Desktop shows two per row; phones and tablets show one full-width card.
- The All products / Themes / Plugins buttons and the product count moved from the top of the page to right above the first product cards (new `partials/shop-tabs.blade.php`). If nothing is listed they keep a small section of their own.

## 3.17.0 — Shop cards: horizontal layout

- Product cards on /shop/, /themes/ and /plugins/ are one per row from tablet width up: preview image on the left, content on the right. On a phone they stay vertical, image on top. The quality stats fill the wider body in a row.

## 3.16.2 — Shop cards: category pills under the title

- The Theme / Plugin / Coming soon pills now sit between the product title and its blurb instead of above the title.

## 3.16.1 — Shop cards: more space, quality stats

- Available now cards have more room between the type pills, title, blurb, highlight pills, list, stats and price.
- New quality stats grid on each card (up to four tiles, from `quality` in `product-catalog.json`). Cobble & Candle shows WCAG 2.2 AA tested, 44 px touch targets, RTL languages supported and reduced motion respected. TOCguide shows no tracking, server-rendered HTML and GPLv2 or later. Every figure comes from claims already in the catalog. Speed scores are not shown until measured numbers are added to `quality`.

## 3.16.0 — Gradient headings across the whole site

- Every main heading now uses the shop-page gradient: dark blue, to blue, to green on light backgrounds; white, to blue, to green on dark backgrounds (dark mode, photo heroes, post heroes, the CTA band, the contact aside, navy sections).
- Covers `.display-title` (hero and section), the home and about section titles, and page and post hero H1s. New file `resources/css/heading-gradients.css`, loaded after `studio.css`, which had switched the older two-tone gradient off.
- High-contrast mode falls back to plain system-colour text.

## 3.15.1 — Shop pages: fix gradient headings, small tidy-ups

- Fix: the gradient headings on the shop pages painted as solid colour boxes with no readable text. The theme deliberately switches gradient text off for `.display-title.is-section` (heavier in dark mode), and the hero rule used the `background` shorthand, which resets the text clipping. Both are fixed: the headings are gradient text again in light and dark mode, and fall back to plain text in high-contrast mode.
- The "How buying works" step text is body size, not oversized.
- The share card no longer stretches to match the docs card.
- "Read first" no longer lists brand kits.

## 3.15.0 — Shop pages: design pass (gradients, cards, compare, steps, accordion, drawings, docs and sharing)

- **Headings.** The page heading is white, to blue, to green on the dark hero. Section headings are dark blue, to blue, to green on light pages and white, to blue, to green in dark mode, so they stay readable on both. In high-contrast mode they fall back to plain text.
- **Cards.** Blue-to-green gradient borders. The button now has its own full-width row. The plain links (live demo, docs) sit on one line below it, as underline-on-hover links with a small gradient ring arrow. Spacing and type are tightened. Coming-soon cards stay dashed and quieter.
- **Compare.** Rebuilt with themes as columns and the things to compare as rows (best for, price, works with, live demo, get it). The available theme's column has a gradient top bar and a light tint, the first column sticks while scrolling, and each column ends in a button.
- **How buying works.** Larger gradient-bordered cards, each with a dark blue number badge with a blue-to-green ring sitting on its top edge.
- **Questions.** Now the Home layout: heading, intro, the animated accordion drawing and a "Still have a question?" card on the left, your `.faq-list` accordion on the right. The first question is open.
- **Drawings.** Each section gets one of the existing animated blue and green drawings, picked to match what the section is on other pages: the browser (Available now), the calendar and clock (Coming soon), the stacked tiers (Compare), the envelope and check (How buying works), the accordion (Questions), the stacked posts (Docs and sharing), and the paper plane (closing call to action). They stop under reduced motion and hide on small screens, like the rest of the site.
- **New: Docs and sharing.** A "Read first" block listing the guides from the catalog for each product, and a share block (Bluesky, LinkedIn, Facebook, Reddit, email, copy link) using the same buttons and helper as the journal posts.
- **New: ask a question.** The Questions help card has an "Ask me directly" button to the contact page and the email address. Small labels above each heading (for example "Ready to use", "Side by side") are editable.
- All new copy is editable under Page content (theme). The new stylesheet rules are in `shop-pages.css`.

## 3.14.0 — Shop, Themes and Plugins pages: layout, copy, SEO and accessibility

- **Layout.** Cards are grouped by availability: an **Available now** section first, then a quieter **Coming soon** section (dashed cards, a Get updates link, no price). Each card now shows who it is for, two facts from the catalog (for example "28 custom blocks"), two benefits, the price line, the version and what it works with, and one primary action, plus links to the demo and the docs. The Themes and All pages get a **compare table** (theme, best for, price, works with, demo). The page ends with a "need something custom?" call to action.
- **Trust row under the intro**, with only things that are true: a live demo for every theme, the 30-day refund, updates and email support for the year, GPLv2-or-later code. The plugins page has its own row.
- **Copy rewritten** for the intro, the section headings and the buttons, in plain first person. The theme questions grow from four to six (what a block theme is, what a license covers). Everything is editable under Page content (theme), and the defaults are drafts to review.
- **SEO.** A visible breadcrumb, a `CollectionPage` with an `ItemList` of the products, and a `FAQPage` that matches the visible questions, all in one JSON-LD block. Section headings describe what is in them. Titles and descriptions for the three pages are set in Rank Math.
- **Accessibility.** Each section is labelled by its heading, the compare table has a caption and column and row headers and scrolls by keyboard, status is always text (not colour alone), and the hero breadcrumb and trust row are light on the dark hero.
- **Interest-building, honestly.** There are no reviews, ratings, sales counters, countdowns or scarcity badges, because there is nothing real to put in them. A "Get updates" link on coming-soon products points at the existing newsletter signup.
- Data fix: Cobble & Candle's catalog version was `0.1.0`; the released theme is `1.0.0`. A one-time sync (`mh_product_catalog_v16`) updates that product only.
- New stylesheet `resources/css/shop-pages.css`.

## 3.13.1 — Docs and rules match the new shop (no WooCommerce)

Docs, config and AI rules only. No theme behavior changes.

- `docs/SHOP-DOWNLOADS.md` is rewritten: how paid themes are sold and released through Freemius, how free plugins are downloaded from a GitHub release, and what "coming soon" means. It used to describe the WooCommerce download shop.
- The WooCommerce product rule is replaced by the `.claude/skills/product-pages/SKILL.md` skill: catalog schema (`freemius`, `download`, `coming_soon`), product page and shop page standards, pricing and SEO rules.
- The add-product skill is rewritten for the real flow: catalog entry, a scoped one-time migration, images, Rank Math, internal links, then staging only.
- The product-sync rule points at `/themes/{slug}/` and `/plugins/{slug}/`, Freemius checkout, and scoped migrations.
- `docs/FEATURES.md`: removed the per-release notes about the WooCommerce cart, checkout, My Account desk, shop archive, downloads and Services add-ons, and updated the feature table. README, `readme.txt`, MARKETING, MARKETPLACE and GROWTH-PLAN no longer describe a WooCommerce shop.
- `.wp-env.json` no longer installs WooCommerce for local environments.
- Not changed: `composer.json` still lists `generoi/sage-woocommerce` and `php-stubs/woocommerce-stubs` (needs `composer.lock` regenerated), and release-history rows that name the old shop.

## 3.13.0 — WooCommerce code removed from the theme (stage 3 of 3: code and CSS)

The theme no longer contains any WooCommerce code. Products are sold through Freemius, and there are no orders.

- Removed the WooCommerce branches from the SEO title and description filters (shop, product, cart, checkout and account pages), the hero image picker, the social meta check, and the Rank Math focus keyword and field-map lookups.
- Removed the Sage WooCommerce service provider from `functions.php`.
- Removed `mh_public_shop_enabled()`, `mh_shop_page_id()` and `mh_project_product_id()`, which had no callers left.
- Removed the one-time migration that deleted shop, cart and buy items from the primary menu, and the menu filter that hid shop links. The Shop link in the menu is now an ordinary menu item.
- Removed the migration that rewrote the old WooCommerce shop page description.
- The Resources page "Theme shop" link points at `/shop/`, and its WooCommerce row in the tools list is gone. The Services page add-on defaults no longer mention WooCommerce.
- Removed about 2,800 lines of CSS for the cart, checkout, my-account, order desk, cart drawer, shop archive and single-product screens. A rule was only removed when every selector in it needed a WooCommerce class that no template, script or PHP file uses. `portfolio.css` goes from 12,173 to 9,424 lines.
- Removed the PHPStan baseline entries for the deleted `app/woocommerce.php`.
- Not changed: the `generoi/sage-woocommerce` and `php-stubs/woocommerce-stubs` packages in `composer.json` (removing them needs `composer.lock` regenerated), and WalkRidge's own product copy about WooCommerce tour booking.

## 3.12.2 — shop.php no longer contains any WooCommerce code (stage 2b of 3)

`app/shop.php` goes from 3,867 lines to 730 across this and the last stage. What is left is the catalog, the Freemius helpers, the shop listing and the copy defaults.

- Removed the project-to-shop-product link: product sync (`mh_sync_project_product`), the product payload behind the old buy button, the cart count and cart URL, the shop-product category helpers, the WooCommerce "Product fields" meta box, the product download and buyer-notification code, and the `mh shop-downloads` / `mh shop-notify-updates` WP-CLI commands.
- Removed the callers of that code: the sync calls in the catalog upsert and `mh_set_project_live`, the product payload read in the project narrative, the linked-product screenshots, the "WooCommerce product ID" field on the project screen, and the shop product list on the Work page.
- Removed the cart buttons from the header and the pop-out menu.
- Removed three dead Services-page helpers (`mh_acreline_addon_catalog`, `mh_acreline_addon_products`, `mh_services_acreline_theme`) that nothing called.
- `mh_product_catalog_data()` and `mh_resolve_product_type()` keep working without the WooCommerce branches (project slug and project meta only).
- `mh_upsert_project_from_catalog_entry()` no longer takes a product ID.
- Project cards keep their `buy_url`, `buy_label` and `price_label` keys, now always empty, so templates keep working.
- Still to come (stage 3): inert `function_exists('is_cart')`-style guards in the SEO filters and a few other files, the Sage WooCommerce service provider in `functions.php`, about 420 lines of CSS, and the docs and rules.

## 3.12.1 — Remove the WooCommerce hooks and sync code from shop.php (stage 2a of 3)

- Removed 38 functions and 37 hook registrations (about 1,400 lines) from `app/shop.php` that only existed to talk to WooCommerce: product and download syncing, buyer update emails, account download banners, order and loop hooks, store seeding and the one-time resync migrations.
- The shop redirect for `/shop/` is gone with them, so `/shop/` is now just the Shop page.
- Old `/product/{slug}/` URLs still 301 to the product page, through a new redirect that does not depend on WooCommerce (`mh_redirect_legacy_product_urls`).
- Kept for stage 2b: 21 functions that still use WooCommerce but have callers in code that stays (the product sync entry points, the cart chip in the header, the product payload used by the buy button). Those need hand edits.

## 3.12.0 — Remove the WooCommerce cart, checkout and account screens (stage 1 of 3)

Products are sold through Freemius now, so the theme no longer carries its own cart and checkout.

- Removed `app/woocommerce.php` (35 functions: cart, checkout and order-notes helpers, WooCommerce page seeding, the install-brief form) and its `woocommerce` entry in `functions.php`.
- Removed the WooCommerce templates: `template-woocommerce.blade.php`, `resources/views/woocommerce/` (shop archive, single product, my-account, login) and the four partials they used (cart drawer, two order-desk sidebars, breadcrumb).
- Removed the four scripts that only served them (`shop-filter`, `woo-sticky-bar`, `studio-cart`, `woo-desk`) and their calls in `app.js`.
- Removed the `template-woocommerce` SEO defaults in `filters.php` and the WooCommerce page skip in `bespoke.php`.
- If WooCommerce is still active, its cart, checkout and account pages now use the plain page template. There are no orders to affect.
- Not in this stage: the WooCommerce code inside `app/shop.php`, the leftover CSS, and the docs. Those are stages 2 and 3.

## 3.11.4 — Themes page drops the plugins step

- The "How buying works" list on `/themes/` no longer ends with "Plugins are free. Download the zip from the plugin page." It stays on `/shop/`, which lists both. If the steps were saved in the page fields before, the saved text still wins; edit or clear it there.

## 3.11.3 — Plugins page gets its own steps

- `/plugins/` no longer shows the theme buying steps (plans, license, refund). Its section is now "How to get a plugin": download the zip, upload it under Plugins, Add Plugin, Upload Plugin, then activate. Heading and steps are editable on the Plugins page under Page content (theme). `/shop/` and `/themes/` are unchanged.

## 3.11.2 — Plugins page gets its own short questions

- `/plugins/` no longer shows the theme questions (licenses, client sites). It has three of its own: are the plugins free, where to get help, and whether they collect data. They are editable in Page content (theme) on the Plugins page. `/shop/` and `/themes/` are unchanged.

## 3.11.1 — Shop pages show their How buying works and Questions sections

- The Shop pages read their steps and questions with an empty fallback, so both sections stayed hidden until someone saved the fields. The defaults now live in `mh_shop_how_default()` and `mh_shop_faq_defaults()`, and the page fields and the template both read them.

## 3.11.0 — Shop pages: /shop/, /themes/, /plugins/

- New **Shop** page template. One template, three pages: `/shop/` lists everything, `/themes/` lists themes, `/plugins/` lists plugins. Browse by type with plain links (no script), each card shows a price line, one action, and the demo link.
- Card actions: **Choose a plan** for Freemius themes, **Download free** for free plugins, and a **Coming soon** badge with no buy button for products not on sale yet. Prices come from the catalog; nothing is typed in twice.
- Acreline and WalkRidge are marked `coming_soon` in the catalog and show a Coming soon badge on their pages. Their eyebrows, and TOCguide's, no longer say "Sample". A one-time sync (`mh_product_catalog_v15`) updates those three products only.
- Product types are one list (`mh_product_types()`): themes, plugins, and documents for later. A new type gets its own URL prefix, rewrite rule and shop tab by adding one entry and a catalog item. Tabs only show types that have something listed.
- A product opened under the wrong prefix (`/themes/tocguide/`) now 301s to its own (`/plugins/tocguide/`).
- The old rule that sent `/shop/` to Projects and hid shop links from menus now lets the Shop page through. Cart and checkout links are still hidden.
- Copy on the shop pages (a heading and intro per page, how buying works, four questions) is editable in wp-admin under Page content (theme). The defaults are drafts to review.
- Fix: a product that is coming soon no longer gets a schema.org Offer marked "InStock" in its page markup.
- Rewrite rules flush once more on update (`mh_project_rewrite_flushed_v4`) so the `/plugins/` and `/documents/` product URLs resolve without a manual flush.

## 3.10.1 — Fix: 3.10.0 crashed the site on load

- 3.10.0 added a function with the same name as an existing one (`mh_filter_product_permalink`), which is a fatal error in PHP. The new one is now `mh_filter_plugin_permalink`. Skip 3.10.0 and install this release.

## 3.10.0 — Product pages move to /themes/ and /plugins/

- Product pages now live at `/themes/{slug}/` (Cobble & Candle, Acreline, WalkRidge) and `/plugins/{slug}/` (TOCguide). They used to share `/projects/{slug}/` with the portfolio. `/projects/` stays as the Projects page.
- Old URLs redirect with a 301: `/projects/{slug}/`, `/concept/{slug}/`, and the legacy shop and product paths all land on the new address, with any query string kept.
- TOCguide has a **Download free** button that links to the latest `tocguide.zip` on its public GitHub release. No cart or login. The link is built from the catalog `download` entry and only for products priced at 0.
- Rewrite rules flush once on update (`mh_project_rewrite_flushed_v3`).
- Not in this release: the `/themes/` and `/plugins/` hub pages. Until they exist, those two addresses show a 404, so link to the product pages directly.

## 3.9.2 — Project pages show their docs links

- The docs links saved on a project (Owner guide, Support guide, Buyer guide, and so on) now show in the **Specs** list under "Under the hood", each marked "Read online". They were saved but never displayed. Cobble & Candle, Acreline, WalkRidge, and TOCguide all get them.

## 3.9.1 — Cobble & Candle copy reaches existing sites on update

- A one-time migration (`mh_product_catalog_v14`) refreshes the Cobble & Candle project post from the catalog, so the 3.9.0 pricing copy and docs links show up after a theme update without running anything by hand. Other products are not touched.

## 3.9.0 — Cobble & Candle: buy it on the page with Freemius, plus an account page

- Cobble & Candle's project page now has a **Pricing** section with three yearly plans (1 site, 5 sites, unlimited). Each Buy button opens Freemius checkout in an overlay. There is no cart and no WooCommerce product. Freemius is the merchant of record and sends the receipt and license key.
- The Freemius checkout script loads when a visitor hovers, focuses, or clicks a Buy button. Pages without one load nothing extra.
- After a purchase the buyer lands on `/account/`. A new **Account** page template (hero from page fields, body from the editor) links to the Freemius Customer Portal. Create a page named Account, pick the template, and leave it out of search results.
- Plans and prices live in `resources/data/product-catalog.json` under `freemius` (store, product, plan, tiers). The helper is `mh_project_freemius()` in `app/shop.php`.
- Staging can run test purchases. Define `MH_FREEMIUS_SANDBOX_TOKEN` and `MH_FREEMIUS_SANDBOX_CTX` in `wp-config.php` (values from the Freemius dashboard). They are ignored on matthummel.com.
- Cobble & Candle copy no longer says "not yet". The Can I buy answer now describes the plans and the refund.
- Fix: the catalog linked Cobble & Candle's code, owner guide, support guide, and brand kit to the private theme repo, so those links 404ed. They now point to the public docs repo, and the View code link and brand kit link are gone.
- Not changed: the WooCommerce shop for Acreline and WalkRidge, and `for_sale` stays false for Cobble & Candle so nothing tries to sync a WooCommerce product from the private repo.

## 3.8.9 — Home: the hiring FAQ gets a two-column layout

- The "Hiring a WordPress developer: common questions" section on Home now puts the heading and intro on the left and the six questions on the right, like the About FAQ. At 1025px and wider.
- The section is about 180px shorter at 1440 wide (about 1025px to 841px).
- The question drawing sits in the left column under the intro. It used to be drawn behind the question rows and overlapped them.
- Under 1025px nothing changes: one column, no drawing.
- CSS only. The About FAQ rules in `about-page.css` now also match `.mh-page-home`. Nothing needs re-picking in the editor.

## 3.8.8 — Home hero: MCP replaces Vite in the background words, nudged left

- The big faint word at the upper left of the Code collage now reads **MCP** with a plug icon, instead of **Vite** with a bolt. MCP ties to the AI and Claude Code story and to the MCP posts on the site. The rotation and tint are unchanged.
- It also moves left, from `left: 6%` to `left: 4%` (about 29px at 1440 wide), so it clears the headline. The phone rule was already at 4%.
- The CSS modifier is renamed from `h-collage__wm--vite` to `h-collage__wm--mcp` in the partial and in `hero-collage.css` (desktop and phone rules).
- MCP is about as wide as Vite was (about 215px with its icon at full size), which is why it needed the nudge. A narrower word (API, UX) would also help.
- Markup and CSS only. Nothing needs re-picking in the editor.

## 3.8.7 — Home hero: Vite replaces SEO in the background words

- The big faint word at the upper left of the Code collage now reads **Vite** with a lightning-bolt icon, instead of **SEO** with a magnifier. Vite is part of the stack this site is built on. The position, rotation, and tint are unchanged.
- The CSS modifier is renamed from `h-collage__wm--seo` to `h-collage__wm--vite` in the partial and in `hero-collage.css` (desktop and phone rules), so nothing is left under the old name.
- Markup and CSS only. Nothing needs re-picking in the editor.

## 3.8.6 — Footer: "Planned with Claude Code"

- The footer credit line now reads "Built with Sage, WordPress, and PHP. Planned with Claude Code." and links to Claude Code instead of Cursor, to match the Uses page and the rest of the site copy.
- Only that one link changed (`resources/views/sections/footer.blade.php`). The "(opens in a new window)" hint for screen readers is unchanged.

## 3.8.5 — Home hero: gradient heading, WordPress moves to the bottom centre

- The Code collage heading uses the brand blue → cyan → lime gradient (the same recipe as the pinned repo titles). `studio.css` switches hero heading gradients off with a rule of specificity (0,3,0), so the collage rule is one element heavier to win.
- The WordPress watermark moves from the top middle to the bottom centre, under the Tailwind and Sage row.
- The two code cards under the copy (`app.js` and `hero.blade.php`) are gone, which leaves room for it. Eight cards remain. Their position rules are removed from `hero-collage.css`.
- Phones keep the watermark where it was; only the centring shift is reset there.
- Only the partial and CSS changed. Nothing needs re-picking in the editor.

## 3.8.4 — Home hero: quieter code cards, dot waves are back

- The Code collage's cards are dimmer so they blend in with the page text instead of competing with the headline: about half opacity, a softer shadow, a thinner top rule, and a quieter static dot grid. One knob controls it: `--collage-card-opacity` in `resources/css/hero-collage.css` (default `.5`; lower is quieter).
- The two drifting, breathing dot bands from the photo hero are back behind the collage. They reuse the hero's wave masks (`--mh-wave1` and `--mh-wave2` now also apply to `.h-collage`) and the shared `mh-drift` motion, with their own dimmer breathe keyframes so they stay faint. With reduced motion on, the bands stay still.
- Only CSS changed. After installing on staging, nothing needs re-picking in the editor.

## 3.8.3 — Fix: Home returned a 500 error with the Code collage hero

- The Code collage background (3.8.1) prints sample Blade code in its decorative cards. Literal `@extends`, `@section`, and `@endsection` in that text were compiled as real Blade directives, and `@extends` with no arguments produced invalid PHP, so any page using the collage fataled with "There has been a critical error on this website". The five `@` words in `resources/views/partials/hero-collage.blade.php` are now escaped (`@@extends`), so they print as text.
- Install this on the staging site and the Home page loads again. No setting changes are needed; the hero keeps whichever background is selected.

## 3.8.2 — Content: Cursor replaced by Claude Code

- Uses page and tools list: the Cursor entries are gone, and the Claude Code row now says it is the agent I use for planning, refactors, and reviews on this site.
- Now page and "AI drafts. I ship the review": they name Claude Code, Claude, and ChatGPT instead of Cursor.
- The "AI-assisted work" card uses the Claude icon. The `cursor-ai` icon stays registered so saved posts and cards keep rendering.
- Tool grid block: the default first card is Claude Code. The tool card keeps a "Cu — Cursor (legacy)" option for older cards.
- Journal post "What actually gets faster with AI" (`docs/posts`): a dated note says I moved from Cursor to Claude Code; the comparison itself is unchanged. `docs/THEME.md` and `docs/FEATURES.md` match.
- A one-time routine (`mh_cursor_to_claude_copy_v1`, runs on `init`) swaps the old Cursor wording in saved Now items and About principles. Only values that exactly match the previous defaults change; edited copy is left alone.
- Source edits only: the live pages and the journal post change when this is installed on staging and the post is updated in the block editor.

## 3.8.1 — Home hero: Code collage background

- The Page hero block has a third Background option, **Code collage**. On the Home layout it replaces the featured image with tilted code cards (PHP, Blade, block.json, Tailwind, terminal, git, REST, a "Today" checklist), faint WordPress / SEO / AI / Tailwind / Sage watermarks, and a dark centre so the copy stays readable. The copy is centred and the second paragraph (the role line) prints as a mono tagline with a rule each side.
- Cards drop out on narrower screens (two stay on phones). Nothing in the collage is read by assistive tech; it is `aria-hidden`.
- Pick it on the staging site: Pages → Home → select the hero block → Background → Code collage. Heading, paragraphs, and buttons stay editable as before.

## 3.8.0 — Remove MH SEO; Rank Math handles SEO

MH SEO is gone from the theme. Rank Math SEO prints the title, description, canonical, robots tag, schema, sitemap, and redirects again.

**What was removed**
- `app/modules/mh-seo/` (head, schema, sitemap, redirects, IndexNow, SEO box, writing score, WP-CLI commands) and its entry in `app/bundled-plugins.php`.
- The SEO score column (`app/seo-score-column.php`).
- The theme's core-sitemap filters, the `_mh_seo_noindex` robots filter, and the `MH_SEO_ACTIVE` checks.

**What changed**
- The post list/search filter that hides noindexed posts now reads Rank Math's `rank_math_robots`. The primary category reads `rank_math_primary_category`.
- The thank-you page noindex also hooks `rank_math/frontend/robots`.
- Catalog seeding writes `rank_math_title` and `rank_math_description`.
- The theme's own title and description fallbacks stay. They step aside when Rank Math is active.

**Before you deploy (data is not touched by this release)**
1. Export redirects from Tools → Redirects (CSV) and import them in Rank Math → Redirections. The old MH SEO tables stay in the database but stop working.
2. Any title, description, noindex, canonical, or primary category saved only in MH SEO (`_mh_seo_*` post meta) is not read any more. Copy those values to the `rank_math_*` keys first.
3. Install and activate Rank Math, set it up (or import its old settings), then purge LiteSpeed.
4. In Search Console, submit `sitemap_index.xml` and remove `wp-sitemap.xml`.
5. FAQPage structured data from the Questions block was MH SEO's. It is not printed now.
6. To clean up later, delete the `mh_seo_*` options and the MH SEO redirect tables by hand.

## 3.7.58 — Fix: redirect targets keep their trailing slash

- A redirect target on this site lost its trailing slash, query string, and `#section` when it was saved from the Redirects form or a CSV import. WordPress then added the slash with a second redirect, so every such redirect took two hops. Targets now keep the slash, query, and fragment as written.
- The automatic redirect created when a post or page slug changes now stores the new permalink as WordPress prints it, so it is one hop too.
- Sources are matched exactly as before. Redirects already saved without a slash keep working; edit them in Tools → Redirects to remove the extra hop.

## 3.7.57 — Fix: redirect CSV import stalled on a header row

- Importing a redirects CSV that starts with a `source,target,...` header row, or that has a short or blank row, imported nothing: the loop skipped its "read the next row" step on those rows, re-checked the same row until the 500-line cap, and then reported success. The next row is now read in the loop condition, so header and invalid rows are skipped and the rest import.

## 3.7.56 — About: no GitHub logo on pinned repo cards

- The GitHub mark in the top-left of each pinned repo card is gone, so the category label, title and repo path start at the card's left edge. Other repo card variants keep it. The card heads are top-aligned, so the category chip and title start at the same height across a row.

## 3.7.55 — About: pinned repo cards, title area and meta panel

- Titles use the same card-title gradient as project and post cards (blue to cyan to lime in dark mode, blue to violet in light mode) instead of the white-to-blue heading fill. The head is larger, with the repo name in a muted line under it, and sits above a hairline. In side-by-side cards it reserves two title lines, so descriptions start at the same height across a row.
- Stats, version badge, license and last push move into one tinted panel at the bottom of the card, with the last push on its own row under a hairline.

## 3.7.54 — About: pinned repo cards

- Pinned repos are three across from 1100px, two on tablet and one on mobile. Leftover cards share their row (five cards are 3 + 2), so none sits alone at half width.
- Each card keeps its stats, release and buttons at the bottom, so footers line up across a row. Stats are an icon row (language, stars, forks, commits, license, last push). The release is a version badge that leads the stats line (the date is its tooltip), so titles, stats and footers line up across a row. Tags show four, then a "+N" chip; descriptions stop at four lines.

## 3.7.53 — About GitHub: a footer on the mix panel

- The contribution-mix panel stretched to the heatmap's height and left empty space under its legend. It now ends with two facts: how many of the last 90 days had a contribution, and the busiest day in 12 months.

## 3.7.52 — About: a fuller GitHub section

- Stats are six tiles with icons: public repos, contributions (12 months), active days with the average per active day, current streak with the best, stars earned and followers. A "Last push to {repo}, {time}" line sits under them.
- New: a 90-day contribution heatmap with a legend and a text summary (including the busiest day in 12 months), the contribution mix (commits, pull requests, reviews, issues) as one bar with counts, and a recent-activity feed. Each has its own toggle on the GitHub stats block, on by default, so the saved page picks them up without an edit.
- Pinned repos get a "Most starred" strip (top three by stars; toggle on the GitHub repos block). Repo cards show the license when GitHub reports one. The language bar sits in a panel with a thicker bar and a column-filling legend.
- All of it comes from the hourly GitHub snapshot the site already stores, so there are no new API calls.

## 3.7.51 — Projects "Inside each one": lead line larger than its detail

- In the item boxes the detail text inherited the section's larger size and read bigger than the bold lead line above it. The detail is now 15px and the lead line 18px.
- The heading and lead can run wider (up to 44rem, 62% of the column): the drawing beside them is narrower (38%, max 480px) to make room, still with a gutter between them.

## 3.7.50 — Projects "Inside each one": every item in its own box

- The checklist is now a grid of boxes under the heading and lead: three across on desktop, two on tablet, one on mobile, so the section no longer leaves a tall empty column beside the drawing. A lone last box spans its row.
- Each box is a round check badge, a bold lead line and one short detail. The heading and lead still stop short of the drawing.

## 3.7.49 — Projects "Inside each one": a gutter between the text and the drawing

- The text column in this section now ends 2.75rem before the drawing's box instead of 1.5rem, so the lead and the checklist card no longer touch the drawing's first line at 1600px wide.

## 3.7.48 — Projects "Inside each one": text off the drawing, checklist as a card

- From 900px the heading, lead, checklist and note in this section stop at the drawing's left edge instead of running across it.
- The checklist is a card with round check badges. A list item can start with a bold lead line and carry one short detail after it.
- Copy: the section's text lives in the page's block content, so the new wording is edited on the page, not shipped in the theme.

## 3.7.47 — Projects grid: fluid cards, side-by-side buttons, roomier pills

- Columns are 3 on desktop (1024px and up), 2 on tablet (640–1023px) and 1 on mobile.
- Each card is a size container, so its title, blurb, pills, date line, padding and buttons scale with the card's own width, in any column count. Floors keep body text at 15px and labels at 12px.
- "View project" and "Live demo" sit side by side at every width, share the row equally, and have a hairline above them.
- The type, industry and place pills get more space between them and below them, and the tool pills a little more room.

## 3.7.46 — Projects grid: sort, tool filter, shareable filters, Journal-style cards

- Sort by Newest, Oldest or A–Z beside the Grid/List toggle. Sorting and filtering work without JavaScript (`?sort=`, `?cat=`, `?tech=`) and in place with it.
- A "Built with" row filters by the tools two or more projects use (up to eight, most used first), alongside the type pills. Type, tool, search and sort combine.
- Filters are shareable: type, tool, sort and the search box are kept in the address bar (`?cat=&tech=&sort=&q=`), and Back/Forward step through them. "Clear filters" resets all four.
- Cards: three across from 1100px, titles scale with the screen, the blurb is capped at three lines with its height reserved so rows stay even, and each card shows "Added {Month Year}" from the project's publish date (hidden when a project has none).

## 3.7.45 — Journal cards: excerpts capped at three lines

- Card excerpts clamp to three lines with an ellipsis and reserve that height, so one row of the grid is no taller than the next because of excerpt length. Only the first paragraph shows; the full excerpt stays in the page. Card titles can still differ by a line.

## 3.7.44 — Journal cards: one gap above the title

- The gap between the category pill and the card title was about 24px: the pills row added 14px and the older `.post-card-title` `margin-top: .6rem !important` rule added its own. The title now owns the gap (14px after the pill, 12px straight after the meta line when a post has no category), and the meta line and pills row no longer add bottom margin.

## 3.7.43 — Journal cards: title size scales with the screen

- Journal card titles go from a near-fixed 17–18px to one fluid step: about 18px on phones, 21px on tablets, 22px on desktop, with `text-wrap: balance` so short titles don't leave a one-word last line. Scoped to `.post-card`; the single-post `h1` already scaled and is unchanged.

## 3.7.42 — Journal cards: category pills on their own row

- On Journal post cards the category pills move out of the meta line into their own row: meta (date, read time, Code badge) sits above a hairline, the pills get a 14px gap above the title, and the date reads in the body text colour so it leads the line. Each card shows one pill, the post's primary category (MH SEO primary term, else the first category); the rest stay on the post page. A card also shows "Updated {date}" when the post was edited 14 or more days after it was published, so proofreading fixes don't read as revisions.

## 3.7.41 — Journal cards: smaller category pills and meta line

- Category pills on Journal post cards drop to 12px type with tighter padding and gap; the meta line under the photo (date, reading time, Code badge) goes from 14px to 13px. Pills keep the 24px minimum target and 12px label floor. Scoped to `.post-card`, so filter pills, Work cards and the post page are unchanged.
- Docs and agent rules: the staging site (hummel-dev) is now `matthummel-com-623249.hostingersite.com`; the old `524423` address is gone from `AGENTS.md`, `docs/INSTALL.md`, and the Hostinger workflow rules (`.cursor/rules` and the `.claude/rules` mirror).

## 3.7.40 — Journal: three columns, scroll-to-load, whole images, button read-more

- Journal grid is three columns (two under 1000px, one under 640px). The main query returns nine posts per load (`mh_journal_per_page()`).
- `writing-tools.js` appends the next nine when the end of the list scrolls into view (IntersectionObserver, 400px early). A "Load more posts" button is the fallback when the observer is missing or a load fails; the numbered page links stay in the HTML for no-JS visitors and crawlers. A polite status line announces what loaded. Topic pills, category chips, sort and search still swap results in place and reset the list to page one.
- Feature images sit in a fixed 16:10 frame and scale to fit (`object-fit: contain`) instead of cropping, so nothing is cut off and the grid does not shift.
- Read more is the standard `.btn btn-outline` pill. The link text reads "Read article: Post title" (title visually hidden) so the anchor has context for crawlers and screen readers.

## 3.7.39 — Admin bar: header state and anchor padding while logged in

- `brand-ui.js` compares the hero's top edge to the header's bottom edge in viewport coordinates, so the admin bar (which pushes the fixed header down 32/46px) and a non-zero scroll position at load no longer make a page with a hero start in the scrolled header state.
- Under 900px, `scroll-padding-top` adds `--wp-admin--admin-bar--height` when `body.admin-bar` is present, so jump links land below the header and the "On this page" pills for logged-in users too. Logged-out behaviour is unchanged.
- Follow-up to #327 (CodeRabbit notes that arrived after the merge).

## 3.7.38 — Site audit: light-mode focus rings, post i18n, thank-you noindex

- Accessibility (WCAG 2.2 AA, light mode): button focus rings go navy outside the sections that stay navy in both modes (the cyan ring was 1.8:1 on white); "On this page" pills get a violet-700 ring in light mode on top of the `--color-focus` ring #293 added (studio's violet-100 hover border was 2.7:1); arrow links hover to violet-700 instead of blue-500 (3.4:1); contact, comment, and footer email fields get a solid 2px ring on top of studio's alpha glow; light-mode placeholders are gray-500 (Safari's default was 2.4:1); the header "Get updates" chevron is cyan over the dark hero; the skip link uses `--color-focus`.
- Focus not obscured (2.4.11): `scroll-padding-top` of the measured header height + .5rem under 900px. The header is fixed at every width, but the mobile anchor targets only kept 1rem of scroll margin, so jump links landed under it.
- A page with no dark hero (Thank you) paints the header's scrolled state at once (`brand-ui.js`) instead of white nav text on the light canvas.
- `/thank-you/` is `noindex, follow` through `wp_robots` (it was indexable and listed in the sitemap).
- i18n: every visible string and `aria-label` in `partials/content-single.blade.php` and the footer legal nav goes through `__()` / `esc_attr__()` with the `sage` text domain.
- Copy that lives in the theme, from the content pass: one reply promise everywhere ("I usually reply within one business day (ET)" on project pages, the Start checklist, and the thank-you meta); Start says "You approve a written scope before I build" (the site's one brand-"we"); the Contact facts default reads "contract", not "part-time"; Support and Start meta descriptions are first person; catalog: TOCguide is 1.6.15 (the repo's release), Cobble & Candle lists get Oxford commas and US spellings, "ask about this" matches the button on project FAQs, Acreline's FAQ says office instead of agency, and its description names listings and the map.
- Audit notes: the live pages already had one h1, clean heading order, alt text, canonicals, Open Graph and Twitter tags, and JSON-LD on every URL. What is left is content (one title and four descriptions over the length caps) and lives in WordPress, not the theme.
## 3.7.37 — Deploy notes: cache purge that works on staging

- First real run of the SSH install on staging (3.7.34 → 3.7.36) showed `wp litespeed-purge` is not a registered command there: staging does not run the LiteSpeed Cache plugin, live does. The one-liner in `docs/INSTALL.md` §7 now falls back to `wp cache flush`, and the doc says to clear Hostinger's own cache for the staging site from hPanel or the Hostinger API (`agency-hosting_cache_clear-website`) — WP-CLI cannot reach that layer.
- No theme code changed.

## 3.7.36 — Repair after stale merges; resources refresh; staging-first deploys

Five PRs merged on 2026-10-22 (#324, #323, #296, #293, #291). The last one was a stale branch whose squash set `style.css` back to 3.7.7 and replaced this changelog with an old copy, and `theme-latest` was built from that. This entry restores the history (3.7.8–3.7.35 are back below), bumps the version past every number already shipped, and records what the late merges actually changed.

- **Version** `3.7.36` in `style.css` and `readme.txt` (the stable tag had been set to 3.7.7 by #293's drift fix, which was measured against a stale main).
- **Resources refresh (#291).** Tools I recommend: added Claude and n8n; SiteGround is replaced by Hostinger (the host this site runs on); HubSpot is removed. Hostinger is not marked as an affiliate link until a referral URL exists. Free WordPress starters: added the AI Dev Standards Playbook repo and TOCguide on WordPress.org. The stack I use: added Claude Code, Block editor, PHPCS + WordPress Coding Standards, PHPStan, WooCommerce, Rank Math, IndexNow, and two new groups, AI and automation (n8n, the playbook, Notion) and Testing and accessibility (Lighthouse, axe-core). With no compensated links left, the affiliate disclosure hides itself (`mh_resources_have_affiliate_links()`) and comes back as soon as one item sets `affiliate => true`.
- **Review findings (#293).** Text domains fixed in `app/contact.php` and `app/portfolio.php`; `_mh_project_image` saves with `esc_url_raw()`; `mh_journal_sort_url()` escapes its return value and sanitizes `REQUEST_URI`; MH SEO generates a random IndexNow key per site instead of shipping one; discovery form moves focus to the new step's heading; `project-react.blade.php` error region is `role="alert"`; visible `:focus-visible` outline restored on `.h-page-nav__pill` and `.pf-product-toc__pill`. Four unreferenced `siteground-ftp-*.py` scripts and the `SITEGROUND_*` env aliases are gone.
- **Footer fatal and newsletter (#296).** The footer's mixed `@php(...)` / `@php … @endphp` usage swallowed an `@if` and fataled every page; `dynamic_sidebar` calls now use `@php …; @endphp`. The theme's own newsletter code is retired for Hostinger Reach: the "Get updates" column renders only the `footer-updates` widget area, `app/newsletter.php` and the newsletter plugin are removed.
- **Staging first (#324).** New workflow rule (`.cursor/rules/hostinger-github-wordpress-workflow.mdc`, mirrored in `.claude/rules/`, and `AGENTS.md`): every design or dev change is installed on the Hostinger staging site ("hummel-dev"). Agents never deploy to, install on, or edit `matthummel.com`; live only changes when Matt publishes staging → live from hPanel. `docs/INSTALL.md` §7 documents a `matthummel-staging` SSH alias and a one-line staging install (`wp mh theme-update && wp litespeed-purge all` in the site root, resolved by glob and refused if more than one matches); the `theme-latest` release body names staging by role. Real host, port, username, and site id stay out of this public repo.

## 3.7.35 — Resume: dates on the timeline, no numbers

- The resume timeline no longer shows 1–5 numbers. They came from the prose ordered-list counter, which also matched the Resume block's `<ol>` once About became a block page; `.resume-timeline` is now excluded from those rules (`studio.css`, `journal-blocks.css`).
- Each role's dates sit on the line as calendar chips (small month, bold year): end date at the top of the role, start date at the bottom, with an accent bar between them showing how long it ran. Newest first, so time runs down. The current role gets one lime **Now** chip and a bar that fades out.
- The date pill is gone from each card (the chips carry it); the full period is still in the markup as visually hidden text for screen readers. The type pill stays.
- New `resources/css/resume-timeline.css`, imported last in `app.css`. Markup in `blocks/resume.blade.php` parses periods written as "Mon YYYY – Mon YYYY" or "Current".

## 3.7.34 — About: profile photo moves under the Story drawing

- On About, the profile photo and caption leave the hero and sit in the Story section's right column, centered under the animated 2011-to-now drawing. The hero is copy only now.
- Still controlled from the hero block: **Show profile photo** turns it on or off and **Photo caption** sets the line under the name (the toggle's help text says where it shows on About). The Story section reads those attributes from the page's hero block.
- The photo is below the fold now, so it lazy-loads instead of using `fetchpriority="high"`.
- Under 900px the photo shows as a small photo + caption row above the Story intro.
- New shared `partials/about-portrait.blade.php`, used by the hero (other pages) and the Story section.

## 3.7.33 — About drawings: bigger, inline, animated

- The five About section drawings (Story, What I build, Selected work, Experience, Open source) are now inline SVG from `partials/section-illustration.blade.php` instead of static CSS masks, so each part can move. The Section block only renders them on the About page (`is_page('about')`), since Home has its own `#work` section.
- What each one does: Story's dashed road marches toward "now", the three stops light up in order and the end pin pings. What I build's site/plugin/app layers breathe apart, the plugin outline marches, the code glyph draws, the labels type in. Selected work loads a page, draws the preview, types the copy, and a cursor clicks the button (press + ripple). Experience checks off each role in turn and pops an approval badge. Open source draws a branch off main, drops a commit, merges back and pings the merge point.
- Bigger: About drawings go from `min(30%, 340px)` to `min(40%, 500px)` (Story `min(46%, 580px)`; Work and Experience `min(32%, 400px)` so they stay clear of the cards). The FAQ drawing goes from `min(26%, 300px)` to `min(28%, 360px)`. Story's intro caps at 52% width to make room.
- Fixed: the stagger delays (`il-d2`…`il-d5`) never applied on the home drawings because each animation shorthand later in the file reset `animation-delay` to 0. The delay helpers now sit after every shorthand, and parts that start undrawn hold their first frame while waiting.
- Flat horizontal lines in the new drawings use a solid stroke; a gradient on a zero-height bounding box does not paint.
- `prefers-reduced-motion` still shows the finished still frame; the ping and ripple rings are hidden in it. Decorative only (`aria-hidden`), hidden under 900px.

## 3.7.32 — Skills and repo labels

- **VS Code reads right.** Multi-word tech names that split badly word by word ("Vs Code") now map to their real spelling through `mh_title_label_phrase()`, used by `mh_title_label()` and by the Skills block for names already saved in the database.
- **One shelf instead of two one-item shelves.** Power Apps, Power Automate, SharePoint, and n8n now group under **Platforms and automation** instead of separate Microsoft and Workflow shelves.
- **Repo cards get the right type.** `mh_code_repo_category()` checks for dev tooling first (Claude Code, AI agents, playbooks), then theme vs plugin. The AI Dev Standards Playbook now reads **Dev tooling** instead of Sage theme, and WalkRidge reads **WordPress theme** instead of WordPress plugin.
- **No double arrows.** `.h-text-arrow` only draws its CSS arrow when the link has no `aria-hidden` arrow in the markup, so cards like "Open project →" inside block sections show one arrow.

## 3.7.31 — About page: section line art, readable copy, side-by-side FAQ

- New `resources/css/about-page.css` (imported last in `app.css`). On screens 900px and wider, Story, What I build, Selected work, Experience, and Open source each get a small line drawing on the right: a 2011-to-now path, stacked site/plugin/app layers, a browser window, a resume sheet with checks, and a branch merging back into main. They are CSS masks filled with the `--il-*` gradient, so dark mode is automatic and screen readers never see them. Intro copy is capped at 62ch and stays clear of the drawing.
- More air above Story's "How I work" cards and Experience's skills block; jump links land below the sticky header.
- FAQ on desktop (1025px and up): heading and intro on the left, questions on the right.
- Pages now get an `mh-page-{slug}` body class (`app/filters.php`), so the About rules use `.mh-page-about` instead of the database ID `page-id-8`.
- Fixed the doubled arrow on "All posts" / "Browse all" links: the Recent posts and Featured projects blocks printed a `→` in the markup on top of the arrow `.h-text-arrow` already draws, so the markup copy is gone.

## 3.7.30 — Newsletter section: tighter copy, perks under the form

- The Get updates section heading caps at 18ch and the blurb at 34rem (balanced / pretty wrapping), so neither runs into the envelope illustration.
- A core List block with the class `mh-newsletter__perks` under the Reach form now shows as an inline row of perks, each with a small lime check (CSS mask, decorative). Spacing uses top padding because a theme flow rule resets that list's top margin.
- CSS only (`site-extras.css`); no markup change.

## 3.7.29 — SEO: ProfilePage on About, FAQ data from every Questions block, one "Matt Hummel" per title

- **About is a ProfilePage.** MH SEO now marks the About page (slug `about`) as `ProfilePage` instead of a generic `WebPage`, with the existing `Person` node as `mainEntity` plus `dateCreated` / `dateModified`. Any other page can opt in from the SEO sidebar → Schema → Article type → **ProfilePage**.
- **FAQPage from Questions blocks, sitewide.** Every `matthummel/faq` block on a page now feeds a `FAQPage` node in the page's single JSON-LD graph (summary = question, the rest = answer). No checkbox needed, so Home and About pick it up today. The block no longer prints its own separate `<script>` (that was the source of a possible second FAQPage), and the "Add FAQ structured data" toggle is gone from the editor; the old `schema` attribute is left alone on saved blocks. The "Add FAQ data from the question headings" box still adds H2–H4 questions on top, with duplicates dropped. Google stopped showing FAQ rich results in May 2026, so this is valid structured data with no promised search feature.
- **ProfilePage carries no article.** A post or project set to **ProfilePage** no longer also gets a `BlogPosting` / `Article` node, and a ProfilePage sends `og:type` `profile` instead of `article`.
- **No repeated brand in titles.** When a title already says the site name, MH SEO drops the trailing `| Matt Hummel` (also `-`, `–`, `—`). Applies to custom, Rank Math, theme-field, landing, and template titles.
- **About title and description.** One-time update (`mh_seo_copy_v2`): About's title becomes "About Matt Hummel, WordPress Developer in Gettysburg, PA" (this also catches the live "About, Hire & Code" title and its matching description) and its description says what I build instead of ending on "Say hello." The same pass rewrites the other stored descriptions that ended on "Say hello." (Projects, the old Home and Acreline Services copy, the project brief). Values are changed only while they still hold the exact old text. Field defaults in `app/page-fields.php` and `app/filters.php` match.
- SEO playbook rule updated: say the name once in a title, and do not end a description on a bare "Say hello."

## 3.7.28 — Page heroes: more air, narrower copy

- Page heroes (`.page-header`, every page but the home hero) get more top and bottom padding: `clamp(4rem, 8vw, 6.25rem)` above and `clamp(3.5rem, 6.5vw, 5rem)` below, up from about 3.25/2.75rem at the small end.
- Hero copy no longer runs the full 1120px container: the title caps at 22ch and the lead, intro, and paragraphs at 42rem. Small block at the end of `resources/css/site-extras.css`. Home `.h-hero` keeps its viewport sizing and pad modifiers.
## 3.7.27 — Every button wears the nav pill

- All buttons now use the header "Get updates" look: navy fill, blue→cyan→lime brand ring, pill radius, light type; lime type and a glow on hover and focus. That covers `.btn` everywhere (Say hello, forms, cards, the mobile menu CTA, WooCommerce), core button blocks on posts and pages, and the search submit. `.btn-outline` and `.btn-ghost` keep the same pill and ring on the page surface (white in light, page background in dark) so they still read as secondary, and hover the same way. One block at the end of `resources/css/site-extras.css`; padding and font sizes are untouched. Reduced motion drops the lift.
## 3.7.26 — FAQ card scrolls; its illustration sits above it

- The "Still have a question?" card on the home FAQ is no longer sticky on desktop; it scrolls with the rest of the left column.
- The FAQ line-art drawing moves from the bottom-left corner of the section into the left column, directly above that card. `blocks/section.blade.php` prints it just before the `faq-help-card` group; if the card is missing it falls back to the old section-level placement. Still hidden at 1024px and below, `aria-hidden`, and still animated (reduced motion respected).

## 3.7.25 — Additional CSS moves into the theme; hero wave breathes

- Everything that lived in Appearance → Customize → Additional CSS is now `resources/css/site-extras.css`, imported last in `app.css` so the cascade order stays the same. That covers the post components (`mh-table`, `mh-cards`, `mh-callout`), the Hostinger Reach signup and Journal newsletter forms, the CTA band buttons and mobile note spacing, the home FAQ two-column layout with the sticky "Still have a question?" card (one column at 1024px and below), the hero dot waves, and the section line-art illustrations.
- Hero wave: the two dot bands no longer sweep across on a linear loop. They drift slowly side to side (ease-in-out, alternating) while swelling and fading on an 8-second breath, half a cycle apart, so the hero reads as a breathing wave. The breath uses `transform` and `opacity`. `prefers-reduced-motion` still turns the whole effect off.
- After this deploys, clear Additional CSS on the live site so the rules are not loaded twice.
- Section illustrations are now inline SVG that moves. The seven line-art drawings (Inside, Journal, Get updates, Uses, Write to me, Now, Questions) were CSS background images; they are now rendered by `partials/section-illustration.blade.php` from the Section block, sit behind the section's content at about twice the size (up to 640px wide, never taller than the section, faded along the edge that meets the text), and each one animates its own parts: the chart draws in and its end-point rings, the two journal cards sway and float while the pencil writes, the note rises out of the envelope and the check pops, the three stack tiers float at staggered rhythms, the paper plane glides on its line while the dotted trail streams toward it and the reply bubble types, the calendar's lime "today" hops across the grid while the clock hands turn at real minute/hour ratios, and the closed FAQ rows flip their chevrons in turn while the open answer types. Colors come from `--il-*` custom properties (`illustrations.css`), so dark mode is a token swap, not a second image. Hidden under 900px (the FAQ one under 1025px, where it goes single-column), `aria-hidden`, and still under `prefers-reduced-motion` — the still frame is the finished drawing.

## 3.7.24 — Subtle glass on the chrome

- Translucent, blurred surfaces in the iOS spirit, kept quiet: the scrolled header, the mobile menu panel, the "On this page" bar and its pills, the header chips (theme toggle, menu button, preview chevron), the Get updates preview card, and the FAQ cards. Each one shows a blurred, slightly more saturated version of what is behind it, with a 1px top highlight and a faint blue→cyan→lime tint. Light mode stays white-ish; dark mode stays navy.
- One set of tokens (`--glass-*` on `:root` / `html.mh-dark`) drives all of it, so the look can be tuned in one place. Visitors who set "reduce transparency" in their OS, and browsers without `backdrop-filter`, get the opaque surfaces back.
- CSS only; no markup change.

## 3.7.23 — FAQ accordions: roomier cards in the brand recipe

- Every FAQ accordion (the FAQ block, project and services questions, and the older About/Home items) is now a card instead of a flat grey tile: white (navy in dark mode) with a hairline border, 18px corners, and a soft shadow. Hover tints the border cyan; the open item gets the blue→cyan→lime ring and a light glow, the same recipe as the Get updates button.
- More room: the question row has about a third more padding, the answer sits under a hairline rule with roomier line height, and items sit `.8rem` apart. Phone widths tighten the padding a little.
- The chevron sits in a cyan icon box on the right; opening flips it onto a lime fill. Answers fade and rise in on open; both animations respect `prefers-reduced-motion`. Keyboard focus shows a cyan ring inside the card.
- CSS only, one block at the end of `studio.css`; no markup change, so every existing FAQ picks it up.

## 3.7.22 — Footer sentence in Matt's voice

- The footer sentence under the name now reads: "I’m a full-stack WordPress developer. I build custom themes, plugins, and web apps for shops, agencies, and other developers, then write up what I learn here. A few tool links are affiliate links, and each one is labeled." First person, the site's glossary (shops, agencies, developers), the "full-stack WordPress developer" phrase the home page already targets, and the affiliate disclosure kept in plain words.
- One default for all three places: the admin field default, the Blade fallback (which had drifted to a different sentence), and a one-time rewrite (`mh_footer_blurb_copy_v1`) that updates the saved home-page field only while it still holds an earlier built-in sentence. A sentence Matt typed himself is left alone. Edit it any time in Pages → Home → Page content (theme) → Footer sentence.

## 3.7.21 — No Get updates pill in the footer

- The footer brand column no longer prints the Get updates pill under the blurb; the social icons sit there on their own. The footer's Get updates widget column (with the Reach form) and the header pill are unchanged.

## 3.7.20 — Footer Subscribe button matches the Get updates button

- The Hostinger Reach **Subscribe** button (footer widget area, and the same block on block pages such as Get updates) takes the Get updates pill look: navy fill, blue→cyan→lime ring, ink text. Hover and focus turn the text lime with the lime glow and a small lift. CSS only.

## 3.7.19 — Social icons match the Get updates button

- Every social link (`partials/social`: footer, mobile menu, the About "Elsewhere" pills, and the Social links block cards) takes the Get updates look: navy fill, the blue→cyan→lime ring, cyan glyph. Hover and focus turn the glyph lime with the lime glow and a small lift. Labels stay ink, notes stay soft. No markup change.

## 3.7.18 — Get updates header CTA with a preview

- The header pill reads **Get updates** and carries the mail icon instead of the pulse dot. New look in the brand colors: navy fill, a blue→cyan→lime ring, cyan icon that turns lime on hover with a lime glow. It shows for every visitor (it is no longer tied to GitHub's hireable flag); Say hello still appears when not hireable.
- Hovering the pill, or pressing the chevron next to it, opens a small preview card of what a subscriber gets: new posts, release notes, checklists, a one-line promise, and a lime **Sign up** button. Keyboard and touch use the chevron (`aria-expanded`); Escape, clicking elsewhere, or tabbing away closes it. Below 900px only the pill shows.
- The mobile menu CTA and the footer pill read Get updates with the same icon and link.

## 3.7.17 — Available now pill goes to Get updates

- The green **Available now** pill in the header and footer links to `/get-updates/` instead of `/contact/`. Its accessible name is "Available now — get updates". The Say hello button (shown when GitHub says not hireable) and the Contact menu item still go to Contact.

## 3.7.16 — Privacy policy names Hostinger Reach

- The Privacy page's short version and "Who sees your data" list now say that the signup forms send the address and optional first name to Hostinger Reach, what Reach stores, and that it handles unsubscribes. No other change.

## 3.7.15 — Newsletter is Hostinger Reach

- The theme no longer carries any newsletter code. The self-hosted `matthummel-newsletter` plugin (3.6.38 to 3.7.14) and the theme's own footer list (`app/newsletter.php`, 3.6.20 to 3.7.14) are removed, along with the plugin pack script and workflow, the email a11y step in CI, their PHPStan baseline entries, `docs/NEWSLETTER.md`, and the **Get updates** admin menu.
- The newsletter is the Hostinger Reach plugin as it ships. Its form block sits in the **Footer: Get updates** widget area (styled since 3.7.13) and in the body of the Get updates page. The Get updates template prints the hero fields and the page content; the Unsubscribe and Manage preferences branches are gone because Reach handles both.
- When the footer widget area is empty the column shows the label, the lede, and a Sign up link to the Get updates page instead of a theme form.
- Posts no longer print the end-of-post signup box. The post sidebar still points to RSS and the Get updates page.
- Copy stops promising "I keep the address on this site": the Get updates intro and the journal subscribe lede have new defaults, and the old journal default is rewritten on sites that still have it.
- Before deleting the old plugin on the live site, export its subscribers into Reach. See `docs/INSTALL.md` → Newsletter.

## 3.7.14 — Footer signup fields stack

- The footer Reach form's field group sets its own layout (`display: flex; flex-direction: column`) instead of inheriting it. The site's Additional CSS carried an older grid rule for that block, which put the Subscribe button beside the email field; the theme rule now wins. Inline layout still works when the block is set to it.

## 3.7.13 — Footer signup form on the site recipe

- Hostinger Reach's "classic Reach form" block takes the theme's form look in the footer: the Subscribe button is the site button (`.btn`), the email and name fields use the footer field recipe (light and dark, hover, focus), labels are small and sentence case, and the thanks/error message matches the footer status style.
- Widget Headings stay column labels. The block-page filter that turns every H2 into a section title (`display-title is-section`) skips widget areas, and a CSS rule holds the label size either way. On the home page the footer's "Get updates" had been printing at 37px.
- Re-lands the change reverted in 3.7.12's rollback; the footer template fix shipped first.
- A Reach form built in Reach's form builder is an iframe; the theme cannot style inside it. In the block, choose **Use classic Reach Form** to get the styled version.
## 3.7.12 — Footer template compile fix

- The 3.7.11 footer used the inline `@php(dynamic_sidebar('…'))` form. Blade extracts `@php … @endphp` blocks before directives with a lazy match, so the first inline call paired with the next block's `@endphp` and swallowed the `@if`/`@else` between them. A fresh compile produced invalid PHP (`unexpected end of file, expecting endif`) and every front-end page returned 500 after the theme was reinstalled. The four calls now use the block form. No visible change.
- The Reach form styling was reverted while this was found; it returns in 3.7.13.
## 3.7.11 — Footer columns become widget areas

- Four new widget areas in Appearance → Widgets: **Footer: About** (blurb), **Footer: Site links**, **Footer: Get updates** and **Footer: Bottom bar** (legal links and the "Built with" line).
- Each column shows its widgets when the area has any, and falls back to the current output (page fields, the footer bottom menu, the signup form) when it is empty, so nothing changes on deploy until widgets are added.
- The theme keeps the brand name, availability badge, social icons and the copyright year.
- Block widgets reuse the footer's own classes (Advanced → Additional CSS class): `footer-nav-label` on a Heading, `footer-nav footer-nav--split` on the links List, `footer-legal-links` on the legal List, `footer-stack` on the credit Paragraph. New rules at the end of `studio.css`.
- The stock Sage "Footer" sidebar (`sidebar-footer`) is gone; it was never printed. Anything left in it moves to Inactive widgets.

## 3.7.10 — Release watch moves into the theme

- The MH Release Watch plugin is replaced by theme code. `app/release-watch.php` reads Make WordPress Core twice a day (WP-Cron) for the next release: the schedule, every roadmap item grouped by area, and the latest posts tagged for that version. It is stored in one option, so pages never wait on WordPress.org, and the last good copy stays up if WordPress.org is down. `wp mh release-watch` refreshes it on demand.
- The WordPress release rundown block keeps its old name, `mh/release-rundown`, so the Release Watch page renders again without re-adding it. New sidebar settings: kicker text and a "See every feature" link for the short version.
- New block: WordPress release banner (`matthummel/release-banner`). The countdown bar is no longer printed above every page; place it where you want it. Button text and link are settings, it can be closed (remembered per release), and it hides itself after release day.
- Banner button readable in dark mode: the theme's dark link color (`html.mh-dark a:not(...)` in `studio.css`) no longer reaches links inside the release blocks, so the lime button keeps navy text. The arrow keeps its space.
- Feature lists number 01, 02, 03… again; the theme's own ordered-list counter was taking over.

## 3.7.9 — Core blocks: one look, light and dark, editor matches the page

- New `resources/css/blocks.css`, loaded last by both `app.css` and `editor.css`: every block that ships with WordPress (paragraph, heading, list, quote, pullquote, verse, code, preformatted, separator, spacer, image, gallery, cover, media & text, file, audio, video, embed, table, details, buttons, columns, group, social links, latest posts, categories, archives, page list, tag cloud, search, calendar, RSS, footnotes) takes the theme recipe on posts, default pages, block pages, and the editor canvas. Colors are tokens, so `html.mh-dark` flips them.
- Core buttons use the site button everywhere (lime fill, violet type, blue→violet hover); Outline, Ghost, and Text-with-arrow styles match their `.btn` counterparts in both modes. Lists inside page Sections draw the same round check and numbered badge markers posts have. Inline code and quotes use the post recipe on pages too.
- New Group style, Card: a plain Group on the card recipe.
- Editor canvas is the public page: the warm 3.5-era palette pinned on `.editor-styles-wrapper` in `journal-blocks.css` and the hardcoded colors in `editor.css` are gone; the canvas reads the same `:root` tokens, fonts, and body background as the site. Tailwind `@theme` tokens moved to `resources/css/theme-tokens.css` so the canvas gets `--font-display`, `--radius-btn`, and the brand colors.
- Editor light/dark follows the visitor toggle: `resources/js/editor-theme.jsx` sets `mh-dark` on the canvas from the same `mh-theme` localStorage key the header writes (dark by default, like the site). The editor options menu (⋮) has a "Dark mode" item that flips both.
- Core blocks inside page blocks get the front-end theme classes in the editor too (`display-title is-hero` / `is-section`, `lead`, `mh-buttons`) through an `editor.BlockListBlock` filter that mirrors the `render_block` mapping in `app/blocks.php`.
- Fonts are enqueued on `enqueue_block_assets` for the admin so the iframed canvas loads Inter / IBM Plex.

## 3.7.8 — Content audit fixes

- MH SEO redirects: a path that is the live permalink of a published post is no longer redirected. The stale row is removed on the first request. This fixes the redirect loop on the TOCguide plugin post.
- MH SEO redirects: when a slug changes, rows that redirected away from the new slug are removed before the new row is added.
- MH SEO redirects: a one-time migration (runs on the next admin page load) sets the older AI workflow post to draft and redirects it to the merged section of the full AI workflow post.
- Journal list and site search leave out posts marked noindex. Their URLs still work. Related posts do the same.
- Post category label and "More from the journal in …" use the primary category, then the first category that is not DEV.to.
- Resources: SiteGround and HubSpot are no longer marked as affiliate links. Hostinger and n8n, the two affiliate programs, are listed under Tools I recommend. Hostinger in the stack list carries the Affiliate label.
- Availability mark shows the pulse dot only; the GitHub status emoji is no longer printed.
- Post sidebar: Follow along and the availability card use a styled paragraph instead of an H2. Follow along mentions Get updates.
- Headings without trailing periods on Accessibility, Privacy, Terms, Changelog, Thank you, Start, Support, and Get updates. Start's hiring band points to About.
- US spelling on Accessibility, Terms, and Changelog (color, license, center).
- Core sitemap (wp-sitemap.xml) leaves out noindexed and excluded posts, tag archives, and author archives, to match the robots rules.
- Author archives redirect to About. They were noindex and exposed the admin username in /author/admin/.
- Category and tag archives also leave out noindexed posts.
- Project cards use H3 (they always sit under a section H2). CSS selectors cover both levels.
- Project catalog: SEO titles use a colon instead of an em dash, the Cobble & Candle title fits in 60 characters, and em dashes in project copy are now periods, commas, or colons.
- 404 heading has no trailing period.

## 3.7.7 — SEO box on the edit screen

- MH SEO 1.2.0. The SEO box under the editor has four tabs: Search, Social, Advanced, and Schema. It shows the score as a ring, with the checks still to fix.
- Length meters for the SEO title and meta description. Each one marks the target range and says in words whether the text is short, good, or long.
- Search preview (desktop and mobile), a link preview card, and an X card preview. They update as you type.
- New fields per post: social title and description; X title, description, image, and card size; nofollow, noarchive, nosnippet, noimageindex, and snippet, image, and video preview limits; secondary keywords; breadcrumb title; pillar content; article schema type; FAQ and HowTo data built from the page.
- Each field is post meta with REST support, is printed in the head where it applies, and is copied from Rank Math and Yoast by `wp mh-seo migrate`.
- The box and the SEO sidebar now stay on the same values in the block editor.
- Field ids no longer clash with the box heading id that WordPress 7.1 adds.
- Details: `app/modules/mh-seo/CHANGELOG.md`.

## 3.7.6 — Contact is a block page

- Contact's copy is now blocks: hero, Write a note (the form, with Before you write and Find me elsewhere beside it), Three things that help, What happens next, and Questions. The first load after the update writes the saved field copy into blocks once. The old `mh_f_*` values stay in the database.
- Section ids are the same (`#write`, `#tips`, `#next`, `#questions`), and the form still returns to `#contact-status`.
- New data block: **Contact form**. It prints the same form partial as before, so the nonce, the honeypot, the field names, the labels and `autocomplete` values are unchanged. `app/contact.php` (checks, sanitizing, where a note is sent) is not touched. The "who you are" label, the message hint, the button, the note beside it, and the two status messages are settings in its sidebar. Where a note is sent is not a block setting.
- New data block: **Contact facts** (reply time, availability while GitHub says hireable, location, best fit). Reply time follows the site's reply time unless you type one.
- Social links has a new switch, **Show a short note under each link**. It is on for Contact.
- "Before you write" and "Find me elsewhere" are headings beside the form instead of two boxed cards with small caps titles. The two rows of three use the Card grid.
- The form on project pages is the same partial and prints as before.
- `template-contact.blade.php` and `partials/page-faq.blade.php` (only Contact used it) moved to `resources/archive/views/` (to delete).
- This was the last of the six main pages. Home, About, Projects, Journal, Resources and Contact are all block pages now.

## 3.7.5 — Resources is a block page

- Resources' copy is now blocks: hero, What you will find here, one section for each group of links, The stack I use, and the closing band. The first load after the update writes the saved field copy into blocks once. The old `mh_f_*` values stay in the database.
- Section ids are the same (`#resources-intro-heading`, `#resources-free-wordpress-starters`, `#resources-themes-for-sale`, `#resources-tools-i-recommend`, `#uses`), so `/uses/` still lands on the stack.
- New data block: **Resource links**. It prints the link cards for one group of the catalog in `app/affiliate.php` (starters, themes, or tools; picked in its sidebar) and how many links there are. Each group's heading and intro are now a Heading and a Paragraph you can edit.
- New data block: **Stack list** (the groups under "The stack I use").
- New data block: **Resource jump links**. It counts the links itself, so it stays a block instead of the "On this page" row: it lists every Section on the page that holds Resource links or the Stack list.
- New data block: **Affiliate disclosure**. It shows only while a listed link is an affiliate link, as before. If the block is removed from a page, Resource links and Stack list print the disclosure themselves above any affiliate link.
- Affiliate links print the same as before: the "Affiliate" label, `rel="sponsored noopener"`, and `data-affiliate`.
- The utility-page check no longer points a converted page back at its old template on every request.
- `template-resources.blade.php` moved to `resources/archive/views/` (to delete).

## 3.7.4 — Journal intro and list are blocks

- The Journal (`/blog/`, the posts page) keeps its copy as blocks on the posts page: hero, Browse posts, Follow with RSS, What I write about, and the closing band. The first load after the update writes the saved field copy into blocks once. The old `mh_f_*` values stay in the database.
- New data block: **Journal posts**. It prints the toolbar, topic pills, post list and page links from the Journal's own query, the same markup `writing-tools.js` already drives. In the editor it shows a short note instead of posts. The search hint and the no-posts text are settings in its sidebar.
- New data block: **RSS feed address** (the feed URL, Copy RSS, Open feed).
- Section ids are the same (`#journal-posts`, `#topics`); the RSS section is `#subscribe`.
- "What I write about" uses the Card grid, and the RSS copy is a plain section instead of a boxed panel.
- The Blog structured data takes its name and description from the hero's heading and intro.
- Topic, tag, date and search pages are unchanged. They still read their labels (kicker, search hint, sidebar headings) from the posts page's saved fields.
- `template-blog.blade.php` (unused) and the old field version of `index.blade.php` are in `resources/archive/views/` (to delete).

## 3.7.3 — Projects is a block page

- Projects' copy is now blocks: hero, the project browser, Inside each one, How to use this page, Questions, and the closing band. The first load after the update writes the saved field copy into blocks once. The old `mh_f_*` values stay in the database.
- Section ids are the same (`#gallery`, `#inside`, `#how`, `#work-faq`), and `?cat=` links still open the list on that type.
- New data block: **Project browser**. It prints every project card with search, type filters and Grid/List, the same markup `work-tools.js` already drives. The search hint, the Grid and List buttons, and both empty-state messages are settings in its sidebar.
- The Questions block has a new switch, **Add FAQ structured data**. It is on for Projects, which printed FAQPage JSON-LD before, and off everywhere else.
- "Inside each one" now reads top to bottom (heading, intro, checklist, note) instead of two columns, and the three steps use the numbered Card grid.
- The breadcrumb stays hidden on the converted page (the rule now also looks for the Project browser block).
- `template-projects.blade.php` moved to `resources/archive/views/` (to delete).

## 3.7.2 — About is a block page

- About's copy is now blocks: hero, Story, Now, What I build, Hire, Resume, hiring facts, Process, Fit, How I work, Code, Stack, Questions, Where to find me, and the closing band. The first load after the update writes the saved field copy into blocks once. The old `mh_f_*` values stay in the database.
- Section ids are the same (`#story`, `#now`, `#build`, `#hire`, `#resume`, `#glance`, `#process`, `#fit`, `#approach`, `#code`, `#stack`, `#faq`, `#elsewhere`), so `/hire/`, `/code/`, `/now/` and links from other pages still land in the right place.
- New data blocks: **Profile cards**, **Availability line**, **Last updated**, **Resume timeline**, **Hiring facts**, **GitHub stats**, **GitHub repos** (pinned or recently pushed), **GitHub languages**, **Skills and tools**, and **Social links**. The GitHub blocks show a plain link or a short note when GitHub gives nothing back.
- The resume roles still come from the saved resume rows. The Skills block uses the saved list unless you type one in its sidebar.
- The portrait in the Page hero shows the name above the caption again.
- `template-about.blade.php` and the partials only it used (`about-hire-sections`, `about-faq`, `resume-timeline`, `recruiter-glance`) moved to `resources/archive/views/` (to delete).

## 3.7.1 — Home is a block page

- Home's copy is now blocks: hero, Projects, Journal, Services, Questions, and the closing band. The first load after the update writes the saved field copy into blocks once. The old `mh_f_*` values stay in the database.
- New data blocks, filled in by the site: **Featured projects** and **Recent posts**. A data block is a `block.json` and a Blade view; its sidebar controls come from the `mhControls` key.
- Page hero has a **Home hero** layout (the full-height photo hero).
- A converted page moves to the Block page template and remembers the template it came from, so SEO defaults and page checks keep working.
- `template-home.blade.php` and `partials/home.blade.php` moved to `resources/archive/views/` (to delete). The theme zip leaves that folder out.
- New file `app/block-pages.php` holds the one-time converters. It can go when every page is converted on live.

## 3.7.0 — Page blocks (foundation)

First step of moving pages from Page content (theme) fields to the block editor. No existing page changes in this release.

- Seven page blocks, each with a `block.json`, an editor component, and a PHP render through a Blade view: Page hero, Section, Card grid, Card, Questions, Call to action band, On this page.
- Inside them you use core blocks: Heading, Paragraph, List, Buttons, Details. On a block page the theme adds its own classes to those (`.btn`, `.display-title`, `.lead`), so there is one set of styles and no second copy for blocks.
- New styles for core blocks in the sidebar: Button "Ghost" and "Text with arrow", Paragraph "Lead", List "Checklist".
- New page template "Block page". The "On this page" block lists every Section that has a link label.
- Pages open in the block editor unless their template still uses theme fields. The fields box is hidden on block pages.
- The editor loads the theme stylesheet, so blocks look like the site while you edit (light mode).
- PHP helpers that build block markup (`mh_blocks_*`, `mh_save_page_blocks`) for the per-page conversions that follow. They never overwrite a page that already has content and never delete field values.

## 3.6.63 — Page copy for the phrases each page targets

- Home: a "Hiring a WordPress developer: common questions" section with six short answers. The role line now says "Full-stack and WordPress developer".
- Projects: a "What each WordPress project shows" section (the `work_context_*` fields existed but were never printed) with a short checklist. The grid heading is "Browse the WordPress projects". Project screenshots have alt text.
- Contact: a "Before you contact a WordPress developer" section with nine short answers and links to Projects, About, and the Journal.
- Journal and Resources: the intro and one heading name the page's phrase ("WordPress development", "WordPress starters").
- About: the portrait's alt text is "Matt Hummel, WordPress developer".
- Meta descriptions for Home, About, Projects, Journal, Contact, and Resources lead with the page's phrase. A one-time migration updates stored intros and descriptions only where they still hold the old text.
- SEO score: decorative images (empty alt) are not counted as missing alt text when the page also has described images. The default Contact keyword is "contact a WordPress developer", which matches its title.
- All new copy is in Page content (theme) fields.

## 3.6.62 — Site polish: type, cards, in-page filters, About, Resources, cleanup

- Type: every font size under about 16.5px went up one step (12→13, 13→14, 14→16, 15→16/17px). Card copy that was 14px is 16px. The sizes were edited in place, not overridden.
- Cards: the thick lime edge on one side is gone (top edge on grid cards, left edge on the current résumé card and the hiring-manager card). Cards have one even border; hover lifts the card and draws a lime ring.
- Headings: section and hero headings are one solid color. The script that wrapped the last words in a gradient span is removed.
- Header: "Say hello" was violet type on dark glass at the top of every page (about 1.1:1). It is the lime button at all scroll positions.
- Footer: three columns. The Work column is folded into Site.
- Projects: type pills filter the grid in place, with the search box, and update `?cat=` without a reload. List view gives the screenshot a wide 16:10 column and the image fills it. Pills have more padding.
- Journal: topic pills, pagination, sort, and category pills on cards swap results in place; search runs as you type. Each is a normal link or form without JavaScript. Pagination shows "Page 2 of 4", has 44px round targets, and says Previous / Next. Topic archives and search share one results partial with the journal home.
- Motion: list changes use the View Transitions API where the browser has it and a short fade elsewhere; none with reduced motion.
- About: profile photo in the hero. The adjacent-work sentence prints once instead of three times. A one-time migration trims four repeated sentences in stored copy, only where the field still holds the old text.
- Resources: overview with jump links, each section as a heading beside its cards, whole card clickable, stack groups as plain rows in one card. Catalog copy rewritten; a note-to-self ("swap in your partner URLs when active") no longer shows to visitors.
- SEO score: pages on a named template were scored on an empty `post_content`. They are scored on the rendered page, and fall back to the template's default focus keyword. Two filters added to the bundled MH SEO module: `mh_seo_score_content`, `mh_seo_score_keyword`.
- Removed: 748 CSS classes that appear nowhere in the theme (1,374 rules), 8 unused keyframes, the disabled Rank Math keyword-padding code (about 490 lines), `receive-walkthrough.js`, `product-section-nav.js`, the hero parallax and the copy/share handlers with no markup. Built CSS is 562 KB (86 KB gzipped), down from 730 KB (108 KB).
- Dark mode contrast: stack links on Resources, empty states, and Services step numbers.

## 3.6.61 — Article schema only on posts and projects

- MH SEO (bundled): pages such as Home, About, Projects and Contact no longer output an `Article` node. They keep `WebPage` and breadcrumbs. Posts stay `BlogPosting` and projects stay `Article`. The module version is unchanged, so its one-time setup does not re-run.
- Related posts: the thumbnail's alt text was escaped twice ("Cobble &amp;amp; Candle"). The thumbnail link is hidden from assistive tech and the title link follows it, so the image is decorative and its alt is empty.

## 3.6.60 — Dark cards on one recipe, hover contrast

- Dark mode: every card has the lime border, lime count numbers and body copy one step lighter. The home project and help cards, post, project and related-post cards, journal topics, résumé, accessibility, contact, privacy and legal cards, the newsletter box and the post author box had blue or violet borders. Hero stats on project pages, the About GitHub counts and the reaction count are lime.
- Light mode: links hovered to blue-500, which is 3.7:1 on white. `--color-accent-hover` is violet-700 (7:1). Heroes, the contact band and the post call-out are dark in light mode too, so links inside them hover to lime.
- Hover fixes in dark mode: category pills and the active Journal sort button keep a white label on their fill; share buttons no longer flip to a light-blue fill under light type; "Say hello" on About keeps white type on the gradient; the newsletter block button and the mobile menu "Available now" button have dark labels on their bright fills.
- Pagination: the hovered page number has a white label in light mode.
- Small labels that were 11.2–11.5px (eyebrows, kickers, tags, timing chips) are 12px.

## 3.6.59 — Contrast pass, one grid gap scale, target sizes

- Dark mode: project pages (story steps, specs, "under the hood", feature toggles), journal tool cards and a few stat tiles still read `--gray-50…400` as light text and `--gray-700…900` as dark fills, which the dark skin flips. They rendered navy on navy at about 1.2:1. They now use the text and surface tokens. A new `--color-surface-raised` covers chips that sit on a card.
- Project hero: the wash is a dark scrim in both modes and stays near-opaque behind the copy, so the screenshot's own headline no longer shows through. In light mode the stats, repo line and "View code" link are light like the rest of the hero.
- Light mode: post hero meta (author, read time, share label and buttons), the Start page proof list and journal breadcrumbs sat dark on the dark hero. They are light now.
- Smaller contrast fixes: skip link, active comment tab and current page number in dark mode; blue tint chips and icon tiles (changelog, privacy, accessibility, contact, skills); the sidebar "Available" pill; fit-column labels; code comments; the search button on 404 and search pages is lime like every other search button; active Journal sort/view buttons end on violet-700 so white type clears 4.5:1.
- Step numbers on the Projects guide and project story use the lime index recipe (were under 2:1).
- Grid gaps: card grids used eleven values from 0 to 28px. They now use `--card-gap` (24px, 16px on phones), `--card-gap-tight` (16px) and `--card-gap-roomy` (32px). The About process steps, fit columns and GitHub pulse cards no longer touch, and the Projects guide and project story rails are separate cards.
- Standalone text links and pills have a 24px minimum height. Pill and badge labels under 11.5px are 12px.
- New-window links that had no hint ("Live demo" on home cards, Support page links, footer credits, "Star on GitHub") announce "(opens in a new window)".
- Footer: "For agencies" and "Handoff checklist" only show once their pages are published. Both were 404s.
- The contact band is marked for scroll reveal in the HTML; a `<noscript>` rule keeps it visible when JavaScript does not run.

## 3.6.58 — Sidebar buttons, open FAQ surface

- Sidebar: the primary "Say hello" button is lime with violet type again and the secondary / RSS buttons read lime (dark) or violet (light) — the broad dark-mode link rule was recoloring them blue.
- FAQ: open and hovered items keep the card surface instead of dropping to a flat panel.

## 3.6.57 — Grid cards share the post-card recipe; one block for the sub-nav

- Every grid card (services, process steps, approach, work types, fit columns, glance facts, GitHub stats and repo cards, resume, skill groups and tiles, FAQ items, thank-you and resources cards) gets the lime border post cards have, a deeper lime on hover/open, the word gradient on its heading, and lime index / count numbers (lime-700 on light surfaces for contrast). FAQ questions carry the gradient and their chevron is lime.
- GitHub language colors: the reds (HTML, Blade, Ruby, SCSS/Sass, C++) are brighter and the two near-black swatches (CSS, Dockerfile) are lifted so every dot and bar segment reads on the navy canvas.
- Sidebars (post sidebar, journal and Woo asides) follow the same card recipe: violet/white or purple-gradient surface, lime border and top edge, violet-700 / lime-300 titles, gradient author name, lime primary button and outline secondary buttons that hover to the purple gradient, lime topic counts. The author card and its buttons no longer leak light-mode blues into dark mode.
- `studio.css`: the sub-nav's seven generations of color rules (blue, navy, gradient, 3.6.56) collapse into one block at the end of the file with no `!important`. Rendered result is unchanged in both modes; a stale ≤900px `top` override that put the bar under the fixed header for logged-in users on phones is gone.

## 3.6.56 — Dark header under the admin bar, light-mode button hovers, purple anchor pills

- Logged-in users: the fixed header now sits below the WordPress admin bar (32px / 46px on mobile) in both modes and at every width, so the "On this page" sub-nav is flush beneath it again (dark mode had it under the admin bar; light mode lost the offset below 900px).
- Light mode: every lime and outline button (solid, outline, ghost, repo "Live demo" / "All repos", search, popout CTA, availability pill) hovers and focuses to the blue→violet gradient with white type, matching dark mode.
- "On this page" anchor pills use a dark-purple scheme: light mode is deep violet type on white, violet tint on hover, violet-700→900 fill when active; dark mode is a violet tint with light type and the blue→violet fill when active. The prev/next arrows follow the same scheme.

## 3.6.55 — List-view cards, GitHub sync trims dead data

- Journal and Projects list view: the image column is a fixed 400×400 panel that shows the whole image (`object-fit: contain`) on a quiet surface — violet-tinted navy in dark mode, light gray in light — and the text column gets roomier padding. Below 900px the card stacks with a 16:10 image.
- GitHub sync no longer fetches the watching list or builds milestone badges; nothing has read them since the Code page merged into About.

## 3.6.54 — Dark-mode hover polish, code-page.css dead rules

- Dark mode: every lime button — solid, outline, ghost, the repo "Live demo" and "All repos" buttons, the search button — hovers and focuses to the same blue→violet gradient with white type (violet-700 end so white stays above 4.5:1).
- Dark mode: text links (prose, About story/aside links, "Read more", arrow links, author bio, post nav, footer nav and legal links) hover and focus to lime with a lime underline; `--color-accent-hover` is lime so unstyled links follow.
- `code-page.css`: removed the light-mode rules for the retired Code-page community, avatars, watching and breakdown blocks (zero references).

## 3.6.53 — Remove code-page.css dark block

- `code-page.css` no longer carries its own `html.mh-dark` rules. They mixed `--gray-900` / `--white`, which the dark skin remaps, and every rule was either overridden by `studio.css` (3.6.52) or targeted classes that left with the old Code page. No visual change.

## 3.6.52 — About › Code dark surfaces, reveal fallback

- About › Code: dark-mode surfaces for the GitHub sync pill, pulse strip, Recently pushed list and Languages card. `code-page.css` built them from `--gray-900`, which the dark skin flips light, so they rendered light-gray with light text.
- Section reveal: a fallback shows anything already in or above the viewport after 900 ms, and again on hashchange / pageshow / tab visibility, so anchor jumps and back-forward restores never leave sections hidden.

## 3.6.51 — Dark blue brand, light/dark switcher, floating header

- The site is dark by default, taking its palette from the MCP Adapter featured image: near-black navy canvas, azure buttons and links, cyan mono eyebrows with a connector dash, green "kind" chips, and a hint of indigo in the glows. A sun/moon switcher in the header flips to a light blue/gray mode; the choice is saved in `localStorage` (`mh-theme`) and applied before paint.
- Headings are big and bold (900). The last two words (three on long headings) carry the accent — blue → cyan → lime on dark, blue → violet on light — via a `<span class="hd-accent">` that `brand-ui.js` wraps at load.
- The site title is bold, all caps, in the brand gradient (header and footer).
- Lime buttons (and the availability pill, outline buttons) hover to the blue→violet gradient with white type and a soft violet ring.
- Project cards on the Projects grid use the same purple card, lime top edge, and lime hover border as post cards.
- Social icons are round lime-bordered circles with lime glyphs and roomier spacing; hover flips them to the purple gradient.
- Hero copy defaults read like a person: Home opens with “Hi, I’m Matt 👋 — I build WordPress sites your team can run.”; About, Projects, Journal, Contact, and Resources heroes drop the repetition and speak to developers and shops. Stored page copy on the live site was updated to match.
- Post and project card titles link to their page; on hover, focus, and active they keep the word gradient and grow an animated gradient underline. Header menu items get a blue→violet gradient background on hover/focus and when current.
- Journal and Projects listings: the toolbar is no longer sticky (it collided with the On-this-page bar) and is styled for dark mode; outline buttons are lime-lined on dark and violet on light; the "+N" pill has its text back; card titles carry the hero gradient; the home journal is a three-column card grid.
- Footer column headers are larger: lime on the dark footer, deep purple on the light-mode footer (which is now a light violet-tinted surface instead of navy).
- Grid cards (projects, posts, services, process, resume, FAQ, stats) sit on a purplish gradient with a violet border and a lime top edge; hover turns the edge cyan and the border lime.
- The header floats transparent over every hero and gains a near-solid background once the page scrolls (`.site-header.is-scrolled`). `brand-ui.js` measures the real header height into `--header-h` (ResizeObserver, re-run after web fonts load; the header's own height never reads the variable), so the sticky On-this-page bar sits exactly beneath it. Heroes, including post heroes, are dark in both modes so the header always reads.
- Page sections and card grids fade and rise into view on scroll with a short stagger (`data-reveal`); `prefers-reduced-motion` shows everything at once.
- Hero text sits straight on the hero — no panel box — and heroes end in a 4px blue→cyan→indigo edge. The waves are gone.
- Greens are lime (`#a3e635` / `#84cc16`). Primary buttons and every open-for-work mark (header and footer pill, About availability chips, LinkedIn open-to-work) are lime with purple type (`#4c1d95`, ≈ 9:1). Kind chips and current-role marks follow. Violet (`#a78bfa` / `#8b5cf6`) is the quiet second accent: eyebrow dashes, card hover edges, active pills, focus rings, blockquotes, tag chips, and the tail of the heading gradients.
- Contrast: button text is white on `#2563eb`/`#1d4ed8` (≥ 4.5:1), light-mode links and eyebrows are `#1d5fd6`, dark-mode copy is `#c3d0e6` on `#081527`, chips meet 4.5:1 in both modes.

- Light mode: deeper navy, azure accent, and cool grays replace the near-black accent and flat paper. Tokens live at the end of `studio.css`; markup changes are limited to the header switcher button and an early theme script in `layouts/app.blade.php`.
- Heroes are dark: a navy duotone photo under a translucent navy panel with a blue left accent and soft glow, white headings, light copy, and a straight 4px blue bottom edge. The hero waves are gone.
- Primary buttons are a navy→blue gradient with a soft shadow; outline buttons are blue-bordered; hero secondary actions are white outline pills. Cards share one hairline-and-lift treatment with a blue border on hover. Chips, filters, resume tags, stats, form fields, blockquotes, and inline code all use the blue system; the home closing band tints toward the navy footer.
- Footer is navy with light type; the CTA band gets blue light. Headings are navy, body copy slate.
- The header availability pill shows its label from 900px (it is the only header call to action).
- Recent-post excerpts on About no longer print a raw `&hellip;`.

## 3.6.50 — Now joins About; studio copy retired; menus trimmed

- `/now/` is a **Now** section on About (checklist, life note, last-updated date, three recent posts). `/now/` 301s to `/about/#now`. The Now template, activity desk, and note form are gone; Contact keeps the form.
- No more studio wording anywhere visitors read: Projects intro, thank-you card, project archive, Resources, resume defaults, and the Now checklist. A one-shot (`mh_about_absorbs_now_v1`) copies the Now fields onto About and drops any studio line from the stored checklist.
- One header call to action: the green **Available now** pill (shown while GitHub says hireable) goes to Contact; the separate Say hello button only appears when not hireable. **Contact** is a plain menu item (added to the primary menu once with Resources, `mh_primary_menu_resources_contact_v1`). The footer pill matches.
- **Resources** absorbs **Uses**: the stack list is a `#uses` section on Resources (`mh_uses_sections()`), `/uses/` 301s to `/resources/#uses`, and Resources joins the primary menu (one-shot `mh_primary_menu_resources_contact_v1`, which also adds Contact).
- The old Hire, Code, Now, and Uses pages are set to draft once their fields have been copied (`mh_retire_merged_pages_v1`), so they leave the sitemap; the 301s stand alone.
- Hire, Code, Now, and Uses leave the menus: items that still point at those URLs are hidden from `wp_nav_menu()` output (`wp_nav_menu_objects`), and the footer lists About and Resources instead. Delete the old items in Appearance → Menus whenever convenient.

## 3.6.49 — One About page

- About now carries Hire and Code: story, what I build, hire (open for work, arrangements, what I need from you), resume, at a glance, process, fit, how I work, GitHub (stats, pinned repos, recent pushes, languages), stack, FAQ, elsewhere.
- `/hire/` and `/code/` 301 to `/about/#hire` and `/about/#code`. Internal links point at the anchors. The Hire and Code templates are gone; the old pages can be unpublished once the release is installed.
- No studio card or studio copy on About. A LinkedIn card sits under the GitHub card instead, and the default resume no longer opens with a studio row.
- Not carried over: the 90-day commit calendar, activity feed, followers, stargazers, badges, repos I watch, the practice list, and the documentation shelf.
- Hire and Code page fields copy onto About once (`mh_about_absorbs_hire_code_v1`); wp-admin edits on About win afterwards.

## Newsletter plugin 1.11.4 — Keep pages that share a utility slug

- A draft, a child page, or a page with its own writing is no longer deleted when it shares a slug with Get updates, Unsubscribe, or Manage preferences.
- Only an extra top-level page whose content is still that shortcode is removed.
## 3.6.48 — Larger project cards

- `/projects/` cards sit in a two-column grid with a taller shot, a larger title, and more padding. List view keeps a wider thumbnail.
- The projects FAQ is one column. The question list runs under the heading, and Ask me sits beside the heading instead of in a left sidebar. The three how-it-works steps sit in one row.
- A project page hero keeps the copy panel on the left and lets the screenshot show on the right. The gallery frame is larger, thumbnails are bigger, and the page body uses the full content width.

## 3.6.47 — Social share cards

- The Social share & drafts box on posts is a card per network (Bluesky, Facebook, LinkedIn, Reddit, DEV.to). Each card has its draft, a character meter, and icon buttons: Generate (OpenAI when the key is set, rule-based otherwise), Post, Share dialog, Copy.
- Facebook can post straight to a Page through the Graph API when Appearance → Customize → Facebook Page has the Page ID and a Page token. Without a token the Share dialog opens with the draft pre-filled. The posted URL is saved and shown on the card.
- Posting buttons stay disabled until the post is published.

## 3.6.46 — Site audit fixes

- Security headers from the theme: `Strict-Transport-Security`, `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`. No CSP yet.
- Visitors can no longer list users through the REST API or `?author=N`; XML-RPC is off; the generator tag no longer carries the WordPress version.
- Dead `/services/` links (author bio, thank-you page, audience card, SEO link list) point at `/hire/`; `/shop/` and `/portfolio/` in that list point at `/projects/`.
- Category and tag archives get a written meta description and a fuller title when the term has none.
- Accessibility: on-this-page pills are plain links inside the nav landmark; the contact, code practice, and GitHub profile asides are plain containers; skill groups on Code are no longer duplicate regions; TOCguide reading-guide text on posts is larger with passing contrast.
- The theme zip leaves lock files and build configs out of the public theme folder.
- `/journal/` 301s to `/blog/`. The comment-form cancel link is a `<span>` inside the heading instead of an invalid `<p>`.
- Footer links the pages nothing else linked to: For agencies, Handoff checklist, Support, Resources, Changelog.
- Acreline, WalkRidge, and TOCguide get a written search title and description (`mh_product_catalog_v13`, seeded only where the MH SEO fields are empty) instead of a sentence cut off mid-word.

## 3.6.45 — Feature lists without repeats

- Acreline, WalkRidge, and TOCguide catalog entries no longer say the same thing twice: deliverables list what is in the box, benefits say what that gets you. Catalog bump is `mh_product_catalog_v12`, which re-applies those lists to the live project posts.
- Project pages treat two lines as one feature when the shorter line's content words are mostly inside the longer one (plurals and filler words ignored), and keep the longer line.

## 3.6.44 — Project pages read like a landing page

- `/projects/{slug}/` runs in sales order: hero → screenshots → what you get → story → under the hood → questions → feedback. The story (why I built it, what I did, what you can use) is a numbered three-step rail instead of four paragraphs at the end.
- The hero keeps one primary button (Get the pack when for sale, otherwise Live demo), one secondary (Ask about this), and a View code link. The proof strip under the lead shows stored metrics, or screenshot count, feature count, and license. The sample-work notice is one quiet line.
- On-this-page pills drop from 13 to 6. Build notes, Theme details, Palette, Runs on, and Tags fold into one Under the hood section: a spec table (GitHub zeros hidden) beside the architecture list, then handoff and a compact palette row.
- Feature lists drop case and prefix duplicates and show ten items with a Show all toggle.
- Like, star, copy link, comments, and the ask form live together in the Feedback section. The top feedback box is gone.
- Listing cards show four stack pills and a +N count.

## 3.6.43 — Cobble & Candle project page

- New project: **Cobble & Candle**, a WordPress block theme for restaurants, taverns and inns, at `/projects/cobbleandcandle/` with 19 screenshots (front end, four styles and admin), benefits, blocks, FAQ and links to the live demo, repo and owner guide. It is not for sale yet, so it has no WooCommerce product or buy button.
- Catalog entries can set `seo_title` and `seo_description`. They seed the MH SEO title and description once and never overwrite edits made in wp-admin.
- A catalog project that is not for sale no longer gets a private WooCommerce product, which would have turned its page into a product landing. Existing products keep syncing.
- Project pages print SoftwareApplication structured data for themes and plugins (with an Offer only when for sale with a price) and FAQPage data for their questions.
- Catalog bump is `mh_product_catalog_v11`.

## 3.6.42 — Now page activity and note

- The Now page repairs its section headings and shows a real last-updated date (page field, or the page’s edit date).
- A Right now band lists public GitHub activity, recent journal posts, and profile links plus public DEV.to and Bluesky posts when those feeds respond.
- Send a note emails me through the contact form. Open a GitHub note starts an issue on this theme repo. Text me appears only when an SMS number is saved, and it opens the visitor’s own phone.

## 3.6.41 — Pages, links, booking, and the GitHub token

- A page without a named theme template shows its title and editor content. The classic editor is available for those pages. Named templates still use Page content (theme).
- Footer and terms links use the WordPress privacy policy page when it is set, then the Privacy and Terms templates. The old `/privacy-policy/` and `/terms-of-use/` paths are gone.
- Appearance → Customize → Booking stores an optional booking URL (`mh_booking_url`). Hire, Contact, and Start show “Book a 15-minute call” only when that URL is set.
- GitHub requests read `MH_GITHUB_TOKEN` from wp-config.php or the environment before the saved theme setting. The token is not printed.

## Newsletter plugin 1.11.0 — One unsubscribe page

- The plugin creates Get updates, Unsubscribe, and Manage preferences on activation or in wp-admin. A front-end page load no longer creates them.
- It stores each page ID and looks up the slug in any status before inserting. A lock stops overlapping requests from making `/unsubscribe-2/` and the rest. The lock is an insert that fails when the row exists, because `add_option()` updates an existing row. If two pages still share a slug, the older one is kept.
- Unsubscribe, email preferences, and thank-you stay `noindex` when Rank Math is active, including numbered copies such as `/unsubscribe-113/`.
- Single posts can end with `[mhn_signup source="post"]`. It uses the same signup handler, nonce, honeypot, and email and first-name fields. The note mentions a free WordPress Handoff Checklist.
- Newsletter settings has a checklist link. It stays empty until you paste an https URL. The welcome letter then includes that button.

## Newsletter plugin 1.10.0 — Signup block

- A signup block can sit on any page. It uses the same confirm-by-email signup as the Get updates form.
- The page form and the block are a card with the email and button on one row. The footer button fills its column.

## 3.6.40 — Remove the public fatal log

- Stopped writing `mh-last-fatal.txt` into the theme. That file was on the public site and included server paths.
- Theme packs skip `*fatal*.txt` and `*.log`. PHP errors stay in the host log.

## 3.6.39 — Unsubscribe and preferences titles

- The Get updates template titles Unsubscribe and Manage preferences on those pages.
- Visitor signup copy on Get updates is unchanged.

## 3.6.38 — Get updates page

- Get updates has its own page, with email and an optional first name.
- The footer signup still keeps your address on this site. New signups confirm by email before they are on the list when the site newsletter is on.
- If that newsletter is off, the footer signup works as before.

## 3.6.37 — Projects grid, blue checks, catalog shots

- Project singles drop the Projects crumb (and Rank Math / Yoast breadcrumbs on project surfaces).
- Feature lists use one blue check, not a navy marker plus an SVG check.
- Work cards and project galleries prefer catalog screenshots (`products/{slug}/*.webp`) over Media Library featured images.
- The Projects listing no longer features the first card full-width above the grid. TOCguide sits in the same card grid as Acreline and WalkRidge.
- The listing hero uses the page scene shot, not a stretched first-project screenshot.

## 3.6.36 — Project screenshot URLs survive host changes

- Store catalog screenshots as theme-relative paths (`products/tocguide/featured.webp`), not baked `localhost` URLs.
- Render rewrites any stored `/themes/{folder}/resources/images/` URL through `get_theme_file_uri()`.
- Ask / notes / like-star jump targets clear the sticky header (`scroll-margin-top`).
- Catalog bump `mh_product_catalog_v10`.

## 3.6.35 — Project pages: TOCguide data, like/star, comments, contact

- Catalog: **Acreline 1.5.9**, **WalkRidge 1.7.2** (live demo), **TOCguide 1.5.0** (renamed from TOCflow). `/projects/tocflow/` 301s to `/projects/tocguide/`.
- Project pages: screenshot lightbox + live caption, brand palette swatches, like/star visitor counts, public notes, and the same `mh_contact` form as Contact (compact, prefilled).
- Visitor like/star is cookie + post meta (`_mh_visitor_likes` / `_mh_visitor_stars`), not GitHub stars.

## 3.6.34 — Page hero vertical padding

- Photo page heroes use more top and bottom padding so the white copy panel sits farther from the header and the wave. Home viewport heroes match.

## 3.6.33 — On this page bar padding

- Desktop **On this page** row uses `1rem` top and bottom padding so pills sit with more air under the hero. Mobile stays `.7rem`.

## 3.6.32 — Full-width hero copy panel

- The white hero panel spans the main content column (`container.wide` / `--page-max`), not a 42rem card.

## 3.6.31 — Featured-image heroes with white panel and wave

- Heroes use a **work** screenshot as the background. Headshots, GitHub avatars, and Gravatar never appear in the hero.
- If the page featured image is a portrait, the theme falls back to a page-matched studio shot (Acreline, WalkRidge, sample sites).
- Copy sits in a white panel over a white see-through wash so text stays readable.
- Right-column snapshot cards are gone. Copy sits in a white panel over a white see-through wash so text stays readable.
- Home hero fills the viewport below the header. Other pages keep the same inner content width.
- A white wavy edge blends the hero into the section underneath.

## 3.6.30 — No availability pill in marketing heroes

- About, Hire, Code, and Contact heroes no longer show the green Open for work pill in the copy column. Header and footer pills stay. Snapshot panels can still show a status chip.

## 3.6.29 — Hero snapshot photos + current nav hover

- Marketing split heroes render the right-hand snapshot panel again (About, Projects, Journal, and the other pages that already pass `split`). Glow/orbs stay off.
- Snapshot cards can show a photo: About uses the profile photo, Projects uses the first work screenshot, Journal uses the latest post image.
- Current header nav items keep white text on a darker navy pill on hover and focus. Site-wide bright-blue link hover no longer paints the current item unreadable. Active filter pills and On this page pills match.

## 3.6.28 — Footer copyright centered on mobile

- The bottom footer bar (copyright, legal links, Built with) stacks and centers on small screens. Desktop still spreads left / center / right.

## 3.6.27 — Heading scale above body copy

- `h2`–`h6` use a stepped type scale (`--type-h2` through `--type-h6`) so section titles no longer match paragraph size.
- Project story / architecture / theme-details headings, journal `.post-prose`, and legal `h2` use the same scale. Card titles keep their own sizes.

## 3.6.26 — Project header pills, note, journal cats

- Project heroes group type + industry/place pills with the title. Combined `Themes · Real estate` strings split; type-plural cats (`Themes` next to `Theme`) stay hidden.
- Theme details no longer repeat Type/Place as plain text. Those live only in the header pills.
- Sample-project note under screenshots is a blue-tinted callout with a **Note** pill.
- Journal cards put unique category pills on the date/meta row (Uncategorized skipped).

## 3.6.25 — Project type pills and sample note

- Project headers use a Projects crumb, then type + category + place pills, then the title. Plain-text `Themes · Real estate` is gone.
- Type sits next to the category pill. Catalog cats that only pluralize the type (`Themes` next to `Theme`) are skipped so the row is not duplicated.
- Work, home, and thank-you cards share the same pill row. Journal category chips use the same hug-content pills.
- The sample-project line under screenshots is a gray note with a **Note** kicker.

## 3.6.24 — Footer social under Open for work

- Social icons sit under the Open for work pill in the footer brand column, not in the bottom bar.
- Open for work hover stays white on a darker green (`#14532d`). It does not pick up the site-wide blue hover.
- Footer bottom is copyright, legal, and stack only.

## 3.6.23 — Shared On this page nav

- Every multi-section page uses the same sticky **On this page** row (`partials/page-nav.blade.php`): label, hug-content pills, overflow arrows. Home, About, Work, Hire, Services, Code, Contact, Now, Journal, posts, projects, shop, products, legal, thank-you, search, archives, and cart/account.
- Pages that only had a sidebar card or no jumper now get the sticky scroller. The journal post sidebar no longer duplicates a second On this page list.
- Cart / checkout / My account keep desk tools; the account card is labeled **Next steps** so it does not collide with the sticky row.

## 3.6.22 — Footer Get updates, simple heroes

- Footer brand column drops Say hello / GitHub / RSS chips and the logo mark. Open for work is a short green pill, same as the header.
- **Get updates** is a first-party email signup (Sign up). Addresses live in `{prefix}mh_newsletter`. wp-admin **Get updates** lists them and exports CSV. No newsletter plugin.
- Marketing page heroes stay copy + CTAs. The Mac-window snapshot panel is off.
- On this page still uses arrow buttons when pills overflow, and sticks to the top of the viewport on mobile.
- Hover and focus stay bright blue (`--blue-400`).

## 3.6.21 — Visible link and button hover

- Hover and `:focus-visible` use bright blue (`--blue-400`, `#4f8fd4`) instead of a second navy. Navy-to-navy was not a real color change on footer links, Sign up / Copy RSS, or most text links.
- Footer nav, legal links, stack links, social icons, and `.btn` all pick up the same hover. Availability pills stay green.

## 3.6.20 — On this page arrows

- The sticky **On this page** row uses prev/next arrow buttons when the pills overflow. The native scrollbar is hidden. Swipe still works.
- About no longer switches to a dropdown on small screens. The same arrow + pill row is used on About and product pages.
- Arrows hide when everything fits, and disable at the start or end of the row.

## 3.6.19 — Footer social, RSS, hover

- Social icons sit in the bottom footer bar. No circle border or hover fill — the icon color changes on hover and focus.
- The Follow / Copy RSS field sits in the old Elsewhere column. The URL field is a readonly input with a stronger border and a visible focus ring.
- Buttons and text links change color on hover and `:focus-visible` (not motion-only).

## 3.6.18 — Split heroes, footer follow, RSS

- Marketing page heroes (Projects, Journal, Hire, and the rest that already passed `split`) render the right-hand snapshot panel again. Glow/orbs stay off. The 2×2 hero stats grid is gone — chrome, title, and a link only.
- Footer brand column adds a Follow / Copy RSS strip. No email list.
- Journal uses the same RSS subscribe block as topic archives (copy URL + open feed) on a grey tile, no silver frame.

## 3.6.17 — Kicker to heading gap

- About 12px (`margin-top: 12px`) between section kickers and the heading. Still not the old `1.85em` mid-flow gap. Intro copy under the heading is unchanged.

## 3.6.16 — Local hostname

- Local WordPress accepts `matthummel-theme.local` as well as `localhost` / `127.0.0.1` (home/siteurl follow the request host). Production hosts are unchanged.

## 3.6.15 — Tight kicker to heading

- Eyebrows / section labels hug the heading they introduce (home **Projects** / **Selected projects.**, Journal, Services, glance, page heroes). Kickers are excluded from the mid-flow `p + h2` `1.85em` gap. Intro copy under the heading is unchanged.

## 3.6.14 — Round blue list checkboxes

- Content and project-feature `ul` markers are round blue circles (`--color-spark` / `--blue-400` in dark), slightly larger, and aligned to the first line of text.
- Architecture notes (`.project-arch-list`) use the same round checks and keep hairline dividers, with no grey row fill.

## 3.6.13 — Project info headings

- Project singles label the info column: **Build notes**, **Theme details**, **Runs on**, and **Theme tags**. Each heading only renders when that block has content.

## 3.6.12 — Project GitHub stats and type details

- GitHub facts on project singles use a tighter 4-column grey tile grid, small uppercase labels, and aligned tabular numbers.
- Stat labels (`dt`: Stars, Forks, Language, and the rest) are bold. Values (`dd`) stay regular weight.
- Type / spec rows (and Languages / Compatible) sit in one grey tile with a hairline between rows. Labels are bold; values stay regular and wrap. Live demo URLs stay links. Pills still hug their labels.

## 3.6.11 — FAQ toggles

- Project Questions use native `<details>` / `<summary>` (closed by default) on grey tiles, same fill as feature tiles.
- Listing FAQs (Projects, Services, shop archive) and About FAQ keep their first item open. Grey fill, no silver hover shadow; chevron on the summary.

## 3.6.11 — Project architecture list

- Architecture on project singles is a list of notes with a hairline between rows, not a paragraph dump.
- Split uses existing paragraphs, then newlines, then sentence ends when the source is one blob. Copy is unchanged.

## 3.6.10 — Content list markers

- Journal, About, project, and other content lists use checkbox icons on `ul` and circular numbered badges on `ol`. Nested lists, `type` / `list-style-type`, definition lists, and Gutenberg task lists have matching styles.
- Chrome lists stay as they were (nav, TOC, comments, tool grids, ship pipe, process/service cards).
- Glance and stat grid tiles keep the 3.6.9 grey fill. Still no silver frame.

## 3.6.9 — Grey heroes and feature tiles

- Heroes (home, page headers, post heroes) use a solid grey band again. No radial blobs or bottom rule.
- Project “What is in this sample” items sit on grey tiles. Still no silver border or shadow.
- Project “At a glance” metrics, GitHub facts, recruiter glance facts, hire stats, and Code GitHub stats use the same solid grey fill (`--gray-50` / `--color-surface`). Architecture and handoff prose stay unboxed.

## 3.6.8 — Whitespace content sections

- Project facts, architecture, and metrics no longer sit in silver-bordered cards. Spacing separates them on white.
- Alt bands stay white. Screenshots keep the photo; chrome shadows and gradients are off.

## 3.6.7 — Project details under screenshots

- Single-project GitHub facts, stack pills, features, story, architecture, handoff, and FAQ stack in the left column under the screenshot gallery. The right-hand details column is gone.

## 3.6.6 — Project story heading space

- Project “Who it is for” blocks sit in separate sections, so the global `p + h2` gap never ran. Stacks now use a 1.85rem gap, and each heading keeps space before its paragraph.
- Body `h2`–`h5` use line-height 1.2 so labels are not crushed into the copy. Display `h1` stays tight.

## 3.6.5 — Pill width hugs labels

- Hero kickers, page-header eyebrows, project spec badges, tech pills, and filter pills size to their text instead of stretching across a flex column.

## 3.6.4 — Paragraph and heading spacing

- Global type rhythm: more space before mid-flow headings, less after, so headings sit with the copy they introduce.
- Journal `.post-prose` and the block editor match that rhythm; the first heading in an article no longer opens with a large empty gap.
- Legal and accessibility shells keep tight eyebrow → title pairs, and still open space when a heading follows a body paragraph.
- About story WYSIWYG headings use the same spacing.

## 3.6.3 — Projects mobile layout

- Projects listing featured card keeps a 16:9 screenshot on phones (image no longer collapses to an empty dark block).
- Project singles keep the screenshot gallery above GitHub facts. Stats and demo URLs wrap instead of overflowing.
- Shop product `grid-area` rules no longer leak onto `/projects/` galleries, so the screenshot stage stays in the first column on phones.

## 3.6.2 — Project pages and aligned heroes

- Home and inner-page heroes use a solid light gray band. Copy lines up with the page container (no narrow left column, no hero stats panel).
- Project singles show a smaller shop-style screenshot plus thumbnails, live GitHub facts, and feature boxes. Architecture, handoff, and FAQ stay visible.
- Header availability uses a solid green chip instead of a pale pastel.

## 3.6.1 — Grey heroes, white sections

- Heroes (home and inner pages) use a flat light grey. Blue circles, radial gradients, mesh, and hero images are gone.
- Body and following sections stay white. Dark mode still uses the existing dark surfaces.
- About hero keeps the facts card, without the profile photo.
- Hero copy paints at full contrast (no fade-in).

## 3.6.0 — Decluttered portfolio home

- Home is a standard portfolio: simplified wider hero (no project gallery), featured Projects CPT, latest journal, then a What I do icon grid.
- Appearance → Customize → **Home hero** edits eyebrow, H1, subcopy, CTA labels/URLs, width, alignment, spacing, CTA visibility, and an optional solid soft-blue band. No gradients.
- Palette is white + soft blue + gray. Home no longer uses CSS gradients or shop/buy CTAs.
- Primary menu one-shot drops Shop / Cart / Checkout items. Public shop stays off; `/shop/` still 301s to Projects.
- Deploy docs and Theme URI point at [matthummel.com](https://matthummel.com).

## 3.5.33 — Production site is matthummel.com

- Canonical public WordPress is [matthummel.com](https://matthummel.com). WPVibe, deploy notes, and agent rules use that URL by default.
- `hummelwp.com` remains a separate Hostinger install; do not treat it as the default target.

## 3.5.32 — WooCommerce notice icons and padding

- Info, success, and error boxes (cart, checkout, account) keep a compact in-flow icon instead of WooCommerce’s absolute icon-font glyph sitting on the first letter.
- Block notice banners (SVG) get the same layout if WooCommerce prints them on classic checkout.
- Payment, gateway, and nested notice padding is tighter so the empty-methods message is not a box-in-a-box in the checkout sidebar.

## 3.5.31 — Minimal blue portfolio

- Front-end returns to cool paper and navy/blue accents. Tomato/cream studio pops are gone; `studio.css` is now the minimal blue skin.
- Home is short: hero, **What I do**, projects, journal, and one closing CTA. Hire process, fit, FAQ, and recruiter glance move to About. GitHub depth stays on Code.
- Copy defaults use plainer developer language. One-shot `mh_minimal_blue_copy_v1` rewrites exact prior field strings.
- Headings stay bold Inter (weight 900). Soft blue motion on the hero; reduced-motion still wins.

## 3.5.30 — Bold blocky studio skin

- Front-end palette leaves navy paper for warm cream, ink, and Gutenberg-aligned pops (tomato, amber, lime, violet).
- Chrome is blockier: 4px corners, 2.5px ink borders, hard offset shadows on buttons, cards, and hero windows.
- Light CSS motion on hero color blocks and card hover. Reduced-motion stays still.
- Tokens live in `resources/css/studio.css` (imported last) so existing `var(--blue-*)` mixes pick up the new hues.

## 3.5.29 — Project pages easier to scan

- Projects listing hero leads with sample work, a short lede, and Hire me / Say hello. Cards sit above the fold of the page body.
- Listing extras are trimmed: gallery first, three short steps, three FAQs, one closing band.
- Project singles use plainer story headings and shorter sample-work notice. Catalog blurbs and stories are grade 6–8 for hiring managers and shops.
- `mh_projects_readable_copy_v1` rewrites saved Projects fields and refreshes catalog-linked project posts.

## 3.5.28 — Products become Projects

- Theme, plugin, and app catalog items migrate into the Projects custom post type. Listing and singles live at `/projects/` and `/projects/{slug}/`.
- Standard portfolio copy: first-person, demos and stack notes, Hire me / Say hello. No public shop, prices, or buy CTAs.
- Service add-ons stay out of the Projects list. WooCommerce remains installed; `/shop/` and linked `/product/` URLs redirect to Projects.
- `mh_products_synced_to_projects_v1` imports Acreline, WalkRidge, and TOCflow once. Studio demo sites are not re-imported.

## 3.5.27 — Portfolio homepage restored

- Home is the developer portfolio again (name, hire CTA, work preview). Not a theme-sales landing.
- Sales-hero one-shots are retired. `mh_home_portfolio_hero_v1` rewrites only the 3.5.26 offer strings.
- Homepage CTAs are trimmed to Hire me + Browse work in the hero, and Say hello in the closing band. Pathways, Start a brief, and extra Browse buttons are gone.
- Product pages keep the buy path from 3.5.26. Shop stays at `/shop/`.

## 3.5.26 — Shop-first homepage + product buy path

- Home hero leads with themes shops can buy (Acreline $79, live demo, hire as a text link).
- Homepage order is Hero → pathways (shop first) → products → how to buy → FAQ → hire glance → journal.
- Paid product pages keep a sticky buy bar with trust chips, a one-line install guarantee, and a Get help upsell.
- Single product story is Problem → What’s included → Buy → FAQ. Sage/architecture copy sits in a For developers accordion.
- WooCommerce add-to-cart still powers checkout; the purchase widget no longer dumps the full product description.

## 3.5.25 — About story editor

- About Page content (theme) uses one story editor instead of four paragraph boxes.
- Existing About story copy is kept and shown as normal paragraphs with spacing.

## 3.5.24 — Shop catalog content padding

- Product grid on `/shop/` has more vertical space above and below the catalog (`.woo-catalog-shell` padding-block). Horizontal gutters stay on `.container`.

## 3.5.23 — Shop catalog edge padding

- Product grid on `/shop/` keeps page gutters again (`.woo-catalog-shell` no longer zeroes horizontal padding).

## 3.5.22 — Cart, checkout & My Account desk (post-style layout)

- Cart, checkout, and My Account use a journal-style desk: main column left, sticky tools sidebar right.
- Cart lines read as product cards (type badge, optional blurb, clear price) instead of a dense table.
- Sidebar tools: what happens next, included trust lines, quick FAQ, often-added add-ons, and help / keep shopping.
- Checkout keeps pay fields on the left; order summary, payment, kickoff brief, and tools stack on the right.
- My Account: endpoint-aware title/lead/tools; login/register desk; header pills for Dashboard, Downloads, Orders, Details.
- Mobile cart gets a sticky total + continue bar; coupons fold behind “Have a coupon?”
- Contrast pass for light and `html.mh-dark` on desk and account surfaces, secondary text, and form controls.

## 3.5.21 — About sticky section nav

- About “On this page” uses the same sticky `.h-page-nav` + `data-section-nav` pattern as Home (pills, mobile dropdown, scrollspy).
- About section IDs get sticky-header scroll-margin; old `.about-jump` card styles removed.

## 3.5.20 — Shop-first marketing cleanup

- Home drops the tool parade and duplicate GitHub activity; skills become three outcome cards; principles shrink to three shop-friendly points with stack depth pointed at About.
- Recruiter glance, Hire, Shop, and Work copy lead with WordPress outcomes; Sage/Vite/Blade details stay on About and product tech notes.
- Start page adds a clearer brief heading, “what happens next” proof, and a Hire-focused footer CTA.
- Receive walkthrough deploy step uses plain install language instead of npm/Composer theater.

## 3.5.19 — Home first impression + pathways + case studies

- Hero name scale and spacing tightened so the role, lede, and CTAs land sooner; proof strip covers experience, ownership, and availability.
- Three visitor pathways under the hero: Hire me, Build with me, Explore themes & plugins.
- Home Work uses case-study cards (desktop/detail shots, problem/solution, Live demo / Code / Product details) with Concept labels when not for sale.
- Sticky “On this page” adds a mobile dropdown, a Receive jump, and clearer section banding.
- New interactive “What you receive” walkthrough (fields, repo, deploy notes, admin guide) ending in Start a brief.

## 3.5.18 — Journal grid/list toggle + no sticky Latest

- Grid/List on Journal applies `is-list` to `.post-list` (was stuck on a wrapper, so list layout never switched).
- Removed the sticky/“Latest” featured post hero on the blog index. Posts list chronologically with `ignore_sticky_posts`.

## 3.5.17 — Product content box + home sticky pills

- Section pills and article body sit in the same content box as the product screenshots (same width), directly under the gallery.
- Buy box stays sticky on the right; related products stay full-width below.
- Home “On this page” matches the product submenu: sticky bar, scrollable pills, active scrollspy.
- Shared `section-nav.js` drives home and product jump links.

## 3.5.16 — Hostinger-only theme zip (no SiteGround)

- Production WordPress is [hummelwp.com](https://hummelwp.com) on Hostinger. SiteGround FTP and SSH are no longer part of deploy.
- CI publishes the `theme-latest` zip only. Install with Appearance → Update Theme or `wp mh theme-update`, then purge LiteSpeed.
- Cursor rules and install docs follow the Hostinger + GitHub + WPVibe workflow.

## 3.5.15 — Product pages: tighter ATF, blog body, section pills

- Global `.display-title.is-hero` / page H1 scale is smaller for readable product and marketing titles (home name marque stays large).
- Single product hero is denser: gallery + compact buy box above the fold.
- Long-form product copy sits in a blog-width article under the gallery (no duplicate screenshots grid).
- Sticky “On this page” section pills with scrollspy (`product-section-nav.js`).

## 3.5.14 — Theme zips after purchase, plus update emails

- Acreline, WalkRidge, and TOCflow catalog entries declare a GitHub release zip. Woo marks those products virtual + downloadable and attaches the latest zip (`wp mh shop-downloads`).
- My account → Downloads shows the latest version, an update chip when a newer zip shipped, and a What changed link. The Downloads nav marks **Update** when one is waiting.
- Buyers get a WooCommerce email when I attach a newer zip (`Product download update` under WooCommerce → Settings → Emails). Seed enables that mail plus completed/processing order mail. Purchase receipts mention that follow-up. Resend with `wp mh shop-notify-updates`.
- GitHub release URLs are added to WooCommerce approved download directories so zip attach (and the update email) works from WP-CLI.
- WalkRidge still needs a built GitHub release zip before that product can attach a file. Operator guide: `docs/SHOP-DOWNLOADS.md` (live shop host: matthummel.com).

## 3.5.13 — Easier checkout, still professional

- Cart and checkout copy tells you what happens next: guest checkout, receipt email, no mailing list. Service carts drop the zip/GPL lines.
- Email is first on checkout. Place-order and add-to-cart messages point at one next step.
- Empty cart offers Acreline plus two add-ons. Services cards add to cart first.
- Product buy box shows a three-step “what happens next” so purchase feels obvious, not salesy.
- Checkout collects optional install wants: tap chips plus a notes field. Saved on the order, thank-you page, emails, and wp-admin so I can customize after purchase.
- Kickoff brief writes itself as chips and a site URL change. Cart lines pre-mark a few wants. Thank-you is a copyable studio ticket.

## 3.5.12 — Shop listings, CSS cleanup, page speed

- Shop product grid is 3 / 2 / 1 columns on desktop / tablet / phone. WooCommerce `layout` + `smallscreen` float CSS is dequeued so 48% widths no longer squeeze cards below 768px.
- Shop Blade no longer nests a second `.container` around the loop.
- Catalog toolbar stacks on small screens; filter chips are no longer double-boxed.
- Shop archive stats and CollectionPage JSON-LD share one product query (visible catalog only, including services). First two loop images load eager.
- Unused duplicate `post_class` type stamp and leftover 2-col `.h-work-grid` override removed. Gallery scripts stay off non-product pages; WooCommerce block CSS is dequeued (classic templates).
- Front-end drops emoji detection CSS/JS, `wc-order-attribution` / `sourcebuster-js`, and `wc-cart-fragments` when the cart is empty (header cart is server-rendered).
- One-shot `mh_hide_sku_less_product_stubs_v1` hides SKU-less stub products from the catalog (does not delete).
- Fix `mh_github_html_doc_url()` regex delimiter that spammed WP-CLI warnings.

## 3.5.11 — Shop contrast and keyboard polish

- Sale prices keep a readable strikethrough next to the current price. Type badges (Theme, Plugin, Service) stay clear on photos and on empty-image placeholders.
- Product gallery thumbs, lightbox, shop filters, and the sticky buy bar keep a visible focus ring. The buy bar stays out of the tab order until it is on screen. Escape still closes the screenshot lightbox.
- Products without screenshots (TOCflow, service packs) show a typed placeholder plate instead of a blank frame. Services cards keep a readable grid on phones, tablets, and wide screens. The sticky buy bar stays at the bottom of the screen after you scroll past add to cart.

## 3.5.10 — Services page lists Acreline add-ons

- `/services/` leads with live Acreline shop products (install, setup, listings, content, site care) plus theme and demo links.
- Custom WordPress and agency overflow stay a shorter secondary section. One H1. Mobile-first card grid.
- Rank Math analysis HTML no longer overwrites Services `post_content`, so editor and REST body edits stick.

## 3.5.9 — Product page shop polish

- Single product hero is gallery + buy box: title, price, short description, and add-to-cart sit in one scannable column on desktop and stack cleanly on phones.
- Screenshot thumbs, keyboard controls, and a lightbox. Mixed landscape and portrait shots stay in a fixed frame so the layout does not jump.
- Products without images (TOCflow, Services packs) show a typed placeholder instead of an empty hole.
- Related products and shop cards share the same image ratio, sale-price treatment, and service badge.
- Sticky buy bar stays available after the hero scrolls away, including for reduced-motion visitors. Phone CTA is full-width.

## 3.5.8 — Unstick mobile header

- `.site-header` is no longer sticky at the hamburger breakpoint (`max-width: 900px`). It scrolls away with the page on phones and tablets.
- Desktop (`min-width: 901px`) keeps the sticky header. Admin-bar `top` offsets stay desktop-only. `.mh-popout` remains `position: fixed`.
- In-page `scroll-margin-top` on home section jumps drops from `5.5rem` to `1rem` on mobile so anchors are not over-cleared.

## 3.5.7 — Dark glossy blue, heavier type, more air

- Header brand is the wordmark only — the MH mark is removed from the navbar (footer mark stays).
- Accent is `#1a5cad` pulled halfway to black: `#0d2e57`. Hover `#0a2446`. Shine stays `#4f8fd4` so buttons read dark, bright, and glossy — not flat navy.
- Display type goes Inter 900 with a larger fluid scale (hero up to ~5.8rem). Body and leads step up. Section titles and page heroes match.
- More whitespace: wider gutters, ~9.5rem section rhythm, roomier cards and header. Buttons are 52px with a specular gradient.
- Home hero mesh + glow, baby-blue chrome, magnetic-feel buttons, card tilt, and wider scroll-reveal. All respect `prefers-reduced-motion`.
- Ticker edge fades keep `--ticker-edge-start` / `--ticker-edge-end` locked to the wash so the 5rem caps do not flash a gray slab.
- Tokens stay locked in `portfolio.css` `:root`, `app.css` `@theme`, and `tailwind.config.js`. No new marketing copy.

## 3.5.6 — Token lockstep and ticker fades

- Restore `--color-navy` to brand `#173e70` (not accent-hover `#154a8a`) so `portfolio.css` matches `@theme`, Gutenberg `tailwind.config.js`, and journal-block fallbacks. 3.5.7 then remaps navy with the darker accent `#0d2e57`.
- Home ticker edge fades now use the same stops as the ticker wash, so the 5rem caps no longer flash a gray slab.

## 3.5.5 — Contrast, color pop, and portfolio polish

- Deepen brand blues toward navy `#2C5A95`, then lift the accent to a richer `#1a5cad` so links and buttons pop without dropping WCAG AA.
- Teal spark (`#0e8a7c`) on kickers, ticker icons, section-label dots, and card chrome. Not a second conversion funnel — decoration only.
- `#main` content canvas (`--color-bg` `#d8e2ed`) sits darker than header/footer chrome (`--color-canvas` `#f6f8fc`). Inner page heroes use the same panel. Cards stay white with a light spark highlight.
- Hero and page-header washes, button gradient, and stronger section grouping (jump-nav chips, hire fact strip, clearer band padding).
- Body text `#0b1220`; muted `#3a4554`. Drop `antialiased` thinning on light paper.
- Scannable field defaults for home lede / work intro / about, services lede, and hire lede. One-shot `mh_portfolio_polish_copy_v1` rewrites exact prior strings only.
- Align Tailwind `@theme` and Gutenberg `tailwind.config.js` tokens with the live CSS variables.

## 3.5.4 — Hire traction: Work links, pricing, SLA

- Dead Work links: Now / Services / home / terms copy that said “Work page” now links to `/projects/`. One-shot `mh_hire_traction_copy_v1` rewrites stored `/work/` hrefs to `/projects/` and updates live Now/Hire field values. Rank Math still owns any `/work/` → `/projects/` redirect.
- `/projects/{slug}/` no longer catch-all redirects unknown slugs (including `bradley-goldsmith-law`) to the shop or the wrong product. Known Acreline / WalkRidge aliases still resolve.
- Removed leftover “handful of extra / side work” hire language from Now and Hire defaults. Open for full-time, contract, freelance, and agency overflow.
- Services: editable 3-package pricing strip (theme install/brand, small site, agency overflow) plus a custom-quote note. Same ranges mirrored on home FAQ and Hire.
- Reply SLA unified to “within one business day (ET)” on marketing defaults, contact, start, and CTA bands. Privacy / accessibility data-request SLAs unchanged.
- Product trust: free plugin downloads say Plugins → Installed Plugins (not Appearance → Themes). TOCflow catalog handoff matches. Live demo CTAs use “Live demo”.
- `style.css` Version aligned with the 3.5.x changelog track (was 3.1.78).

## 3.5.3 — Fix duplicate product creation

- `mh_find_product_id_for_project`: SKU check now runs **before** the stored meta pointer so a stale pointer (pointing at an empty stub duplicate) is bypassed whenever a product owns the canonical `theme-`/`plugin-` SKU. This self-heals without any data migration.
- Added `orderby => ID ASC` to the slug-fallback `get_posts` call so the oldest (canonical) product always wins when multiple share a slug.
- New `mh_resync_catalog_only_products_v1` (runs once via `woocommerce_init` at priority 36): syncs price, description, SKU, virtual flag, `_mh_product_type`, and Rank Math meta for products in `product-catalog.json` that have no project CPT post (WalkRidge and any future catalog-only products). Does **not** create products.
- Live data fix (via SQL): corrected `_mh_project_product_id` pointers on Acreline project (5116→5113) and TOCflow project (4821→4827); trashed stub duplicates `acreline-2` and `tocflow-2`.

## 3.5.2 — WalkRidge product launch

- Added `walkridge` to `resources/data/product-catalog.json`: full catalog entry with 38 fields (summary, challenge, approach, result, audience, architecture, handoff, benefits, deliverables, 10 blocks, metrics, 7 FAQ, docs, brand palette, screenshots, ad keywords).
- Added `resources/images/products/walkridge/featured.webp` and `screenshot.webp` — WebP optimized from the theme `screenshot.png` (62 KB at 1200×750, down from 1.07 MB PNG).
- Added WalkRidge slug aliases to `mh_product_catalog_data()` in `app/shop.php` (`wordpress-tour-theme-walkridge`, `walkridge-tour-wordpress-theme`).
- Added legacy `hallowed-ground` → `walkridge` redirect to `app/concept-pages.php` (fixes the live site mis-redirect that was sending `/projects/hallowed-ground/` to Acreline).
- Bumped product description resync from `mh_resync_product_descriptions_v2` → `v3` so new WalkRidge copy populates on next WooCommerce init.
- Fixed `single-product.blade.php`: `image` field now included in SoftwareApplication JSON-LD; `applicationCategory` and `operatingSystem` are type-aware (plugin → BusinessApplication / WordPress, app → Browser, theme → WebApplication / WordPress).
- Added skill files: `.cursor/skills/add-product/add-product.md`, `.cursor/skills/new-blog-post/new-blog-post.md`, `.cursor/skills/site-review/site-review.md` (from previous branch, now on this branch).
- Added `.cursor/rules/woocommerce-product.mdc` and `docs/GROWTH-PLAN.md` (from previous branch).
- WalkRidge WooCommerce product (ID 207): slug `walkridge`, price $59, virtual, sold individually, Rank Math focus keyword set to "WordPress tour theme".

## 3.5.1 — Shop & portfolio finishing pass

- Generalized `archive-product.blade.php`: eyebrow, H1, lede, hero CTAs, and aside stats now cover any digital product (themes, plugins, web apps), not just Sage-specific stack.
- Products section moved above "context" on the shop listing so buyers see products first.
- Generalized `single-product.blade.php`: product summary moved before screenshots; mid-page hire-nudge strip added after deliverables; section headings broadened ("What you get", "Stack & code", "The approach").
- Generalized `app/page-fields.php` defaults: `work_*` fit/how/FAQ copy no longer references Sage 11 stack; covers any digital product type.
- Added CSS for `.pf-product-summary` bottom rule and `.pf-hire-nudge` flex strip (stacks on mobile ≤560px).
- Fixed last stray `/projects/` link on Services hero aside → `/shop/`.
- Removed dead `partials/content-single-project.blade.php` (CPT retired in 3.3.0; no live callers).
- Updated `docs/MARKETING.md` `/projects/` product URLs → `/shop/`.
- Added `.cursor/rules/woocommerce-product.mdc`, `.cursor/skills/add-product/SKILL.md`, `.cursor/skills/new-blog-post/SKILL.md`.
- Added `docs/GROWTH-PLAN.md` — dev roadmap, content calendar, marketing and outreach cadence.

## 3.1.77 — Acreline legacy URL cleanup

- Redirect retired Acreline SEO paths (`/projects/wordpress-theme-real-estate-agents/`, `/shop/…`, old product slugs) to the live Woo product before Rank Math can send them elsewhere.
- Prefer the canonical `acreline` product slug when resolving `/projects/{slug}/` aliases.

## 3.1.76 — Acreline Real estate live cleanup

- Keep Acreline labeled **Real estate** in `product-catalog.json` (place, eyebrow, brand tagline) after marketplace copy drift back to land/farms.
- Resolve catalog data for SEO product slugs (`wordpress-theme-real-estate-agents`, etc.).
- Re-seed via `mh_product_catalog_v6`; map legacy `/projects/acreline/` URLs to the live Woo product.

## 3.4.0 — WooCommerce template consolidation

- **Single source of truth**: WooCommerce `archive-product` and `single-product` templates are now the sole product and listing pages — no parallel template code.
- **Shop page fields in WP admin**: The WooCommerce "Shop" page now shows the `work_*` "Page content (theme)" fields in wp-admin (previously only accessible on the dead Projects redirect page).
- **Explicit field context**: `archive-product.blade.php` passes `$shopPostId` to every `field()`, `field_html()`, and `mh_work_page_*()` call so content is reliably read from and written to the WC shop page.
- **Remove dead redirect template**: `template-projects.blade.php` deleted; `/projects/` → `/shop/` redirect was already in `concept-pages.php`.
- **Remove dead CPT init hooks**: Six `add_action('init', ...)` calls that attempted to seed the retired project CPT on every request are removed; they always failed silently since CPT registration is a no-op (3.3.0).

## 3.1.75 — Acreline Real estate label

- Relabel Acreline on Work cards and the product page as a **Real estate** theme (place, eyebrow, brand tagline) instead of Land & farms / Farms & land.
- Refresh buyer-facing Acreline copy to lead with real estate; keep listing/agent/map features intact.
- Re-apply sellable product meta via `mh_product_catalog_v5` after theme update.

## 3.1.74 — Acreline product sync (Gutenberg)

- Refresh the Acreline catalog entry from `wp-acreline` 1.2.3: 21 Core Gutenberg blocks, Block Generator, Migrate to Blocks, brand kit palette/tagline, and buyer FAQ.
- Re-apply sellable product meta via `mh_product_catalog_v4` so project and Woo pages pick up the new copy (and HTML-viewable docs URLs) after theme update.
- Add `.cursor/rules/product-theme-sync.mdc` as the playbook for syncing future product themes/plugins from their repos.

## 3.1.73 — HTML-viewable product support docs

- Add a Support page (`/support/`) that links to ThemeForest-style HTML guides from product repos (Acreline Documentation hub, install, FAQ, support).
- Serve GitHub `.html` docs through jsDelivr so they open as real pages instead of source blobs.
- Point Acreline catalog docs/support at the viewable HTML guides; refresh project meta via `mh_product_catalog_v3`.
- Link Support from the site footer.
- Add a full-width **Open support docs** button in Theme / Plugin details on product pages (`/projects/{slug}/` → `/support/#{slug}`).

## 3.1.72 — Archived Power Platform writing

- Keep 29 earlier Power Platform posts published and available at their existing URLs.
- Add a visible archive notice and an Archived category without replacing existing categories.
- Set archived posts to Rank Math `noindex, follow` so they do not compete with the current WordPress focus.

## 3.1.71 — Rank Math scores for field-driven pages

- Build Rank Math analysis HTML from Page content (theme) fields into `post_content` (templates still do not render it).
- Admin JS feeds `mh_f_*` fields into Rank Math’s Content Analysis API so scores leave the empty-body ~40s.
- One-shot repairs for label-prefixed field meta and sync of analysis bodies / score meta on theme load.
- Drop the Content AI test on pages (marketing layouts are not AI drafts).

## 3.1.70 — Wider-audience SEO snippets

- Skill-first Rank Math titles/descriptions across pages, posts, products, and projects (shops, agencies, developers, learners).
- Shop document title default: "WordPress Themes Shop".
- Landing SEO defaults aligned with focus keywords and under 60/155 limits.
- Live: freed `/accessibility/` from a category slug conflict; utility pages remain noindex.

## 3.1.69 — Rank Math–first skill SEO

- Prefer Rank Math (or Yoast) stored titles and meta descriptions on landing pages before theme page fields and template defaults.
- Refresh skill-first SEO defaults (drop Gettysburg stuffing from titles/meta; tighten CTAs on Hire, Contact, Uses, Journal, and related landings).

## 3.1.68 — Reliable product catalog migration

- Wait for the bundled catalog JSON before marking the migration complete during an in-place theme update.
- Rerun Acreline and TOCflow pricing, copy, screenshots, and WooCommerce visibility on production.
- Update Vite to 8.2.2 and resolve the transitive `fast-uri` security advisories.

## 3.1.67 — Marketplace-ready product pages

- Redesign product heroes with the featured screenshot on the right, purchase details, and a responsive product gallery.
- Seed Acreline and TOCflow from reviewed repository content with buyer-focused copy, compatibility, licensing, documentation, and screenshots.
- Price Acreline at $79 and keep TOCflow free; unsellable concept demos are removed from WooCommerce checkout.
- Make product publishing opt-in and assign theme/plugin products to the correct catalog category.

## 3.1.66 — Projects catalog: themes & plugins for sale

- Reposition `/projects/` as the themes and plugins catalog (demos + buy), not concept/example language.
- Align `/shop/` hero and SEO with the same story; Shop stays checkout, Projects stays the SEO landing.
- Card badges: Theme / Plugin / Demo. CTAs: View details, Open shop. One-shot `mh_projects_catalog_seo_v1` updates saved field meta.

## 3.1.65 — Stars earned total + watching list

- Stars earned now sum all public owned repos (not just featured) and list each starred repo.
- Code page lists repos I watch (subscriptions) or starred repos when the public watch list is empty.

## 3.1.64 — Code page layout polish

- Move badges earned into the community column (where stars/stargazers sat); stargazers become a compact strip under the grid.
- Redesign “What I work on” as a sticky aside + board layout with clearer group shelves.

## 3.1.63 — Code page community panel

- Code page: GitHub followers grid, stargazer thank-you with live star totals, and milestone badges from API stats.
- New page fields for community copy; optional curated follower list when the API is empty.

## 3.1.62 — style.css merge conflict cleanup

- Remove accidental git conflict markers from `style.css` and `CHANGELOG.md` that shipped in 3.1.61.

## 3.1.61 — Editor prose lists + canvas parity

- Restore bullets and numbers on Gutenberg List blocks in posts and the block editor (Tailwind preflight had removed list markers).
- Editor canvas styles now mirror post prose for headings, blockquote, inline code, tables, images, and separators; code block chrome loads in the editor.

## 3.1.60 — Post title special characters

- Decode WordPress texturized title entities before Blade output so apostrophes and quotes render correctly (fixes `doesn&#8217;t` showing literally).

## 3.1.59 — Tool card semantic markup + heading level control

- Tool cards render as `<article>` inside a `<ul>` grid; tool names use a configurable H2–H4 heading (default H3).
- Comparison fields use `<dl>` / `<dt>` / `<dd>` instead of paragraph tags.
- Tool grid wrapper is a `<section>`; ship pipeline uses `<ol>` / `<li>` with step titles as `<h3>`.

## 3.1.58 — Post hero featured image fit

- Post hero featured images use `object-fit: contain` and natural aspect ratio so the full image shows instead of being cropped.

## 3.1.57 — Tighter hero headings

- Slightly smaller hero H1s (home, page headers, post heroes) and a bit less hero padding so more fits above the fold.

## 3.1.56 — Tool Blocks fields and icons

- Parent block renamed to **Tool Blocks** (`matthummel/tool-grid`).
- Tool cards: inspector fields for icon (theme SVG), mark letters, editable section labels, and body copy; PHP render outputs the chip SVG.
- Add more cards via the inner-block appender and an **Add tool card** control in the sidebar and under the grid.
- Journal source post + docs updated to dynamic tool-card markup with icons.

## 3.1.55 — Custom journal comparison blocks

- Theme blocks: `matthummel/tool-grid`, `tool-card`, `ship-pipe`, `ship-step` (inserter category “Matt Hummel”).
- Editor UI matches the live cards (inspector for mark chip; RichText fields styled via `journal-blocks.css`).
- AI comparison post source + live post 4879 migrated off Group/List wrappers onto these blocks.

## 3.1.54 — Journal grids in the block editor

- Shared `resources/css/journal-blocks.css` for tool cards, ship pipe, and FAQ — used on the front and in `editor.css`.
- Comparison figure gets a light frame; cards stretch evenly in a two-column grid; GPT chip no longer clips.
- Editor canvas tokens + layout overrides so Group blocks match the live post.

## 3.1.53 — Post hero featured image + Gutenberg bodies

- Journal single: featured image sits to the right of title/meta in the hero (stacks under meta on small screens). Removed the duplicate image above the article body.
- `docs/posts/what-actually-gets-faster-with-ai.html` rewritten as real Gutenberg blocks (no Custom HTML). Tool cards use `wp:group` + modifier classes (`mh-tool-card--cu`, …).
- Live post “What AI Speeds Up in WordPress” (ID 4879) converted the same way.

## 3.1.52 — AI comparison cards UX and SEO

- Comparison cards: thin grey border, letter chips, Best for / Weak at / Human still required pills and dividers. No blue left stripe.
- Pipeline steps are bordered cards with number chips, not a glance-style left bar. Hover is CSS-only and respects `prefers-reduced-motion`.
- Journal source HTML expanded: named tools in the intro, H2 “AI for WordPress development”, How I Choose, extra FAQ. First person; no fake metrics.
- Title/excerpt tightened for Rank Math (`What AI Speeds Up in WordPress | Matt Hummel`, excerpt under 155). Live slug still 404s until Matt pastes the post.

## 3.1.51 — AI tools comparison journal post

- Journal source post: `docs/posts/what-actually-gets-faster-with-ai.html` (paste into wp-admin, or `python3 .github/scripts/import-docs-posts.py` locally). Date 2026-09-01, category Web Development.
- Comparison + CSS pipeline infographic in `.post-prose` (`mh-tool-grid`, `mh-ship-pipe`). Tokens only; `prefers-reduced-motion`; stacks on small screens.
- Not a second workflow essay. Existing “AI for WordPress Development: My Cursor, ChatGPT, n8n & MCP Workflow” stays the loop post.

## 3.1.50 — Adjacent work, one sentence

- One sentence, reused: WordPress is the specialty; APIs, React, Power Platform, and deploys are in range because of 17 years in-house problem-solving — not a second specialty.
- Recruiter glance, About services intro, Hire hero, and the home FAQ (“Do you only do WordPress?”) share that wording. Empty fields keep the default; saved custom copy is left alone.

## 3.1.49 — Contrast, layout, and one hire story

- Stronger text contrast (body/muted/FAQ/nav/footer) against the existing navy/blue system. Blue accent used more consistently on the glance card, CONCEPT badges, links, and focus.
- Cheap CSS motion: glance card fade/slide on first paint, existing card/button hover. `prefers-reduced-motion` turns it off. No new libraries.
- Homepage: tighter section padding; duplicate availability and extra Say hello blocks removed. Process, fit, and ship-principles stay; their extra CTAs do not.
- Copy: leftover “15 years” mapped off; Power Platform is one hire-page line with no demo; concept gallery wording aligned on About, Now, footer, and resume intro.

## 3.1.48 — Recruiter hireability

- Homepage recruiter glance (below the ticker): role, stack, ET / Gettysburg, 17 years in-house + public GitHub since 2025, availability.
- Glance links **Hire** for named employers already on `/hire/` (Saliense, All Native Group, Knowledge Capital Associates / USMC) and one Power Platform line (PowerApps, Power Automate, InfoPath). No invented demo, email, or resume PDF.
- Work gallery keeps **Concept** labels. View concept is the primary card action; Buy theme is a ghost storefront path.
- Homepage about strip no longer repeats years, availability types, or Power Platform (those live in the glance).
- Featured GitHub list is pressroot, matthummel-theme, tocflow, ridgesandvalleys, keepary (tutorial forks filtered). Journal de-emphasizes same-day clusters.
- One-shot `mh_hireability_recruiter_v1` updates matching saved page meta without overwriting custom copy.
- Project singles compile again after a Blade `@php()` / `@endphp` clash on `post_class`.

## 3.1.47 — Home hero SEO copy

- Sharpen home H1, role line, and lede for hire intent and WordPress keywords (fields + Blade fallbacks).
- One-shot `mh_home_hero_seo_copy_v1` updates matching saved home meta without overwriting custom copy.
- `mh_home_hero_default()` is the single source for empty-field H1, role, lede, and SEO title.
- Slightly wider hero role/lede measure so the three-sentence intro wraps cleanly.

## 3.1.46 — Work page content, site-wide a11y, Uses/Resources fields

- Work page: field-driven context, audience cards, hire-from-demo steps, FAQ with JSON-LD; Gettysburg SEO title.
- Uses and Resources: Page content (theme) fields for hero + intro; external links announce new window.
- Start page: split hero with brief snapshot panel.
- Affiliate disclosure: landmark heading for screen readers.
- Work search: `aria-live` on empty results; filter nav and grid/list labels translated.
- Migration `mh_site_content_a11y_v3` seeds new Work/Uses/Resources copy on live sites.

## 3.1.45 — Site-wide SEO, copy, and Woo design

- Differentiated SEO titles and meta descriptions per page (Gettysburg on service landings, Say hello CTAs).
- Refreshed hero copy defaults for Home, Services, About, Hire, Work, Code, and Journal.
- One-shot `mh_site_content_seo_v2` updates saved page meta.
- WooCommerce shop, cart, checkout, and account heroes use split layout + trust panels; catalog/checkout shells polished.
- Affiliate disclosure and Journal heroes match marketing split pattern.

## 3.1.44 — Marketing page hero panels

- Split marketing heroes: copy left, illustration panel right (Services, Hire, Contact, Work, Code, Now, Resources, Uses, About).
- Reusable `hero-panel` partial shares home hero window-card styling.
- Decluttered heroes: removed link rows, pill strips, and duplicate stat bands where the panel covers them.

## 3.1.43 — Code practice title parsing

- Preserve hyphenated titles such as `Front-end` and `Full-stack` when splitting Code practice lines.

## 3.1.42 — Bugbot copy/link repairs

- Merge duplicate `home_help_p1` migration maps; apply help + short hero copy after hireable pass.
- Stop substring-replacing short labels like `Example sites` (repairs `Work are on the way.`).
- Resources cards only `target="_blank"` for off-site URLs.

## 3.1.41 — Home hero polish

- Quiet the above-the-fold hero: one kicker, shorter role/lede, Hire + Browse only.
- Move live stats into a right-column illustration (window chrome, soft orbs, status pill, 2×2 grid).
- Availability badge lives on the illustration instead of duplicating in the copy column.

## 3.1.40 — 2026-09-01

### Improved

- Home hero: two-column above-the-fold — copy left, GitHub stats as a clean illustration panel on the right
- Shorter home lede; page jump links move below the ticker; quick-link row trimmed to Hire / Browse work / GitHub

## 3.1.39 — 2026-09-01

### Changed

- Sitewide copy retuned for hireable portfolio + secondary monetization: Work and Hire primary; Themes shop secondary; Resources for free starters and disclosed tool recommendations
- Uses and Resources show affiliate disclosure and Affiliate badges on compensated links (`rel="sponsored noopener"`)
- Footer: Resources + Affiliate disclosure; Themes label replaces Shop; Uses under Site
- Primary nav sync (`mh_nav_synced_v4`): Work, Hire, Journal, Code, About
- One-time field migration `mh_hireable_affiliate_copy_v1` updates saved page meta that still matched old defaults
- Affiliate disclosure page covers Journal, Uses, and Resources (not articles only)
- Product permalinks continue to land on linked Work concept pages

All notable changes to this theme are recorded here.

## 3.1.38 — 2026-08-31

### Improved

- WooCommerce shop, product, cart, checkout, and account pages: page heroes, accessible breadcrumbs, empty states, scrollable cart/order tables, clearer notices/forms, product grid cards, sticky checkout review, My Account nav pills
- Shop/product/cart/checkout/account document titles and meta descriptions when Rank Math / Yoast are not set
- Get help / View project links include visually-hidden product names for screen readers; header cart badge is `aria-hidden` (count stays in the link label)
- Single-product H1 lives in the hero only (default Woo title removed); dark-mode styles for shop surfaces

## 3.1.37 — 2026-08-31

### Changed

- **How I work** (Home principles + About approach): more upfront technical detail — Sage 11, Blade, Tailwind, Vite, PHP 8.3, GitHub Actions, focused plugins, readable App helpers — in a professional, welcoming tone
- One-time reset (`mh_how_i_work_v1`) clears saved About approach fields so the new defaults show on existing installs

## 3.1.36 — 2026-08-31

### Changed

- Sitewide SEO and marketing copy is skill-first (WordPress, plugins, web apps) instead of Gettysburg keyword stuffing — field defaults, document titles/meta, Blade chrome, contact notes, and CTA trust lines
- One-time reset (`mh_seo_global_copy_v1`) clears saved page fields that still contain Gettysburg / Adams County so new defaults show on existing installs
- Portfolio SEO playbook updated to match (no required city density on landings)

## 3.1.35 — 2026-08-31

### Fixed

- Live critical error: WooCommerce product seed threw uncaught `Invalid or duplicated SKU` on `woocommerce_init` (e.g. `theme-tocflow`). Sync now adopts the existing SKU owner and never fatals the front end

## 3.1.34 — 2026-08-31

### Fixed

- Seed known-good Acorn `packages.php` / `services.php` over FTP after deploy when the live cache cannot recreate manifests (site stayed 500 after Heroicons clear)

## 3.1.33 — 2026-08-31

### Fixed

- Critical error / white screen when `wp-content/cache/acorn` still listed removed Composer providers (e.g. Blade Heroicons). `functions.php` drops stale `packages.php` / `services.php` before Acorn boots; deploy FTP clears those files; theme updater does the same after install

## 3.1.32 — 2026-08-31

### Added

- Live projects sync to WooCommerce products (virtual, sold individually, default **$149**). Work cards and project pages get **Buy theme** (add to cart) and **Get help** (contact form with project prefill)
- Header cart icon when WooCommerce is active; empty cart and checkout return links go to `/projects/`

### Changed

- Public business name is **Matt Hummel** (this site). Visitor copy, resume, Now, About, and Work no longer point shops to Ridges & Valleys as a second studio brand
- Featured GitHub repo on Code/Home is `matthummel-theme` (this theme), not the old studio repo slug

## 3.1.31 — 2026-08-31

### Added

- Marketplace hygiene for Appearance → Themes and Theme Check file lists: `screenshot.png` (1200×900), `readme.txt`, `CREDITS.md`, `Tested up to` / tags in `style.css`
- `docs/MARKETPLACE.md` — why this theme is not a WordPress.org or ThemeForest upload; submit Acreline instead
- `automatic-feed-links` theme support (classic theme requirement)

### Changed

- `LICENSE.md` copyright includes Matt Hummel (Sage MIT notice kept)

## 3.1.30 — 2026-08-31

### Changed

- Project singles live at `/projects/{slug}/` (was `/concept/{slug}/`). Legacy `/concept/` URLs 301 to the new path
- Visitor-facing copy says **project**, not concept (Work cards, home, services, project pages, field defaults)
- Project hero: screenshot sits to the right of the title and summary
- Project pages add buyer documentation: how it’s built, who it’s for, what ships, spec sidebar, and a short FAQ

## 3.1.29 — 2026-08-31

### Added

- WooCommerce: Sage Blade wrappers for Shop (`archive-product`) and single product, plus a **WooCommerce** page template for Cart, Checkout, and My account (classic shortcodes — not WooCommerce 9 block pages)
- WooCommerce: idempotent seed creates/assigns Shop, Cart, Checkout, and My account when the plugin is active; Coming soon is turned off so guests see theme templates
- WooCommerce: `generoi/sage-woocommerce` so WooCommerce templates can render as Blade inside the Sage layout

## 3.1.28 — 2026-08-31

### Fixed

- Project / concept screenshots: **Featured image** now wins over the seeded Screenshot file meta, so setting or regenerating a featured image updates Work cards, home, and `/concept/` pages

## 3.1.27 — 2026-08-31

### Changed

- Contact (`/contact/`) and project brief (`/start/`) submissions POST JSON to the n8n CRM webhook (`https://matthummel.app.n8n.cloud/webhook/crm-contact`). `wp_mail` remains a fallback if the webhook fails.

## 3.1.26 — 2026-08-29

### Changed

- Concept pages use Rank Math (or Yoast) title and meta description when those fields are set, instead of always overriding them with the constructed `Title — Place | Brand` string

## 3.1.25 — 2026-08-28

### Added

- Projects admin: **Generate featured image** (same DALL·E flow as journal posts) — sets the featured image and fills the Work card screenshot URL from concept title/category/place/blurb

### Changed

- Projects CPT supports featured images (`thumbnail`)

## 3.1.24 — 2026-08-28

### Added

- Projects admin: full **concept page custom fields** (eyebrow, summary, problem/approach/result, deliverables, metrics, live demo) — edit anytime after import
- Projects list: **On site** toggle column, sortable **Category** / **Place** / **Date**, filter dropdowns to group by category, place, or on-site status
- Bulk action **Import concept fields (fill empty)** from bundled JSON; one-time fill for empty fields (`mh_concept_fields_admin_v1`)

### Changed

- Projects list and Work grid default to **newest first**

## 3.1.23 — 2026-08-28

### Added

- On-site **concept pages** for Projects at `/concept/{slug}/` (matthummel theme), with narrative seed from studio concepts
- Work / home / services cards link to on-site concept pages; optional **Live demo** opens the clickable demo URL when set

### Changed

- Projects CPT is publicly queryable with rewrite base `concept`; non-live projects stay 404 for visitors

## 3.1.22 — 2026-08-28

### Added

- **Projects** custom post type: Ridges & Valleys studio concepts import once on theme load (`mh_projects_cpt_seeded_v1`)
- wp-admin **Projects** screen: **Show on site** / **Hide from site** row actions, bulk actions, and edit-screen checkbox; only live projects appear on `/projects/` and the home example grid

### Changed

- Ridges & Valleys copy reframed as Gettysburg concept demos (studio brand grows with real projects)

## 3.1.21 — 2026-08-27

### Added

- Post editor **Generate featured image**: DALL·E 3 image from title/excerpt (optional prompt override), sideloads to Media, sets as featured image; uses the same OpenAI key as Customize → DEV.to

## 3.1.20 — 2026-08-27

### Changed

- Journal post-end CTA: WordPress/full-stack heading and copy (Gettysburg SEO), Power Platform detection via title as well as category, shell-style dark panel with accessible **Say hello** / **Hire me** buttons
- Post sidebar author bio: WordPress platforms and full-stack web apps

## 3.1.19 — 2026-08-27

### Changed

- Home principles section: white shell container, fuller section atmosphere, and heading updated for WordPress + full-stack positioning
- Principles footer CTA: replaced low-visibility text link with a solid accessible **Say hello** button (44px target, focus ring, mobile full-width)
- Home process + fit sections: shared white shell containers, softer section atmosphere, and Fit footer upgraded to an accessible **Write a note** button

### Fixed

- In-page jumps to `#principles`, `#fit`, and other home anchors clear the sticky header (`scroll-margin-top`)

## 3.1.18 — 2026-08-27

### Added

- Journal post pages: share buttons for Bluesky, LinkedIn, Facebook, and Reddit (plus copy link)
- Post editor **Social share & drafts**: generators for Bluesky, Facebook, Reddit, LinkedIn, and a DEV.to ranking checklist; Open share buttons; auto-share to Bluesky / publish to DEV.to when credentials are set
- Bluesky Customizer settings (handle, app password, auto-share on publish) and `wp mh bluesky-share`

### Fixed

- “What changed” toggle also wraps the common Gutenberg pattern: a **What changed:** paragraph followed by a list (not only blockquotes)

## 3.1.17 — 2026-08-27

### Added

- Journal prose: “What changed” blockquotes become a closed-by-default toggle separator (class `what-changed`, or blockquote text starting with “What changed”)

### Changed

- Single post hero: title, meta, and share align to the same left column as the article body (shared wide grid as `.post-shell`)

## 3.1.16 — 2026-08-27

### Added

- MU plugin: `mu-plugins/rank-math-rest-meta.php` registers Rank Math focus keyword, title, and description for the REST API (`edit_posts`)
- Theme loads the bundled Rank Math REST meta file when it is not installed site-wide under `wp-content/mu-plugins/`

## 3.1.15 — 2026-08-27

### Added

- Skills: n8n icon (brand mark + pink chip color) on Code defaults and Home Workflow shelf
- Skills: Gemini icon (Google Gemini mark + purple chip color) on Home AI & Tooling shelf and skills marquee


### Fixed

- Single journal posts: fatal error from mistyped `\App\mh_post_has_affiliate_links()` namespace in `content-single.blade.php`

## 3.1.14 — 2026-08-26

### Changed

- About “How I got here”: plainer story copy — dropped odd wording like “flashiest”; one-time meta swap for saved field values

## 3.1.13 — 2026-08-26

### Changed

- Sitewide typography refresh: optical tracking, fluid display/lead scale, roomier sections, softer radii — still Inter / IBM Plex
- Closing CTA band added to Work, Journal, Start, Thank you, Changelog, and Accessibility
- Content presence: Work proof strip, Uses/Now card shells, shared `.content-shell`, softer legal/hire card hovers
- Content chrome: legal prose shells, post CTA atmosphere, long-form type tokens aligned with marketing pages

## 3.1.12 — 2026-08-26

### Changed

- Portfolio presence: redesigned sitewide CTA band (mesh, grid, glow) with clearer hierarchy and secondary actions; footer and page-header atmosphere; light scroll reveals (respects reduced motion); friendlier SEO meta and footer blurb
- Portfolio presence v2: higher-contrast CTA copy, trust note on closing CTAs, unified home/site CTA system, card washes + title accents, reading comfort, stronger focus/skip-link a11y — standout without sacrificing readability

## 3.1.11 — 2026-08-26

### Changed

- About page redesign: field-driven service / approach / availability cards, mesh section shells, stronger Gettysburg SEO title/meta, mobile-friendly stats and cards
- About hero rewrite: benefit-led blurb (WordPress / Sage / PHP / Gettysburg), fact chips, dual CTAs, section jump chips, squared photo with caption
- About above the fold: name kicker, shorter lede, larger photo, proof strip in-hero, jump links below; chip/social clutter removed from first viewport
- About hero lede: casual, friendly voice (what I build + who it helps) without Sage/PHP jargon
- About jump bar: shell-aligned “On this page” nav; friendlier How I got here + section intros; softer service card copy

## 3.1.10 — 2026-08-26

### Changed

- Code page contribution heat map: last 90 days, full-width grid with clearer day circles, entrance/glow animation, hover/focus tips with public activity for that day
- Code page open-source section redesign: grouped practice shelves (title/detail cards, jump chips), featured/recent repo shelves (category chips, push badges, open-repo affordance), grouped skills shelves (jump chips, tinted groups, tile cards), documentation shelf (grouped tinted shelves, scroll jump chips, clearer card affordance), field-driven CTA; tighter title/meta

## 3.1.9 — 2026-08-26

### Changed

- Code page contribution heat map: last 30 days only, newest week first, circular day cells; activity feed filtered to the last 30 days
- Code page hero links are page sections only (Open source, Skills, Docs) plus Hire me → `/hire/`
- Resume moved from Code to Hire; Hire page adds LinkedIn profile panel (OpenID userinfo when token set, soft OG/fallback), share-on-LinkedIn, open-to-work badge, skills, and clearer fit/process CTAs
- Seed utility pages on init: Changelog, Privacy, Terms, Accessibility, Uses, Thank you (plus Hire me)

### Added

- `App\LinkedIn` helper + Appearance → Customize → LinkedIn (access token, headline, about, open-to-work)

## 3.1.8 — 2026-08-25

### Changed

- Code page open-source GitHub section: SEO-focused headings/meta, section jump links, profile showcase with mesh graphic and live API badge, contribution calendar with month labels, typed activity feed beside the heat map, numbered featured repo cards with language color dots

## 3.1.7 — 2026-08-25

### Fixed

- Single post pages (including DEV.to imports): more left/right padding on mobile so content clears the screen edge; code blocks scroll instead of overflowing

## 3.1.6 — 2026-08-25

### Added

- Journal sidebar: thank-you card for DEV.to followers, with avatars from the DEV.to API (Customizer / `MH_DEVTO_TOKEN`) or an optional curated list in Page content
- `DEV.to` journal category plus `wp mh devto-import` / `wp mh devto-sync` to pull articles in as regular posts
- Hourly auto-import of new DEV.to posts (Customizer → DEV.to → Auto-import new posts)
- Export a journal post to DEV.to: editor sidebar converts Gutenberg → Markdown, rewrites for DEV.to (rule-based + optional OpenAI), then creates a draft or publishes (`wp mh devto-export`)

### Changed

- DEV.to profile and RSS feed use `matthummeldev` (`https://dev.to/matthummeldev`)

## 3.1.5 — 2026-08-25

### Changed

- Availability badges (header, home, about, now, contact, hire, code, uses, post sidebar, footer) follow GitHub `hireable` and the profile status emoji/message (☕ Available)
- Profile photo prefers the GitHub avatar when Customizer has no upload (bundled JPG is the next fallback)

## 3.1.4 — 2026-08-25

### Added

- `/start/` project discovery brief — four-step form for agencies and shops (you → project → goals → send)
- Shared Quick start CTA on Home and Services process sections linking to the brief
- Thank-you page copy when arriving from a brief (`?from=start`)

### Changed

- Privacy policy: contact card covers the project brief fields
- `wp mh db-pull` / `db-push`: auto-detect Cloud Agent identity (`~/.ssh/id_ed25519_sg`), `--ssh-identity`, `LIVE_WP_PATH` path fallback, and passphrase unlock via `SERVER_SSH_PRIVATE_KEY_PASSPHRASE`

## 3.1.3 — 2026-08-25

### Changed

- Navbar second pass: sticky header on mobile (was static under 900px), scroll lock when the menu is open
- Mobile menu: Home link, visible “Menu” label, dialog labelled by title, Escape only closes when open (no stray focus steal)
- Availability control meets 44×44 touch target; toggle aria-label switches Open/Close
- Current page title in the popout works on archives, search, and the posts index

## 3.1.2 — 2026-08-24

### Changed

- Single post redesigned for SEO, readability, and modern UX: cleaner article layout, better heading hierarchy, reading time and topic pills in the meta bar
- Post sidebar: streamlined sections, improved spacing, sticky scroll on desktop
- `content-single.blade.php` and `post-sidebar.blade.php` rebuilt with consistent CSS tokens and Tailwind utilities

## 3.1.1 — 2026-08-24

### Changed

- **Complete visual redesign**: minimalist design system across all pages — clean typography, consistent spacing, ink-border cards, flat layouts without layered gradients
- Home: section anchors (`#about`, `#skills`, `#process`, `#work`, `#fit`, `#principles`), jump-nav pills below hero, back-to-top link
- Home: live GitHub API panel in OSS section; Netlify, Supabase, and AI/workflow/marketing tools added to skills ticker
- About: stats bar, story block, audience cards, open-for-work signals, approach grid, journal preview, CTA band
- Services: principles section with 6 cards + icons, AI-assisted builds with human review noted in copy
- Work: SEO and UX improvements, consistent card layout
- Journal: SEO-optimised redesign with cleaner landing structure
- Code: GitHub profile showcase redesign, mobile padding fixed
- Contact / Now: UX/SEO overhaul — shorter copy, cleaner form, footer and header improvements
- `resources/css/portfolio.css`: full rewrite (~6,000 lines revised), all component styles use consistent CSS custom properties

## 3.1.0 — 2026-08-24

### Changed

- **Light mode only**: removed dark mode toggle button from header, removed `localStorage` dark-mode detection script, stripped all `html.mh-dark {}` overrides from `portfolio.css` (~16 KB removed)
- `app.css`: added `color-scheme: light` declaration
- `resources/js/app.js`: removed `preferredTheme()`, `applyTheme()`, `syncThemeToggle()`, `initDarkMode()`, and blob animation — JS bundle shrinks ~2 KB

## 3.0.23 — 2026-08-24

### Added

- WP-CLI `wp mh db-pull` — export prod DB via SSH, import locally, search-replace URLs
- WP-CLI `wp mh db-push` — export local DB, upload to prod via SSH, import + search-replace (requires `--yes`)
- `.github/scripts/db-pull.sh` — shell-only DB pull when no WP bootstrap is available
- CI: SiteGround connection secrets validation step in `deploy.yml` — reports which FTP / SSH secrets are set or missing before the upload begins

## 3.0.22 — 2026-08-23

### Changed

- Writing is now **Journal** in the nav, page title, Home, and SEO (URL stays `/blog/`)
- Journal hero uses a short title and a plain, professional lede
- Journal landing: hero search, newest/oldest sort, year and tag browse, most-discussed list, numbered pagination, two-column tools rail
- One-time rename of known Writing defaults (`mh_journal_rename_v1`)

## 3.0.21 — 2026-08-23

### Changed

- Code page is a professional “What I do” GitHub showcase: profile stats, contribution grid, featured and recent repos, activity feed
- Resume (Saliense + independent web work) sits under GitHub; skill chips use brand-colored icons
- Documentation links for WordPress, Sage, Tailwind, Vite, PHP, MDN, React, and Power Platform
- One-time swap of known informal Code defaults (`mh_code_showcase_v1`)
- Resume block: timeline, current-role card, period/type tags, LinkedIn link
- Resume roles: Ridges & Valleys (current studio), Saliense as previous, independent web work unchanged
- Ridges & Valleys entry: studio just started; still open to agencies and full-time roles
- Code page: Gettysburg is home; shops and agencies in any location are in scope
- Resume employers from LinkedIn: Saliense, All Native Group, Knowledge Capital Associates (USMC), Germanna (Public Information and Marketing, Jul 2011–Oct 2020)
- Code page no longer shows the snippets section (Home still uses the helpers)

## 3.0.20 — 2026-08-21

### Changed

- Local SEO playbook on live landings: document titles (`… in Gettysburg | Matt Hummel`), meta descriptions, 3-sentence ledes, Gettysburg twice in Home/Services/Work/Contact body copy
- Agency cards and overflow FAQ: shop / relationship, not “client”
- Optional **Search preview** fields on pages; one-time swap of known old ledes (`mh_seo_playbook_v1`)

## 3.0.19 — 2026-08-21

### Changed

- Home hero: one filled CTA (Say hello → `/contact/`), ghost See example sites → `/projects/`; GitHub sits in the quick links
- Page-content defaults: shops (not clients) in services/work copy, shorter ledes, “sentences are” on the contact hint
- Nav `aria-label`s: Primary navigation / Mobile navigation

## 3.0.18 — 2026-08-20

### Fixed

- Live CSS 404s from SiteGround HTML cache: keep previous Vite `app-*.css` / `app-*.js` hashes on deploy, and send `no-cache` on HTML so the proxy is not stuck on old filenames

## 3.0.17 — 2026-08-20

### Changed

- More space under headings: page heroes, section titles, cards, post copy, and sidebar labels

## 3.0.16 — 2026-08-20

### Changed

- Writing hub leaves section-sized space under the hero and above the footer (same rhythm as single posts)
- Contact form block uses the same space under the hero and above the footer

## 3.0.15 — 2026-08-20

### Changed

- Work hub: featured concept, search, type counts, Grid/List, unique View/Use/Share/Copy actions
- Share copies a deep link (`/projects/#slug`); Use this concept prefills the contact form
- Bottom CTA for visitors who want a site in the same shape; home example titles link to that hash

## 3.0.14 — 2026-08-20

### Changed

- Writing hub: featured latest post, search/RSS toolbar, Grid/List view, topic counts, `/` to search
- RSS subscribe strip (copy feed URL) on Writing and topic archives
- DEV.to items render as cards; post cards mark snippets with a Code badge
- Search results reuse the same writing tools and card layout
- Post “Read more” is a single unique link (`Read more: [title]`), stretched across the card; excerpts no longer add a generic Continued link

## 3.0.13 — 2026-08-20

### Changed

- Small screens pin Dark and the menu button to the right of the header
- Theme toggle is a moon/sun icon (still 44px, with a name for screen readers)
- Mobile sheet: kicker, current-item bar, hover/focus slide, compact socials with separators
- Single-post featured image sits in the article column above the copy, lined up with the sidebar
- Home hero on small screens keeps the same left/right gutter as the header and sections (no clipped inset)
- Header is in document flow on small screens (not sticky) so it scrolls away with the page
- Page and post heroes use the home navy gradient and blobs, without the drifting animation
- Single posts leave more space between the hero and the article column
- Comments use Write/Preview, ASCII markdown (**bold**, _italic_, `code`), reply mail, and no smart punctuation
- Summary and On this page start closed and open with a toggle
- Post sidebar boxes are square-cornered
- Post and snippet code uses VS Code-style windows with Dark+ highlighting and Copy

## 3.0.12 — 2026-08-20

### Changed

- Dark mode meets WCAG contrast: lighter links and eyebrows, distinct muted text, visible borders, `color-scheme: dark`
- Outline buttons, skill pills, contact fields, skip link, and “elsewhere” cards keep readable text on dark surfaces
- Focus rings use `--color-focus`; form errors and autofill stay visible in dark mode
- Theme follows `prefers-color-scheme` until you pick Dark/Light (saved in `localStorage`)
- Paper grain in dark mode is quieter so body copy stays readable

## 3.0.11 — 2026-08-20

### Changed

- Pages are custom-field layouts only: Gutenberg editor and patterns off for `page`; leftover block HTML cleared on theme-templated pages (privacy policy left alone)
- Unique Blade layouts for About, Services, Work, Code, Now, Contact, Writing, 404, and Search — no `the_content()` on pages
- Hero copy stays on the left; profile photo is 300px on the right; header logo is text only
- Hero blue gradient blobs drift slowly around the banner (off when `prefers-reduced-motion`)
- Primary + footer menus; home “four doors” for developers, learners, shops, and agencies
- Contact form asks who you are; 44px tap targets; new-window text on external links
- Positioning copy leads with full-stack work (WordPress, plugins, other web apps); Power Platform stays in the mix but is not the day job
- Cards and grids use ink borders, blue offset shadows, ExtraBold titles, and a navy featured tile
- Headings use Inter (Helvetica-style, extra bold); body uses IBM Plex Sans next to IBM Plex Mono
- Page gutters match the navbar and footer (80rem, 1.5rem)
- Work and post cards are square-cornered; post cards add cover, topic, read time, and a full-card hit target
- Body copy is larger with more line and paragraph space, in the style of a modern blog
- WCAG 2.2 / Section 508: button and text contrast, 44px targets, mobile menu focus trap, social icons with names
- Single posts: wider left column, right sidebar (summary, TOC, search, popular, topics, RSS), auto heading ids
- Skill chips and social links use icons; navbar is roomier
- Work cards use screenshots from the Ridges & Valleys concept pages (image links to the concept)
- Work screenshots are cropped to one 16:9 size so the grid stays even
- Writing post cards use a 3/2/1 column grid from desktop down to phone
- Code repo cards (featured and live) are square, with View code, Live demo, and GitHub language/topic icons
- Home hero is taller (about a viewport) with more section padding and wider grid gaps sitewide
- About header photo sits to the right of the copy at 300×300
- Home / About / Services “who this is for” is a 2×2 grid with icons, numbered doors, and a link on each card
- Theme updates install a GitHub Release zip over HTTPS (Appearance → Update Theme); SiteGround FTP is optional and must not block the build

## 3.0.10 — 2026-08-19

### Changed

- FTP deploy prefers the live FSE `matthummel` folder (and SiteGround `www/<domain>/public_html`) over a Sage dump under a generic `public_html/`

## 3.0.9 — 2026-08-19

### Changed

- FTP locator uses plain IPv4 with retries; if login still fails, the deploy falls back to `SITEGROUND_FTP_REMOTE_DIR`

## 3.0.8 — 2026-08-19

### Changed

- Home landing restyled in the spirit of a personal advocate site: oversized name, two CTAs, tool chips, card grids, navy bands
- Graphic mix of slate and `#2563EB` (hero mesh, stack chips, rounded cards) without copying another portfolio
- Wider layout, pill buttons, navy footer; contrast, skip link, and `prefers-reduced-motion` kept
- Home, About, and footer pull live GitHub profile data (name, bio, location, website, hireable, repo/follower counts, account year) and mix featured repos with recent public work

## 3.0.7 — 2026-08-19

### Changed

- SiteGround deploy locates the live `wp-content/themes/matthummel` folder over FTP instead of trusting a possibly wrong `SITEGROUND_FTP_REMOTE_DIR`
- If live PHP is still 8.2, Sage uploads to `matthummel-sage` (so the FSE site stays up) and the live FSE `theme.json` palette is updated to Sage blue-gray (`#2563EB` / slate)
- If live PHP is 8.3+, the FSE folder is renamed to `matthummel-fse-backup` and Sage is uploaded into `matthummel`

## 3.0.6 — 2026-08-19

### Changed

- Deployment docs: FTP remote dir must be the `matthummel` theme folder; live PHP is 8.2.33 and must be raised to 8.3 before Sage can activate
- Cloud Agent notes for adding WPVibe as an HTTP MCP on cursor.com/agents (plugin is installed but Not Connected)

## 3.0.5 — 2026-08-19

### Added

- Appearance → **Update Theme** (same as Ridges & Valleys): one click dispatches `.github/workflows/deploy.yml`, which builds Sage and FTP-uploads to SiteGround
- GitHub token field on that page and in Appearance → Customize → GitHub (`mh_gh_token`); optional `MH_GITHUB_TOKEN` in wp-config.php
- WP-CLI: `wp mh theme-update`

## 3.0.4 — 2026-08-19

### Changed

- SiteGround deploy cancels overlapping runs (`concurrency`)
- Keep the proven FTP-Deploy-Action (first full upload succeeded; later runs are incremental). Parallel lftp was rejected by SiteGround with 530.

## 3.0.3 — 2026-08-19

### Added

- Ridges-style **Page content (theme)** fields on Home, About, Now, Services, Contact, Code, Work, and Writing
- Repeaters for example sites, featured repos, snippets, and About place cards
- Footer sentence edited from the Home fields

### Changed

- Page copy is no longer hardcoded in Blade; templates read `\App\field()` with the same defaults
- Sample posts rewritten as real snippet notes (skip link + shortcode)
- Now page dated August 2026

## 3.0.2 — 2026-08-19

### Added

- Profile photo next to the site name in the header (circular crop)
- Larger photo on Home and About, beside the greeting
- Same photo on post bylines and the author bio
- Appearance → Customize → Profile photo to replace the bundled headshot

## 3.0.1 — 2026-08-19

Welcoming copy for visitors, new developers, and business owners. Sharing first; paid help is optional.

### Changed

- Home leads with hello, writing, snippets, and example sites
- Services, About, Contact, and post footers drop consultant pitch
- Extra beginner snippets on `/code/` (shortcode, CSS variables, Blade)

## 3.0.0 — 2026-08-19

Replace the Pressroot-era module theme with stock Sage 11.2.1 and a thin portfolio layer.

### Added

- Sage 11.2.1 (Blade, Tailwind v4, Vite, Acorn)
- Portfolio pages: Home, About, Work, Services, Code, Writing, Contact, Now
- Plugin-free contact form (`mh_contact`, nonce, honeypot)
- Cached GitHub user/repo helper and DEV.to feed
- Ridges & Valleys studio project list (filters on Work)
- One-time page/menu seed (`mh_portfolio_seeded_v2`); never deletes posts or categories
- Dark mode toggle (localStorage `mh-theme`)
- Skip link, 3px focus, `prefers-reduced-motion`
- GitHub Actions CI (build + Pint) and FTP deploy to SiteGround on `main`
- Cursor Sage docs assets (`.cursor/docs.json`, `docs/sage/`)
- Theme `.htaccess` to deny public `*.blade.php`

### Changed

- Visual system: Plus Jakarta Sans, cool gray canvas, `#2563EB` blue, ~65ch measure
- Header/footer socials as text links (no icon packs)
- Vite `base` set to `/wp-content/themes/matthummel/public/build/`
- Contact success redirect always returns to `/contact/`

### Removed

- Pressroot/Kadence-era PHP modules (theme options, pattern library, custom Gutenberg blocks)
- Bud, yarn.lock, Blade Icons, CPT project templates
- Consultant landing tropes: numbered 01–04 blocks, uppercase eyebrows, FAQ/process modules, tag pills, striped bands
- Core and remote WordPress block patterns

## 2.0.0

Prior Pressroot-based releases (see git history on older tags). Superseded by 3.0.0.
