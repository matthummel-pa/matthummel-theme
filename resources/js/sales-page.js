import { trackEvent } from './track.js'

/**
 * Cobble & Candle sales page (template-cc-page): measurement for core blocks, which can't carry data attributes in the editor.
 * Buttons get the same data-track attributes the theme's own buttons have, and the first play of the video sends cc_video_play.
 */
export function initSalesPage() {
  const page = document.querySelector('.mh-sales-page')
  if (!page) return

  page.querySelectorAll('.mh-block-hero .wp-block-buttons a, .cta-band .wp-block-buttons a').forEach((link) => {
    const place = link.closest('.mh-block-hero') ? 'hero' : 'closing_band'
    const isDemo = link.hostname === 'cobbleandcandle.matthummel.com'
    link.dataset.track = isDemo ? 'demo_view' : 'cta_click'
    link.dataset.trackCategory = place
    link.dataset.theme = 'cobble_and_candle'
    if (isDemo) link.dataset.themeName = 'cobble_and_candle'
    link.dataset.ctaText = link.textContent.trim()
    link.dataset.ctaLocation = `sales_page_${place}`
  })

  page.querySelector('.wp-block-video video')?.addEventListener('play', () => trackEvent('cc_video_play', {}), { once: true })
}
