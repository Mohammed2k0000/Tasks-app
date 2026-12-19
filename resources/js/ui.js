(() => {
  const $  = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const store = {
    get(k) { try { return localStorage.getItem(k); } catch { return null; } },
    set(k, v) { try { localStorage.setItem(k, v); } catch {} },
    del(k) { try { localStorage.removeItem(k); } catch {} },
  };

  /* ---- Toast (and one-shot messages that survive a page change) ---- */
  const toastEl = $('[data-toast]');
  let toastTimer;
  const toast = (msg) => {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.classList.add('is-on');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toastEl.classList.remove('is-on'), 2200);
  };
  const flash = (msg) => store.set('flash', msg);
  const flashed = store.get('flash');
  if (flashed) { store.del('flash'); requestAnimationFrame(() => toast(flashed)); }

  /* ---- Top bar border once the page scrolls ---- */
  const topbar = $('.topbar');
  if (topbar) addEventListener('scroll', () => topbar.classList.toggle('is-scrolled', scrollY > 4), { passive: true });

  /* ---- Back button ---- */
  $$('[data-back]').forEach((a) => a.addEventListener('click', (e) => {
    if (history.length > 1) { e.preventDefault(); history.back(); }
  }));

  /* ---- Task list: filter, check, summary ---- */
  const list = $('[data-list]');
  if (list) {
    const rows = $$('.row', list);
    const empty = $('[data-empty]');
    const summary = $('[data-summary]');
    let filter = 'all';

    const render = () => {
      let open = 0, done = 0, shown = 0;
      rows.forEach((row) => {
        const isDone = row.dataset.done === 'true';
        isDone ? done++ : open++;
        const show = filter === 'all' || (filter === 'done') === isDone;
        row.hidden = !show;
        if (show) shown++;
      });
      if (summary) summary.textContent = `${open} open, ${done} done`;
      if (empty) empty.hidden = shown > 0;
    };

    $$('[data-filter]').forEach((btn) => btn.addEventListener('click', () => {
      filter = btn.dataset.filter;
      $$('[data-filter]').forEach((b) => b.setAttribute('aria-pressed', String(b === btn)));
      render();
    }));

    $$('.check', list).forEach((btn) => btn.addEventListener('click', () => {
      const row = btn.closest('.row');
      const next = row.dataset.done !== 'true';
      row.dataset.done = String(next);
      btn.setAttribute('aria-pressed', String(next));
      btn.setAttribute('aria-label', next ? 'Mark as open' : 'Mark as done');
      render();
      // TODO: persist with fetch('/tasks/ID/toggle', { method: 'POST', ... })
    }));

    render();
  }

  /* ---- New task form ---- */
  const form = $('[data-create]');
  if (form) {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const title = form.elements.title;
      const error = $('#title-error');
      if (!title.value.trim()) {
        error.hidden = false;
        title.setAttribute('aria-invalid', 'true');
        title.focus();
        return;
      }
      error.hidden = true;
      title.removeAttribute('aria-invalid');
      // TODO: send to your API, then redirect on success:
      // fetch('/api/tasks', { method: 'POST', body: new FormData(form) })
      flash('Task saved');
      location.href = form.dataset.next;
    });
    form.elements.title.addEventListener('input', () => { $('#title-error').hidden = true; });
  }

  /* ---- Detail screen: mark done + delete sheet ---- */
  const sheet = $('[data-sheet]');
  $$('[data-open-sheet]').forEach((b) => b.addEventListener('click', () => sheet && sheet.showModal()));
  $$('[data-close-sheet]').forEach((b) => b.addEventListener('click', () => sheet && sheet.close()));
  $$('[data-confirm-delete]').forEach((b) => b.addEventListener('click', () => {
    flash('Task deleted');
    location.href = b.dataset.next;
  }));
  $$('[data-toggle-done]').forEach((b) => b.addEventListener('click', () => {
    flash(b.dataset.message);
    location.href = b.dataset.next;
  }));

  /* ---- Settings: theme + toggles ---- */
  const setTheme = (mode) => {
    if (mode === 'light' || mode === 'dark') {
      document.documentElement.dataset.theme = mode;
      store.set('theme', mode);
    } else {
      delete document.documentElement.dataset.theme;
      store.del('theme');
    }
    $$('[data-theme-set]').forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.themeSet === (mode || 'auto'))));
  };
  const themeButtons = $$('[data-theme-set]');
  if (themeButtons.length) {
    setTheme(store.get('theme') || 'auto');
    themeButtons.forEach((b) => b.addEventListener('click', () => setTheme(b.dataset.themeSet)));
  }
  $$('[data-pref]').forEach((input) => {
    const saved = store.get('pref:' + input.dataset.pref);
    if (saved !== null) input.checked = saved === '1';
    input.addEventListener('change', () => store.set('pref:' + input.dataset.pref, input.checked ? '1' : '0'));
  });

  window.appToast = toast;
})();
