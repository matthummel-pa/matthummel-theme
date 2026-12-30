---
paths:
  - "docs/posts/**"
  - ".claude/skills/new-blog-post/**"
  - ".claude/skills/post-graphics/**"
---

# Journal post layout and graphics (this repo)

Matt's direction (9 Dec 2026): a Journal post should read like an easy infographic, not a wall of text, and keep every SEO factor intact. This file owns the visual shape of a post. Direction stays in `journal-editorial.md`, voice in `content.md`, and the build steps in the `post-graphics` skill.

## The rule that keeps SEO intact

A graphic never replaces text. Everything a card says is also in the post as a real heading, list, table, or paragraph, so search engines, AI answer tools, and screen readers get the same content. The card is the fast version; the HTML is the complete one.

## What every post gets

- **One featured image**, Swiss style (navy on white), 1600×840. It becomes the hero image and `og:image`.
- **At least two in-post cards**, light style, 1600px wide. Aim for one per major H2, and no more than one per H2.
- **An "At a glance" bullet list** near the top of any post over about 800 words.
- **One call to action**: a single `Say hello` link to `/contact/` at the end of the body. The post template adds no second one.

## Section shape

1. H2 written as the reader's question or task.
2. One or two sentences that answer it.
3. The card, when the section has one.
4. The same content as a numbered list, bullet list, or table.
5. Detail, kept to paragraphs of one to three sentences.

Break any list over six items into H3 groups. Use a table for comparisons.

## Card types

| Card | Use it for |
| --- | --- |
| Steps | An ordered process, up to eight numbered boxes |
| Checklist | Things to tick off, in one or two columns |
| Flow | A short sequence with arrows, up to four boxes |
| Diagram | "This goes to that", with included and not-included lists |
| Number tiles | Three or six figures from a named source |
| Columns | Grouped items, such as removed, deprecated, new |

## Look

- **Featured (Swiss, 30 Dec 2026):** the site's look from `design-quiet.md` ("Second pass: Swiss scale"). It replaces the dark gradient style.
  - White background with a hairline edge, so it holds its shape on a white page.
  - Top row: `MATT HUMMEL` in solid navy on the left, the category in mono brackets (`[ TOOLBOX ]`) on the right, hairline under both.
  - Left: mono eyebrow with no rule in front, then a very large Inter 800 headline in solid navy, flush left, no trailing punctuation. One key phrase gets the lime rule under it.
  - Right, optional: up to three numbered rows (`01 /`) split by hairlines. No cards.
  - Bottom: a solid navy bar with `matthummel.com` in white mono.
  - Colors: navy `#0a192f`, white, muted `#586271`, rule `#dadde0`, lime `#b6ff00`. Lime is only the rule under the phrase, never text or a fill.
  - Never: gradients, glows, dot grids, shadows, tints, rounded corners, pills, or a dark background.
  - The post list shows thumbnails in grayscale until hover, so the image must work without color.
  - Leave old featured images alone unless Matt asks to redo them.
- **In-post (light):** `#f4f7fb` background, white cards with a `#d5dde8` border, accent `#1d5fd6`, mono eyebrow, Inter 900 heading with the key words in the accent color, a source line bottom left, and the wordmark bottom right.
- Fonts are Inter and IBM Plex Sans and Mono from `resources/fonts/`. Colors come from the values listed here. No other hex values.
- No third-party logos or marks. Use text labels.

## Facts, alt text, files

- Every number and name on a card comes from the post. Name the source in the card's footer line.
- Never put a result on a card that Matt did not supply.
- Alt text states what the card says, in plain sentences, in about 250 characters or fewer.
- Each card gets a one-line caption.
- WebP, quality 88, under 60 KB. Name files `post-slug-topic.webp`; the featured image is `post-slug-featured.webp`.
- Use the core Image block. No Custom HTML blocks.

## Done when

- The post has a featured image and at least two cards, each with alt text and a caption.
- Every card's content also appears as text in the post.
- The body has exactly one link to `/contact/`.
- The focus keyword is still in the title, slug, first 100 words, one H2, and the meta description.

## Post design is global

Never style a post with inline block settings (border, colour, padding, button colours). The theme does it: the first paragraph is the answer box, so start every post with a plain Paragraph. How-to steps are a Group with the **Step** style (`is-style-step`) around an H3 and its text. Buttons stay on the default style.
