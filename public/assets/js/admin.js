'use strict';
(() => {
  const $ = (s, root = document) => root.querySelector(s);
  const $$ = (s, root = document) => [...root.querySelectorAll(s)];
  const base = $('meta[name="base-path"]').content;
  let token = $('meta[name="csrf-token"]').content;
  const texts = JSON.parse($('meta[name="texts"]').content);
  const el = (tag, className = '', text = '') => Object.assign(document.createElement(tag), { className, textContent: text });

  $$('[data-open]').forEach((b) => b.addEventListener('click', () => document.getElementById(b.dataset.open).showModal()));
  $('#admin-menu')?.addEventListener('click', (e) => {
    if (e.target === e.currentTarget || e.target.closest('[data-close]')) e.currentTarget.close();
  });

  /* Ask before deleting */
  const confirmBox = $('#confirm');
  $$('form[data-confirm]').forEach((form) => form.addEventListener('submit', (e) => {
    e.preventDefault();
    $('#confirm-text').textContent = form.dataset.confirm;
    confirmBox.returnValue = '';
    confirmBox.onclose = () => { if (confirmBox.returnValue === 'yes') form.submit(); };
    confirmBox.showModal();
  }));
  $$('[data-submit-once]').forEach((f) => f.addEventListener('submit', () => { $('button:not([type=button])', f).disabled = true; }));

  /* Notification bell: asks the server every 30 seconds */
  const bell = $('[data-bell]');
  if (bell) {
    const button = $('button', bell);
    const panel = $('#bell-panel');
    const list = $('[data-bell-list]', bell);
    const count = $('[data-bell-count]', bell);
    const title = document.title;
    let newest = null;
    let timer;

    const call = async (path, method = 'GET') => {
      const res = await fetch(`${base}/admin/notifications/${path}`, {
        method, headers: { 'X-Requested-With': 'fetch', ...(method === 'POST' && { 'X-CSRF-Token': token }) },
      });
      if (res.status === 401) { clearInterval(timer); location.href = `${base}/admin/login`; return null; }
      if (!res.ok) throw new Error(res.status);
      return res.json();
    };
    const toast = (item) => {
      const a = el('a', 'block rounded-2xl bg-ink px-5 py-4 text-white shadow-xl');
      a.href = item.url;
      a.append(el('strong', 'block', item.title), el('span', '', item.body));
      $('[data-toast]').replaceChildren(a);
      setTimeout(() => a.remove(), 10000);
    };
    const show = (state) => {
      if (!state) return;
      token = state.token;
      count.textContent = state.unread;
      count.hidden = !state.unread;
      button.setAttribute('aria-label', texts['Notifications, :n unread'].replace(':n', state.unread));
      document.title = state.unread ? `(${state.unread}) ${title}` : title;
      const top = state.items[0]?.id ?? 0;
      if (newest !== null && top > newest) toast(state.items[0]);
      newest = Math.max(newest ?? 0, top);
      list.replaceChildren(...state.items.map((item) => {
        const li = el('li', `flex items-start gap-2 p-3 ${item.read ? '' : 'bg-blush'}`);
        const a = el('a', 'min-w-0 flex-1 hover:text-link');
        a.href = item.url;
        a.append(el('span', `block ${item.read ? '' : 'font-bold'}`, item.title), el('span', 'block text-sm text-soft', `${item.body} (${item.when})`));
        a.addEventListener('click', async (e) => {
          if (item.read || e.metaKey || e.ctrlKey) return;
          e.preventDefault();
          try { await call(`${item.id}/read`, 'POST'); } finally { location.href = item.url; }
        });
        li.append(a);
        if (!item.read) {
          const read = el('button', 'link min-h-11 shrink-0 text-sm', texts['Mark as read']);
          read.type = 'button';
          read.addEventListener('click', (e) => { e.stopPropagation(); act(`${item.id}/read`); });
          li.append(read);
        }
        return li;
      }));
      if (!state.items.length) list.replaceChildren(el('li', 'p-4 text-soft', texts['New orders, low stock and messages will show up here.']));
    };
    const poll = () => call('poll').then(show).catch(() => {}); // offline: try again next time
    const act = (path) => call(path, 'POST').then(show).catch(poll);
    const toggle = (open) => { panel.hidden = !open; button.setAttribute('aria-expanded', open); if (open) poll(); };

    button.addEventListener('click', () => toggle(panel.hidden));
    $('[data-read-all]', bell).addEventListener('click', () => act('read-all'));
    document.addEventListener('click', (e) => { if (!panel.hidden && !bell.contains(e.target)) toggle(false); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !panel.hidden) { toggle(false); button.focus(); } });
    document.addEventListener('visibilitychange', () => { if (!document.hidden) poll(); });
    poll();
    timer = setInterval(poll, 30000);
  }

  /* Product form: variants */
  const rows = $('[data-variants]');
  if (rows) {
    let next = $$('[data-variant]', rows).length;
    const add = (values = {}) => {
      const holder = el('tbody');
      holder.innerHTML = $('[data-variant-template]').innerHTML.replaceAll('__i__', next++);
      const row = holder.firstElementChild;
      Object.entries(values).forEach(([k, v]) => { $(`[name$="[${k}]"]`, row).value = v; });
      rows.append(row);
      return row;
    };
    const isEmpty = (row) => !$('[name$="[color]"]', row).value && !$('[name$="[size]"]', row).value;
    rows.addEventListener('click', (e) => { if (e.target.closest('[data-remove-row]')) e.target.closest('tr').remove(); });
    $('[data-add-row]').addEventListener('click', () => $('[name$="[color]"]', add()).focus());
    const field = (name) => $(`[data-b="${name}"]`);
    $('[data-build]').addEventListener('click', () => {
      const color = field('color').value.trim();
      const sizes = field('sizes').value.split(',').map((s) => s.trim()).filter(Boolean);
      if (!color || !sizes.length) { (color ? field('sizes') : field('color')).focus(); return; }
      $$('[data-variant]', rows).filter(isEmpty).forEach((r) => r.remove());
      sizes.forEach((size) => add({ color, size, color_hex: field('hex').value, stock: field('stock').value || 0 }));
      field('color').value = '';
      field('color').focus();
    });
    $('[data-variant-builder]').addEventListener('keydown', (e) => {
      if (e.key === 'Enter' && e.target.matches('input')) { e.preventDefault(); $('[data-build]').click(); }
    });
  }

  $$('[data-preview]').forEach((input) => input.addEventListener('change', () => {
    const list = $('[data-preview-list]', input.closest('section, form'));
    list.replaceChildren(...[...input.files].map((file) => {
      const img = el('img', 'h-28 rounded-lg object-cover');
      img.src = URL.createObjectURL(file);
      img.alt = file.name;
      img.onload = () => URL.revokeObjectURL(img.src);
      return img;
    }));
  }));

  const feeAll = $('[data-fee-all]');
  if (feeAll) {
    feeAll.hidden = false;
    $('button', feeAll).addEventListener('click', () => {
      const fee = $('input', feeAll).value;
      if (fee !== '') $$('[data-fee]').forEach((i) => { i.value = fee; });
    });
  }
})();
