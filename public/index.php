<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/src/bootstrap.php';

use Fianda\Database;
use Fianda\Helpers;
use Fianda\HoursHelper;

$pdo = Database::connect();
$hoursStatus = HoursHelper::currentStatus();
$categoryLabels = Helpers::categoryLabels();

$featuredItems = $pdo->query('SELECT * FROM menu_items WHERE is_available = 1 AND is_featured = 1 ORDER BY sort_order ASC LIMIT 2')->fetchAll();
$allMenuItems = $pdo->query('SELECT * FROM menu_items WHERE is_available = 1 ORDER BY sort_order ASC, id ASC')->fetchAll();
$initialNotes = $pdo->query('SELECT * FROM guest_notes ORDER BY is_verified_google DESC, id DESC LIMIT 20')->fetchAll();

$todayIso = (new DateTimeImmutable('today', new DateTimeZone('Asia/Jakarta')))->format('Y-m-d');
$todayDayNum = (int) (new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta')))->format('N');

$pageTitle = 'Fianda Coffee Roastery & Eatery Payakumbuh - Pesan Kopi & Reservasi Meja';
$pageDescription = 'Kopi sangrai sendiri dan eatery di Jl. Tan Malaka No.146, Napar, Payakumbuh. Pesan Fianda Booster, Iga Bakar, atau reservasi meja langsung.';
$activePage = 'home';
$showCartButton = true;

require dirname(__DIR__) . '/src/partials/head.php';
require dirname(__DIR__) . '/src/partials/header.php';
?>

<main id="main-content" tabindex="-1">
  <section class="hero-section" aria-labelledby="hero-heading">
    <div class="container hero-grid">
      <div>
        <h1 id="hero-heading" class="hero-title">Kopi sangrai sendiri dan dapur santai di Payakumbuh.</h1>
        <p class="hero-lead">
          Berlokasi di Jl. Tan Malaka No.146, Napar (belakang KFC Payakumbuh), Fianda menghadirkan kopi sangrai harian, hidangan eatery, ruang indoor, outdoor, hingga rooftop, serta pengantaran kopi susu Fianda Booster langsung ke rumah Anda.
        </p>

        <div class="hero-status-bar">
          <span class="status-badge <?= $hoursStatus['is_open'] ? 'status-open' : 'status-closed' ?>">
            <span class="status-dot" aria-hidden="true"></span>
            <span><?= Helpers::e($hoursStatus['status_text']) ?></span>
          </span>
          <span>Hari ini (<?= Helpers::e($hoursStatus['day_name']) ?>): <?= Helpers::e($hoursStatus['today_hours']) ?></span>
        </div>

        <div class="hero-cta-row">
          <a href="#menu" class="btn btn-primary">Pesan Kopi &amp; Makanan</a>
          <a href="#reservasi" class="btn btn-secondary">Reservasi Meja</a>
        </div>
      </div>

      <figure class="hero-media-frame">
        <img
          src="/assets/images/hero-roastery.jpg"
          width="1264"
          height="848"
          fetchpriority="high"
          alt="Interior meja kayu, mesin espresso, dan sudut seduh manual di Fianda Coffee Roastery and Eatery Payakumbuh"
        >
        <figcaption class="hero-caption-bar">
          <span><strong>4,7 / 5</strong> dari 185 ulasan Google Maps</span>
          <span>Kisaran tarif <strong>Rp 25.000 - 50.000</strong> / orang · Halal MUI</span>
        </figcaption>
      </figure>
    </div>
  </section>

  <section id="tentang" class="ledger-section" aria-labelledby="about-heading">
    <div class="container ledger-grid">
      <div>
        <p class="section-kicker">Roastery Payakumbuh Sejak 2018</p>
        <h2 id="about-heading" class="section-heading">Berangkat dari tempat nongkrong dan sangrai kopi di kota Payakumbuh.</h2>
        <p class="story-copy">
          Fianda Coffee Roastery and Eatery melayani penyuka kopi lokal maupun tamu yang singgah di Payakumbuh Utara, serta telah berkembang membuka cabang di Pekanbaru (@fiandacoffee_hq). Lebih dari 10 varian minuman kopi, non-kopi, biji kopi single origin, dan makanan hangat disiapkan langsung setiap hari.
        </p>
        <p class="story-copy">
          Selain duduk santai di kafe, pelanggan dapat memesan Fianda Booster untuk dikirim langsung ke rumah atau memesan meja terlebih dahulu untuk area indoor, outdoor, dan rooftop.
        </p>
        <div class="tag-row" aria-label="Tagar komunitas Fianda">
          <span class="meta-tag">#kopinyapayakumbuh</span>
          <span class="meta-tag">#bertemudifianda</span>
          <span class="meta-tag">#santaidifianda</span>
          <span class="meta-tag">#nyamandifianda</span>
        </div>
      </div>

      <aside class="schedule-box" aria-labelledby="hours-heading">
        <h3 id="hours-heading">Jam Buka Payakumbuh</h3>
        <ul class="hours-list">
          <?php foreach ($hoursStatus['schedule'] as $dayNum => $slot): ?>
            <li class="<?= $dayNum === $todayDayNum ? 'is-today' : '' ?>">
              <span><?= Helpers::e($slot['day']) ?><?= $dayNum === $todayDayNum ? ' (Hari ini)' : '' ?></span>
              <span class="hours-time"><?= Helpers::e($slot['display']) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </aside>
    </div>
  </section>

  <section id="menu" class="menu-section" aria-labelledby="menu-heading">
    <div class="container">
      <div class="menu-header-row">
        <div>
          <p class="section-kicker">Katalog Menu &amp; Pemesanan</p>
          <h2 id="menu-heading" class="section-heading">Menu andalan dan sajian harian</h2>
        </div>
        <a href="/lacak.php" class="btn btn-secondary btn-small">Lacak Pesanan Sebelumnya</a>
      </div>

      <p class="disclosure-note">
        Transparansi harga: harga <strong>Fianda Booster (Rp 20.000)</strong> dan <strong>Iga Bakar (Rp 35.000)</strong> diambil langsung dari profil Google Business. Harga item lainnya merupakan harga katalog awal dalam kisaran Rp 25.000 - 50.000 yang dapat disesuaikan langsung oleh tim melalui Panel Kasir.
      </p>

      <?php if (count($featuredItems) > 0): ?>
        <div class="featured-plates" aria-label="Menu sorotan Google Business">
          <?php foreach ($featuredItems as $feat): ?>
            <article class="featured-plate">
              <img
                class="featured-plate-img"
                src="<?= Helpers::e($feat['image_path']) ?>"
                width="1200"
                height="896"
                loading="lazy"
                alt="<?= Helpers::e($feat['name']) ?> dari Fianda Coffee Payakumbuh"
              >
              <div class="featured-plate-body">
                <div>
                  <span class="plate-label"><?= Helpers::e($feat['tag_label'] ?? 'Menu Andalan') ?></span>
                  <h3><?= Helpers::e($feat['name']) ?></h3>
                  <p><?= Helpers::e($feat['description']) ?></p>
                </div>
                <div class="plate-footer">
                  <span class="price-tag"><?= Helpers::formatIdr((int) $feat['price_idr']) ?></span>
                  <button
                    type="button"
                    class="btn btn-primary btn-small js-add-to-cart"
                    data-id="<?= (int) $feat['id'] ?>"
                    data-name="<?= Helpers::e($feat['name']) ?>"
                    data-price="<?= (int) $feat['price_idr'] ?>"
                  >
                    Tambah ke Pesanan
                  </button>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div class="catalog-toolbar">
        <div role="tablist" aria-label="Filter kategori menu" class="tablist" id="menu-tablist">
          <button type="button" role="tab" class="tab-btn" id="tab-all" aria-selected="true" data-category="all">Semua Menu</button>
          <?php foreach ($categoryLabels as $slug => $label): ?>
            <button type="button" role="tab" class="tab-btn" id="tab-<?= Helpers::e($slug) ?>" aria-selected="false" tabindex="-1" data-category="<?= Helpers::e($slug) ?>">
              <?= Helpers::e($label) ?>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="search-field">
          <label for="menu-search" class="field-label">Cari menu atau rasa</label>
          <input type="search" id="menu-search" class="text-input" placeholder="Contoh: Booster, Iga, Vietnam Drip..." autocomplete="off">
        </div>
      </div>

      <div id="menu-loading" class="state-panel" role="status" aria-live="polite" hidden>
        <div>
          <h3>Memuat daftar menu Fianda</h3>
          <p>Mengambil katalog terbaru dari database kafe...</p>
        </div>
      </div>

      <div id="menu-error" class="state-panel state-panel-error" role="alert" hidden>
        <div>
          <h3>Daftar menu gagal dimuat</h3>
          <p id="menu-error-detail">Terjadi kendala koneksi ke server lokal.</p>
        </div>
        <button type="button" id="retry-menu-btn" class="btn btn-secondary">Coba Muat Ulang</button>
      </div>

      <div id="menu-empty" class="state-panel" hidden>
        <div>
          <h3>Tidak ada menu yang cocok</h3>
          <p>Kata kunci atau kategori yang dipilih belum memiliki sajian tersedia.</p>
        </div>
        <button type="button" id="reset-menu-filter-btn" class="btn btn-secondary">Tampilkan Semua Menu</button>
      </div>

      <div id="menu-grid" class="menu-grid">
        <?php foreach ($allMenuItems as $item): ?>
          <article class="menu-card" data-menu-id="<?= (int) $item['id'] ?>">
            <img
              class="menu-card-thumb"
              src="<?= Helpers::e($item['image_path']) ?>"
              width="1200"
              height="896"
              loading="lazy"
              alt="<?= Helpers::e($item['name']) ?>"
            >
            <div class="menu-card-body">
              <div class="menu-card-meta">
                <span><?= Helpers::e($categoryLabels[$item['category']] ?? $item['category']) ?></span>
                <span><?= ((int) $item['is_verified_price'] === 1) ? 'Harga Google' : 'Katalog Awal' ?></span>
              </div>
              <h3 class="menu-card-title"><?= Helpers::e($item['name']) ?></h3>
              <p class="menu-card-desc"><?= Helpers::e($item['description']) ?></p>
              <div class="menu-card-footer">
                <div>
                  <span class="price-tag"><?= Helpers::formatIdr((int) $item['price_idr']) ?></span>
                </div>
                <div class="js-card-action-slot"
                     data-id="<?= (int) $item['id'] ?>"
                     data-name="<?= Helpers::e($item['name']) ?>"
                     data-price="<?= (int) $item['price_idr'] ?>">
                  <button type="button" class="btn btn-secondary btn-small js-add-to-cart"
                          data-id="<?= (int) $item['id'] ?>"
                          data-name="<?= Helpers::e($item['name']) ?>"
                          data-price="<?= (int) $item['price_idr'] ?>">
                    Tambah
                  </button>
                </div>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section id="ulasan" class="reviews-section" aria-labelledby="reviews-heading">
    <div class="container reviews-layout">
      <div>
        <p class="section-kicker">Ulasan Pengunjung &amp; Masukan</p>
        <h2 id="reviews-heading" class="section-heading">Penilaian asli pengunjung di Google Maps (4,7 / 5)</h2>
        <p class="story-copy">
          Berikut kutipan asli dari pengunjung di halaman Google Fianda Coffee Payakumbuh, disertai catatan baru dari tamu website ini.
        </p>

        <div id="reviews-loading" class="state-panel" role="status" hidden>
          <div>
            <h3>Memuat catatan pengunjung</h3>
            <p>Mengambil ulasan terbaru...</p>
          </div>
        </div>

        <div id="reviews-error" class="state-panel state-panel-error" role="alert" hidden>
          <div>
            <h3>Ulasan gagal dimuat</h3>
            <p>Tidak dapat membaca daftar catatan saat ini.</p>
          </div>
        </div>

        <div id="review-list" class="review-list">
          <?php foreach ($initialNotes as $note): ?>
            <?php
              $author = (string) $note['author_name'];
              $initial = strtoupper(mb_substr(trim($author), 0, 1));
            ?>
            <article class="review-item">
              <div class="review-top">
                <div class="review-author-wrap">
                  <span class="initial-avatar" aria-hidden="true"><?= Helpers::e($initial) ?></span>
                  <div>
                    <strong><?= Helpers::e($author) ?></strong>
                    <div class="review-source"><?= Helpers::e((string) $note['source_label']) ?></div>
                  </div>
                </div>
                <span class="review-rating"><?= (int) $note['rating'] ?> / 5 bintang</span>
              </div>
              <p class="review-comment"><?= Helpers::e((string) $note['comment']) ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="form-card">
        <h3 class="section-heading">Kirim Catatan atau Saran Kafe</h3>
        <p class="story-copy">Saran Anda tersimpan di database kafe dan langsung tampil di daftar di samping.</p>

        <div id="review-feedback" class="feedback-banner" role="status" aria-live="polite" hidden></div>

        <form id="review-form" class="form-grid" novalidate>
          <div class="form-field">
            <label for="rev-author" class="field-label">Nama Anda</label>
            <input type="text" id="rev-author" name="author_name" class="text-input" placeholder="Nama panggilan Anda" required maxlength="60">
          </div>

          <div class="form-field">
            <label for="rev-rating" class="field-label">Penilaian Kunjungan</label>
            <select id="rev-rating" name="rating" class="select-input">
              <option value="5">5 - Sangat memuaskan</option>
              <option value="4">4 - Nyaman dan enak</option>
              <option value="3">3 - Cukup baik</option>
              <option value="2">2 - Perlu perbaikan</option>
              <option value="1">1 - Kurang nyaman</option>
            </select>
          </div>

          <div class="form-field">
            <label for="rev-comment" class="field-label">Komentar atau Saran</label>
            <textarea id="rev-comment" name="comment" class="textarea-input" placeholder="Tuliskan pengalaman rasa kopi, makanan, atau suasana tempat..." required maxlength="400"></textarea>
          </div>

          <button type="submit" id="review-submit-btn" class="btn btn-primary">Kirim Catatan Pengunjung</button>
        </form>
      </div>
    </div>
  </section>

  <section id="reservasi" class="visit-section" aria-labelledby="visit-heading">
    <div class="container visit-layout">
      <div class="form-card">
        <p class="section-kicker">Pemesanan Tempat</p>
        <h2 id="visit-heading" class="section-heading">Reservasi meja indoor, outdoor, atau rooftop</h2>
        <p class="story-copy">
          Simpan meja terlebih dahulu untuk kumpul teman, kerja, atau makan malam. Jam operasional buka mulai 09.00 WIB hingga 23.00 WIB (Jumat sampai 23.30 WIB).
        </p>

        <div id="res-feedback" class="feedback-banner" role="status" aria-live="polite" hidden></div>

        <form id="reservation-form" class="form-grid" novalidate>
          <div class="form-row-2">
            <div class="form-field">
              <label for="res-name" class="field-label">Nama Pemesan</label>
              <input type="text" id="res-name" name="customer_name" class="text-input" placeholder="Nama Anda" required maxlength="80">
            </div>
            <div class="form-field">
              <label for="res-phone" class="field-label">Nomor WhatsApp</label>
              <input type="tel" id="res-phone" name="customer_phone" class="text-input" placeholder="0812xxxxxxxx" required maxlength="16">
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-field">
              <label for="res-date" class="field-label">Tanggal Kunjungan</label>
              <input type="date" id="res-date" name="reservation_date" class="text-input" value="<?= Helpers::e($todayIso) ?>" min="<?= Helpers::e($todayIso) ?>" required>
            </div>
            <div class="form-field">
              <label for="res-time" class="field-label">Jam Kedatangan (WIB)</label>
              <input type="time" id="res-time" name="reservation_time" class="text-input" value="16:00" min="09:00" max="23:00" required>
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-field">
              <label for="res-size" class="field-label">Jumlah Tamu</label>
              <input type="number" id="res-size" name="party_size" class="text-input" value="2" min="1" max="25" required>
            </div>
            <div class="form-field">
              <label for="res-area" class="field-label">Pilihan Area Duduk</label>
              <select id="res-area" name="seating_area" class="select-input">
                <option value="Indoor">Indoor (Ruang Ber-AC)</option>
                <option value="Outdoor">Outdoor Taman</option>
                <option value="Rooftop">Area Rooftop</option>
              </select>
            </div>
          </div>

          <div class="form-field">
            <label for="res-notes" class="field-label">Catatan Khusus (Opsional)</label>
            <textarea id="res-notes" name="notes" class="textarea-input" placeholder="Contoh: Dekat colokan listrik atau meja gabung..." maxlength="300"></textarea>
          </div>

          <button type="submit" id="res-submit-btn" class="btn btn-primary">Ajukan Reservasi Meja</button>
        </form>
      </div>

      <aside id="lokasi" class="location-card" aria-labelledby="location-heading">
        <div>
          <p class="section-kicker">Lokasi Kafe &amp; Roastery</p>
          <h2 id="location-heading" class="section-heading">Kunjungi kami di Payakumbuh Utara</h2>
        </div>

        <dl class="location-facts">
          <div>
            <dt>Alamat Lengkap</dt>
            <dd>Jl. Tan Malaka No.146 (Komplek Ruko Napar No. 6), Napar, Kec. Payakumbuh Utara, Kota Payakumbuh, Sumatera Barat 26219</dd>
          </div>
          <div>
            <dt>Patokan Lokasi</dt>
            <dd>Sekitar Simpang Napar / Jl. KH. Ahmad Dahlan, tepat di belakang area KFC Payakumbuh.</dd>
          </div>
          <div>
            <dt>Telepon &amp; WhatsApp Kafe</dt>
            <dd><a href="tel:081277970863">0812-7797-0863</a></dd>
          </div>
          <div>
            <dt>Kanal Sosial Resmi</dt>
            <dd>Instagram: @fiandacoffee_and_eatery · Cabang Pekanbaru: @fiandacoffee_hq · TikTok: @fiandacoffee</dd>
          </div>
          <div>
            <dt>Kisaran Tarif &amp; Sertifikasi</dt>
            <dd>Rp 25.000 - Rp 50.000 per orang · Bersertifikat Halal MUI</dd>
          </div>
        </dl>

        <div class="hero-cta-row">
          <a href="https://share.google/HM4DeIRIX5GERvQeC" target="_blank" rel="noopener noreferrer" class="btn btn-secondary">
            Buka Tautan Google Business
          </a>
          <a href="/lacak.php" class="btn btn-secondary">Cek Status Reservasi</a>
        </div>
      </aside>
    </div>
  </section>
</main>

<aside id="cart-drawer" class="drawer-panel" role="dialog" aria-modal="true" aria-labelledby="cart-drawer-title" hidden>
  <div class="drawer-header">
    <h2 id="cart-drawer-title" class="drawer-title">Keranjang Pesanan</h2>
    <button type="button" id="close-cart-btn" class="icon-btn" aria-label="Tutup keranjang pesanan">Tutup</button>
  </div>
  <div class="drawer-body">
    <div id="cart-empty" class="state-panel">
      <div>
        <h3>Keranjang masih kosong</h3>
        <p>Pilih Fianda Booster, Iga Bakar, atau menu lain untuk membuat pesanan.</p>
      </div>
      <button type="button" id="cart-browse-btn" class="btn btn-primary btn-small">Pilih Menu</button>
    </div>

    <div id="cart-active-content" hidden>
      <div id="cart-items-list" class="cart-items-list"></div>

      <div class="cart-total-row">
        <span>Total Pesanan</span>
        <span id="cart-total-text">Rp 0</span>
      </div>

      <div id="order-feedback" class="feedback-banner" role="alert" aria-live="assertive" hidden></div>

      <form id="checkout-form" class="form-grid" novalidate>
        <div class="form-field">
          <label for="ord-name" class="field-label">Nama Pemesan</label>
          <input type="text" id="ord-name" name="customer_name" class="text-input" placeholder="Nama lengkap Anda" required maxlength="80">
        </div>

        <div class="form-field">
          <label for="ord-phone" class="field-label">Nomor WhatsApp</label>
          <input type="tel" id="ord-phone" name="customer_phone" class="text-input" placeholder="0812xxxxxxxx" required maxlength="16">
        </div>

        <div class="form-field">
          <label for="ord-service" class="field-label">Metode Pengambilan / Sajian</label>
          <select id="ord-service" name="service_type" class="select-input">
            <option value="dine_in">Makan / Minum di Tempat (Dine-in)</option>
            <option value="pickup">Ambil Sendiri di Kasir (Pickup)</option>
            <option value="delivery">Kirim ke Rumah Area Payakumbuh (Delivery)</option>
          </select>
        </div>

        <div class="form-field">
          <label for="ord-location" id="ord-location-label" class="field-label">Nomor Meja atau Pilihan Area</label>
          <input type="text" id="ord-location" name="table_or_address" class="text-input" placeholder="Contoh: Meja 4 Indoor atau Rooftop" required maxlength="160">
        </div>

        <div class="form-field">
          <label for="ord-notes" class="field-label">Catatan Barista / Dapur (Opsional)</label>
          <textarea id="ord-notes" name="notes" class="textarea-input" placeholder="Contoh: Es sedikit, level pedas sedang..." maxlength="300"></textarea>
        </div>

        <button type="submit" id="checkout-submit-btn" class="btn btn-primary">Kirim Pesanan ke Kasir</button>
      </form>
    </div>

    <div id="order-success-view" class="form-grid" hidden>
      <div class="feedback-banner feedback-success">
        <strong>Pesanan berhasil dikirim ke dapur dan kasir Fianda.</strong>
        <p>Simpan kode pesanan Anda untuk memantau status penyiapan:</p>
        <p><span id="created-order-code" class="code-chip">FND-...</span></p>
      </div>
      <div class="hero-cta-row">
        <a id="track-created-order-link" href="/lacak.php" class="btn btn-primary">Lacak Status Pesanan</a>
        <button type="button" id="new-order-btn" class="btn btn-secondary">Buat Pesanan Baru</button>
      </div>
    </div>
  </div>
</aside>

<?php require dirname(__DIR__) . '/src/partials/footer.php'; ?>
<script src="/assets/js/api-client.js" defer></script>
<script src="/assets/js/app.js" defer></script>
</body>
</html>
