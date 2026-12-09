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

/* ---------- Request lists: search + status chips over [data-item] (table rows and cards) ---------- */
function wireLists(root = document) {
  root.querySelectorAll('[data-list]').forEach((list) => {
    const input = list.querySelector('[data-list-search]');
    const count = list.querySelector('[data-list-count]');
    const none = list.querySelector('[data-list-noresult]');
    let status = 'all';
    const apply = () => {
      const q = (input ? input.value : '').trim().toLowerCase();
      const terms = q.split(/\s+/).filter(Boolean);
      const seen = new Set();
      list.querySelectorAll('[data-item]').forEach((el) => {
        const hay = el.dataset.search || '';
        const tags = (el.dataset.tags || '').split(' ');
        const ok = (status === 'all' || el.dataset.status === status || tags.includes(status)) && terms.every((t) => hay.includes(t));
        el.hidden = !ok;
        if (ok) seen.add(hay + '|' + el.dataset.status);
      });
      // table and cards can hold the same records: count the non-table copy when there is one
      const outside = Array.from(list.querySelectorAll('[data-item]')).filter((el) => !el.closest('table'));
      const pool = outside.length ? outside : Array.from(list.querySelectorAll('[data-item]'));
      const shown = pool.filter((el) => !el.hidden).length;
      const noun = list.dataset.noun || 'demande';
      if (count) count.textContent = `${shown} ${noun}${shown > 1 ? 's' : ''}`;
      if (none) none.hidden = shown !== 0;
    };
    if (input) {
      input.addEventListener('input', apply);
      input.addEventListener('keydown', (e) => { if (e.key === 'Escape') { input.value = ''; apply(); } });
    }
    list.addEventListener('click', (e) => {
      const chip = e.target.closest('[data-list-status]');
      if (!chip) return;
      status = chip.dataset.listStatus;
      list.querySelectorAll('[data-list-status]').forEach((c) => c.setAttribute('aria-pressed', String(c === chip)));
      apply();
    });
  });
}

/* ---------- Upload dropzones (.ui-upload > input[type=file]) ---------- */
const fmtSize = (b) => (b > 1048576 ? `${(b / 1048576).toFixed(1)} Mo` : `${Math.max(1, Math.round(b / 1024))} Ko`);
function wireUploads(root = document) {
  root.querySelectorAll('.ui-upload').forEach((zone) => {
    const input = zone.querySelector('input[type="file"]');
    const list = zone.parentElement.querySelector('.ui-files');
    const title = zone.querySelector('.ui-upload__txt b');
    const base = title ? title.textContent : '';
    if (!input) return;
    const render = () => {
      const files = Array.from(input.files || []);
      zone.classList.toggle('has-files', files.length > 0);
      if (title) title.textContent = files.length ? `${files.length} fichier${files.length > 1 ? 's' : ''} sélectionné${files.length > 1 ? 's' : ''}` : base;
      if (list) {
        list.innerHTML = '';
        files.forEach((f) => {
          const li = document.createElement('li');
          li.innerHTML = `<svg class="ui-ico" aria-hidden="true"><use href="${spriteBase()}#check"></use></svg><span></span><em></em>`;
          li.querySelector('span').textContent = f.name;
          li.querySelector('em').textContent = fmtSize(f.size);
          list.appendChild(li);
        });
      }
      const field = zone.closest('.ui-field');
      if (field && files.length) field.classList.remove('is-invalid');
    };
    input.addEventListener('change', render);
    ['dragenter', 'dragover'].forEach((ev) => zone.addEventListener(ev, () => zone.classList.add('is-drag')));
    ['dragleave', 'drop'].forEach((ev) => zone.addEventListener(ev, () => zone.classList.remove('is-drag')));
    render();
  });
}
function spriteBase() {
  const region = document.getElementById('toasts');
  return region ? region.dataset.sprite || '' : '';
}

/* ---------- Stepped forms: <form data-flow> with [data-step] panels ----------
   Required fields: .ui-field[data-required]. Page code can hook in via
   window.MgrFlowHooks[form.id] = { beforeNext(step) -> bool|Promise<bool>, onShow(step) }. */
