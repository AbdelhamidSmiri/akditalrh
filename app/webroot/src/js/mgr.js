// MGR front-end bundle. Edit here, then `npm run build:js` → app/webroot/dist/mgr.min.js
import Alpine from 'alpinejs';
import htmx from 'htmx.org';

window.Alpine = Alpine;
window.htmx = htmx;

const reduceMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ---------- Theme: system by default, user can pin light/dark ---------- */
const THEME_KEY = 'mgr-theme';
function applyTheme(value) {
  const root = document.documentElement;
  if (value === 'light' || value === 'dark') root.setAttribute('data-theme', value);
  else root.removeAttribute('data-theme');
  document.querySelectorAll('[data-theme-set]').forEach((b) => {
    b.setAttribute('aria-pressed', String((b.dataset.themeSet || 'system') === (value || 'system')));
  });
  const meta = document.querySelector('meta[name="theme-color"]');
  if (meta) {
    const dark = value === 'dark' || (value !== 'light' && window.matchMedia('(prefers-color-scheme: dark)').matches);
    meta.setAttribute('content', dark ? '#151B2E' : '#FFFFFF');
  }
}
function storedTheme() { try { return localStorage.getItem(THEME_KEY) || 'system'; } catch (e) { return 'system'; } }

/* ---------- Sheets (<dialog class="ui-sheet">) ---------- */
function openSheet(id) {
  const d = document.getElementById(id);
  if (!d || d.open) return;
  d.classList.remove('is-closing');
  d.showModal();
  const first = d.querySelector('a, button:not([data-sheet-close])');
  if (first) first.focus({ preventScroll: true });
}
function closeSheet(d) {
  if (!d || !d.open || d.classList.contains('is-closing')) return;
  if (reduceMotion()) { d.close(); return; }
  d.classList.add('is-closing');
  const panel = d.querySelector('.ui-sheet__panel');
  const done = () => { d.classList.remove('is-closing'); if (panel) panel.style.transform = ''; d.close(); };
  if (panel) panel.addEventListener('animationend', done, { once: true });
  setTimeout(done, 400);
}
function wireSheet(d) {
  d.addEventListener('cancel', (e) => { e.preventDefault(); closeSheet(d); });
  d.addEventListener('click', (e) => { if (e.target === d) closeSheet(d); });
  const panel = d.querySelector('.ui-sheet__panel');
  if (!panel) return;
  // Drag down to dismiss
  let startY = null; let dy = 0;
  panel.addEventListener('touchstart', (e) => {
    if (panel.scrollTop > 0) return;
    startY = e.touches[0].clientY; dy = 0; panel.style.transition = 'none';
  }, { passive: true });
  panel.addEventListener('touchmove', (e) => {
    if (startY === null) return;
    dy = Math.max(0, e.touches[0].clientY - startY);
    panel.style.transform = `translateY(${dy}px)`;
  }, { passive: true });
  panel.addEventListener('touchend', () => {
    if (startY === null) return;
    panel.style.transition = 'transform 220ms cubic-bezier(.22,1,.36,1)';
    if (dy > 90) { panel.style.transform = ''; closeSheet(d); } else { panel.style.transform = ''; }
    startY = null;
  });
}

