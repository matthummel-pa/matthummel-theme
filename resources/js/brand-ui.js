/**
 * Brand UI (3.6.51): transparent-to-solid header and scroll reveals.
 * The theme switcher was removed in 3.66.0: the site is light only.
 */
function initHeaderScroll() {
  const header = document.querySelector('.site-header');
  if (!header) {
    return;
  }
  let ticking = false;
  // Publish the real header height so the sticky On-this-page bar sits exactly
  // under it. Re-measured whenever the header's box changes (fonts, wrap, zoom).
  // The header's own height must never depend on --header-h (see studio.css), or this
  // feeds back on itself. Write only when the value changes.
  let lastHeaderH = 0;
  const measure = () => {
    const h = Math.ceil(header.getBoundingClientRect().height);
    if (h > 0 && h !== lastHeaderH) {
      lastHeaderH = h;
      document.documentElement.style.setProperty('--header-h', `${h}px`);
    }
  };
  // Heroes are light since 3.68.0, so the header always wears its light (formerly "scrolled")
  // look. The class is also printed in the markup, so there is no flash before this runs.
  const update = () => {
    header.classList.add('is-scrolled');
    ticking = false;
  };
  measure();
  update();
  if ('ResizeObserver' in window) {
    new ResizeObserver(measure).observe(header);
  } else {
    window.addEventListener('resize', measure, { passive: true });
  }
  window.addEventListener('load', measure);
  if (document.fonts && document.fonts.ready) {
    document.fonts.ready.then(measure);
  }
  window.addEventListener('scroll', () => {
    if (!ticking) {
      window.requestAnimationFrame(update);
      ticking = true;
    }
  }, { passive: true });
}

/**
 * Mark section shells and card grids for the existing [data-reveal] observer
 * (initPresenceReveal in app.js). Grid children get a staggered delay.
 */
function initSectionReveal() {
  const sections = document.querySelectorAll(
    'main .pf-section > .container > *, main .h-band > .container > *, main .cta-band .cta-band-inner > *, main .h-close__inner > *, main .work-guide > .container > *'
  );
  sections.forEach((el) => {
    if (!el.hasAttribute('data-reveal') && !el.closest('[data-reveal]')) {
      el.setAttribute('data-reveal', '');
    }
  });

  const grids = document.querySelectorAll(
    '.about-services, .h-project-grid, .work-grid, .code-repos-grid, .h-process__grid, .resources-list, .uses-list, .h-journal-list, .post-grid, .about-approach, .about-openwork__types, .h-fit__grid, .h-glance__facts, .code-pulse, .resume-timeline, .ty-browse-grid, .code-skills-grid, .h-faq__list'
  );
  grids.forEach((grid) => {
    Array.from(grid.children).forEach((child, i) => {
      if (child.hasAttribute('data-reveal')) {
        return;
      }
      child.setAttribute('data-reveal', '');
      child.setAttribute('data-reveal-delay', String(Math.min(i, 6)));
    });
  });
}

/**
 * Safety net for the reveal observer: anything already above or inside the
 * viewport (anchor jumps, back/forward cache, hidden tabs) is shown without
 * waiting to intersect, and nothing stays hidden longer than a moment.
 */
function initRevealFallback() {
  const show = () => {
    document.querySelectorAll('[data-reveal]:not(.is-in)').forEach((el) => {
      const r = el.getBoundingClientRect();
      if (r.bottom < 0 || r.top < window.innerHeight * 1.15) {
        el.classList.add('is-in');
      }
    });
  };
  window.setTimeout(show, 900);
  window.addEventListener('hashchange', () => window.setTimeout(show, 250));
  window.addEventListener('pageshow', (e) => {
    if (e.persisted) {
      window.setTimeout(show, 250);
    }
  });
  document.addEventListener('visibilitychange', () => {
    if (!document.hidden) {
      window.setTimeout(show, 250);
    }
  });
}

export function initBrandUi() {
  initHeaderScroll();
  initSectionReveal();
  initRevealFallback();
}
