// Journal post graphics: featured image (Swiss: navy on white) and in-post cards (light).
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
.eyebrow{font:500 19px Mono;letter-spacing:.2em;color:#22d3ee;text-transform:uppercase;display:flex;align-items:center;gap:16px;margin-bottom:30px;white-space:nowrap}
.eyebrow:before{content:"";width:46px;height:3px;border-radius:2px;background:linear-gradient(90deg,#3b82f6,#22d3ee,#a3e635)}
.featured{--navy:#0a192f;--muted:#586271;--rule:#dadde0;--lime:#b6ff00;width:1600px;height:840px;position:relative;overflow:hidden;background:#fff;color:var(--navy);border:2px solid var(--rule);border-bottom:0}
.featured .top{position:absolute;left:70px;right:70px;top:0;height:104px;display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid var(--rule)}
.featured .brand{font:800 28px Inter;letter-spacing:.02em}
.featured .chip{font:500 22px Mono;letter-spacing:.12em;text-transform:uppercase}
.featured .main{position:absolute;left:70px;right:70px;top:104px;bottom:72px;display:grid;grid-template-columns:minmax(0,1fr) 500px;column-gap:72px;align-items:center}
.featured .main.solo{grid-template-columns:minmax(0,1fr)}
.featured .kick{font:500 22px Mono;letter-spacing:.12em;text-transform:uppercase;color:var(--muted);margin-bottom:28px}
.featured h1{font:800 124px/.98 Inter;letter-spacing:-.045em}
.featured h1 mark{background:none;color:inherit;text-decoration:underline;text-decoration-color:var(--lime);text-decoration-thickness:.075em;text-underline-offset:.09em;text-decoration-skip-ink:none}
.featured .sub{font:400 32px/1.4 Plex;color:var(--muted);margin-top:34px;max-width:24em}
.featured .lab{font:500 20px Mono;letter-spacing:.12em;text-transform:uppercase;color:var(--muted);padding-bottom:18px;border-bottom:3px solid var(--navy)}
.featured .item{display:grid;grid-template-columns:76px 1fr;padding:24px 0;border-bottom:2px solid var(--rule)}
.featured .item i{font:500 22px/34px Mono;font-style:normal;color:var(--muted)}
.featured .item b{display:block;font:700 28px/34px Inter;letter-spacing:-.02em}
.featured .item span{display:block;font:400 23px/1.35 Plex;color:var(--muted);margin-top:4px}
.featured .bar{position:absolute;left:-2px;right:-2px;bottom:0;height:72px;background:var(--navy);color:#fff;display:flex;align-items:center;padding:0 72px;font:500 22px Mono;letter-spacing:.06em}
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

const arrow = '<div class="arrow"><svg viewBox="0 0 24 24"><path d="M4 12h15M13 6l6 6-6 6"/></svg></div>'

/**
 * Featured image, 1600x840. Wrap one key phrase of `title` in <mark> for the lime rule.
 * `right` is optional HTML from list(). Without it the headline takes the full width.
 */
export function featured({ chip, eyebrow, title, sub = '', right = '' }) {
  return `<div class="featured" id="shot">
<div class="top"><div class="brand">MATT HUMMEL</div><div class="chip">[ ${chip} ]</div></div>
<div class="main${right ? '' : ' solo'}"><div class="copy"><div class="kick">${eyebrow}</div><h1>${title}</h1>${sub ? `<div class="sub">${sub}</div>` : ''}</div>${right ? `<div class="side">${right}</div>` : ''}</div>
<div class="bar">matthummel.com</div></div>`
}

/** Numbered hairline rows for the featured image. items: [title, text?][]. Three at most. */
export function list(label, items) {
  if (items.length > 3) throw new Error('list(): three rows at most on a featured image')
  return `<div class="lab">${label}</div>${items.map(([title, text], index) => `<div class="item"><i>0${index + 1} /</i><div><b>${title}</b>${text ? `<span>${text}</span>` : ''}</div></div>`).join('')}`
}

/** In-post card. `body` is HTML built from steps(), flow(), tiles(), checklist(), columns(), note(). */
export function light({ eyebrow, title, body, source }) {
  return `<div class="light" id="shot"><div class="eyebrow">${eyebrow}</div><h2>${title}</h2>${body}
<div class="foot"><span>${source}</span><b>MATT HUMMEL</b></div></div>`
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
  for (const [name, html] of Object.entries(graphics)) {
    const file = resolve(outDir, `${name}.html`)
    writeFileSync(file, `<!doctype html><meta charset="utf-8"><style>${css}</style>${html}`)
    await page.goto(`file://${file}`)
    await page.evaluate(() => document.fonts.ready)
    // Step a long featured headline down until it fits. Below 72px it is too small for a thumbnail.
    const fits = await page.evaluate(() => {
      const main = document.querySelector('.featured .main')
      if (!main) return true
      const h1 = main.querySelector('h1')
      const ok = () => h1.scrollWidth <= h1.clientWidth && [...main.children].every((el) => el.offsetHeight <= main.clientHeight - 64)
      for (let size = 124; size >= 72; size -= 4) {
        h1.style.fontSize = `${size}px`
        if (ok()) return true
      }
      return false
    })
    if (!fits) throw new Error(`${name}: text does not fit. Shorten the headline, subline, or rows.`)
    await page.locator('#shot').screenshot({ path: resolve(outDir, `${name}.png`) })
  }
  await browser.close()
}
