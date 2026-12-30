// Footer grid overlay and the Eastern Time clock in the ticker.
export function initSwiss() {
  const clock = document.querySelector('[data-sw-clock]');
  if (clock) {
    // Replies are promised in Eastern Time, so show that and not the visitor's zone.
    const format = new Intl.DateTimeFormat('en-US', {
      timeZone: 'America/New_York',
      hour: 'numeric',
      minute: '2-digit',
    });
    const tick = () => { clock.textContent = `${format.format(new Date())} ET`; };
    tick();
    window.setInterval(tick, 30000);
  }

  const toggle = document.querySelector('[data-sw-grid]');
  if (!toggle) return;

  const grid = document.createElement('div');
  grid.className = 'sw-grid';
  grid.hidden = true;
  grid.setAttribute('aria-hidden', 'true');
  grid.innerHTML = '<i></i>'.repeat(12);
  document.body.append(grid);
  toggle.hidden = false;

  toggle.addEventListener('click', () => {
    grid.hidden = !grid.hidden;
    toggle.setAttribute('aria-pressed', String(!grid.hidden));
    toggle.textContent = grid.hidden ? toggle.dataset.show : toggle.dataset.hide;
  });
}
