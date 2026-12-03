// Customer order and reservation status tracking logic.
(function () {
  const api = window.FiandaApi;
  if (!api) return;

  const form = document.getElementById('track-form');
  const typeSelect = document.getElementById('track-type');
  const queryInput = document.getElementById('track-query');
  const submitBtn = document.getElementById('track-submit-btn');
  const loadingEl = document.getElementById('track-loading');
  const errorEl = document.getElementById('track-error');
  const errorMsg = document.getElementById('track-error-msg');
  const emptyEl = document.getElementById('track-empty');
  const resultsEl = document.getElementById('track-results');

  const SERVICE_LABELS = {
    dine_in: 'Dine-in di Kafe',
    pickup: 'Ambil di Kasir',
    delivery: 'Kirim ke Rumah'
  };

  function formatIdr(val) {
    return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
  }

  function clearStates() {
    if (loadingEl) loadingEl.hidden = true;
    if (errorEl) errorEl.hidden = true;
    if (emptyEl) emptyEl.hidden = true;
    if (resultsEl) resultsEl.replaceChildren();
  }

  function renderOrder(order, statusLabels) {
    const card = document.createElement('article');
    card.className = 'review-item';

    const top = document.createElement('div');
    top.className = 'review-top';

    const left = document.createElement('div');
    const codeSpan = document.createElement('span');
    codeSpan.className = 'code-chip';
    codeSpan.textContent = order.order_code;
    const customer = document.createElement('div');
    customer.className = 'review-source';
    customer.textContent = order.customer_name + ' · ' + (SERVICE_LABELS[order.service_type] || order.service_type);
    left.appendChild(codeSpan);
    left.appendChild(customer);

    const status = document.createElement('span');
    status.className = 'status-pill';
    status.textContent = statusLabels[order.status] || order.status;

    top.appendChild(left);
    top.appendChild(status);
    card.appendChild(top);

    const detail = document.createElement('p');
    detail.className = 'story-copy';
    detail.textContent = 'Lokasi / Meja: ' + order.table_or_address + ' · Total: ' + formatIdr(order.total_idr);
    card.appendChild(detail);

    if (Array.isArray(order.items) && order.items.length > 0) {
      const ul = document.createElement('ul');
      order.items.forEach(function (it) {
        const li = document.createElement('li');
        li.textContent = it.qty + 'x ' + it.item_name + ' (' + formatIdr(it.subtotal_idr) + ')';
        ul.appendChild(li);
      });
      card.appendChild(ul);
    }

    return card;
  }

  function renderReservation(res, statusLabels) {
    const card = document.createElement('article');
    card.className = 'review-item';

    const top = document.createElement('div');
    top.className = 'review-top';

    const left = document.createElement('div');
    const codeSpan = document.createElement('span');
    codeSpan.className = 'code-chip';
    codeSpan.textContent = res.booking_code;
    const customer = document.createElement('div');
    customer.className = 'review-source';
    customer.textContent = res.customer_name + ' · ' + res.party_size + ' orang (' + res.seating_area + ')';
    left.appendChild(codeSpan);
    left.appendChild(customer);

    const status = document.createElement('span');
    status.className = 'status-pill';
    status.textContent = statusLabels[res.status] || res.status;

    top.appendChild(left);
    top.appendChild(status);
    card.appendChild(top);

    const detail = document.createElement('p');
    detail.className = 'story-copy';
    detail.textContent = 'Jadwal kedatangan: ' + res.reservation_date + ' pukul ' + res.reservation_time + ' WIB.';
    card.appendChild(detail);

    if (res.notes) {
      const note = document.createElement('p');
      note.className = 'review-source';
      note.textContent = 'Catatan: ' + res.notes;
      card.appendChild(note);
    }

    return card;
  }

  async function runLookup() {
    if (!queryInput) return;
    const raw = queryInput.value.trim();
    clearStates();

    if (!raw) {
      if (errorEl) errorEl.hidden = false;
      if (errorMsg) errorMsg.textContent = 'Masukkan kode pesanan, kode reservasi, atau nomor WhatsApp.';
      return;
    }

    let kind = typeSelect ? typeSelect.value : 'order';
    if (raw.toUpperCase().startsWith('RSV-')) {
      kind = 'reservation';
      if (typeSelect) typeSelect.value = 'reservation';
    } else if (raw.toUpperCase().startsWith('FND-')) {
      kind = 'order';
      if (typeSelect) typeSelect.value = 'order';
    }

    const isCode = raw.toUpperCase().startsWith('FND-') || raw.toUpperCase().startsWith('RSV-');
    const paramKey = isCode ? 'code' : 'phone';

    if (loadingEl) loadingEl.hidden = false;
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.textContent = 'Mencari...';
    }

    try {
      const data = kind === 'reservation'
        ? await api.lookupReservation(paramKey, raw)
        : await api.lookupOrder(paramKey, raw);

      if (loadingEl) loadingEl.hidden = true;
      const labels = data.status_labels || {};

      if (kind === 'reservation') {
        const list = data.reservations || [];
        if (list.length === 0) {
          if (emptyEl) emptyEl.hidden = false;
          return;
        }
        list.forEach(function (res) {
          resultsEl.appendChild(renderReservation(res, labels));
        });
      } else {
        const list = data.orders || [];
        if (list.length === 0) {
          if (emptyEl) emptyEl.hidden = false;
          return;
        }
        list.forEach(function (ord) {
          resultsEl.appendChild(renderOrder(ord, labels));
        });
      }
    } catch (err) {
      if (loadingEl) loadingEl.hidden = true;
      if (err.status === 404) {
        if (emptyEl) emptyEl.hidden = false;
      } else {
        if (errorEl) errorEl.hidden = false;
        if (errorMsg) errorMsg.textContent = err.message;
      }
    } finally {
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Periksa Status Sekarang';
      }
    }
  }

  if (queryInput && queryInput.value.trim() === '') {
    const urlParams = new URLSearchParams(window.location.search);
    const codeParam = urlParams.get('code');
    if (codeParam) queryInput.value = codeParam.toUpperCase();
  }

  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      runLookup();
    });
  }

  if (queryInput && queryInput.value.trim() !== '') {
    runLookup();
  }
})();
