# Handoff: design A ("Quiet, one loud accent")

Branch: `feat/quiet-design-a`. Started 29 Dec 2026. The theme code is built (quiet.css, quiet-pages.css); live content is unchanged.

## Request

1. Apply design A to the current pages on matthummel.com by updating this theme.
2. Update page content structure where needed, following the trends below.

## Design A

Visual reference: `docs/design/home-a-mockup.html` (design-canvas source for the Home page; images will not load outside the canvas).
Canvas: https://claude.ai/artifact/PSsn8gS6sdZdsfBuzJumVm

- White page, max width about 1120px, generous space, thin `#d5dde8` rules.
- Inter 800 headings, solid `#0a1222`, -0.035em tracking. No gradient headline text.
- IBM Plex Sans body, IBM Plex Mono eyebrows. Links `#1650b8`.
- One loud accent, lime `#a3e635`: primary button fill with navy text, and a marker under key words in a page H1. Never lime text on white.
- Thin solid blue `#1d5fd6` scroll progress bar. Flat images and cards, 12px radius.
- Services as hairline rows, not boxed cards.
- Light only.

This differs from the brand guide, which uses gradient headlines and buttons. Matt chose A.

## Trends to follow

- AI-ready structure: semantic HTML, one H1, ordered H2/H3, key text and FAQ answers in the server-rendered HTML, a direct answer near the top of each page.
- Native motion: CSS scroll-driven animations inside `@supports (animation-timeline: view())`, off for reduced motion, no scroll hijacking.
- Accessibility: WCAG 2.1 AA, skip link, visible focus. Mobile Core Web Vitals 90+.
- WebMCP is experimental; leave it out.

## Suggested approach

- Add `resources/css/quiet.css`, imported last in `resources/css/app.css` (after `labs-refresh.css`, whose rules use `html:root body` and often `!important`). This keeps the change easy to revert.
- Audit each published page for H1 count, heading order and an answer-first intro before changing copy.
- Copy is block content in WordPress (`.claude/rules/content.md`). Show Matt proposed edits before changing live pages.
- Run `vendor/bin/pint`, `composer analyse`, `python3 .github/scripts/wp-review`, `npm run build`. Open a PR; do not merge or install without Matt's yes.

## Open points

- Mockup left out the Home hero drawing and journal thumbnails. Confirm with Matt before removing either from the live site.
- Mockup nav and footer links are placeholders.
- Core Web Vitals, contrast and phone widths are untested.
