---
paths:
  - "resources/views/**"
  - "resources/css/**"
  - "resources/blocks/**"
  - "resources/js/**"
---

# Design: quiet, one loud accent (this repo)

Matt picked this direction (design A) on 29 Dec 2026. It replaces the gradient headings and buttons, the "Vince treatment" and the labs look wherever they differ. Visual reference for Home: `docs/design/home-a-mockup.html`. Rollout notes: `docs/design/quiet-a-handoff.md`.

**Status:** built in `resources/css/quiet.css` (tokens, components, Home) and `resources/css/quiet-pages.css` (inner-page layouts from the A boards), imported last in `app.css`. Older stylesheets still load underneath. The closing CTA band is the one navy block.

## Second pass: Swiss scale (29 Dec 2026)

`resources/css/swiss.css` loads last and **overrides the tokens and component notes below** where they differ.

- Navy `#0a192f` on white only. Secondary text is navy at 68%. No tints, fills, shadows, gradients or rounded corners. Rules are 0.5px navy at 15%.
- Lime `#b6ff00` is for signals only: status dot, active nav square, button hover text, the arrow hover, and one rule under a headline keyword. Never a button, banner or card fill. It fails contrast on white, so it never carries meaning alone.
- Display headings: 800, -0.045em, up to 8.5rem (8rem for product names, 4.5rem for posts).
- From 1100px: a left track with sticky section numbers (`01 /`).
- Buttons are square navy or outlined. Hover takes 100ms.
- Product images are monochrome until hover, only on devices that can hover, with a `FIG. 01 / NAME / YEAR` caption.
- Ticker (`partials/ticker.blade.php`) and grid toggle (`resources/js/swiss.js`). Real facts only.

## Tokens

| Use | Value |
| --- | --- |
| Page | `#ffffff` |
| Alternate panel | `#f4f7fb` |
| Headings and text | `#0a1222` |
| Secondary / muted text | `#1f2b40` / `#36435a` |
| Hairline | `#d5dde8` |
| Links and focus | `#1650b8` |
| Scroll progress bar | `#1d5fd6` |
| The one accent | lime `#a3e635` |

## Rules

- **Accent:** lime is only the primary button fill (navy text) and a marker under key words in a page H1. Never lime text on a light background. No second accent.
- **Type:** Inter 800 headings, solid ink, about -0.035em. IBM Plex Sans body. IBM Plex Mono eyebrows, no gradient rule in front.
- **Layout:** content about 1120px wide, generous space, hairline section dividers. Services are two-column hairline rows; the journal is a plain list.
- **Surfaces:** flat. 12px radius on images and cards. No gradient rings, glows or heavy shadows.
- **Buttons:** primary is lime with navy text; secondary is an outline. At least 48px tall.
- **Motion:** CSS scroll-driven animations only, inside `@supports (animation-timeline: view())` and `prefers-reduced-motion: no-preference`. Content must be visible without them. No scroll hijacking, no animation libraries.
- **Structure:** one H1, ordered H2 and H3, key text and FAQ answers in server-rendered HTML, a direct answer near the top of each page.
- **Unchanged:** light only, WCAG 2.1 AA, 90+ mobile Core Web Vitals, copy in blocks (`content.md`).
- **Journal featured images** use the Swiss look too; layout is in `journal-graphics.md`.
- **Not covered:** in-post Journal cards (`journal-graphics.md`) and email (`mailchimp.md`) keep their own styles.
