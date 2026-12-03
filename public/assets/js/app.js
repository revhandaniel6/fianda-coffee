// Customer storefront logic: menu filtering, cart persistence, checkout, reservations, and visitor reviews.
(function () {
  const api = window.FiandaApi;
  if (!api) return;

  const CATEGORY_LABELS = {
    'kopi-susu': 'Kopi Susu',
    'manual-brew': 'Manual Brew & Espresso',
    'non-kopi': 'Non-Kopi',
    'makanan': 'Makanan & Camilan',
    'roastery-beans': 'Biji Sangrai'
  };

  const state = {
    category: 'all',
    search: '',
    cart: loadCart(),
    menuCache: []
  };

  function formatIdr(amount) {
    return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
  }

  function loadCart() {
    try {
      const raw = localStorage.getItem('fianda_cart_v1');
      if (!raw) return [];
      const parsed = JSON.parse(raw);
      return Array.isArray(parsed) ? parsed : [];
    } catch (e) {
      return [];
    }
  }

  function saveCart() {
    try {
      localStorage.setItem('fianda_cart_v1', JSON.stringify(state.cart));
    } catch (e) {}
  }

  function getCartQty(id) {
    const found = state.cart.find((item) => Number(item.id) === Number(id));
    return found ? found.qty : 0;
  }

  function addToCart(id, name, price) {
    const numId = Number(id);
    const numPrice = Number(price);
    const existing = state.cart.find((item) => Number(item.id) === numId);
    if (existing) {
      existing.qty += 1;
    } else {
      state.cart.push({ id: numId, name: String(name), price: numPrice, qty: 1 });
    }
    saveCart();
    syncCartUI();
  }

  function updateCartQty(id, delta) {
    const numId = Number(id);
    const idx = state.cart.findIndex((item) => Number(item.id) === numId);
    if (idx === -1) return;
    state.cart[idx].qty += delta;
    if (state.cart[idx].qty <= 0) {
      state.cart.splice(idx, 1);
    }
    saveCart();
    syncCartUI();
  }

  function clearCart() {
    state.cart = [];
    saveCart();
    syncCartUI();
  }

  const cartCountEl = document.getElementById('header-cart-count');
  const openCartBtn = document.getElementById('open-cart-btn');
  const closeCartBtn = document.getElementById('close-cart-btn');
  const cartDrawer = document.getElementById('cart-drawer');
  const cartBrowseBtn = document.getElementById('cart-browse-btn');
  const cartEmptyEl = document.getElementById('cart-empty');
  const cartActiveEl = document.getElementById('cart-active-content');
  const cartItemsList = document.getElementById('cart-items-list');
  const cartTotalText = document.getElementById('cart-total-text');
  const orderSuccessView = document.getElementById('order-success-view');
  const orderFeedback = document.getElementById('order-feedback');

  function createStepper(id, name, price, qty) {
    const wrap = document.createElement('div');
    wrap.className = 'qty-stepper';

    const decBtn = document.createElement('button');
    decBtn.type = 'button';
    decBtn.setAttribute('aria-label', 'Kurangi ' + name);
    decBtn.textContent = '-';
    decBtn.addEventListener('click', function () {
      updateCartQty(id, -1);
    });

    const countSpan = document.createElement('span');
    countSpan.textContent = String(qty);

    const incBtn = document.createElement('button');
    incBtn.type = 'button';
    incBtn.setAttribute('aria-label', 'Tambah ' + name);
    incBtn.textContent = '+';
    incBtn.addEventListener('click', function () {
      updateCartQty(id, 1);
    });

    wrap.appendChild(decBtn);
    wrap.appendChild(countSpan);
    wrap.appendChild(incBtn);
    return wrap;
  }

  function syncCardActionSlots() {
    document.querySelectorAll('.js-card-action-slot').forEach(function (slot) {
      const id = Number(slot.dataset.id);
      const name = slot.dataset.name || '';
      const price = Number(slot.dataset.price || 0);
      const qty = getCartQty(id);
      slot.replaceChildren();
      if (qty > 0) {
        slot.appendChild(createStepper(id, name, price, qty));
      } else {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn btn-secondary btn-small';
        btn.textContent = 'Tambah';
        btn.addEventListener('click', function () {
          addToCart(id, name, price);
        });
        slot.appendChild(btn);
      }
    });
  }

  function syncCartUI() {
    const totalCount = state.cart.reduce((sum, item) => sum + item.qty, 0);
    const totalAmount = state.cart.reduce((sum, item) => sum + item.qty * item.price, 0);

    if (cartCountEl) {
      cartCountEl.textContent = '(' + totalCount + ')';
    }

    if (cartItemsList && cartTotalText && cartEmptyEl && cartActiveEl) {
      cartItemsList.replaceChildren();
      if (state.cart.length === 0) {
        cartEmptyEl.hidden = false;
        cartActiveEl.hidden = true;
      } else {
        cartEmptyEl.hidden = true;
        cartActiveEl.hidden = false;
        state.cart.forEach(function (item) {
          const row = document.createElement('div');
          row.className = 'cart-row';

          const top = document.createElement('div');
          top.className = 'cart-row-top';

          const titleWrap = document.createElement('div');
          const title = document.createElement('strong');
          title.textContent = item.name;
          const unitPrice = document.createElement('div');
          unitPrice.className = 'price-meta-note';
          unitPrice.textContent = formatIdr(item.price) + ' / porsi';
          titleWrap.appendChild(title);
          titleWrap.appendChild(unitPrice);

          const subtotal = document.createElement('strong');
          subtotal.textContent = formatIdr(item.price * item.qty);

          top.appendChild(titleWrap);
          top.appendChild(subtotal);

          const controls = document.createElement('div');
          controls.className = 'cart-row-controls';
          controls.appendChild(createStepper(item.id, item.name, item.price, item.qty));

          const removeBtn = document.createElement('button');
          removeBtn.type = 'button';
          removeBtn.className = 'btn btn-secondary btn-small';
          removeBtn.textContent = 'Hapus';
          removeBtn.addEventListener('click', function () {
            updateCartQty(item.id, -item.qty);
          });
          controls.appendChild(removeBtn);

          row.appendChild(top);
          row.appendChild(controls);
          cartItemsList.appendChild(row);
        });
        cartTotalText.textContent = formatIdr(totalAmount);
      }
    }

    syncCardActionSlots();
  }

  function bindFeaturedButtons() {
    document.querySelectorAll('.js-add-to-cart').forEach(function (btn) {
      if (btn.dataset.bound === '1') return;
      btn.dataset.bound = '1';
      btn.addEventListener('click', function () {
        addToCart(btn.dataset.id, btn.dataset.name, btn.dataset.price);
        if (cartDrawer && openCartBtn) {
          if (orderSuccessView) orderSuccessView.hidden = true;
          window.FiandaDrawer.open(cartDrawer, openCartBtn);
        }
      });
    });
  }

  bindFeaturedButtons();

  if (openCartBtn && cartDrawer) {
    openCartBtn.addEventListener('click', function () {
      if (orderSuccessView && state.cart.length > 0) {
        orderSuccessView.hidden = true;
      }
      window.FiandaDrawer.open(cartDrawer, openCartBtn);
    });
  }
  if (closeCartBtn) {
    closeCartBtn.addEventListener('click', function () {
      window.FiandaDrawer.close();
    });
  }
  if (cartBrowseBtn) {
    cartBrowseBtn.addEventListener('click', function () {
      window.FiandaDrawer.close();
      const menuEl = document.getElementById('menu');
      if (menuEl) menuEl.scrollIntoView({ behavior: 'smooth' });
    });
  }

  const serviceSelect = document.getElementById('ord-service');
  const locationLabel = document.getElementById('ord-location-label');
  const locationInput = document.getElementById('ord-location');
  if (serviceSelect && locationLabel && locationInput) {
    serviceSelect.addEventListener('change', function () {
      if (serviceSelect.value === 'dine_in') {
        locationLabel.textContent = 'Nomor Meja atau Pilihan Area';
        locationInput.placeholder = 'Contoh: Meja 4 Indoor atau Rooftop';
        locationInput.required = true;
      } else if (serviceSelect.value === 'delivery') {
        locationLabel.textContent = 'Alamat Lengkap Pengantaran (Payakumbuh)';
        locationInput.placeholder = 'Jalan, kelurahan, patokan rumah...';
        locationInput.required = true;
      } else {
        locationLabel.textContent = 'Catatan Waktu Ambil di Kasir (Opsional)';
        locationInput.placeholder = 'Contoh: Diambil pukul 16.30 WIB';
        locationInput.required = false;
      }
    });
  }

  const menuGrid = document.getElementById('menu-grid');
  const menuLoading = document.getElementById('menu-loading');
  const menuEmpty = document.getElementById('menu-empty');
  const menuError = document.getElementById('menu-error');
  const menuErrorDetail = document.getElementById('menu-error-detail');
  const menuSearchInput = document.getElementById('menu-search');
  const tabList = document.getElementById('menu-tablist');
  const retryMenuBtn = document.getElementById('retry-menu-btn');
  const resetFilterBtn = document.getElementById('reset-menu-filter-btn');

  function renderMenuItems(items) {
    if (!menuGrid) return;
    menuGrid.replaceChildren();
    if (!items || items.length === 0) {
      menuGrid.hidden = true;
      if (menuEmpty) menuEmpty.hidden = false;
      return;
    }

    if (menuEmpty) menuEmpty.hidden = true;
    menuGrid.hidden = false;

    items.forEach(function (item) {
      const card = document.createElement('article');
      card.className = 'menu-card';
      card.dataset.menuId = String(item.id);

      const img = document.createElement('img');
      img.className = 'menu-card-thumb';
      img.src = item.image_path;
      img.width = 1200;
      img.height = 896;
      img.loading = 'lazy';
      img.alt = item.name;

      const body = document.createElement('div');
      body.className = 'menu-card-body';

      const meta = document.createElement('div');
      meta.className = 'menu-card-meta';
      const catSpan = document.createElement('span');
      catSpan.textContent = CATEGORY_LABELS[item.category] || item.category;
      const srcSpan = document.createElement('span');
      srcSpan.textContent = item.is_verified_price ? 'Harga Google' : 'Katalog Awal';
      meta.appendChild(catSpan);
      meta.appendChild(srcSpan);

      const title = document.createElement('h3');
      title.className = 'menu-card-title';
      title.textContent = item.name;

      const desc = document.createElement('p');
      desc.className = 'menu-card-desc';
      desc.textContent = item.description;

      const footer = document.createElement('div');
      footer.className = 'menu-card-footer';

      const priceWrap = document.createElement('div');
      const priceSpan = document.createElement('span');
      priceSpan.className = 'price-tag';
      priceSpan.textContent = formatIdr(item.price_idr);
      priceWrap.appendChild(priceSpan);

      const actionSlot = document.createElement('div');
      actionSlot.className = 'js-card-action-slot';
      actionSlot.dataset.id = String(item.id);
      actionSlot.dataset.name = item.name;
      actionSlot.dataset.price = String(item.price_idr);

      footer.appendChild(priceWrap);
      footer.appendChild(actionSlot);

      body.appendChild(meta);
      body.appendChild(title);
      body.appendChild(desc);
      body.appendChild(footer);

      card.appendChild(img);
      card.appendChild(body);
      menuGrid.appendChild(card);
    });

    syncCardActionSlots();
  }

  async function fetchMenu() {
    if (!menuGrid) return;
    if (menuLoading) menuLoading.hidden = false;
    if (menuError) menuError.hidden = true;
    if (menuEmpty) menuEmpty.hidden = true;
    menuGrid.hidden = true;

    try {
      const data = await api.getMenu(state.category, state.search);
      state.menuCache = data.items || [];
      if (menuLoading) menuLoading.hidden = true;
      renderMenuItems(state.menuCache);
    } catch (err) {
      if (menuLoading) menuLoading.hidden = true;
      if (menuError) menuError.hidden = false;
      if (menuErrorDetail) menuErrorDetail.textContent = err.message || 'Gagal memuat daftar menu.';
    }
  }

  if (tabList) {
    const tabs = Array.from(tabList.querySelectorAll('[role="tab"]'));
    function activateTab(tab) {
      tabs.forEach(function (t) {
        const selected = t === tab;
        t.setAttribute('aria-selected', String(selected));
        t.setAttribute('tabindex', selected ? '0' : '-1');
      });
      state.category = tab.dataset.category || 'all';
      fetchMenu();
    }

    tabs.forEach(function (tab, index) {
      tab.addEventListener('click', function () {
        activateTab(tab);
      });
      tab.addEventListener('keydown', function (e) {
        let nextIndex = null;
        if (e.key === 'ArrowRight') nextIndex = (index + 1) % tabs.length;
        if (e.key === 'ArrowLeft') nextIndex = (index - 1 + tabs.length) % tabs.length;
        if (nextIndex !== null) {
          e.preventDefault();
          tabs[nextIndex].focus();
          activateTab(tabs[nextIndex]);
        }
      });
    });
  }

  let searchTimer = null;
  if (menuSearchInput) {
    menuSearchInput.addEventListener('input', function () {
      state.search = menuSearchInput.value;
      clearTimeout(searchTimer);
      searchTimer = setTimeout(fetchMenu, 220);
    });
  }

  if (retryMenuBtn) {
    retryMenuBtn.addEventListener('click', fetchMenu);
  }
  if (resetFilterBtn) {
    resetFilterBtn.addEventListener('click', function () {
      state.category = 'all';
      state.search = '';
      if (menuSearchInput) menuSearchInput.value = '';
      const allTab = document.getElementById('tab-all');
      if (allTab && tabList) {
        tabList.querySelectorAll('[role="tab"]').forEach(function (t) {
          const isAll = t === allTab;
          t.setAttribute('aria-selected', String(isAll));
          t.setAttribute('tabindex', isAll ? '0' : '-1');
        });
      }
      fetchMenu();
    });
  }

  const checkoutForm = document.getElementById('checkout-form');
  const checkoutSubmitBtn = document.getElementById('checkout-submit-btn');
  const createdOrderCodeEl = document.getElementById('created-order-code');
  const trackCreatedOrderLink = document.getElementById('track-created-order-link');
  const newOrderBtn = document.getElementById('new-order-btn');

  if (checkoutForm) {
    checkoutForm.addEventListener('submit', async function (e) {
      e.preventDefault();
      if (orderFeedback) orderFeedback.hidden = true;

      if (state.cart.length === 0) {
        if (orderFeedback) {
          orderFeedback.className = 'feedback-banner feedback-error';
          orderFeedback.textContent = 'Keranjang masih kosong. Pilih minimal satu menu.';
          orderFeedback.hidden = false;
        }
        return;
      }

      const payload = {
        customer_name: document.getElementById('ord-name').value.trim(),
        customer_phone: document.getElementById('ord-phone').value.trim(),
        service_type: document.getElementById('ord-service').value,
        table_or_address: document.getElementById('ord-location').value.trim(),
        notes: document.getElementById('ord-notes').value.trim(),
        items: state.cart.map((item) => ({ id: item.id, qty: item.qty }))
      };

      if (checkoutSubmitBtn) {
        checkoutSubmitBtn.disabled = true;
        checkoutSubmitBtn.textContent = 'Mengirim pesanan...';
      }

      try {
        const data = await api.createOrder(payload);
        const code = data.order.order_code;
        clearCart();
        checkoutForm.reset();
        if (cartEmptyEl) cartEmptyEl.hidden = true;
        if (cartActiveEl) cartActiveEl.hidden = true;
        if (createdOrderCodeEl) createdOrderCodeEl.textContent = code;
        if (trackCreatedOrderLink) trackCreatedOrderLink.href = api.trackPageUrl(code);
        if (orderSuccessView) orderSuccessView.hidden = false;
      } catch (err) {
        if (orderFeedback) {
          orderFeedback.className = 'feedback-banner feedback-error';
          orderFeedback.textContent = err.message;
          orderFeedback.hidden = false;
        }
      } finally {
        if (checkoutSubmitBtn) {
          checkoutSubmitBtn.disabled = false;
          checkoutSubmitBtn.textContent = 'Kirim Pesanan ke Kasir';
        }
      }
    });
  }

  if (newOrderBtn) {
    newOrderBtn.addEventListener('click', function () {
      if (orderSuccessView) orderSuccessView.hidden = true;
      syncCartUI();
      window.FiandaDrawer.close();
      const menuEl = document.getElementById('menu');
      if (menuEl) menuEl.scrollIntoView({ behavior: 'smooth' });
    });
  }

  const resForm = document.getElementById('reservation-form');
  const resSubmitBtn = document.getElementById('res-submit-btn');
  const resFeedback = document.getElementById('res-feedback');

  if (resForm) {
    resForm.addEventListener('submit', async function (e) {
      e.preventDefault();
      if (resFeedback) resFeedback.hidden = true;

      const payload = {
        customer_name: document.getElementById('res-name').value.trim(),
        customer_phone: document.getElementById('res-phone').value.trim(),
        reservation_date: document.getElementById('res-date').value,
        reservation_time: document.getElementById('res-time').value,
        party_size: Number(document.getElementById('res-size').value),
        seating_area: document.getElementById('res-area').value,
        notes: document.getElementById('res-notes').value.trim()
      };

      if (resSubmitBtn) {
        resSubmitBtn.disabled = true;
        resSubmitBtn.textContent = 'Menyimpan reservasi...';
      }

      try {
        const data = await api.createReservation(payload);
        const r = data.reservation;
        if (resFeedback) {
          resFeedback.className = 'feedback-banner feedback-success';
          resFeedback.replaceChildren();
          const strong = document.createElement('strong');
          strong.textContent = 'Reservasi tercatat dengan kode ' + r.booking_code + '. ';
          const detail = document.createElement('span');
          detail.textContent = r.party_size + ' orang di area ' + r.seating_area + ' pada ' + r.reservation_date + ' pukul ' + r.reservation_time + ' WIB. ';
          const link = document.createElement('a');
          link.href = api.trackPageUrl(r.booking_code);
          link.textContent = 'Lacak reservasi';
          resFeedback.appendChild(strong);
          resFeedback.appendChild(detail);
          resFeedback.appendChild(link);
          resFeedback.hidden = false;
        }
        resForm.reset();
      } catch (err) {
        if (resFeedback) {
          resFeedback.className = 'feedback-banner feedback-error';
          resFeedback.textContent = err.message;
          resFeedback.hidden = false;
        }
      } finally {
        if (resSubmitBtn) {
          resSubmitBtn.disabled = false;
          resSubmitBtn.textContent = 'Ajukan Reservasi Meja';
        }
      }
    });
  }

  const reviewForm = document.getElementById('review-form');
  const reviewSubmitBtn = document.getElementById('review-submit-btn');
  const reviewFeedback = document.getElementById('review-feedback');
  const reviewList = document.getElementById('review-list');

  function createReviewElement(n) {
    const item = document.createElement('article');
    item.className = 'review-item';

    const top = document.createElement('div');
    top.className = 'review-top';

    const authorWrap = document.createElement('div');
    authorWrap.className = 'review-author-wrap';

    const avatar = document.createElement('span');
    avatar.className = 'initial-avatar';
    avatar.setAttribute('aria-hidden', 'true');
    avatar.textContent = (n.author_name || 'P').charAt(0).toUpperCase();

    const nameBox = document.createElement('div');
    const strong = document.createElement('strong');
    strong.textContent = n.author_name;
    const src = document.createElement('div');
    src.className = 'review-source';
    src.textContent = n.source_label;
    nameBox.appendChild(strong);
    nameBox.appendChild(src);

    authorWrap.appendChild(avatar);
    authorWrap.appendChild(nameBox);

    const ratingEl = document.createElement('span');
    ratingEl.className = 'review-rating';
    ratingEl.textContent = n.rating + ' / 5 bintang';

    top.appendChild(authorWrap);
    top.appendChild(ratingEl);

    const commentEl = document.createElement('p');
    commentEl.className = 'review-comment';
    commentEl.textContent = n.comment;

    item.appendChild(top);
    item.appendChild(commentEl);
    return item;
  }

  if (reviewForm) {
    reviewForm.addEventListener('submit', async function (e) {
      e.preventDefault();
      if (reviewFeedback) reviewFeedback.hidden = true;

      const payload = {
        author_name: document.getElementById('rev-author').value.trim(),
        rating: Number(document.getElementById('rev-rating').value),
        comment: document.getElementById('rev-comment').value.trim()
      };

      if (reviewSubmitBtn) {
        reviewSubmitBtn.disabled = true;
        reviewSubmitBtn.textContent = 'Mengirim catatan...';
      }

      try {
        const data = await api.createReview(payload);
        if (reviewList) {
          reviewList.prepend(createReviewElement(data.note));
        }
        if (reviewFeedback) {
          reviewFeedback.className = 'feedback-banner feedback-success';
          reviewFeedback.textContent = 'Terima kasih. Catatan Anda sudah tersimpan.';
          reviewFeedback.hidden = false;
        }
        reviewForm.reset();
      } catch (err) {
        if (reviewFeedback) {
          reviewFeedback.className = 'feedback-banner feedback-error';
          reviewFeedback.textContent = err.message;
          reviewFeedback.hidden = false;
        }
      } finally {
        if (reviewSubmitBtn) {
          reviewSubmitBtn.disabled = false;
          reviewSubmitBtn.textContent = 'Kirim Catatan Pengunjung';
        }
      }
    });
  }

  // Hydrate dynamic schedule, featured items, menu, and reviews when running in GitHub Pages static mode
  if (api.isStaticMode) {
    const hours = api.getHoursStatus();
    const statusBadge = document.getElementById('hero-status-badge');
    const statusText = document.getElementById('hero-status-text');
    const todayHoursEl = document.getElementById('hero-today-hours');
    if (statusBadge && statusText && todayHoursEl) {
      statusBadge.className = 'status-badge ' + (hours.is_open ? 'status-open' : 'status-closed');
      statusText.textContent = hours.status_text;
      todayHoursEl.textContent = 'Hari ini (' + hours.day_name + '): ' + hours.today_hours;
    }

    const resDateInput = document.getElementById('res-date');
    if (resDateInput) {
      resDateInput.value = hours.today_date;
      resDateInput.min = hours.today_date;
    }

    const hoursListEl = document.getElementById('hours-list');
    if (hoursListEl) {
      hoursListEl.replaceChildren();
      Object.keys(hours.schedule).forEach(function (k) {
        const slot = hours.schedule[k];
        const li = document.createElement('li');
        if (Number(k) === hours.today_iso_day) li.className = 'is-today';
        const dSpan = document.createElement('span');
        dSpan.textContent = slot.day + (Number(k) === hours.today_iso_day ? ' (Hari ini)' : '');
        const tSpan = document.createElement('span');
        tSpan.className = 'hours-time';
        tSpan.textContent = slot.display;
        li.appendChild(dSpan);
        li.appendChild(tSpan);
        hoursListEl.appendChild(li);
      });
    }

    fetchMenu();
    api.getReviews().then(function (data) {
      if (reviewList && Array.isArray(data.notes)) {
        reviewList.replaceChildren();
        data.notes.forEach(function (note) {
          reviewList.appendChild(createReviewElement(note));
        });
      }
    });
  }

  syncCartUI();
})();
