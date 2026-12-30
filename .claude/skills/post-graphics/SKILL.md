---
name: post-graphics
description: Build the featured image and in-post infographic cards for a Journal post on matthummel.com. Use when Matt asks for post graphics, a featured image, or to make a post more visual.
---

# Post graphics

Rules for what a post needs and how cards look: `.claude/rules/journal-graphics.md`. This skill is the build.

## Steps

1. Read the finished post. List the facts each card will show. If a fact is not in the post, it does not go on a card.
2. Copy `example.mjs` to a scratch file outside the repo and point its import at this folder's `lib.mjs`. Define one featured graphic and at least two cards with the helpers from `lib.mjs`.
3. Render: `node /path/to/your-spec.mjs /path/to/out`. It writes one PNG per graphic. Playwright with Chromium must be installed where you run it.
4. Look at every PNG. Fix overflow, wrapping, and contrast before going on. View the featured image at about 400px wide too: the headline must still read.
5. Convert to WebP at quality 88. Each file should be under 60 KB.
6. Upload to the media library, set alt text, set the featured image, and insert each card with the core Image block plus a caption.
7. Keep the post a draft. Setting a featured image through some connectors can publish a draft, so send `status: draft` with the update and check the status after.

## Helpers in `lib.mjs`

- `featured({ chip, eyebrow, title, sub, right })`: the featured image, in the Swiss look. Wrap one key phrase in `<mark>` for the lime rule. `sub` and `right` are optional. Long headlines step down in size, and the render stops with an error if the text cannot fit.
- `list(label, items)`: up to three numbered hairline rows for `right`.
- `light({ eyebrow, title, body, source })`: an in-post card. Wrap accent words in `<em>`.
- `steps(items)`, `flow(items)`, `tiles(items)`, `checklist(tag, items)`, `columns(cols)`, `note(text)`: in-post cards only.
- `render(graphics, outDir)`: writes the PNGs.

Do not commit rendered images or spec files to this repo. The media library is where they live.