/* ---------- Toasts ---------- */
function dismissToast(t) {
  if (!t || t.classList.contains('is-leaving')) return;
  t.classList.add('is-leaving');
  setTimeout(() => t.remove(), reduceMotion() ? 0 : 230);
}
function armToasts(root = document) {
  root.querySelectorAll('.ui-toast:not([data-armed])').forEach((t) => {
    t.dataset.armed = '1';
    const ms = t.classList.contains('ui-toast--error') ? 9000 : 5000;
    let timer = setTimeout(() => dismissToast(t), ms);
    t.addEventListener('mouseenter', () => clearTimeout(timer));
    t.addEventListener('mouseleave', () => { timer = setTimeout(() => dismissToast(t), 2500); });
  });
}
window.mgrToast = function (message, type = 'info') {
  const region = document.getElementById('toasts');
  if (!region) return;
  const icons = { success: 'circle-check', error: 'circle-alert', warning: 'triangle-alert', info: 'info' };
  const base = region.dataset.sprite || '';
  const el = document.createElement('div');
  el.className = `ui-toast ui-toast--${type}`;
  el.setAttribute('role', type === 'error' ? 'alert' : 'status');
  el.innerHTML = `<svg class="ui-ico" aria-hidden="true"><use href="${base}#${icons[type] || 'info'}"></use></svg><div></div><button type="button" data-toast-close aria-label="Fermer"><svg class="ui-ico ui-ico--sm" aria-hidden="true"><use href="${base}#x"></use></svg></button>`;
  el.querySelector('div').textContent = message;
  region.appendChild(el);
  armToasts(region);
};

/* ---------- Filters: chips that show/hide [data-kind] rows ---------- */
// <div data-filter-scope="CSS selector of lists"> with [data-filter] chips; rows carry data-kind.
function wireChipFilters(root = document) {
  root.querySelectorAll('[data-filter-scope]').forEach((group) => {
    group.addEventListener('click', (e) => {
      const chip = e.target.closest('[data-filter]');
      if (!chip) return;
      group.querySelectorAll('[data-filter]').forEach((c) => c.setAttribute('aria-pressed', String(c === chip)));
      const f = chip.dataset.filter;
      document.querySelectorAll(group.dataset.filterScope).forEach((list) => {
        let shown = 0;
        list.querySelectorAll('[data-kind]').forEach((row) => {
          const hit = f === 'all' || row.dataset.kind === f;
          row.hidden = !hit;
          if (hit) shown += 1;
        });
        const empty = list.querySelector('[data-filter-empty]');
        if (empty) empty.hidden = shown !== 0;
      });
    });
  });
}

/* ---------- Boot ---------- */
const isMobile = () => window.matchMedia('(max-width: 991.98px)').matches;

document.addEventListener('click', (e) => {
  // On phones the avatar opens the account sheet instead of the desktop dropdown
  const userSummary = e.target.closest('details.ui-user > summary');
  if (userSummary && isMobile()) { e.preventDefault(); openSheet('sheet-more'); return; }
  const opener = e.target.closest('[data-sheet-open]');
  if (opener) { e.preventDefault(); openSheet(opener.dataset.sheetOpen); return; }
  const closer = e.target.closest('[data-sheet-close]');
  if (closer) { closeSheet(closer.closest('dialog')); return; }
  const t = e.target.closest('[data-toast-close]');
  if (t) { dismissToast(t.closest('.ui-toast')); return; }
  const themeBtn = e.target.closest('[data-theme-set]');
  if (themeBtn) {
    const v = themeBtn.dataset.themeSet;
    try { if (v === 'system') localStorage.removeItem(THEME_KEY); else localStorage.setItem(THEME_KEY, v); } catch (err) { /* storage blocked */ }
    applyTheme(v);
    return;
  }
  // Close the desktop user menu when clicking elsewhere
  document.querySelectorAll('details.ui-user[open]').forEach((d) => { if (!d.contains(e.target)) d.removeAttribute('open'); });
});

document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') document.querySelectorAll('details.ui-user[open]').forEach((d) => d.removeAttribute('open'));
});

document.addEventListener('DOMContentLoaded', () => {
  // Respect a theme already set on <html> (pre-paint script or server); otherwise use storage
  applyTheme(document.documentElement.getAttribute('data-theme') || storedTheme());
  document.querySelectorAll('dialog.ui-sheet').forEach(wireSheet);
  armToasts();
  wireChipFilters();
  // Close sheets when following a link inside them (bfcache restores would otherwise show them open)
  window.addEventListener('pageshow', (ev) => { if (ev.persisted) document.querySelectorAll('dialog.ui-sheet[open]').forEach((d) => d.close()); });
  Alpine.start();
});

window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => applyTheme(storedTheme()));
