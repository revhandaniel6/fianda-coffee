// Static GitHub Pages browser storage adapter matching the FiandaApi interface.
window.FiandaApi = (function () {
  const KEYS = {
    menu: 'fianda_static_menu_v1',
    orders: 'fianda_static_orders_v1',
    reservations: 'fianda_static_reservations_v1',
    reviews: 'fianda_static_reviews_v1',
    staff: 'fianda_static_staff_v1'
  };

  const CATEGORY_LABELS = {
    'kopi-susu': 'Kopi Susu',
    'manual-brew': 'Manual Brew & Espresso',
    'non-kopi': 'Non-Kopi',
    'makanan': 'Makanan & Camilan',
    'roastery-beans': 'Biji Sangrai'
  };

  const ORDER_STATUS_LABELS = {
    menunggu: 'Menunggu Konfirmasi',
    diproses: 'Sedang Disiapkan',
    siap: 'Siap Disajikan / Diantar',
    selesai: 'Selesai',
    dibatalkan: 'Dibatalkan'
  };

  const RESERVATION_STATUS_LABELS = {
    terjadwal: 'Menunggu Konfirmasi',
    dikonfirmasi: 'Meja Dikonfirmasi',
    selesai: 'Selesai Berkunjung',
    dibatalkan: 'Dibatalkan'
  };

  const SCHEDULE = {
    1: { day: 'Senin', open: '09:00', close: '23:00', display: '09.00 - 23.00 WIB' },
    2: { day: 'Selasa', open: '09:00', close: '23:00', display: '09.00 - 23.00 WIB' },
    3: { day: 'Rabu', open: '09:00', close: '23:00', display: '09.00 - 23.00 WIB' },
    4: { day: 'Kamis', open: '09:00', close: '23:00', display: '09.00 - 23.00 WIB' },
    5: { day: 'Jumat', open: '09:00', close: '23:30', display: '09.00 - 23.30 WIB' },
    6: { day: 'Sabtu', open: '09:00', close: '23:00', display: '09.00 - 23.00 WIB' },
    7: { day: 'Minggu', open: '09:00', close: '23:00', display: '09.00 - 23.00 WIB' }
  };

  const SEED_MENU = [
    { id: 1, slug: 'fianda-booster', name: 'Fianda Booster', category: 'kopi-susu', price_idr: 20000, is_verified_price: true, description: 'Kopi susu signature Fianda Coffee dengan gula aren lokal dan double shot espresso sangrai harian. Siap dinikmati di tempat atau dikirim ke rumah.', image_path: './assets/images/fianda-booster.jpg', tag_label: 'Signature Google', is_featured: true, is_available: true, sort_order: 1 },
    { id: 2, slug: 'iga-bakar', name: 'Iga Bakar', category: 'makanan', price_idr: 35000, is_verified_price: true, description: 'Iga sapi bakar berbumbu kecap rempah, disajikan bersama nasi putih hangat, sambal cabai merah, dan lalapan.', image_path: './assets/images/iga-bakar.jpg', tag_label: 'Menu Andalan', is_featured: true, is_available: true, sort_order: 2 },
    { id: 3, slug: 'es-kopi-susu', name: 'Es Kopi Susu', category: 'kopi-susu', price_idr: 22000, is_verified_price: false, description: 'Racikan espresso house blend Payakumbuh dan susu segar dingin dengan tingkat manis seimbang.', image_path: './assets/images/fianda-booster.jpg', tag_label: 'Favorit', is_featured: false, is_available: true, sort_order: 3 },
    { id: 4, slug: 'kopi-kekinian', name: 'Kopi Kekinian', category: 'kopi-susu', price_idr: 24000, is_verified_price: false, description: 'Es kopi susu creamy pilihan untuk menemani waktu kerja maupun kumpul sore di kafe.', image_path: './assets/images/fianda-booster.jpg', tag_label: null, is_featured: false, is_available: true, sort_order: 4 },
    { id: 5, slug: 'vietnam-drip', name: 'Vietnam Drip', category: 'manual-brew', price_idr: 22000, is_verified_price: false, description: 'Seduhan lambat melalui saringan phin langsung ke atas susu kental manis dengan karakter bodi kopi yang tebal.', image_path: './assets/images/vietnam-drip.jpg', tag_label: 'Manual Brew', is_featured: false, is_available: true, sort_order: 5 },
    { id: 6, slug: 'americano-coffee', name: 'Americano Coffee', category: 'manual-brew', price_idr: 20000, is_verified_price: false, description: 'Espresso murni diseduh bersama air panas atau es batu tanpa tambahan gula untuk rasa kopi yang bersih.', image_path: './assets/images/vietnam-drip.jpg', tag_label: null, is_featured: false, is_available: true, sort_order: 6 },
    { id: 7, slug: 'single-origin-beans', name: 'Single Origin Roastery Beans', category: 'roastery-beans', price_idr: 70000, is_verified_price: false, description: 'Biji kopi sangrai hasil roastery internal Fianda Payakumbuh. Tersedia dalam pilihan gilingan atau biji utuh.', image_path: './assets/images/vietnam-drip.jpg', tag_label: 'Roastery', is_featured: false, is_available: true, sort_order: 7 },
    { id: 8, slug: 'thai-iced-tea', name: 'Thai Iced Tea', category: 'non-kopi', price_idr: 22000, is_verified_price: false, description: 'Seduhan teh Thailand dengan campuran susu evaporasi dan es batu bagi pengunjung non-kopi.', image_path: './assets/images/fianda-booster.jpg', tag_label: 'Non-Kopi', is_featured: false, is_available: true, sort_order: 8 },
    { id: 9, slug: 'nasi-goreng', name: 'Nasi Goreng', category: 'makanan', price_idr: 28000, is_verified_price: false, description: 'Nasi goreng hangat racikan dapur eatery lengkap dengan telur mata sapi, kerupuk, dan irisan timun.', image_path: './assets/images/eatery-snack.jpg', tag_label: 'Makanan Berat', is_featured: false, is_available: true, sort_order: 9 },
    { id: 10, slug: 'kentang-goreng', name: 'Kentang Goreng', category: 'makanan', price_idr: 20000, is_verified_price: false, description: 'Kentang goreng renyah porsi berbagi untuk pendamping obrolan di area indoor maupun rooftop.', image_path: './assets/images/eatery-snack.jpg', tag_label: 'Camilan', is_featured: false, is_available: true, sort_order: 10 },
    { id: 11, slug: 'chocolate-chip-cookie', name: 'Chocolate Chip Cookie', category: 'makanan', price_idr: 18000, is_verified_price: false, description: 'Kue panggang mentega dengan potongan cokelat hitam, cocok disandingkan dengan Americano atau kopi susu.', image_path: './assets/images/eatery-snack.jpg', tag_label: 'Pastry', is_featured: false, is_available: true, sort_order: 11 }
  ];

  const SEED_REVIEWS = [
    { id: 1, author_name: 'Prabi Laura', source_label: 'Ulasan Google Maps', rating: 5, comment: 'Kopi enak, suasana nyaman, view bagus, makanan lumayan enak.', is_verified_google: true },
    { id: 2, author_name: 'Bang_74cK', source_label: 'Ulasan Google Maps', rating: 4, comment: 'Saran aja area rooftop dipoles lebih nyaman lagi.', is_verified_google: true },
    { id: 3, author_name: 'Robbie Marley', source_label: 'Ulasan Google Maps', rating: 3, comment: 'Pengamen datang silih berganti, pengunjung jadi krg menikmati waktu santainya', is_verified_google: true }
  ];

  function readStore(key, fallback) {
    try {
      const raw = localStorage.getItem(key);
      if (!raw) return JSON.parse(JSON.stringify(fallback));
      return JSON.parse(raw);
    } catch (e) {
      return JSON.parse(JSON.stringify(fallback));
    }
  }

  function writeStore(key, value) {
    localStorage.setItem(key, JSON.stringify(value));
  }

  function initSeeds() {
    if (!localStorage.getItem(KEYS.menu)) writeStore(KEYS.menu, SEED_MENU);
    if (!localStorage.getItem(KEYS.reviews)) writeStore(KEYS.reviews, SEED_REVIEWS);
    if (!localStorage.getItem(KEYS.orders)) writeStore(KEYS.orders, []);
    if (!localStorage.getItem(KEYS.reservations)) writeStore(KEYS.reservations, []);
  }

  initSeeds();

  function wibNow() {
    const nowUtc = new Date();
    const wibMs = nowUtc.getTime() + 7 * 60 * 60 * 1000;
    const d = new Date(wibMs);
    const jsDay = d.getUTCDay();
    const isoDay = jsDay === 0 ? 7 : jsDay;
    const yyyy = d.getUTCFullYear();
    const mm = String(d.getUTCMonth() + 1).padStart(2, '0');
    const dd = String(d.getUTCDate()).padStart(2, '0');
    const hh = d.getUTCHours();
    const min = d.getUTCMinutes();
    return { isoDay: isoDay, dateStr: yyyy + '-' + mm + '-' + dd, minutes: hh * 60 + min };
  }

  function currentHoursStatus() {
    const now = wibNow();
    const today = SCHEDULE[now.isoDay];
    const openParts = today.open.split(':').map(Number);
    const closeParts = today.close.split(':').map(Number);
    const openMin = openParts[0] * 60 + openParts[1];
    const closeMin = closeParts[0] * 60 + closeParts[1];
    const isOpen = now.minutes >= openMin && now.minutes < closeMin;
    let statusText;
    if (isOpen) {
      statusText = 'Buka sekarang sampai ' + today.close.replace(':', '.') + ' WIB';
    } else if (now.minutes < openMin) {
      statusText = 'Tutup sementara, buka hari ini pukul ' + today.open.replace(':', '.') + ' WIB';
    } else {
      const nextDay = SCHEDULE[now.isoDay === 7 ? 1 : now.isoDay + 1];
      statusText = 'Sudah tutup, buka lagi ' + nextDay.day + ' pukul ' + nextDay.open.replace(':', '.') + ' WIB';
    }
    return {
      is_open: isOpen,
      day_name: today.day,
      today_hours: today.display,
      today_iso_day: now.isoDay,
      today_date: now.dateStr,
      status_text: statusText,
      schedule: SCHEDULE
    };
  }

  function makeCode(prefix) {
    const now = wibNow();
    const ymd = now.dateStr.replace(/-/g, '').slice(2);
    const rand = Math.random().toString(16).slice(2, 6).toUpperCase();
    return prefix + '-' + ymd + '-' + rand;
  }

  function normalizeImagePath(imgPath) {
    if (!imgPath) return './assets/images/fianda-booster.jpg';
    if (imgPath.startsWith('/assets/')) return '.' + imgPath;
    return imgPath;
  }

  function apiError(message, status) {
    const err = new Error(message);
    err.status = status || 422;
    return Promise.reject(err);
  }

  function currentStaff() {
    try {
      const raw = sessionStorage.getItem(KEYS.staff);
      return raw ? JSON.parse(raw) : null;
    } catch (e) {
      return null;
    }
  }

  return {
    isStaticMode: true,
    getHoursStatus: currentHoursStatus,
    categoryLabels: CATEGORY_LABELS,
    trackPageUrl: function (code) {
      return './lacak.html' + (code ? '?code=' + encodeURIComponent(code) : '');
    },
    getMenu: function (category, q) {
      const all = readStore(KEYS.menu, SEED_MENU).map(function (item) {
        item.image_path = normalizeImagePath(item.image_path);
        return item;
      });
      const needle = (q || '').trim().toLowerCase();
      const items = all.filter(function (item) {
        if (!item.is_available) return false;
        if (category && category !== 'all' && item.category !== category) return false;
        if (needle && !item.name.toLowerCase().includes(needle) && !item.description.toLowerCase().includes(needle)) {
          return false;
        }
        return true;
      });
      return Promise.resolve({ items: items, category_labels: CATEGORY_LABELS });
    },
    createOrder: function (payload) {
      const name = String(payload.customer_name || '').trim();
      const phone = String(payload.customer_phone || '').replace(/[^0-9+]/g, '');
      const svc = String(payload.service_type || '');
      let loc = String(payload.table_or_address || '').trim();
      const notes = String(payload.notes || '').trim().slice(0, 300);
      const reqItems = Array.isArray(payload.items) ? payload.items : [];

      if (name.length < 2) return apiError('Nama pemesan wajib diisi (minimal 2 karakter).');
      if (phone.length < 8 || phone.length > 16) return apiError('Nomor WhatsApp aktif wajib diisi (8 hingga 16 digit).');
      if (['dine_in', 'pickup', 'delivery'].indexOf(svc) === -1) return apiError('Pilih metode pesanan yang valid.');
      if (svc === 'dine_in' && loc.length < 1) return apiError('Isi nomor meja atau area duduk (Indoor / Outdoor / Rooftop).');
      if (svc === 'delivery' && loc.length < 6) return apiError('Isi alamat lengkap pengantaran di area Payakumbuh.');
      if (svc === 'pickup' && loc === '') loc = 'Ambil di kasir Jl. Tan Malaka No.146';
      if (reqItems.length === 0) return apiError('Keranjang pesanan masih kosong. Pilih minimal satu menu.');

      const menu = readStore(KEYS.menu, SEED_MENU);
      const resolved = [];
      let total = 0;

      for (let i = 0; i < reqItems.length; i++) {
        const entry = reqItems[i];
        const qty = Number(entry.qty);
        const found = menu.find(function (m) { return Number(m.id) === Number(entry.id); });
        if (!found) return apiError('Salah satu menu tidak ditemukan.');
        if (!found.is_available) return apiError('Menu "' + found.name + '" sedang habis.');
        if (qty < 1 || qty > 50) return apiError('Jumlah item harus antara 1 hingga 50.');
        const sub = Number(found.price_idr) * qty;
        total += sub;
        resolved.push({
          menu_item_id: found.id,
          item_name: found.name,
          unit_price_idr: Number(found.price_idr),
          qty: qty,
          subtotal_idr: sub
        });
      }

      const orders = readStore(KEYS.orders, []);
      const now = wibNow();
      const order = {
        id: Date.now(),
        order_code: makeCode('FND'),
        customer_name: name,
        customer_phone: phone,
        service_type: svc,
        table_or_address: loc,
        notes: notes,
        total_idr: total,
        status: 'menunggu',
        created_date: now.dateStr,
        created_at: now.dateStr + ' WIB',
        items: resolved
      };
      orders.unshift(order);
      writeStore(KEYS.orders, orders);
      return Promise.resolve({ order: order });
    },
    lookupOrder: function (paramKey, value) {
      const orders = readStore(KEYS.orders, []);
      const q = String(value || '').trim();
      let matched = [];
      if (paramKey === 'code') {
        matched = orders.filter(function (o) { return o.order_code.toUpperCase() === q.toUpperCase(); });
      } else {
        const digits = q.replace(/[^0-9+]/g, '');
        if (digits.length < 6) return apiError('Masukkan minimal 6 digit nomor WhatsApp untuk pencarian.');
        const suffix = digits.slice(-8);
        matched = orders.filter(function (o) { return o.customer_phone.endsWith(suffix); });
      }
      if (matched.length === 0) return apiError('Pesanan tidak ditemukan.', 404);
      return Promise.resolve({ orders: matched, status_labels: ORDER_STATUS_LABELS });
    },
    createReservation: function (payload) {
      const name = String(payload.customer_name || '').trim();
      const phone = String(payload.customer_phone || '').replace(/[^0-9+]/g, '');
      const dateStr = String(payload.reservation_date || '').trim();
      const timeStr = String(payload.reservation_time || '').trim();
      const partySize = Number(payload.party_size || 0);
      const area = String(payload.seating_area || '').trim();
      const notes = String(payload.notes || '').trim().slice(0, 300);

      if (name.length < 2) return apiError('Nama tamu wajib diisi (minimal 2 karakter).');
      if (phone.length < 8 || phone.length > 16) return apiError('Nomor WhatsApp aktif wajib diisi (8 hingga 16 digit).');
      if (!/^\d{4}-\d{2}-\d{2}$/.test(dateStr)) return apiError('Format tanggal reservasi tidak valid.');
      const now = wibNow();
      if (dateStr < now.dateStr) return apiError('Tanggal reservasi tidak boleh di masa lalu.');

      const timeMatch = timeStr.match(/^([01]\d|2[0-3]):([0-5]\d)$/);
      if (!timeMatch) return apiError('Format jam kedatangan tidak valid (HH:MM).');

      const dParts = dateStr.split('-').map(Number);
      const dt = new Date(Date.UTC(dParts[0], dParts[1] - 1, dParts[2]));
      const jsDay = dt.getUTCDay();
      const isoDay = jsDay === 0 ? 7 : jsDay;
      const sched = SCHEDULE[isoDay];
      const reqMin = Number(timeMatch[1]) * 60 + Number(timeMatch[2]);
      const openParts = sched.open.split(':').map(Number);
      const closeParts = sched.close.split(':').map(Number);
      const openMin = openParts[0] * 60 + openParts[1];
      const lastBookingMin = closeParts[0] * 60 + closeParts[1] - 30;
      if (reqMin < openMin || reqMin > lastBookingMin) {
        const lastH = String(Math.floor(lastBookingMin / 60)).padStart(2, '0');
        const lastM = String(lastBookingMin % 60).padStart(2, '0');
        return apiError('Pada hari ' + sched.day + ', Fianda buka ' + sched.display + '. Pilih jam antara ' + sched.open + ' hingga ' + lastH + ':' + lastM + ' WIB.');
      }

      if (partySize < 1 || partySize > 25) return apiError('Jumlah tamu harus antara 1 hingga 25 orang.');
      if (['Indoor', 'Outdoor', 'Rooftop'].indexOf(area) === -1) return apiError('Pilih area duduk: Indoor, Outdoor, atau Rooftop.');

      const list = readStore(KEYS.reservations, []);
      const res = {
        id: Date.now(),
        booking_code: makeCode('RSV'),
        customer_name: name,
        customer_phone: phone,
        reservation_date: dateStr,
        reservation_time: timeStr,
        party_size: partySize,
        seating_area: area,
        notes: notes,
        status: 'terjadwal'
      };
      list.unshift(res);
      writeStore(KEYS.reservations, list);
      return Promise.resolve({ reservation: res });
    },
    lookupReservation: function (paramKey, value) {
      const list = readStore(KEYS.reservations, []);
      const q = String(value || '').trim();
      let matched = [];
      if (paramKey === 'code') {
        matched = list.filter(function (r) { return r.booking_code.toUpperCase() === q.toUpperCase(); });
      } else {
        const digits = q.replace(/[^0-9+]/g, '');
        if (digits.length < 6) return apiError('Masukkan minimal 6 digit nomor WhatsApp.');
        const suffix = digits.slice(-8);
        matched = list.filter(function (r) { return r.customer_phone.endsWith(suffix); });
      }
      if (matched.length === 0) return apiError('Reservasi tidak ditemukan.', 404);
      return Promise.resolve({ reservations: matched, status_labels: RESERVATION_STATUS_LABELS });
    },
    getReviews: function () {
      const notes = readStore(KEYS.reviews, SEED_REVIEWS);
      return Promise.resolve({ notes: notes });
    },
    createReview: function (payload) {
      const author = String(payload.author_name || '').trim();
      const rating = Number(payload.rating || 0);
      const comment = String(payload.comment || '').trim();
      if (author.length < 2 || author.length > 60) return apiError('Nama pengunjung wajib diisi (2 hingga 60 karakter).');
      if (rating < 1 || rating > 5) return apiError('Pilih penilaian bintang antara 1 hingga 5.');
      if (comment.length < 5 || comment.length > 400) return apiError('Catatan atau ulasan wajib diisi (5 hingga 400 karakter).');

      const list = readStore(KEYS.reviews, SEED_REVIEWS);
      const note = {
        id: Date.now(),
        author_name: author,
        source_label: 'Catatan Pengunjung Web (Lokal)',
        rating: rating,
        comment: comment,
        is_verified_google: false
      };
      list.unshift(note);
      writeStore(KEYS.reviews, list);
      return Promise.resolve({ note: note });
    },
    currentStaff: currentStaff,
    adminLogin: function (username, password) {
      if (String(username || '').trim() === 'kasir' && String(password || '') === 'fianda146') {
        const staff = { id: 1, username: 'kasir', display_name: 'Kasir & Barista Fianda', role: 'kasir' };
        sessionStorage.setItem(KEYS.staff, JSON.stringify(staff));
        return Promise.resolve({ staff: staff, csrf_token: 'static-browser-session' });
      }
      return apiError('Username atau kata sandi kasir tidak sesuai.', 401);
    },
    adminLogout: function () {
      sessionStorage.removeItem(KEYS.staff);
      return Promise.resolve({ logged_out: true });
    },
    adminDashboard: function () {
      if (!currentStaff()) return apiError('Sesi kasir belum aktif.', 401);
      const orders = readStore(KEYS.orders, []);
      const reservations = readStore(KEYS.reservations, []);
      const menuItems = readStore(KEYS.menu, SEED_MENU);
      const today = wibNow().dateStr;

      const activeOrders = orders.filter(function (o) {
        return ['menunggu', 'diproses', 'siap'].indexOf(o.status) !== -1;
      }).length;
      const todayOrders = orders.filter(function (o) { return o.created_date === today; }).length;
      const todayRevenue = orders.reduce(function (sum, o) {
        return o.created_date === today && o.status !== 'dibatalkan' ? sum + Number(o.total_idr) : sum;
      }, 0);
      const upcomingRes = reservations.filter(function (r) {
        return ['terjadwal', 'dikonfirmasi'].indexOf(r.status) !== -1 && r.reservation_date >= today;
      }).length;
      const availableMenu = menuItems.filter(function (m) { return Boolean(m.is_available); }).length;

      return Promise.resolve({
        stats: {
          active_orders: activeOrders,
          today_orders: todayOrders,
          today_revenue_idr: todayRevenue,
          upcoming_reservations: upcomingRes,
          available_menu_count: availableMenu
        },
        orders: orders,
        reservations: reservations,
        menu_items: menuItems,
        order_status_labels: ORDER_STATUS_LABELS,
        reservation_status_labels: RESERVATION_STATUS_LABELS,
        category_labels: CATEGORY_LABELS
      });
    },
    adminUpdateStatus: function (payload) {
      if (!currentStaff()) return apiError('Sesi kasir belum aktif.', 401);
      if (payload.entity === 'order') {
        const orders = readStore(KEYS.orders, []);
        orders.forEach(function (o) { if (Number(o.id) === Number(payload.id)) o.status = payload.status; });
        writeStore(KEYS.orders, orders);
        return Promise.resolve({ updated: true });
      }
      if (payload.entity === 'reservation') {
        const list = readStore(KEYS.reservations, []);
        list.forEach(function (r) { if (Number(r.id) === Number(payload.id)) r.status = payload.status; });
        writeStore(KEYS.reservations, list);
        return Promise.resolve({ updated: true });
      }
      return apiError('Jenis entitas tidak valid.');
    },
    adminCreateMenu: function (payload) {
      if (!currentStaff()) return apiError('Sesi kasir belum aktif.', 401);
      const name = String(payload.name || '').trim();
      const cat = String(payload.category || '');
      const price = Number(payload.price_idr || 0);
      const desc = String(payload.description || '').trim();
      if (name.length < 2 || name.length > 80) return apiError('Nama menu wajib diisi (2 hingga 80 karakter).');
      if (!CATEGORY_LABELS[cat]) return apiError('Kategori menu tidak valid.');
      if (price < 1000) return apiError('Harga minimal Rp 1.000.');
      if (desc.length < 8) return apiError('Deskripsi menu minimal 8 karakter.');

      const menu = readStore(KEYS.menu, SEED_MENU);
      const item = {
        id: Date.now(),
        slug: name.toLowerCase().replace(/[^a-z0-9]+/g, '-'),
        name: name,
        category: cat,
        price_idr: price,
        is_verified_price: true,
        description: desc,
        image_path: normalizeImagePath(payload.image_path),
        tag_label: null,
        is_featured: false,
        is_available: true,
        sort_order: 50
      };
      menu.push(item);
      writeStore(KEYS.menu, menu);
      return Promise.resolve({ item: item });
    },
    adminUpdateMenu: function (payload) {
      if (!currentStaff()) return apiError('Sesi kasir belum aktif.', 401);
      const menu = readStore(KEYS.menu, SEED_MENU);
      let updated = null;
      menu.forEach(function (m) {
        if (Number(m.id) === Number(payload.id)) {
          if (payload.price_idr !== undefined) m.price_idr = Number(payload.price_idr);
          if (payload.is_available !== undefined) m.is_available = Boolean(payload.is_available);
          updated = m;
        }
      });
      if (!updated) return apiError('Menu tidak ditemukan.', 404);
      writeStore(KEYS.menu, menu);
      return Promise.resolve({ item: updated });
    },
    adminDeleteMenu: function (id) {
      if (!currentStaff()) return apiError('Sesi kasir belum aktif.', 401);
      const menu = readStore(KEYS.menu, SEED_MENU).filter(function (m) { return Number(m.id) !== Number(id); });
      writeStore(KEYS.menu, menu);
      return Promise.resolve({ deleted: true });
    }
  };
})();
