// Admin cashier & kitchen panel interactions.
(function () {
  const mainEl = document.getElementById('main-content');
  if (!mainEl) return;

  const csrfToken = mainEl.dataset.csrf || '';
  const isAuthed = mainEl.dataset.authed === '1';

  const SERVICE_LABELS = {
    dine_in: 'Dine-in',
    pickup: 'Pickup Kasir',
    delivery: 'Delivery'
  };

  function formatIdr(val) {
    return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
  }

  // Login screen handler
  const loginForm = document.getElementById('admin-login-form');
  const loginFeedback = document.getElementById('login-feedback');
  const loginSubmitBtn = document.getElementById('login-submit-btn');

  if (loginForm) {
    loginForm.addEventListener('submit', async function (e) {
      e.preventDefault();
      if (loginFeedback) loginFeedback.hidden = true;

      const username = document.getElementById('adm-username').value.trim();
      const password = document.getElementById('adm-password').value;

      if (loginSubmitBtn) {
        loginSubmitBtn.disabled = true;
        loginSubmitBtn.textContent = 'Memeriksa akun...';
      }

      try {
        const resp = await fetch('/api/admin.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          body: JSON.stringify({ action: 'login', username, password })
        });
        const data = await resp.json();
        if (!resp.ok) {
          throw new Error(data.error || 'Gagal masuk.');
        }
        window.location.reload();
      } catch (err) {
        if (loginFeedback) {
          loginFeedback.className = 'feedback-banner feedback-error';
          loginFeedback.textContent = err.message;
          loginFeedback.hidden = false;
        }
      } finally {
        if (loginSubmitBtn) {
          loginSubmitBtn.disabled = false;
          loginSubmitBtn.textContent = 'Masuk ke Panel Kasir';
        }
      }
    });
  }

  if (!isAuthed) return;

  const loadingEl = document.getElementById('admin-loading');
  const errorEl = document.getElementById('admin-error');
  const errorDetail = document.getElementById('admin-error-detail');
  const workspaceEl = document.getElementById('admin-workspace');
  const actionFeedback = document.getElementById('admin-action-feedback');

  function showActionMessage(msg, isError) {
    if (!actionFeedback) return;
    actionFeedback.className = 'feedback-banner ' + (isError ? 'feedback-error' : 'feedback-success');
    actionFeedback.textContent = msg;
    actionFeedback.hidden = false;
  }

  // Tab navigation with arrow keys
  const tabList = document.getElementById('admin-tablist');
  if (tabList) {
    const tabs = Array.from(tabList.querySelectorAll('[role="tab"]'));
    function selectTab(tab) {
      tabs.forEach(function (t) {
        const active = t === tab;
        t.setAttribute('aria-selected', String(active));
        t.setAttribute('tabindex', active ? '0' : '-1');
        const panel = document.getElementById(t.getAttribute('aria-controls'));
        if (panel) panel.hidden = !active;
      });
    }
    tabs.forEach(function (tab, idx) {
      tab.addEventListener('click', function () {
        selectTab(tab);
      });
      tab.addEventListener('keydown', function (e) {
        let next = null;
        if (e.key === 'ArrowRight') next = (idx + 1) % tabs.length;
        if (e.key === 'ArrowLeft') next = (idx - 1 + tabs.length) % tabs.length;
        if (next !== null) {
          e.preventDefault();
          tabs[next].focus();
          selectTab(tabs[next]);
        }
      });
    });
  }

  async function updateEntityStatus(entity, id, status) {
    try {
      const resp = await fetch('/api/admin.php', {
        method: 'PATCH',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
          'X-CSRF-Token': csrfToken
        },
        body: JSON.stringify({ entity, id, status })
      });
      const data = await resp.json();
      if (!resp.ok) throw new Error(data.error || 'Gagal memperbarui status.');
      showActionMessage('Status berhasil diperbarui.', false);
      loadDashboard();
    } catch (err) {
      showActionMessage(err.message, true);
    }
  }

  async function updateMenuItem(payload) {
    try {
      const resp = await fetch('/api/menu.php', {
        method: 'PATCH',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
          'X-CSRF-Token': csrfToken
        },
        body: JSON.stringify(payload)
      });
      const data = await resp.json();
      if (!resp.ok) throw new Error(data.error || 'Gagal memperbarui menu.');
      showActionMessage('Perubahan menu disimpan.', false);
      loadDashboard();
    } catch (err) {
      showActionMessage(err.message, true);
    }
  }

  async function deleteMenuItem(id, name) {
    if (!window.confirm('Hapus menu "' + name + '" dari katalog?')) return;
    try {
      const resp = await fetch('/api/menu.php', {
        method: 'DELETE',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
          'X-CSRF-Token': csrfToken
        },
        body: JSON.stringify({ id })
      });
      const data = await resp.json();
      if (!resp.ok) throw new Error(data.error || 'Gagal menghapus menu.');
      showActionMessage('Menu "' + name + '" telah dihapus.', false);
      loadDashboard();
    } catch (err) {
      showActionMessage(err.message, true);
    }
  }

  function renderOrders(orders, statusLabels) {
    const emptyEl = document.getElementById('orders-empty');
    const wrapEl = document.getElementById('orders-table-wrap');
    const tbody = document.getElementById('orders-tbody');
    if (!tbody || !emptyEl || !wrapEl) return;

    tbody.replaceChildren();
    if (!orders || orders.length === 0) {
      emptyEl.hidden = false;
      wrapEl.hidden = true;
      return;
    }

    emptyEl.hidden = true;
    wrapEl.hidden = false;

    orders.forEach(function (ord) {
      const tr = document.createElement('tr');

      const tdCode = document.createElement('td');
      const codeChip = document.createElement('span');
      codeChip.className = 'code-chip';
      codeChip.textContent = ord.order_code;
      const timeEl = document.createElement('div');
      timeEl.className = 'review-source';
      timeEl.textContent = ord.created_at;
      tdCode.appendChild(codeChip);
      tdCode.appendChild(timeEl);

      const tdCust = document.createElement('td');
      const nameEl = document.createElement('strong');
      nameEl.textContent = ord.customer_name;
      const phoneEl = document.createElement('div');
      phoneEl.className = 'review-source';
      phoneEl.textContent = ord.customer_phone;
      tdCust.appendChild(nameEl);
      tdCust.appendChild(phoneEl);

      const tdLoc = document.createElement('td');
      const svcEl = document.createElement('strong');
      svcEl.textContent = SERVICE_LABELS[ord.service_type] || ord.service_type;
      const addrEl = document.createElement('div');
      addrEl.className = 'review-source';
      addrEl.textContent = ord.table_or_address + (ord.notes ? ' | Catatan: ' + ord.notes : '');
      tdLoc.appendChild(svcEl);
      tdLoc.appendChild(addrEl);

      const tdItems = document.createElement('td');
      const ul = document.createElement('ul');
      ul.style.margin = '0';
      ul.style.paddingLeft = '1.1rem';
      (ord.items || []).forEach(function (it) {
        const li = document.createElement('li');
        li.textContent = it.qty + 'x ' + it.item_name;
        ul.appendChild(li);
      });
      tdItems.appendChild(ul);

      const tdTotal = document.createElement('td');
      tdTotal.style.fontWeight = '700';
      tdTotal.textContent = formatIdr(ord.total_idr);

      const tdAct = document.createElement('td');
      const select = document.createElement('select');
      select.className = 'select-input';
      select.setAttribute('aria-label', 'Ubah status pesanan ' + ord.order_code);
      Object.keys(statusLabels).forEach(function (stKey) {
        const opt = document.createElement('option');
        opt.value = stKey;
        opt.textContent = statusLabels[stKey];
        if (stKey === ord.status) opt.selected = true;
        select.appendChild(opt);
      });
      select.addEventListener('change', function () {
        updateEntityStatus('order', ord.id, select.value);
      });
      tdAct.appendChild(select);

      tr.appendChild(tdCode);
      tr.appendChild(tdCust);
      tr.appendChild(tdLoc);
      tr.appendChild(tdItems);
      tr.appendChild(tdTotal);
      tr.appendChild(tdAct);
      tbody.appendChild(tr);
    });
  }

  function renderReservations(reservations, statusLabels) {
    const emptyEl = document.getElementById('reservations-empty');
    const wrapEl = document.getElementById('reservations-table-wrap');
    const tbody = document.getElementById('reservations-tbody');
    if (!tbody || !emptyEl || !wrapEl) return;

    tbody.replaceChildren();
    if (!reservations || reservations.length === 0) {
      emptyEl.hidden = false;
      wrapEl.hidden = true;
      return;
    }

    emptyEl.hidden = true;
    wrapEl.hidden = false;

    reservations.forEach(function (res) {
      const tr = document.createElement('tr');

      const tdCode = document.createElement('td');
      const chip = document.createElement('span');
      chip.className = 'code-chip';
      chip.textContent = res.booking_code;
      tdCode.appendChild(chip);

      const tdCust = document.createElement('td');
      const nameEl = document.createElement('strong');
      nameEl.textContent = res.customer_name;
      const phoneEl = document.createElement('div');
      phoneEl.className = 'review-source';
      phoneEl.textContent = res.customer_phone;
      tdCust.appendChild(nameEl);
      tdCust.appendChild(phoneEl);

      const tdWhen = document.createElement('td');
      tdWhen.textContent = res.reservation_date + ' · ' + res.reservation_time + ' WIB · ' + res.party_size + ' org (' + res.seating_area + ')';

      const tdNotes = document.createElement('td');
      tdNotes.textContent = res.notes || '-';

      const tdAct = document.createElement('td');
      const select = document.createElement('select');
      select.className = 'select-input';
      select.setAttribute('aria-label', 'Ubah status reservasi ' + res.booking_code);
      Object.keys(statusLabels).forEach(function (stKey) {
        const opt = document.createElement('option');
        opt.value = stKey;
        opt.textContent = statusLabels[stKey];
        if (stKey === res.status) opt.selected = true;
        select.appendChild(opt);
      });
      select.addEventListener('change', function () {
        updateEntityStatus('reservation', res.id, select.value);
      });
      tdAct.appendChild(select);

      tr.appendChild(tdCode);
      tr.appendChild(tdCust);
      tr.appendChild(tdWhen);
      tr.appendChild(tdNotes);
      tr.appendChild(tdAct);
      tbody.appendChild(tr);
    });
  }

  function renderAdminMenu(items, categoryLabels) {
    const emptyEl = document.getElementById('admin-menu-empty');
    const wrapEl = document.getElementById('admin-menu-table-wrap');
    const tbody = document.getElementById('admin-menu-tbody');
    if (!tbody || !emptyEl || !wrapEl) return;

    tbody.replaceChildren();
    if (!items || items.length === 0) {
      emptyEl.hidden = false;
      wrapEl.hidden = true;
      return;
    }

    emptyEl.hidden = true;
    wrapEl.hidden = false;

    items.forEach(function (item) {
      const tr = document.createElement('tr');

      const tdName = document.createElement('td');
      const title = document.createElement('strong');
      title.textContent = item.name;
      const cat = document.createElement('div');
      cat.className = 'review-source';
      cat.textContent = (categoryLabels[item.category] || item.category) + (item.is_available ? ' · Tersedia' : ' · Habis');
      tdName.appendChild(title);
      tdName.appendChild(cat);

      const tdPrice = document.createElement('td');
      const priceInput = document.createElement('input');
      priceInput.type = 'number';
      priceInput.className = 'text-input';
      priceInput.min = '1000';
      priceInput.step = '500';
      priceInput.value = String(item.price_idr);
      priceInput.setAttribute('aria-label', 'Harga untuk ' + item.name);
      priceInput.style.maxWidth = '140px';
      tdPrice.appendChild(priceInput);

      const tdAct = document.createElement('td');
      const btnRow = document.createElement('div');
      btnRow.className = 'hero-cta-row';

      const saveBtn = document.createElement('button');
      saveBtn.type = 'button';
      saveBtn.className = 'btn btn-secondary btn-small';
      saveBtn.textContent = 'Simpan Harga';
      saveBtn.addEventListener('click', function () {
        updateMenuItem({ id: item.id, price_idr: Number(priceInput.value) });
      });

      const toggleBtn = document.createElement('button');
      toggleBtn.type = 'button';
      toggleBtn.className = 'btn btn-secondary btn-small';
      toggleBtn.textContent = item.is_available ? 'Tandai Habis' : 'Aktifkan';
      toggleBtn.addEventListener('click', function () {
        updateMenuItem({ id: item.id, is_available: !item.is_available });
      });

      const delBtn = document.createElement('button');
      delBtn.type = 'button';
      delBtn.className = 'btn btn-secondary btn-small';
      delBtn.textContent = 'Hapus';
      delBtn.addEventListener('click', function () {
        deleteMenuItem(item.id, item.name);
      });

      btnRow.appendChild(saveBtn);
      btnRow.appendChild(toggleBtn);
      btnRow.appendChild(delBtn);
      tdAct.appendChild(btnRow);

      tr.appendChild(tdName);
      tr.appendChild(tdPrice);
      tr.appendChild(tdAct);
      tbody.appendChild(tr);
    });
  }

  async function loadDashboard() {
    if (loadingEl) loadingEl.hidden = false;
    if (errorEl) errorEl.hidden = true;
    try {
      const resp = await fetch('/api/admin.php', { headers: { Accept: 'application/json' } });
      const data = await resp.json();
      if (!resp.ok) throw new Error(data.error || 'Gagal memuat data kasir.');

      if (loadingEl) loadingEl.hidden = true;
      if (workspaceEl) workspaceEl.hidden = false;

      const s = data.stats || {};
      document.getElementById('stat-active-orders').textContent = String(s.active_orders ?? 0);
      document.getElementById('stat-today-orders').textContent = String(s.today_orders ?? 0);
      document.getElementById('stat-today-revenue').textContent = formatIdr(s.today_revenue_idr ?? 0);
      document.getElementById('stat-reservations').textContent = String(s.upcoming_reservations ?? 0);
      document.getElementById('stat-menu-count').textContent = String(s.available_menu_count ?? 0);

      renderOrders(data.orders || [], data.order_status_labels || {});
      renderReservations(data.reservations || [], data.reservation_status_labels || {});
      renderAdminMenu(data.menu_items || [], data.category_labels || {});
    } catch (err) {
      if (loadingEl) loadingEl.hidden = true;
      if (workspaceEl) workspaceEl.hidden = true;
      if (errorEl) errorEl.hidden = false;
      if (errorDetail) errorDetail.textContent = err.message;
    }
  }

  const addMenuForm = document.getElementById('add-menu-form');
  const addMenuSubmit = document.getElementById('add-menu-submit');
  if (addMenuForm) {
    addMenuForm.addEventListener('submit', async function (e) {
      e.preventDefault();
      const payload = {
        name: document.getElementById('new-menu-name').value.trim(),
        category: document.getElementById('new-menu-cat').value,
        price_idr: Number(document.getElementById('new-menu-price').value),
        image_path: document.getElementById('new-menu-image').value,
        description: document.getElementById('new-menu-desc').value.trim()
      };

      if (addMenuSubmit) {
        addMenuSubmit.disabled = true;
        addMenuSubmit.textContent = 'Menyimpan...';
      }

      try {
        const resp = await fetch('/api/menu.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-CSRF-Token': csrfToken
          },
          body: JSON.stringify(payload)
        });
        const data = await resp.json();
        if (!resp.ok) throw new Error(data.error || 'Gagal menambah menu.');
        addMenuForm.reset();
        showActionMessage('Menu baru "' + data.item.name + '" berhasil ditambahkan.', false);
        loadDashboard();
      } catch (err) {
        showActionMessage(err.message, true);
      } finally {
        if (addMenuSubmit) {
          addMenuSubmit.disabled = false;
          addMenuSubmit.textContent = 'Simpan ke Katalog';
        }
      }
    });
  }

  const refreshBtn = document.getElementById('refresh-admin-btn');
  const retryBtn = document.getElementById('retry-admin-btn');
  const logoutBtn = document.getElementById('logout-admin-btn');

  if (refreshBtn) refreshBtn.addEventListener('click', loadDashboard);
  if (retryBtn) retryBtn.addEventListener('click', loadDashboard);
  if (logoutBtn) {
    logoutBtn.addEventListener('click', async function () {
      await fetch('/api/admin.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
          'X-CSRF-Token': csrfToken
        },
        body: JSON.stringify({ action: 'logout' })
      });
      window.location.reload();
    });
  }

  loadDashboard();
})();
