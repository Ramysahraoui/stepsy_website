'use strict';
(() => {
  const $ = (s, root = document) => root.querySelector(s);
  const $$ = (s, root = document) => [...root.querySelectorAll(s)];
  const base = $('meta[name="base-path"]').content;
  const texts = JSON.parse($('meta[name="texts"]').content);
  const t = (key, values = {}) => Object.entries(values).reduce((s, [k, v]) => s.replace(`:${k}`, () => v), texts[key] ?? key);
  const el = (tag, className = '', text = '') => Object.assign(document.createElement(tag), { className, textContent: text });
  const money = (n) => {
    const [whole, cents] = Math.abs(n).toFixed(2).split('.');
    const number = whole.replace(/\B(?=(\d{3})+$)/g, '\u202F') + (cents === '00' ? '' : ',' + cents);
    return (n < 0 ? `\u2066−${number}\u2069` : number) + '\u00A0' + t('DA');
  };
  const debounce = (fn, ms) => { let t; return (...a) => { clearTimeout(t); t = setTimeout(() => fn(...a), ms); }; };

  const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;

  $$('[data-no-js]').forEach((n) => { n.hidden = true; });
  $$('[data-js-only]').forEach((n) => { n.hidden = false; });

  /* Clear header while it is on the hero, black once the page has slid past it */
  const hero = $('[data-hero]');
  if (hero) {
    const header = $('[data-header]');
    const after = $('[data-after-hero]');
    const paint = () => header.classList.toggle('is-clear', hero.getBoundingClientRect().top > -24 && after.getBoundingClientRect().top > header.offsetHeight);
    addEventListener('scroll', paint, { passive: true });
    addEventListener('resize', paint);
    paint();
  }

  /* Little raindrops on the glass in front of the sign. Each one is a tiny lens: it holds the whole sign, upside down. */
  const sign = $('[data-sign]');
  if (sign) {
    const canvas = $('.hero-drops');
    const ctx = canvas.getContext('2d');
    const still = calm;
    let width, height, ratio, top, bottom, title, drops = [], visible = true, frame = 0;
    const lens = (r) => {
      const size = Math.ceil(r * 2 * ratio);
      const c = Object.assign(el('canvas'), { width: size, height: size });
      const g = c.getContext('2d');
      const mid = size / 2;
      g.beginPath(); g.ellipse(mid, mid, mid * .9, mid * .98, 0, 0, 7); g.clip();
      g.translate(size, size); g.rotate(Math.PI);
      g.fillStyle = '#12010a'; g.fillRect(0, 0, size, size);
      g.drawImage(sign, 0, 0, sign.naturalWidth, sign.naturalHeight, size * .02, size * .14, size * .96, size * .74);
      g.setTransform(1, 0, 0, 1, 0, 0);
      const rim = g.createRadialGradient(mid, mid * .62, mid * .55, mid, mid * .9, mid * 1.12); // light gathers at the bottom of the drop
      rim.addColorStop(0, 'rgba(255,70,140,0)'); rim.addColorStop(.75, 'rgba(255,70,140,.28)'); rim.addColorStop(1, 'rgba(255,150,190,.75)');
      g.fillStyle = rim; g.fillRect(0, 0, size, size);
      g.fillStyle = 'rgba(255,235,243,.8)';
      g.beginPath(); g.ellipse(mid * .66, mid * .56, mid * .2, mid * .13, -.7, 0, 7); g.fill();
      return c;
    };
    const drop = (now, settled) => {
      const r = 1.6 + Math.random() ** 2.6 * 8;
      let x, y;
      do { x = Math.random() * width; y = top + Math.random() * (bottom - top); } while (y > title.top && y < title.bottom && Math.abs(x - width / 2) < title.half);
      const slides = !still && r > 4.5 && Math.random() < .6;
      return { x, y, r, image: lens(r), born: settled ? now - 600 : now + Math.random() * 2500, life: settled ? 1500 + Math.random() * 12000 : 7000 + Math.random() * 9000, fall: slides ? Math.min(40 + Math.random() * 150, bottom - y) : 0 };
    };
    const draw = (now) => {
      ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
      ctx.clearRect(0, 0, width, height);
      drops = drops.map((d) => (!still && now - d.born > d.life ? drop(now, false) : d));
      for (const d of drops) {
        const age = now - d.born;
        if (age < 0) continue;
        const left = still ? 1e4 : d.life - age;
        const grow = Math.min(1, age / 350);
        const slide = d.fall ? Math.max(0, 1 - left / 2200) ** 2 * d.fall : 0;
        const r = d.r * (still ? 1 : 1 - (1 - grow) ** 3);
        ctx.globalAlpha = Math.max(0, Math.min(1, left / 500));
        ctx.drawImage(d.image, d.x - r, d.y - r + slide, r * 2, r * (2 + (slide ? .25 : 0)));
      }
    };
    const loop = (now) => { draw(now); frame = visible && !still && !document.hidden ? requestAnimationFrame(loop) : 0; };
    const run = () => { if (!frame && drops.length) frame = requestAnimationFrame(loop); };
    const fill = () => {
      if (canvas.clientWidth === width && canvas.clientHeight === height) return;
      width = canvas.clientWidth; height = canvas.clientHeight; ratio = Math.min(devicePixelRatio, 2);
      const lines = $$('.hero-line > span').map((l) => { const range = document.createRange(); range.selectNodeContents(l); const box = range.getBoundingClientRect(); return Math.max(width / 2 - box.left, box.right - width / 2); });
      title = { top: $('.hero-title').offsetTop - 10, bottom: $('.hero-title').offsetTop + $('.hero-title').offsetHeight + 24, half: Math.max(...lines) + 24 };
      top = $('[data-header]').offsetHeight; bottom = $('.hero-foot').offsetTop - 8; // keep the menu and the text clear
      canvas.width = width * ratio; canvas.height = height * ratio;
      const now = performance.now();
      drops = Array.from({ length: Math.min(80, Math.max(30, Math.round(width * height / 17000))) }, () => drop(now, true));
      run();
    };
    sign.decode().then(() => {
      fill();
      addEventListener('resize', debounce(fill, 200));
      document.addEventListener('visibilitychange', run);
      // Once the page has covered the sign there is nothing to animate.
      addEventListener('scroll', () => { visible = $('[data-after-hero]').getBoundingClientRect().top > 0; if (visible) run(); }, { passive: true });
    }).catch(() => {});
  }

  /* Scrolling down lifts a sheet off each photo. Only what starts below the screen is covered, so nothing blinks. */
  if (!calm && 'IntersectionObserver' in window) {
    const seen = new IntersectionObserver((entries) => {
      entries.filter((e) => e.isIntersecting).forEach((e, i) => {
        seen.unobserve(e.target);
        e.target.style.setProperty('--wait', `${Math.min(i, 5) * 110}ms`);
        if (e.target.classList.contains('is-dark')) e.target.classList.replace('is-dark', 'is-lit');
        e.target.classList.remove('is-veiled');
        setTimeout(() => { e.target.style.removeProperty('--wait'); e.target.classList.remove('is-lit'); }, 2600);
      });
    }, { rootMargin: '0px 0px -8% 0px' });
    $$('[data-unveil], [data-light]').forEach((n) => {
      if (n.getBoundingClientRect().top < innerHeight) return;
      n.classList.add(n.hasAttribute('data-light') ? 'is-dark' : 'is-veiled');
      seen.observe(n);
    });
  }

  /* The header leaves while you read down and glides back as soon as you scroll up */
  {
    const header = $('[data-header]');
    let last = scrollY;
    addEventListener('scroll', () => {
      const now = Math.max(0, scrollY);
      if (Math.abs(now - last) < 8 && now > 120) return;
      header.classList.toggle('is-away', now > last && now > 160 && !header.contains(document.activeElement));
      last = now;
    }, { passive: true });
    header.addEventListener('focusin', () => header.classList.remove('is-away'));
  }

  /* Cards on phones: the two small lines follow the swipe */
  document.addEventListener('scroll', (e) => {
    if (!e.target.classList?.contains('card-photos')) return;
    e.target.parentElement.querySelector('.card-dots')?.classList.toggle('is-second', Math.abs(e.target.scrollLeft) > e.target.clientWidth / 2);
  }, { passive: true, capture: true });

  /* The photo of the card you chose grows into the product page */
  addEventListener('pageswap', (e) => {
    const next = e.viewTransition && e.activation?.entry?.url;
    if (!next) return;
    const card = $$('.card').find((c) => $('h3 a', c).href === next.split('#')[0] && c.matches(':hover, :focus-within, .is-chosen'));
    if (!card) return;
    $('.gallery')?.classList.add('is-leaving');
    const frame = $('[data-veil]', card);
    frame.style.viewTransitionName = 'piece';
    e.viewTransition.finished.finally(() => { frame.style.viewTransitionName = ''; $('.gallery')?.classList.remove('is-leaving'); }).catch(() => {});
  });
  document.addEventListener('click', (e) => {
    $$('.card.is-chosen').forEach((c) => c.classList.remove('is-chosen'));
    e.target.closest('.card')?.classList.add('is-chosen');
  });

  /* Cart panel. On the cart and checkout pages the bag icon stays a normal link. */
  const bag = $('#bag');
  const setCount = (count) => {
    const badge = $('[data-cart-count]');
    badge.textContent = count;
    badge.hidden = !count;
    $('[data-cart-link]').setAttribute('aria-label', t('Cart, :n items', { n: count }));
  };
  const fillBag = (html) => {
    const box = $('[data-bag]');
    box.innerHTML = html; // server-rendered and escaped
    setCount(+box.firstElementChild.dataset.count);
  };
  const closeBag = () => {
    if (!bag.open || bag.classList.contains('is-closing')) return;
    if (calm) { bag.close(); return; }
    bag.classList.add('is-closing');
    setTimeout(() => { bag.close(); bag.classList.remove('is-closing'); }, 370);
  };
  bag.addEventListener('cancel', (e) => { e.preventDefault(); closeBag(); });
  bag.addEventListener('click', (e) => { if (e.target === bag || e.target.closest('[data-close]')) { e.stopImmediatePropagation(); closeBag(); } });
  const openBag = (html) => { fillBag(html); if (!bag.open) bag.showModal(); };
  const getBag = async (url, options = {}) => {
    const res = await fetch(url, { ...options, headers: { 'X-Requested-With': 'fetch' } });
    if (!res.ok || res.redirected) throw new Error();
    return res.text();
  };
  /* The piece travels from its photo into the cart, once the curtain has opened */
  const settle = async (from, id) => {
    const target = $(`[data-line="${id}"] img`, bag);
    if (calm || !from || !target?.animate) return;
    target.scrollIntoView({ block: 'nearest' });
    target.style.opacity = 0;
    const a = from.getBoundingClientRect();
    try {
      await new Promise((done) => { setTimeout(done, 700); });
      const b = target.getBoundingClientRect();
      if (!bag.open || !b.width) return;
      const copy = el('img', 'pointer-events-none fixed object-cover');
      copy.src = from.currentSrc || from.src; copy.alt = '';
      Object.assign(copy.style, { left: `${b.left}px`, top: `${b.top}px`, width: `${b.width}px`, height: `${b.height}px`, transformOrigin: '0 0' });
      bag.append(copy);
      await copy.animate([
        { transform: `translate(${a.left - b.left}px, ${a.top - b.top}px) scale(${a.width / b.width}, ${a.height / b.height})`, opacity: 0 },
        { opacity: 1, offset: .25 },
        { transform: 'none', opacity: 1 },
      ], { duration: 950, easing: 'cubic-bezier(.3,.7,.1,1)' }).finished.catch(() => {});
      copy.remove();
    } finally { target.style.opacity = ''; }
  };
  const bagLink = $('[data-cart-link]');
  if (!$('[data-checkout]') && location.pathname !== bagLink.pathname) {
    bagLink.addEventListener('click', async (e) => {
      if (e.metaKey || e.ctrlKey || e.shiftKey) return;
      e.preventDefault();
      try { openBag(await getBag(bagLink.href)); } catch { location.href = bagLink.href; }
    });
  }
  bag.addEventListener('submit', async (e) => {
    e.preventDefault();
    const body = new FormData(e.target);
    const line = e.target.closest('[data-line]').dataset.line;
    $('[data-bag]').classList.add('is-loading');
    try {
      fillBag(await getBag(e.target.action, { method: 'POST', body }));
      ($(`[data-line="${line}"] select`, bag) ?? $('[data-close]', bag)).focus();
    } catch { location.href = bagLink.href; } finally { $('[data-bag]').classList.remove('is-loading'); }
  });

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

  /* Send the form, open the cart, and let the photo travel into it */
  const addToBag = async (form, photo, id) => {
    const button = $('button', form);
    button.disabled = true;
    try {
      const res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'X-Requested-With': 'fetch' } });
      const data = await res.json();
      if (data.error) throw new Error(data.error);
      if (data.ok) {
        openBag(data.bag);
        settle(photo, id);
      } else {
        toast(data.message, false);
        setCount(data.count);
      }
    } catch (err) {
      toast(err instanceof TypeError || err instanceof SyntaxError ? t('Not added: check your connection and try again.') : err.message, false);
    } finally {
      button.disabled = false;
    }
  };

  /* The outfit: each piece has its own small form */
  $$('[data-piece-form]').forEach((form) => form.addEventListener('submit', (e) => {
    e.preventDefault();
    addToBag(form, $('img', form.closest('li')), form.elements.variant_id.value);
  }));

  /* Product page */
  const product = $('[data-product]');
  if (product) {
    const gallery = $('[data-gallery]', product);
    const all = $$('img', gallery);
    let slides = all; // the photos of the chosen colour
    const lines = $('[data-lines]', product);
    const side = document.dir === 'rtl' ? -1 : 1; // browsers count scrollLeft down from 0 in Arabic
    // Phones swipe sideways; computers show the photos one under the other.
    const current = () => {
      if (gallery.scrollWidth > gallery.clientWidth + 2) return Math.round(Math.abs(gallery.scrollLeft) / gallery.clientWidth);
      const i = slides.findIndex((s) => s.getBoundingClientRect().bottom > innerHeight / 3);
      return Math.max(0, i);
    };
    const markLine = () => { const now = current(); [...lines.children].forEach((line, i) => line.classList.toggle('is-on', i === now)); };
    const showColor = (color) => {
      const own = all.some((s) => s.dataset.color === color);
      all.forEach((s) => { s.hidden = own && s.dataset.color !== '' && s.dataset.color !== color; });
      slides = all.filter((s) => !s.hidden);
      gallery.scrollLeft = 0;
      lines.replaceChildren(...(slides.length > 1 ? slides.map(() => el('i')) : []));
      markLine();
    };
    showColor(null);
    gallery.addEventListener('scroll', debounce(markLine, 40), { passive: true });

    /* Full screen: tap to come closer, scroll to look around */
    const zoom = $('#zoom');
    if (zoom) {
      const stage = $('[data-zoom-stage]', zoom);
      const image = $('[data-zoom-image]', zoom);
      let at = 0;
      const show = (i) => {
        at = (i + slides.length) % slides.length;
        stage.classList.remove('is-close');
        image.src = slides[at].src; image.alt = slides[at].alt;
        const count = $('[data-zoom-count]', zoom);
        if (count) count.textContent = `${at + 1} / ${slides.length}`;
      };
      const open = (i) => { $$('[data-zoom-step], [data-zoom-count]', zoom).forEach((n) => { n.hidden = slides.length < 2; }); show(i); zoom.showModal(); };
      all.forEach((slide) => slide.addEventListener('click', () => open(slides.indexOf(slide))));
      $('[data-zoom]', product).addEventListener('click', () => open(current()));
      $$('[data-zoom-step]', zoom).forEach((b) => b.addEventListener('click', () => show(at + +b.dataset.zoomStep)));
      stage.addEventListener('click', (e) => {
        const box = image.getBoundingClientRect();
        const [x, y] = [(e.clientX - box.left) / box.width, (e.clientY - box.top) / box.height];
        if (!stage.classList.toggle('is-close')) return;
        stage.scrollTo({ left: side * Math.abs(x * image.offsetWidth - stage.clientWidth / 2), top: y * image.offsetHeight - stage.clientHeight / 2, behavior: 'instant' });
      });
      zoom.addEventListener('keydown', (e) => {
        const step = { ArrowLeft: -side, ArrowRight: side }[e.key];
        if (step && slides.length > 1 && !stage.classList.contains('is-close')) { e.preventDefault(); show(at + step); }
      });
      zoom.addEventListener('close', () => { gallery.scrollTo({ left: side * at * gallery.clientWidth, behavior: 'instant' }); });
    }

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
        stock.className = `min-h-6 font-medium ${variant?.low ? 'text-ink' : 'text-soft'}`;
        stock.textContent = !variant ? t('Choose a size.') : variant.low ? t('Only :n left.', { n: variant.stock }) : t('In stock.');
        [...quantity.options].forEach((o) => { o.disabled = o.hidden = variant ? +o.value > variant.stock : false; });
        if (variant && +quantity.value > variant.stock) quantity.value = String(variant.stock);
      };
      /* Touching a crossed-out size opens "tell me when it is back" with that size chosen */
      const waiting = $('#waiting', product);
      if (waiting) {
        form.addEventListener('click', (e) => {
          const input = $('input[name="size"]:disabled', e.target.closest('label') ?? el('i'));
          const v = input && variants.find((x) => x.color === picked('color').value && x.size === input.value);
          if (!v) return;
          waiting.open = true;
          $('select', waiting).value = String(v.id);
          $('input[name="phone"]', waiting).focus({ preventScroll: true });
          waiting.scrollIntoView({ block: 'center', behavior: calm ? 'auto' : 'smooth' });
        });
      }
      form.addEventListener('change', (e) => {
        refresh();
        if (e.target.name === 'color') {
          showColor(e.target.value);
          gallery.classList.remove('is-changing');
          void gallery.offsetWidth; // start the light again
          gallery.classList.add('is-changing');
        }
      });
      refresh();
      showColor(picked('color').value);

      /* Phones: name, price and button stay in reach until the real button is on screen */
      const bar = $('[data-buy-bar]');
      const add = $('[data-add]', form);
      if ('IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => {
          const up = !entry.isIntersecting && entry.boundingClientRect.top > 0;
          bar.classList.toggle('is-up', up);
          bar.inert = !up;
        }).observe(add);
      }
      $('button', bar).addEventListener('click', () => {
        if (!idField.value) $('input[name="size"]', form).closest('fieldset').scrollIntoView({ block: 'center', behavior: calm ? 'auto' : 'smooth' });
        form.requestSubmit();
      });

      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!idField.value) {
          stock.className = 'min-h-6 font-medium text-alarm';
          stock.textContent = t('Choose a size first.');
          $('input[name="size"]:not(:disabled)', form)?.focus({ preventScroll: true });
          return;
        }
        addToBag(form, slides[current()], idField.value);
      });
    }
  }

  /* Hearts, and the satin over private photos */
  document.addEventListener('submit', async (e) => {
    const form = e.target.closest('[data-heart], [data-lift]');
    if (!form) return;
    e.preventDefault();
    const button = $('button', form);
    if (button.getAttribute('aria-busy')) return;
    button.setAttribute('aria-busy', 'true');
    try {
      const res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'X-Requested-With': 'fetch' } });
      const data = await res.json();
      if (data.error) throw new Error(data.error);
      if ('lift' in form.dataset) { location.reload(); return; } // same place on the page, photos uncovered
      $$(`[data-heart] input[name="product_id"][value="${form.elements.product_id.value}"]`).forEach((i) => $('button', i.form).setAttribute('aria-pressed', data.on));
    } catch (err) {
      form.submit(); // the plain way still works, and says what is wrong
    }
    button.removeAttribute('aria-busy');
  });

  document.addEventListener('change', (e) => e.target.closest('[data-autosubmit]')?.requestSubmit());
  $$('[data-submit-once]').forEach((f) => f.addEventListener('submit', () => { $$('button:not([type=button])', f).forEach((b) => { b.disabled = true; }); }));
  addEventListener('pageshow', (e) => { if (e.persisted) $$('[data-submit-once] button').forEach((b) => { b.disabled = false; }); });

  /* Checkout total follows the wilaya */
  const checkout = $('[data-checkout]');
  if (checkout) {
    const select = $('#wilaya', checkout);
    const gift = $('[data-gift]', checkout);
    const update = () => {
      const fee = select.selectedOptions[0]?.dataset.fee;
      if (fee !== undefined) $('[data-delivery]', checkout).textContent = +fee ? money(fee) : t('Free');
      if (gift) $('[data-gift-line]', checkout).hidden = !gift.checked;
      const off = checkout.dataset.promo === 'delivery' ? +(fee ?? 0) : +checkout.dataset.discount;
      if (checkout.dataset.promo === 'delivery' && off) $('[data-discount-line]', checkout).textContent = money(-off);
      $('[data-total]', checkout).textContent = money(+checkout.dataset.subtotal + +(fee ?? 0) + (gift?.checked ? +gift.dataset.gift : 0) - off);
    };
    select.addEventListener('change', update);
    gift?.addEventListener('change', update);
    update();
  }
})();
