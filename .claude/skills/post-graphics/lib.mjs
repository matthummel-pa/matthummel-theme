// Journal post graphics: featured image (dark) and in-post cards (light).
// Rules: .claude/rules/journal-graphics.md. Usage: see SKILL.md and example.mjs.
import { mkdirSync, writeFileSync } from 'node:fs'
import { createRequire } from 'node:module'
import { dirname, resolve } from 'node:path'
import { fileURLToPath } from 'node:url'

const here = dirname(fileURLToPath(import.meta.url))
const fontDir = resolve(here, '../../../resources/fonts')
const font = (file) => `file://${resolve(fontDir, file)}`

const css = `
@font-face{font-family:Inter;font-weight:100 900;src:url(${font('inter/inter-latin-wght-normal.woff2')})}
@font-face{font-family:Plex;font-weight:100 700;src:url(${font('ibm-plex/ibm-plex-sans-latin-wght-normal.woff2')})}
@font-face{font-family:Mono;font-weight:400;src:url(${font('ibm-plex/ibm-plex-mono-latin-400-normal.woff2')})}
@font-face{font-family:Mono;font-weight:500;src:url(${font('ibm-plex/ibm-plex-mono-latin-500-normal.woff2')})}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:Plex,sans-serif;-webkit-font-smoothing:antialiased}
.g{background:linear-gradient(90deg,#3b82f6 0%,#22d3ee 52%,#a3e635 100%);-webkit-background-clip:text;background-clip:text;color:transparent}
.dark{width:1600px;height:840px;position:relative;overflow:hidden;background:linear-gradient(135deg,#081a36 0%,#061226 55%,#040b18 100%);color:#f1f5fb}
.dark .orb{position:absolute;border-radius:50%;filter:blur(90px);mix-blend-mode:screen}
.dark .dots{position:absolute;inset:0;background-image:radial-gradient(rgba(103,232,249,.22) 1.6px,transparent 1.7px);background-size:34px 34px;-webkit-mask-image:radial-gradient(ellipse at 50% 45%,#000 0%,transparent 72%)}
.dark .vig{position:absolute;inset:0;background:radial-gradient(ellipse at center,transparent 45%,rgba(2,6,14,.62) 100%)}
.brand{position:absolute;left:72px;top:52px;font:900 26px Inter;letter-spacing:.06em}
.chip{position:absolute;right:72px;top:48px;font:500 18px Mono;letter-spacing:.16em;color:#7d8fb0;text-transform:uppercase;border:1.5px solid #1c3358;border-radius:999px;padding:10px 20px}
.left{position:absolute;left:72px;top:210px;width:760px}
.eyebrow{font:500 19px Mono;letter-spacing:.2em;color:#22d3ee;text-transform:uppercase;display:flex;align-items:center;gap:16px;margin-bottom:30px;white-space:nowrap}
.eyebrow:before{content:"";width:46px;height:3px;border-radius:2px;background:linear-gradient(90deg,#3b82f6,#22d3ee,#a3e635)}
.dark h1{font:900 88px/1.0 Inter;letter-spacing:-.04em}
.sub{font:400 29px/1.45 Plex;color:#b7c6dc;margin-top:30px}
.right{position:absolute;right:72px;top:190px;width:600px}
.card{background:linear-gradient(180deg,rgba(14,33,64,.82),rgba(8,21,39,.82));border:1.5px solid #1c3358;border-radius:20px;padding:30px 32px;box-shadow:inset 0 1px 0 rgba(103,232,249,.08),0 30px 60px rgba(0,0,0,.45)}
.card.glow{border-color:rgba(34,211,238,.35);box-shadow:inset 0 1px 0 rgba(103,232,249,.08),0 30px 60px rgba(0,0,0,.45),0 0 60px rgba(59,130,246,.25)}
.card+.card{margin-top:22px}
.vcard{background:#fff;border:1.5px solid #d5dde8;border-radius:20px;padding:30px 32px;box-shadow:0 1px 2px rgba(15,22,35,.04),0 30px 60px rgba(0,0,0,.45)}
.vcard .lab{color:#1d5fd6}
.vcard .row b{color:#0f1623}.vcard .row span{color:#3b4a63}
.vcard .wn{border-color:#e3b341;background:#fff8e6}.vcard .wn svg{stroke:#8a5a00}
.vcard+.vcard{margin-top:22px}
.vtags{display:flex;flex-wrap:wrap;gap:12px;margin-top:34px}
.vtag{font:500 17px Mono;letter-spacing:.16em;text-transform:uppercase;padding:8px 16px;border-radius:999px;background:#e3ecfb;color:#1d5fd6}
.vtag.g2{background:#e4f5cf;color:#3d6b00}
.lab{font:500 16px Mono;letter-spacing:.18em;text-transform:uppercase;color:#7d8fb0;margin-bottom:12px}
.row{display:flex;gap:18px;align-items:flex-start}.row+.row{margin-top:20px}
.ck{flex:none;width:36px;height:36px;border-radius:10px;background:linear-gradient(180deg,#c3f05a,#a3e635);display:grid;place-items:center;margin-top:2px}
.ck svg{width:22px;height:22px;stroke:#0a1a33;stroke-width:3;fill:none;stroke-linecap:round;stroke-linejoin:round}
.wn{background:none;border:2px solid #fbbf24}.wn svg{stroke:#fbbf24}
.row b{font:700 26px/1.2 Inter;letter-spacing:-.01em;color:#fff}.row span{display:block;font:400 20px/1.35 Plex;color:#b7c6dc;margin-top:3px}
.pills{display:flex;flex-wrap:wrap;gap:14px}
.pill{border:1.5px solid #1c3358;border-radius:999px;padding:13px 22px;font:700 23px Inter;color:#f1f5fb;background:rgba(8,21,39,.6)}
.pill.m{font:500 21px Mono;color:#67e8f9}
.bar{position:absolute;left:0;bottom:0;height:6px;width:100%;background:linear-gradient(90deg,#3b82f6,#22d3ee,#a3e635)}
.url{position:absolute;left:72px;bottom:44px;font:500 19px Mono;color:#7d8fb0;letter-spacing:.08em}
.light{width:1600px;background:#f4f7fb;color:#0f1623;padding:64px 72px 56px;position:relative}
.light .eyebrow{color:#1d5fd6;margin-bottom:18px}
.light h2{font:900 56px/1.05 Inter;letter-spacing:-.035em;margin-bottom:40px}
.light h2 em{font-style:normal;color:#1d5fd6}
.lc{background:#fff;border:1.5px solid #d5dde8;border-radius:20px;padding:30px}
.foot{margin-top:34px;display:flex;justify-content:space-between;align-items:center;font:500 18px Mono;color:#5a6a85;letter-spacing:.06em}
.foot b{font:900 18px Inter;letter-spacing:.06em;color:#1d5fd6}
.steps{display:grid;grid-template-columns:repeat(4,1fr);gap:22px}
.step .n{font:900 54px/1 Inter;color:transparent;-webkit-text-stroke:2.5px #1d5fd6;margin-bottom:14px}
.step b{display:block;font:800 27px/1.15 Inter;letter-spacing:-.02em}
.step p{font:400 21px/1.4 Plex;color:#3b4a63;margin-top:8px}
.cols{display:grid;gap:26px}
.li{display:flex;gap:16px;align-items:flex-start;font:500 25px/1.3 Plex}.li+.li{margin-top:16px}
.bx{flex:none;width:30px;height:30px;border-radius:8px;border:2.5px solid #1d5fd6;margin-top:2px}
.tag{display:inline-block;font:500 17px Mono;letter-spacing:.16em;text-transform:uppercase;padding:7px 14px;border-radius:999px;margin-bottom:20px}
.t-blue{background:#e3ecfb;color:#1d5fd6}.t-green{background:#e4f5cf;color:#3d6b00}.t-amber{background:#fdf0cf;color:#8a5a00}.t-gray{background:#e8edf4;color:#3b4a63}
.flow{display:flex;align-items:stretch}
.flow .lc{flex:1}.arrow{flex:none;width:64px;display:grid;place-items:center}
.arrow svg{width:44px;height:44px;stroke:#1d5fd6;stroke-width:3;fill:none;stroke-linecap:round;stroke-linejoin:round}
.note{margin-top:26px;border:1.5px solid #e3b341;background:#fff8e6;border-radius:16px;padding:20px 26px;font:500 23px/1.4 Plex;color:#5c4300}
.tiles{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
.tile .v{font:900 68px/1 Inter;letter-spacing:-.04em;color:#1d5fd6}
.tile .k{font:500 23px/1.35 Plex;color:#3b4a63;margin-top:12px}
code{font:500 22px Mono;color:#0f1623;background:#eef2f8;border-radius:6px;padding:2px 8px}
.cl{font:400 22px/1.45 Plex;color:#3b4a63}.cl+.cl{margin-top:14px}
`

