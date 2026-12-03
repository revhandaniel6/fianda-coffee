<?php

declare(strict_types=1);

use Fianda\Helpers;

/** @var string $pageTitle */
/** @var string $pageDescription */
$titleText = $pageTitle ?? 'Fianda Coffee Roastery and Eatery Payakumbuh';
$descText = $pageDescription ?? 'Kedai kopi, roastery sejak 2018, dan eatery di Jl. Tan Malaka No.146 Payakumbuh. Pesan kopi, reservasi meja, dan lacak pesanan secara langsung.';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= Helpers::e($titleText) ?></title>
  <meta name="description" content="<?= Helpers::e($descText) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
  <script>
    (function () {
      try {
        var saved = localStorage.getItem('fianda_theme');
        if (saved === 'dark') {
          document.documentElement.setAttribute('data-theme', 'dark');
        }
      } catch (e) {}
    })();
  </script>
  <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body>
  <a href="#main-content" class="skip-link">Lewati ke konten utama</a>
