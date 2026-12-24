'use strict';
(() => {
  const $ = (s, root = document) => root.querySelector(s);
  const $$ = (s, root = document) => [...root.querySelectorAll(s)];
  const base = $('meta[name="base-path"]').content;
  const texts = JSON.parse($('meta[name="texts"]').content);
  const t = (key, values = {}) => Object.entries(values).reduce((s, [k, v]) => s.replace(`:${k}`, () => v), texts[key] ?? key);
  const el = (tag, className = '', text = '') => Object.assign(document.createElement(tag), { className, textContent: text });
  const money = (n) => {
    const [whole, cents] = Number(n).toFixed(2).split('.');
    return whole.replace(/\B(?=(\d{3})+$)/g, '\u202F') + (cents === '00' ? '' : ',' + cents) + '\u00A0' + t('DA');
  };
  const debounce = (fn, ms) => { let t; return (...a) => { clearTimeout(t); t = setTimeout(() => fn(...a), ms); }; };

  $$('[data-no-js]').forEach((n) => { n.hidden = true; });
  $$('[data-js-only]').forEach((n) => { n.hidden = false; });

  /* Clear header while it is on the photo, black once the page has slid past it */
  const hero = $('[data-hero]');
  if (hero) {
    const header = $('[data-header]');
    const after = $('[data-after-hero]');
    const paint = () => header.classList.toggle('is-clear', hero.getBoundingClientRect().top > -24 && after.getBoundingClientRect().top > header.offsetHeight);
    addEventListener('scroll', paint, { passive: true });
    addEventListener('resize', paint);
    paint();
  }

  /* Menu and search dialogs */
  $$('[data-open]').forEach((b) => b.addEventListener('click', (e) => {
    const dialog = document.getElementById(b.dataset.open);
    if (!dialog?.showModal) return;
    e.preventDefault();
    dialog.showModal();
  }));
  $$('dialog').forEach((d) => d.addEventListener('click', (e) => {
    if (e.target === d || e.target.closest('[data-close]')) d.close();
  }));

  let toastTimer;
  const toast = (message, ok = true, link = null) => {
    const box = el('div', `pointer-events-auto flex items-center justify-between gap-4 rounded-sm px-5 py-4 font-semibold shadow-xl ${ok ? 'bg-berry text-white' : 'bg-alarm-soft text-alarm'}`);
    box.append(el('span', '', message));
    if (link) { const a = el('a', 'whitespace-nowrap underline underline-offset-4', link.text); a.href = link.href; box.append(a); }
    $('[data-toast]').replaceChildren(box);
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => $('[data-toast]').replaceChildren(), 6000);
  };

  /* Live search */
  const liveInput = $('[data-live-search]');
  if (liveInput) {
    const out = $('[data-search-results]');
    let request;
    liveInput.addEventListener('input', debounce(async () => {
      const q = liveInput.value.trim();
      request?.abort();
      if (q.length < 2) return out.replaceChildren();
      request = new AbortController();
      try {
        const res = await fetch(`${base}/search?q=${encodeURIComponent(q)}`, { signal: request.signal, headers: { 'X-Requested-With': 'fetch' } });
        if (!res.ok) throw new Error();
        const { items, total } = await res.json();
        const nodes = items.map((p) => {
          const a = el('a', 'flex items-center gap-4 rounded-sm p-2 hover:bg-tile');
          a.href = p.url;
          const img = el('img', 'aspect-4/5 w-12 rounded-sm object-cover');
          img.src = p.image; img.alt = '';
          a.append(img, el('span', 'flex-1 font-semibold', p.name), el('span', 'whitespace-nowrap', p.price));
          return a;
        });
        if (!total) nodes.push(el('p', 'p-3', t('Nothing for “:q”. Try a colour or a print.', { q })));
        if (total > items.length) {
          const all = el('a', 'link block p-3', t('See all :n results', { n: total }));
          all.href = `${base}/shop?q=${encodeURIComponent(q)}`;
          nodes.push(all);
        }
        out.replaceChildren(...nodes);
      } catch (err) {
        if (err.name !== 'AbortError') out.replaceChildren(el('p', 'p-3', t('Search is not answering. Press Enter to try the full page.')));
      }
    }, 220));
  }

  /* Shop filters: refresh results without reloading */
  const shopForm = $('[data-shop-form]');
  if (shopForm) {
    const results = $('[data-shop-results]');
    let request;
    const queryUrl = () => {
      const params = new URLSearchParams([...new FormData(shopForm)].filter(([, v]) => v !== ''));
      return shopForm.action + (params.size || params.toString() ? `?${params}` : '');
    };
    const load = async (url, push = true) => {
      request?.abort();
      request = new AbortController();
      results.classList.add('is-loading');
      try {
        const res = await fetch(url, { signal: request.signal, headers: { 'X-Requested-With': 'fetch' } });
        if (!res.ok) throw new Error();
        results.innerHTML = await res.text(); // server-rendered and escaped
        results.classList.remove('is-loading');
        if (push) history.pushState({ shop: true }, '', url);
      } catch (err) {
        if (err.name !== 'AbortError') location.href = url;
      }
    };
    // A category has its own heading, so that one is a normal page change.
    shopForm.addEventListener('change', (e) => {
      if (e.target.name === 'category') location.href = queryUrl();
      else if (e.target.type !== 'search') load(queryUrl());
    });
    $('input[type=search]', shopForm).addEventListener('input', debounce(() => load(queryUrl()), 300));
    shopForm.addEventListener('submit', (e) => { e.preventDefault(); load(queryUrl()); });
    results.addEventListener('click', (e) => {
      const link = e.target.closest('nav a');
      if (!link || e.metaKey || e.ctrlKey || e.shiftKey) return;
      e.preventDefault();
      load(link.href).then(() => shopForm.scrollIntoView());
    });
    addEventListener('popstate', () => location.reload());
  }

  /* Product page */
  const product = $('[data-product]');
  if (product) {
    const gallery = $('[data-gallery]', product);
    const slides = $$('img', gallery);
    const thumbs = $$('[data-thumbs] button', product);
    const smooth = matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';
    const side = document.dir === 'rtl' ? -1 : 1; // browsers count scrollLeft down from 0 in Arabic
    const go = (i) => gallery.scrollTo({ left: side * i * gallery.clientWidth, behavior: smooth });
    thumbs.forEach((thumb, i) => thumb.addEventListener('click', () => go(i)));
    gallery.addEventListener('scroll', debounce(() => {
      const now = Math.round(Math.abs(gallery.scrollLeft) / gallery.clientWidth);
      thumbs.forEach((thumb, i) => (i === now ? thumb.setAttribute('aria-current', 'true') : thumb.removeAttribute('aria-current')));
    }, 60), { passive: true });

    const form = $('[data-add-form]', product);
    if (form) {
      const variants = JSON.parse(product.dataset.variants);
      const idField = $('[data-variant-id]', form);
      const stock = $('[data-stock]', form);
      const quantity = $('#quantity', form);
      idField.disabled = false;
      const picked = (name) => $(`input[name="${name}"]:checked`, form);
      const refresh = () => {
        const color = picked('color').value;
        $('[data-color-name]', form).textContent = picked('color').dataset.label;
        $$('input[name="size"]', form).forEach((input) => {
          const v = variants.find((x) => x.color === color && x.size === input.value);
          input.disabled = !v?.stock;
          if (input.disabled) input.checked = false;
        });
        const open = $$('input[name="size"]:not(:disabled)', form);
        if (open.length === 1) open[0].checked = true;
        const variant = variants.find((x) => x.color === color && x.size === picked('size')?.value);
        idField.value = variant?.id ?? '';
        stock.className = `min-h-6 font-medium ${variant?.low ? 'text-link' : 'text-soft'}`;
        stock.textContent = !variant ? t('Choose a size.') : variant.low ? t('Only :n left.', { n: variant.stock }) : t('In stock.');
        [...quantity.options].forEach((o) => { o.disabled = o.hidden = variant ? +o.value > variant.stock : false; });
        if (variant && +quantity.value > variant.stock) quantity.value = String(variant.stock);
      };
      form.addEventListener('change', (e) => {
        refresh();
        if (e.target.name === 'color') {
          const i = slides.findIndex((s) => s.dataset.color === e.target.value);
          if (i >= 0) go(i);
        }
      });
      refresh();
      const firstSlide = slides.findIndex((s) => s.dataset.color === picked('color').value);
      if (firstSlide > 0) gallery.scrollLeft = side * firstSlide * gallery.clientWidth;

      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!idField.value) {
          stock.className = 'min-h-6 font-medium text-alarm';
          stock.textContent = t('Choose a size first.');
          $('input[name="size"]:not(:disabled)', form)?.focus();
          return;
        }
        const button = $('button', form);
        button.disabled = true;
        try {
          const res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'X-Requested-With': 'fetch' } });
          const data = await res.json();
          if (data.error) throw new Error(data.error);
          toast(data.message, data.ok, data.ok ? { text: t('View cart'), href: `${base}/cart` } : null);
          const badge = $('[data-cart-count]');
          badge.textContent = data.count;
          badge.hidden = !data.count;
          $('[data-cart-link]').setAttribute('aria-label', t('Cart, :n items', { n: data.count }));
        } catch (err) {
          toast(err instanceof TypeError || err instanceof SyntaxError ? t('Not added: check your connection and try again.') : err.message, false);
        } finally {
          button.disabled = false;
        }
      });
    }
  }

  $$('[data-autosubmit]').forEach((f) => f.addEventListener('change', () => f.requestSubmit()));
  $$('[data-submit-once]').forEach((f) => f.addEventListener('submit', () => { $('button:not([type=button])', f).disabled = true; }));
  addEventListener('pageshow', (e) => { if (e.persisted) $$('[data-submit-once] button').forEach((b) => { b.disabled = false; }); });

  /* Checkout total follows the wilaya */
  const checkout = $('[data-checkout]');
  if (checkout) {
    const select = $('#wilaya', checkout);
    const update = () => {
      const fee = select.selectedOptions[0]?.dataset.fee;
      if (fee === undefined) return;
      $('[data-delivery]', checkout).textContent = +fee ? money(fee) : t('Free');
      $('[data-total]', checkout).textContent = money(+checkout.dataset.subtotal + +fee);
    };
    select.addEventListener('change', update);
    update();
  }
})();