// Pages register hooks before this deferred bundle runs: window.MgrFlowHooks[formId] = {...}
window.MgrFlowHooks = window.MgrFlowHooks || {};

function fieldValid(field) {
  const ctl = field.querySelector('input:not([type="hidden"]), select, textarea') || field.querySelector('input[type="hidden"]');
  if (!ctl) return true;
  if (ctl.type === 'file') return ctl.files && ctl.files.length > 0;
  if (ctl.type === 'radio') return !!field.querySelector('input[type="radio"]:checked');
  return String(ctl.value || '').trim() !== '';
}
function validatePanel(panel) {
  let first = null;
  panel.querySelectorAll('.ui-field[data-required]').forEach((field) => {
    const ok = fieldValid(field) && !field.dataset.customError;
    field.classList.toggle('is-invalid', !ok);
    if (!ok && !first) first = field;
  });
  if (first) {
    const ctl = first.querySelector('input:not([type="hidden"]), select, textarea');
    if (ctl) ctl.focus({ preventScroll: true });
    first.scrollIntoView({ behavior: reduceMotion() ? 'auto' : 'smooth', block: 'center' });
  }
  return !first;
}

function wireFlows(root = document) {
  root.querySelectorAll('form[data-flow]').forEach((form) => {
    const panels = Array.from(form.querySelectorAll('[data-step]'));
    const steps = Array.from(document.querySelectorAll(`[data-steps-for="${form.id}"] li`));
    let current = 0;
    const hooks = () => window.MgrFlowHooks[form.id] || {};

    const show = (i, quiet = false) => {
      panels.forEach((p, n) => {
        // Keep the hidden attribute off: a file chosen on a previous step must still be submitted.
        p.hidden = false;
        p.style.display = n === i ? '' : 'none';
        p.classList.toggle('is-entering', n === i);
      });
      steps.forEach((s, n) => {
        s.classList.toggle('is-done', n < i);
        if (n === i) s.setAttribute('aria-current', 'step'); else s.removeAttribute('aria-current');
      });
      current = i;
      if (hooks().onShow) hooks().onShow(i);
      if (quiet) return;
      const top = form.closest('.ui-flow') || form;
      window.scrollTo({ top: Math.max(0, top.getBoundingClientRect().top + window.scrollY - 80), behavior: reduceMotion() ? 'auto' : 'smooth' });
      const h = panels[i].querySelector('h2');
      if (h) { h.setAttribute('tabindex', '-1'); h.focus({ preventScroll: true }); }
    };

    form.addEventListener('click', async (e) => {
      const next = e.target.closest('[data-next]');
      const prev = e.target.closest('[data-prev]');
      if (prev) { e.preventDefault(); if (current > 0) show(current - 1); return; }
      if (!next) return;
      e.preventDefault();
      if (!validatePanel(panels[current])) return;
      if (hooks().beforeNext) {
        next.classList.add('is-loading');
        let ok = false;
        try { ok = await hooks().beforeNext(current); } finally { next.classList.remove('is-loading'); }
        if (!ok) return;
      }
      if (current < panels.length - 1) show(current + 1);
    });

    // clear a field's error as soon as it gets a value
    form.addEventListener('input', (e) => {
      const field = e.target.closest('.ui-field.is-invalid');
      if (field && fieldValid(field)) field.classList.remove('is-invalid');
    });
    form.addEventListener('change', (e) => {
      const field = e.target.closest('.ui-field.is-invalid');
      if (field && fieldValid(field) && !field.dataset.customError) field.classList.remove('is-invalid');
    });

    form.addEventListener('submit', (e) => {
      for (let n = 0; n < panels.length; n += 1) {
        if (!validatePanel(panels[n])) {
          e.preventDefault();
          if (n !== current) show(n);
          validatePanel(panels[n]);
          return;
        }
      }
      const btn = form.querySelector('[type="submit"]');
      if (btn) { btn.classList.add('is-loading'); btn.setAttribute('aria-busy', 'true'); }
    });

    form.mgrShowStep = show;
    show(0, true);
  });
}

