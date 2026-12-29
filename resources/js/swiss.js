// Footer grid overlay and the UTC clock in the ticker.
export function initSwiss() {
  const clock = document.querySelector('[data-sw-clock]');
  if (clock) {
    const tick = () => { clock.textContent = `${new Date().toISOString().slice(11, 16)} UTC`; };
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