const check = '<svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>'
const warn = '<svg viewBox="0 0 24 24"><path d="M12 6v8M12 18v.5"/></svg>'
const arrow = '<div class="arrow"><svg viewBox="0 0 24 24"><path d="M4 12h15M13 6l6 6-6 6"/></svg></div>'

/** Featured image, 1200x630 on export. `right` is HTML built from vcard() (Vince white card), card(), row(), pills(). `tags`: optional mono tag pills, up to 3, shown under the subline. */
export function dark({ chip, eyebrow, title, sub, right, tags = [] }) {
  const tagHtml = tags.length ? `<div class="vtags">${tags.map((t, i) => `<span class="vtag${i === tags.length - 1 && tags.length > 1 ? ' g2' : ''}">${t}</span>`).join('')}</div>` : ''
  return `<div class="dark" id="shot">
<div class="orb" style="width:620px;height:620px;left:-140px;top:-180px;background:#3b82f6;opacity:.30"></div>
<div class="orb" style="width:520px;height:520px;right:120px;top:-200px;background:#22d3ee;opacity:.20"></div>
<div class="orb" style="width:460px;height:460px;right:-120px;bottom:-200px;background:#a3e635;opacity:.10"></div>
<div class="orb" style="width:520px;height:520px;left:420px;bottom:-320px;background:#3b82f6;opacity:.18"></div>
<div class="dots"></div><div class="vig"></div>
<div class="brand g">MATT HUMMEL</div><div class="chip">${chip}</div>
<div class="left"><div class="eyebrow">${eyebrow}</div><h1>${title}</h1><div class="sub">${sub}</div>${tagHtml}</div>
<div class="right">${right}</div><div class="url">matthummel.com</div><div class="bar"></div></div>`
}

