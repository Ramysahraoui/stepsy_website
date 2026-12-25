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

  $$('[data-no-js]').forEach((n) => { n.hidden = true; });
  $$('[data-js-only]').forEach((n) => { n.hidden = false; });

  $('[data-print]')?.addEventListener('click', () => print());

  /* Ask before deleting */
  const confirmBox = $('#confirm');
  $$('form[data-confirm]').forEach((form) => form.addEventListener('submit', (e) => {
    e.preventDefault();
    $('#confirm-text').textContent = form.dataset.confirm;
    const yes = $('button[value=yes]', confirmBox);
    yes.textContent = form.dataset.yes || yes.dataset.default;
    confirmBox.returnValue = '';
    confirmBox.onclose = () => { if (confirmBox.returnValue === 'yes') form.submit(); };
    confirmBox.showModal();
  }));

  /* Tick several orders */
  const tickAll = $('[data-tick-all]');
  if (tickAll) {
    const ticks = $$('[name="orders[]"]');
    const refresh = () => {
      const n = ticks.filter((t) => t.checked).length;
      tickAll.checked = n === ticks.length;
      tickAll.indeterminate = n > 0 && n < ticks.length;
      $('[data-tick-button]').disabled = !n;
    };
    tickAll.hidden = false;
    tickAll.addEventListener('change', () => { ticks.forEach((t) => { t.checked = tickAll.checked; }); refresh(); });
    ticks.forEach((t) => t.addEventListener('change', refresh));
    refresh();
  }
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
      const a = el('a', 'office-toast');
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

  /* Product form: photos. Their order on screen is the order in the shop, new ones included. */
  const photos = $('[data-photos]');
  if (photos) {
    const input = $('#images');
    const status = $('[data-photo-status]');
    const save = $('button:not([type=button])', input.form);
    const MAX = 12;
    const files = new Map(); // tile => file still to be sent
    const tiles = () => $$('[data-photo]', photos);
    const refresh = () => {
      const send = new DataTransfer();
      tiles().forEach((tile, i) => {
        if (files.has(tile)) {
          // The server reads new[0], new[1]… in the order of the files.
          const n = send.items.length;
          $$('[name^="new["]', tile).forEach((f) => { f.name = f.name.replace(/^new\[[^\]]*\]/, `new[${n}]`); });
          send.items.add(files.get(tile));
        }
        $('[name$="[sort_order]"]', tile).value = i;
        $('[data-cover]', tile).hidden = i > 0;
        $('[data-make-cover]', tile).hidden = i === 0;
      });
      input.files = send.files;
    };
    const colors = () => [...new Set($$('[data-variants] [name$="[color]"]').map((f) => f.value.trim()).filter(Boolean))];
    const fillColors = () => tiles().forEach((tile) => {
      const select = $('select', tile);
      const now = select.value;
      select.replaceChildren(new Option(texts['Every colour'], ''), ...[...new Set([...colors(), now])].filter(Boolean).map((c) => new Option(c, c)));
      select.value = now;
    });
    /* Phone photos are often over 5 MB: make them lighter here, so they arrive fast. */
    const lighten = async (file) => {
      try {
        const bitmap = await createImageBitmap(file);
        const scale = Math.min(1, 2000 / Math.max(bitmap.width, bitmap.height));
        if (scale === 1 && file.size < 1.5e6 && /jpeg|png|webp/.test(file.type)) return file;
        const canvas = Object.assign(el('canvas'), { width: Math.round(bitmap.width * scale), height: Math.round(bitmap.height * scale) });
        const g = canvas.getContext('2d');
        g.fillStyle = '#fff'; g.fillRect(0, 0, canvas.width, canvas.height);
        g.drawImage(bitmap, 0, 0, canvas.width, canvas.height);
        bitmap.close();
        const blob = await new Promise((done) => { canvas.toBlob(done, 'image/jpeg', .9); });
        return blob ? new File([blob], file.name.replace(/\.[^.]*$/, '') + '.jpg', { type: 'image/jpeg' }) : file;
      } catch { return file; } // the server explains what is wrong with it
    };
    const addPhotos = async (chosen) => {
      const room = MAX - files.size;
      save.disabled = true;
      status.textContent = texts['Preparing the photos…'];
      for (const original of chosen.slice(0, room)) {
        const file = await lighten(original);
        const holder = el('ul');
        holder.innerHTML = $('[data-photo-template]').innerHTML;
        const tile = holder.firstElementChild;
        $$('[data-no-js]', tile).forEach((n) => { n.hidden = true; });
        $$('[data-js-only]', tile).forEach((n) => { n.hidden = false; });
        $('img', tile).src = URL.createObjectURL(file);
        files.set(tile, file);
        photos.append(tile);
      }
      fillColors();
      refresh();
      save.disabled = false;
      status.textContent = chosen.length > room ? texts['Only 12 photos at a time. Save, then add the others.'] : '';
    };
    input.addEventListener('change', () => { const chosen = [...input.files]; refresh(); addPhotos(chosen); });
    photos.addEventListener('click', (e) => {
      const tile = e.target.closest('[data-photo]');
      if (e.target.closest('[data-make-cover]')) { photos.prepend(tile); refresh(); $('[data-grip]', tile).focus(); }
      if (e.target.closest('[data-drop-photo]')) { URL.revokeObjectURL($('img', tile).src); files.delete(tile); tile.remove(); refresh(); }
    });
    // Pointer events, because browsers have no drag and drop for fingers.
    let moving = null;
    photos.addEventListener('pointerdown', (e) => {
      const onPhoto = e.pointerType === 'mouse' && e.button === 0 && e.target.closest('.photo img');
      if (!onPhoto && !e.target.closest('[data-grip]')) return;
      moving = e.target.closest('[data-photo]');
      moving.classList.add('is-moving');
      photos.setPointerCapture(e.pointerId);
      e.preventDefault();
    });
    photos.addEventListener('pointermove', (e) => {
      if (!moving) return;
      const over = document.elementsFromPoint(e.clientX, e.clientY).map((n) => n.closest('[data-photo]')).find((n) => n && n !== moving);
      if (e.clientY < 90) scrollBy(0, -14); else if (e.clientY > innerHeight - 90) scrollBy(0, 14);
      if (!over) return;
      const list = tiles();
      const box = over.getBoundingClientRect();
      const forward = list.indexOf(over) > list.indexOf(moving);
      // Swap once the pointer has passed the middle, so tiles do not flicker back and forth.
      const past = e.clientX - box.left > box.width / 2;
      const otherRow = Math.abs(box.top - moving.getBoundingClientRect().top) > 20;
      if (forward && (past || otherRow)) over.after(moving);
      else if (!forward && (!past || otherRow)) over.before(moving);
    });
    const drop = () => { if (moving) { moving.classList.remove('is-moving'); moving = null; refresh(); } };
    photos.addEventListener('pointerup', drop);
    photos.addEventListener('pointercancel', drop);
    photos.addEventListener('keydown', (e) => {
      const grip = e.target.closest('[data-grip]');
      const step = { ArrowLeft: -1, ArrowUp: -1, ArrowRight: 1, ArrowDown: 1 }[e.key];
      if (!grip || !step) return;
      e.preventDefault();
      const tile = grip.closest('[data-photo]');
      if (step < 0) tile.previousElementSibling?.before(tile); else tile.nextElementSibling?.after(tile);
      refresh();
      grip.focus();
    });
    $('[data-variants]').addEventListener('change', fillColors);
    $('[data-build]').addEventListener('click', () => setTimeout(fillColors));
    const zone = $('[data-photo-drop]').closest('section');
    zone.addEventListener('dragover', (e) => e.preventDefault());
    zone.addEventListener('drop', (e) => { e.preventDefault(); const dropped = [...e.dataTransfer.files].filter((f) => f.type.startsWith('image/')); if (dropped.length) addPhotos(dropped); });
    refresh();
  }

  $$('[data-preview]').forEach((input) => input.addEventListener('change', () => {
    const list = $('[data-preview-list]', input.closest('section, form'));
    list.replaceChildren(...[...input.files].map((file) => {
      const img = el('img', 'h-28 rounded-sm object-cover');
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
