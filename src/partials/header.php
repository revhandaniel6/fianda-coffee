<?php

declare(strict_types=1);

use Fianda\Helpers;

/** @var string $activePage */
/** @var bool $showCartButton */
$current = $activePage ?? 'home';
$withCart = $showCartButton ?? true;
?>
<header class="site-header">
  <div class="container header-inner">
    <a href="/" class="brand-mark">
      <span class="brand-name">Fianda Coffee</span>
      <span class="brand-sub">Roastery &amp; Eatery Payakumbuh</span>
    </a>

    <nav class="desktop-nav" aria-label="Navigasi utama">
      <a href="/#tentang" class="nav-link">Tentang Roastery</a>
      <a href="/#menu" class="nav-link" <?= $current === 'home' ? 'aria-current="page"' : '' ?>>Menu &amp; Pesan</a>
      <a href="/#reservasi" class="nav-link">Reservasi Meja</a>
      <a href="/lacak.php" class="nav-link" <?= $current === 'track' ? 'aria-current="page"' : '' ?>>Lacak Status</a>
      <a href="/admin.php" class="nav-link" <?= $current === 'admin' ? 'aria-current="page"' : '' ?>>Panel Kasir</a>
    </nav>

    <div class="header-actions">
      <button type="button" id="theme-toggle" class="icon-btn" aria-pressed="false" aria-label="Ganti ke mode gelap">
        <svg id="theme-icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
        </svg>
        <svg id="theme-icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" hidden>
          <circle cx="12" cy="12" r="4"/>
          <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
        </svg>
        <span id="theme-label">Gelap</span>
      </button>

      <?php if ($withCart): ?>
        <button type="button" id="open-cart-btn" class="icon-btn cart-btn" aria-controls="cart-drawer" aria-expanded="false">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M6 7h12l-1 13H7L6 7z"/>
            <path d="M9 7a3 3 0 0 1 6 0"/>
          </svg>
          <span>Keranjang</span>
          <span class="cart-count" id="header-cart-count">(0)</span>
        </button>
      <?php endif; ?>

      <button type="button" id="open-mobile-nav-btn" class="icon-btn mobile-menu-btn" aria-controls="mobile-nav-drawer" aria-expanded="false">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
        <span>Menu</span>
      </button>
    </div>
  </div>
</header>

<div id="drawer-backdrop" class="drawer-backdrop" hidden></div>

<aside id="mobile-nav-drawer" class="drawer-panel" role="dialog" aria-modal="true" aria-labelledby="mobile-nav-title" hidden>
  <div class="drawer-header">
    <h2 id="mobile-nav-title" class="drawer-title">Navigasi Fianda</h2>
    <button type="button" id="close-mobile-nav-btn" class="icon-btn" aria-label="Tutup menu navigasi">Tutup</button>
  </div>
  <div class="drawer-body">
    <nav aria-label="Navigasi seluler">
      <ul class="mobile-nav-list">
        <li><a href="/#tentang" class="mobile-nav-link">Tentang Roastery</a></li>
        <li><a href="/#menu" class="mobile-nav-link">Menu &amp; Pesan Online</a></li>
        <li><a href="/#ulasan" class="mobile-nav-link">Ulasan Pengunjung</a></li>
        <li><a href="/#reservasi" class="mobile-nav-link">Reservasi Meja</a></li>
        <li><a href="/#lokasi" class="mobile-nav-link">Alamat &amp; Jam Buka</a></li>
        <li><a href="/lacak.php" class="mobile-nav-link">Lacak Status Pesanan</a></li>
        <li><a href="/admin.php" class="mobile-nav-link">Panel Kasir &amp; Dapur</a></li>
      </ul>
    </nav>
  </div>
</aside>
