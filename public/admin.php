<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/src/bootstrap.php';

use Fianda\Auth;
use Fianda\Helpers;

$staff = Auth::currentStaff();
$csrfToken = Auth::csrfToken();
$categoryLabels = Helpers::categoryLabels();

$pageTitle = 'Panel Kasir & Dapur - Fianda Coffee Payakumbuh';
$pageDescription = 'Kelola antrean pesanan, konfirmasi reservasi meja, dan perbarui harga maupun ketersediaan menu Fianda Coffee Payakumbuh.';
$activePage = 'admin';
$showCartButton = false;

require dirname(__DIR__) . '/src/partials/head.php';
require dirname(__DIR__) . '/src/partials/header.php';
?>

<main id="main-content" class="subpage-main" tabindex="-1" data-csrf="<?= Helpers::e($csrfToken) ?>" data-authed="<?= $staff !== null ? '1' : '0' ?>">
  <div class="container">
    <?php if ($staff === null): ?>
      <div style="max-width: 480px; margin-inline: auto;">
        <p class="section-kicker">Akses Operasional Tim</p>
        <h1 class="section-heading">Masuk ke Panel Kasir &amp; Dapur</h1>
        <p class="story-copy">
          Gunakan akun staf lokal untuk menerima pesanan masuk, mengonfirmasi reservasi meja, dan memperbarui harga atau stok menu.
        </p>

        <div class="disclosure-note">
          Akun bawaan untuk uji coba lokal: username <strong>kasir</strong>, kata sandi <strong>fianda146</strong>.
        </div>

        <div id="login-feedback" class="feedback-banner" role="alert" aria-live="assertive" hidden></div>

        <form id="admin-login-form" class="form-card form-grid" novalidate>
          <div class="form-field">
            <label for="adm-username" class="field-label">Username Staf</label>
            <input type="text" id="adm-username" name="username" class="text-input" autocomplete="username" required>
          </div>
          <div class="form-field">
            <label for="adm-password" class="field-label">Kata Sandi</label>
            <input type="password" id="adm-password" name="password" class="text-input" autocomplete="current-password" required>
          </div>
          <button type="submit" id="login-submit-btn" class="btn btn-primary">Masuk ke Panel Kasir</button>
        </form>
      </div>
    <?php else: ?>
      <div class="menu-header-row">
        <div>
          <p class="section-kicker">Kasir &amp; Dapur · <?= Helpers::e($staff['display_name']) ?></p>
          <h1 class="section-heading">Meja Kerja Operasional Fianda</h1>
        </div>
        <div class="hero-cta-row">
          <button type="button" id="refresh-admin-btn" class="btn btn-secondary btn-small">Muat Ulang Data</button>
          <button type="button" id="logout-admin-btn" class="btn btn-secondary btn-small">Keluar Sesi</button>
        </div>
      </div>

      <section class="stats-strip" aria-label="Ringkasan data langsung dari SQLite">
        <div class="stat-tile">
          <p class="stat-tile-label">Pesanan Aktif</p>
          <p id="stat-active-orders" class="stat-tile-value">0</p>
        </div>
        <div class="stat-tile">
          <p class="stat-tile-label">Pesanan Hari Ini</p>
          <p id="stat-today-orders" class="stat-tile-value">0</p>
        </div>
        <div class="stat-tile">
          <p class="stat-tile-label">Total Omzet Hari Ini</p>
          <p id="stat-today-revenue" class="stat-tile-value">Rp 0</p>
        </div>
        <div class="stat-tile">
          <p class="stat-tile-label">Reservasi Mendatang</p>
          <p id="stat-reservations" class="stat-tile-value">0</p>
        </div>
        <div class="stat-tile">
          <p class="stat-tile-label">Menu Tersedia</p>
          <p id="stat-menu-count" class="stat-tile-value">0</p>
        </div>
      </section>

      <div id="admin-loading" class="state-panel" role="status" aria-live="polite">
        <div>
          <h3>Memuat data operasional Fianda</h3>
          <p>Membaca pesanan, reservasi, dan katalog menu dari database SQLite...</p>
        </div>
      </div>

      <div id="admin-error" class="state-panel state-panel-error" role="alert" hidden>
        <div>
          <h3>Gagal memuat data kasir</h3>
          <p id="admin-error-detail">Silakan coba muat ulang atau masuk kembali.</p>
        </div>
        <button type="button" id="retry-admin-btn" class="btn btn-secondary">Coba Muat Ulang</button>
      </div>

      <div id="admin-action-feedback" class="feedback-banner" role="status" aria-live="polite" style="margin-bottom: 1.25rem;" hidden></div>

      <div id="admin-workspace" hidden>
        <div role="tablist" aria-label="Bagian operasional kasir" class="tablist" id="admin-tablist" style="margin-bottom: 1.5rem;">
          <button type="button" role="tab" class="tab-btn" id="adm-tab-orders" aria-selected="true" aria-controls="panel-orders">Antrean Pesanan</button>
          <button type="button" role="tab" class="tab-btn" id="adm-tab-reservations" aria-selected="false" tabindex="-1" aria-controls="panel-reservations">Reservasi Meja</button>
          <button type="button" role="tab" class="tab-btn" id="adm-tab-menu" aria-selected="false" tabindex="-1" aria-controls="panel-menu">Kelola Katalog Menu</button>
        </div>

        <section id="panel-orders" role="tabpanel" aria-labelledby="adm-tab-orders">
          <div id="orders-empty" class="state-panel" hidden>
            <div>
              <h3>Belum ada pesanan masuk</h3>
              <p>Pesanan yang dibuat pengunjung dari halaman katalog menu akan tampil otomatis di sini.</p>
            </div>
            <a href="/#menu" class="btn btn-secondary btn-small">Buka Katalog Pelanggan</a>
          </div>
          <div id="orders-table-wrap" class="table-scroll" hidden>
            <table class="data-table">
              <thead>
                <tr>
                  <th scope="col">Kode &amp; Waktu</th>
                  <th scope="col">Pemesan</th>
                  <th scope="col">Layanan &amp; Tujuan</th>
                  <th scope="col">Rincian Menu</th>
                  <th scope="col">Total</th>
                  <th scope="col">Status &amp; Aksi</th>
                </tr>
              </thead>
              <tbody id="orders-tbody"></tbody>
            </table>
          </div>
        </section>

        <section id="panel-reservations" role="tabpanel" aria-labelledby="adm-tab-reservations" hidden>
          <div id="reservations-empty" class="state-panel" hidden>
            <div>
              <h3>Belum ada reservasi meja</h3>
              <p>Permintaan reservasi area indoor, outdoor, atau rooftop akan muncul di daftar ini.</p>
            </div>
          </div>
          <div id="reservations-table-wrap" class="table-scroll" hidden>
            <table class="data-table">
              <thead>
                <tr>
                  <th scope="col">Kode</th>
                  <th scope="col">Tamu</th>
                  <th scope="col">Jadwal &amp; Area</th>
                  <th scope="col">Catatan</th>
                  <th scope="col">Status &amp; Aksi</th>
                </tr>
              </thead>
              <tbody id="reservations-tbody"></tbody>
            </table>
          </div>
        </section>

        <section id="panel-menu" role="tabpanel" aria-labelledby="adm-tab-menu" hidden>
          <div class="visit-layout">
            <div class="form-card">
              <h2 class="section-heading">Tambah Menu Baru</h2>
              <form id="add-menu-form" class="form-grid" novalidate>
                <div class="form-field">
                  <label for="new-menu-name" class="field-label">Nama Sajian</label>
                  <input type="text" id="new-menu-name" class="text-input" placeholder="Contoh: Kopi Susu Gula Aren Panas" required maxlength="80">
                </div>
                <div class="form-row-2">
                  <div class="form-field">
                    <label for="new-menu-cat" class="field-label">Kategori</label>
                    <select id="new-menu-cat" class="select-input">
                      <?php foreach ($categoryLabels as $slug => $label): ?>
                        <option value="<?= Helpers::e($slug) ?>"><?= Helpers::e($label) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="form-field">
                    <label for="new-menu-price" class="field-label">Harga (Rp)</label>
                    <input type="number" id="new-menu-price" class="text-input" min="1000" step="500" value="25000" required>
                  </div>
                </div>
                <div class="form-field">
                  <label for="new-menu-image" class="field-label">Foto Sajian</label>
                  <select id="new-menu-image" class="select-input">
                    <option value="/assets/images/fianda-booster.jpg">Foto Kopi Susu / Minuman Dingin</option>
                    <option value="/assets/images/vietnam-drip.jpg">Foto Seduh Manual &amp; Biji Kopi</option>
                    <option value="/assets/images/iga-bakar.jpg">Foto Iga Bakar / Hidangan Utama</option>
                    <option value="/assets/images/eatery-snack.jpg">Foto Nasi Goreng &amp; Camilan</option>
                    <option value="/assets/images/hero-roastery.jpg">Foto Suasana Roastery</option>
                  </select>
                </div>
                <div class="form-field">
                  <label for="new-menu-desc" class="field-label">Deskripsi Singkat</label>
                  <textarea id="new-menu-desc" class="textarea-input" placeholder="Jelaskan bahan, rasa, atau porsi menu..." required maxlength="320"></textarea>
                </div>
                <button type="submit" id="add-menu-submit" class="btn btn-primary">Simpan ke Katalog</button>
              </form>
            </div>

            <div>
              <h2 class="section-heading">Daftar Menu Aktif &amp; Ubah Harga</h2>
              <div id="admin-menu-empty" class="state-panel" hidden>
                <div>
                  <h3>Katalog kosong</h3>
                  <p>Tambahkan menu pertama lewat formulir di samping.</p>
                </div>
              </div>
              <div id="admin-menu-table-wrap" class="table-scroll">
                <table class="data-table">
                  <thead>
                    <tr>
                      <th scope="col">Menu</th>
                      <th scope="col">Harga (Rp)</th>
                      <th scope="col">Stok &amp; Aksi</th>
                    </tr>
                  </thead>
                  <tbody id="admin-menu-tbody"></tbody>
                </table>
              </div>
            </div>
          </div>
        </section>
      </div>
    <?php endif; ?>
  </div>
</main>

<?php require dirname(__DIR__) . '/src/partials/footer.php'; ?>
<script src="/assets/js/api-client.js" defer></script>
<script src="/assets/js/admin.js" defer></script>
</body>
</html>
