<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/src/bootstrap.php';

use Fianda\Helpers;

$prefillCode = strtoupper(trim((string) ($_GET['code'] ?? '')));

$pageTitle = 'Lacak Pesanan & Reservasi - Fianda Coffee Payakumbuh';
$pageDescription = 'Cek status pesanan kopi, delivery Fianda Booster, atau reservasi meja di Fianda Coffee Roastery & Eatery Payakumbuh.';
$activePage = 'track';
$showCartButton = false;

require dirname(__DIR__) . '/src/partials/head.php';
require dirname(__DIR__) . '/src/partials/header.php';
?>

<main id="main-content" class="subpage-main" tabindex="-1">
  <div class="container">
    <p class="section-kicker">Status Langsung Pelanggan</p>
    <h1 class="section-heading">Lacak Pesanan atau Reservasi Meja</h1>
    <p class="story-copy">
      Masukkan kode pesanan (diawali <code>FND-</code>), kode reservasi (diawali <code>RSV-</code>), atau nomor WhatsApp yang Anda gunakan saat memesan.
    </p>

    <form id="track-form" class="form-card" style="max-width: 680px; margin-bottom: 2rem;" novalidate>
      <div class="form-grid">
        <div class="form-row-2">
          <div class="form-field">
            <label for="track-type" class="field-label">Jenis Pencarian</label>
            <select id="track-type" name="kind" class="select-input">
              <option value="order">Pesanan Menu (FND-...)</option>
              <option value="reservation">Reservasi Meja (RSV-...)</option>
            </select>
          </div>
          <div class="form-field">
            <label for="track-query" class="field-label">Kode atau Nomor WhatsApp</label>
            <input type="text" id="track-query" name="query" class="text-input" value="<?= Helpers::e($prefillCode) ?>" placeholder="FND-... / RSV-... / 0812..." required>
          </div>
        </div>
        <div>
          <button type="submit" id="track-submit-btn" class="btn btn-primary">Periksa Status Sekarang</button>
        </div>
      </div>
    </form>

    <div id="track-loading" class="state-panel" role="status" aria-live="polite" hidden>
      <div>
        <h3>Sedang memeriksa database Fianda</h3>
        <p>Mencari catatan pesanan atau reservasi Anda...</p>
      </div>
    </div>

    <div id="track-error" class="state-panel state-panel-error" role="alert" hidden>
      <div>
        <h3>Pencarian mengalami kendala</h3>
        <p id="track-error-msg">Silakan periksa kembali kode atau nomor yang dimasukkan.</p>
      </div>
    </div>

    <div id="track-empty" class="state-panel" hidden>
      <div>
        <h3>Data tidak ditemukan</h3>
        <p>Pastikan kode pesanan atau minimal 6 digit nomor WhatsApp sudah sesuai.</p>
      </div>
      <a href="/#menu" class="btn btn-secondary">Kembali ke Menu</a>
    </div>

    <div id="track-results" class="review-list" aria-live="polite"></div>
  </div>
</main>

<?php require dirname(__DIR__) . '/src/partials/footer.php'; ?>
<script src="/assets/js/api-client.js" defer></script>
<script src="/assets/js/lacak.js" defer></script>
</body>
</html>
