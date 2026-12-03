// Backend HTTP API client for the PHP + SQLite fullstack deployment.
window.FiandaApi = (function () {
  async function request(url, options) {
    const resp = await fetch(url, Object.assign({ headers: { Accept: 'application/json' } }, options || {}));
    const data = await resp.json().catch(function () { return {}; });
    if (!resp.ok) {
      const err = new Error(data.error || ('Permintaan gagal (status ' + resp.status + ').'));
      err.status = resp.status;
      throw err;
    }
    return data;
  }

  return {
    isStaticMode: false,
    trackPageUrl: function (code) {
      return '/lacak.php' + (code ? '?code=' + encodeURIComponent(code) : '');
    },
    getMenu: function (category, q) {
      const params = new URLSearchParams();
      if (category && category !== 'all') params.set('category', category);
      if (q && q.trim() !== '') params.set('q', q.trim());
      return request('/api/menu.php?' + params.toString());
    },
    createOrder: function (payload) {
      return request('/api/orders.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(payload)
      });
    },
    lookupOrder: function (paramKey, value) {
      return request('/api/orders.php?' + paramKey + '=' + encodeURIComponent(value));
    },
    createReservation: function (payload) {
      return request('/api/reservations.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(payload)
      });
    },
    lookupReservation: function (paramKey, value) {
      return request('/api/reservations.php?' + paramKey + '=' + encodeURIComponent(value));
    },
    getReviews: function () {
      return request('/api/reviews.php');
    },
    createReview: function (payload) {
      return request('/api/reviews.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(payload)
      });
    },
    adminLogin: function (username, password) {
      return request('/api/admin.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ action: 'login', username: username, password: password })
      });
    },
    adminLogout: function (csrfToken) {
      return request('/api/admin.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-Token': csrfToken || '' },
        body: JSON.stringify({ action: 'logout' })
      });
    },
    adminDashboard: function () {
      return request('/api/admin.php');
    },
    adminUpdateStatus: function (payload, csrfToken) {
      return request('/api/admin.php', {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-Token': csrfToken || '' },
        body: JSON.stringify(payload)
      });
    },
    adminCreateMenu: function (payload, csrfToken) {
      return request('/api/menu.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-Token': csrfToken || '' },
        body: JSON.stringify(payload)
      });
    },
    adminUpdateMenu: function (payload, csrfToken) {
      return request('/api/menu.php', {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-Token': csrfToken || '' },
        body: JSON.stringify(payload)
      });
    },
    adminDeleteMenu: function (id, csrfToken) {
      return request('/api/menu.php', {
        method: 'DELETE',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-Token': csrfToken || '' },
        body: JSON.stringify({ id: id })
      });
    }
  };
})();
