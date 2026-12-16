/**
 * Journal topics dropdown in the desktop header.
 * Hover (mouse) or the chevron button (touch, keyboard) opens it; Escape, a click
 * outside, or focus leaving closes it. The panel is fixed under the header, so its
 * top is measured on open.
 */
export function initJournalMenu() {
  const item = document.querySelector('.header-nav-list .menu-item-has-mega')
  if (!item) return
  const toggle = item.querySelector('.mh-mega__toggle')
  const panel = item.querySelector('.mh-mega')
  const header = document.querySelector('#site-header')
  if (!toggle || !panel || !header) return

  let timer = 0
  const set = (open) => {
    window.clearTimeout(timer)
    if (open) panel.style.setProperty('--mh-mega-top', `${header.getBoundingClientRect().bottom}px`)
    item.classList.toggle('is-open', open)
    toggle.setAttribute('aria-expanded', String(open))
  }
  const later = (open) => {
    window.clearTimeout(timer)
    timer = window.setTimeout(() => set(open), open ? 60 : 160)
  }

  toggle.addEventListener('click', () => set(!item.classList.contains('is-open')))
  item.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') later(true) })
  item.addEventListener('pointerleave', (e) => { if (e.pointerType === 'mouse') later(false) })
  item.addEventListener('focusout', (e) => { if (!item.contains(e.relatedTarget)) set(false) })
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && item.classList.contains('is-open')) {
      set(false)
      toggle.focus()
    }
  })
  document.addEventListener('pointerdown', (e) => { if (!item.contains(e.target)) set(false) })
  window.addEventListener('scroll', () => { if (item.classList.contains('is-open')) set(false) }, { passive: true })
}