/** In-post card. `body` is HTML built from steps(), flow(), tiles(), checklist(), columns(), note(). */
export function light({ eyebrow, title, body, source }) {
  return `<div class="light" id="shot"><div class="eyebrow">${eyebrow}</div><h2>${title}</h2>${body}
<div class="foot"><span>${source}</span><b>MATT HUMMEL</b></div></div>`
}

/** Vince card for the featured image: white, 1.5px #d5dde8 line, 20px radius. Use row() inside. */
export function vcard(html) {
  return `<div class="vcard">${html}</div>`
}

export function card(html, glow = false) {
  return `<div class="card${glow ? ' glow' : ''}">${html}</div>`
}

/** kind: "ok" (lime check) or "warn" (amber). */
export function row(kind, title, sub) {
  return `<div class="row"><div class="ck${kind === 'warn' ? ' wn' : ''}">${kind === 'warn' ? warn : check}</div><div><b>${title}</b><span>${sub}</span></div></div>`
}

/** items: strings, or [text, "mono"] for a monospace pill. */
export function pills(items) {
  return `<div class="pills">${items.map((item) => Array.isArray(item) ? `<span class="pill m">${item[0]}</span>` : `<span class="pill">${item}</span>`).join('')}</div>`
}

function box(number, title, text) {
  return `<div class="lc step"><div class="n">${number}</div><b>${title}</b><p>${text}</p></div>`
}

/** items: [title, text][]. Numbered grid, four per row. */
export function steps(items) {
  return `<div class="steps">${items.map(([title, text], index) => box(index + 1, title, text)).join('')}</div>`
}

/** items: [title, text][]. One row of numbered boxes joined by arrows. Four at most. */
export function flow(items) {
  return `<div class="flow">${items.map(([title, text], index) => box(index + 1, title, text)).join(arrow)}</div>`
}

/** items: [value, label][]. Three per row. */
export function tiles(items) {
  return `<div class="tiles">${items.map(([value, label]) => `<div class="lc tile"><div class="v">${value}</div><div class="k">${label}</div></div>`).join('')}</div>`
}

/** tag: [label, "blue" | "green" | "amber" | "gray"]. */
export function checklist(tag, items) {
  return `<div class="lc"><span class="tag t-${tag[1]}">${tag[0]}</span>${items.map((text) => `<div class="li"><div class="bx"></div><div>${text}</div></div>`).join('')}</div>`
}

/** cols: HTML strings, usually from checklist(). */
export function columns(cols) {
  return `<div class="cols" style="grid-template-columns:repeat(${cols.length},1fr)">${cols.join('')}</div>`
}

export function note(text) {
  return `<div class="note">${text}</div>`
}

/** graphics: { "file-name": html }. Writes one PNG per entry into outDir. */
export async function render(graphics, outDir) {
  // require() so a globally installed Playwright (NODE_PATH) resolves; ESM import ignores NODE_PATH.
  const { chromium } = createRequire(import.meta.url)('playwright')
  mkdirSync(outDir, { recursive: true })
  const browser = await chromium.launch({ args: ['--allow-file-access-from-files'] })
  const page = await browser.newPage({ viewport: { width: 1600, height: 1200 } })
  // Featured images (.dark, 1600x840 design) export at 1200x630, the standard Open Graph size.
  const small = await browser.newPage({ viewport: { width: 1600, height: 1200 }, deviceScaleFactor: 0.75 })
  for (const [name, html] of Object.entries(graphics)) {
    const file = resolve(outDir, `${name}.html`)
    writeFileSync(file, `<!doctype html><meta charset="utf-8"><style>${css}</style>${html}`)
    const target = html.includes('class="dark"') ? small : page
    await target.goto(`file://${file}`)
    await target.evaluate(() => document.fonts.ready)
    await target.locator('#shot').screenshot({ path: resolve(outDir, `${name}.png`) })
  }
  await browser.close()
}