/* ---------- Legacy tables: phone cards (data-label) + action links as buttons ---------- */
const ACTIONS = [
  { re: /^(voir|détails?|voir détails|consulter|view)$/i, icon: 'eye', cls: '' },
  { re: /^(modifier|edit|éditer)$/i, icon: 'pencil', cls: '' },
  { re: /^(supprimer|delete|effacer)$/i, icon: 'trash-2', cls: 'ui-act--danger' },
  { re: /^(valider|accepter|traiter)$/i, icon: 'check', cls: 'ui-act--primary' },
];
function enhanceLegacyTables(root = document) {
  const sprite = spriteBase();
  root.querySelectorAll('table.table-akdital').forEach((table) => {
    if (table.dataset.enhanced) return;
    table.dataset.enhanced = '1';
    table.classList.add('is-cards');
    const heads = Array.from(table.querySelectorAll('thead th')).map((th) => th.textContent.trim());
    table.querySelectorAll('tbody tr').forEach((tr) => {
      Array.from(tr.children).forEach((td, i) => {
        if (td.tagName === 'TD' && !td.hasAttribute('colspan') && !td.hasAttribute('data-label')) td.setAttribute('data-label', heads[i] || '');
      });
    });
    table.querySelectorAll('td.actions').forEach((td) => {
      // drop the " / " separators between links
      Array.from(td.childNodes).forEach((n) => { if (n.nodeType === 3 && /^[\s/|]*$/.test(n.textContent)) n.remove(); });
      td.querySelectorAll('a').forEach((a) => {
        if (a.classList.contains('ui-act') || a.querySelector('svg')) return;
        const label = a.textContent.trim();
        const hit = ACTIONS.find((x) => x.re.test(label));
        a.classList.add('ui-act');
        if (hit && hit.cls) a.classList.add(hit.cls);
        if (hit) a.insertAdjacentHTML('afterbegin', `<svg class="ui-ico" aria-hidden="true"><use href="${sprite}#${hit.icon}"></use></svg>`);
      });
    });
  });
}

/* ---------- Image viewer: <a data-viewer href="img"> opens in-page; PDFs keep target=_blank ---------- */
function openViewer(link) {
  let d = document.getElementById('ui-viewer');
  if (!d) {
    d = document.createElement('dialog');
    d.id = 'ui-viewer';
    d.className = 'ui-viewer';
    d.innerHTML = '<div class="ui-viewer__wrap"><div class="ui-viewer__bar"><span></span>'
      + '<a target="_blank" rel="noopener">Ouvrir</a><button type="button" data-viewer-close aria-label="Fermer">Fermer</button></div>'
      + '<div class="ui-viewer__img"><img alt=""></div></div>';
    document.body.appendChild(d);
    d.addEventListener('click', (e) => { if (e.target === d || e.target.closest('[data-viewer-close]') || e.target.classList.contains('ui-viewer__img')) d.close(); });
  }
  d.querySelector('span').textContent = link.dataset.title || '';
  d.querySelector('a').href = link.href;
  const img = d.querySelector('img');
  img.src = link.href;
  img.alt = link.dataset.title || '';
  d.showModal();
}

/* ---------- Boot ---------- */
const isMobile = () => window.matchMedia('(max-width: 991.98px)').matches;

document.addEventListener('click', (e) => {
  // On phones the avatar opens the account sheet instead of the desktop dropdown
  const userSummary = e.target.closest('details.ui-user > summary');
  if (userSummary && isMobile()) { e.preventDefault(); openSheet('sheet-more'); return; }
  const viewer = e.target.closest('a[data-viewer]');
  if (viewer && !e.ctrlKey && !e.metaKey && !e.shiftKey) { e.preventDefault(); openViewer(viewer); return; }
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
  wireLists();
  enhanceLegacyTables();
  wireUploads();
  wireFlows();
  // Close sheets when following a link inside them (bfcache restores would otherwise show them open)
  window.addEventListener('pageshow', (ev) => { if (ev.persisted) document.querySelectorAll('dialog.ui-sheet[open]').forEach((d) => d.close()); });
  Alpine.start();
});

window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => applyTheme(storedTheme()));
