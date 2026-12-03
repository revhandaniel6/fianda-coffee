// Shared theme switcher, mobile navigation drawer, and modal focus management.
(function () {
  const root = document.documentElement;
  const themeBtn = document.getElementById('theme-toggle');
  const themeLabel = document.getElementById('theme-label');
  const moonIcon = document.getElementById('theme-icon-moon');
  const sunIcon = document.getElementById('theme-icon-sun');

  function applyTheme(theme) {
    const isDark = theme === 'dark';
    if (isDark) {
      root.setAttribute('data-theme', 'dark');
    } else {
      root.removeAttribute('data-theme');
    }
    if (themeBtn) {
      themeBtn.setAttribute('aria-pressed', String(isDark));
      themeBtn.setAttribute('aria-label', isDark ? 'Ganti ke mode terang' : 'Ganti ke mode gelap');
    }
    if (themeLabel) {
      themeLabel.textContent = isDark ? 'Terang' : 'Gelap';
    }
    if (moonIcon && sunIcon) {
      moonIcon.hidden = isDark;
      sunIcon.hidden = !isDark;
    }
  }

  const initialDark = root.getAttribute('data-theme') === 'dark';
  applyTheme(initialDark ? 'dark' : 'light');

  if (themeBtn) {
    themeBtn.addEventListener('click', function () {
      const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      applyTheme(next);
      try {
        localStorage.setItem('fianda_theme', next);
      } catch (e) {}
    });
  }

  // Reusable drawer controller with Escape key, focus trap, and trigger focus restoration.
  window.FiandaDrawer = (function () {
    const backdrop = document.getElementById('drawer-backdrop');
    let activeDrawer = null;
    let activeTrigger = null;

    function getFocusable(container) {
      return Array.from(
        container.querySelectorAll('a[href], button:not(:disabled), input:not(:disabled), select:not(:disabled), textarea:not(:disabled), [tabindex]:not([tabindex="-1"])')
      );
    }

    function onKeyDown(e) {
      if (!activeDrawer) return;
      if (e.key === 'Escape') {
        e.preventDefault();
        close();
        return;
      }
      if (e.key === 'Tab') {
        const focusables = getFocusable(activeDrawer);
        if (focusables.length === 0) return;
        const first = focusables[0];
        const last = focusables[focusables.length - 1];
        if (e.shiftKey && document.activeElement === first) {
          e.preventDefault();
          last.focus();
        } else if (!e.shiftKey && document.activeElement === last) {
          e.preventDefault();
          first.focus();
        }
      }
    }

    function open(drawerEl, triggerEl) {
      if (!drawerEl) return;
      if (activeDrawer && activeDrawer !== drawerEl) {
        close();
      }
      activeDrawer = drawerEl;
      activeTrigger = triggerEl || document.activeElement;
      if (backdrop) backdrop.hidden = false;
      drawerEl.hidden = false;
      if (triggerEl) triggerEl.setAttribute('aria-expanded', 'true');
      document.addEventListener('keydown', onKeyDown);
      const focusables = getFocusable(drawerEl);
      if (focusables.length > 0) {
        focusables[0].focus();
      }
    }

    function close() {
      if (!activeDrawer) return;
      activeDrawer.hidden = true;
      if (backdrop) backdrop.hidden = true;
      if (activeTrigger) {
        activeTrigger.setAttribute('aria-expanded', 'false');
        activeTrigger.focus();
      }
      document.removeEventListener('keydown', onKeyDown);
      activeDrawer = null;
      activeTrigger = null;
    }

    if (backdrop) {
      backdrop.addEventListener('click', close);
    }

    return { open, close };
  })();

  const mobileNavBtn = document.getElementById('open-mobile-nav-btn');
  const mobileNavDrawer = document.getElementById('mobile-nav-drawer');
  const closeMobileNavBtn = document.getElementById('close-mobile-nav-btn');

  if (mobileNavBtn && mobileNavDrawer) {
    mobileNavBtn.addEventListener('click', function () {
      window.FiandaDrawer.open(mobileNavDrawer, mobileNavBtn);
    });
  }
  if (closeMobileNavBtn) {
    closeMobileNavBtn.addEventListener('click', function () {
      window.FiandaDrawer.close();
    });
  }
  document.querySelectorAll('.mobile-nav-link').forEach(function (link) {
    link.addEventListener('click', function () {
      window.FiandaDrawer.close();
    });
  });
})();
