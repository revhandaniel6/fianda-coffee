<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/src/bootstrap.php';

use Fianda\Auth;
use Fianda\Database;
use Fianda\Helpers;

$pdo = Database::connect();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    $category = trim((string) ($_GET['category'] ?? 'all'));
    $query = trim((string) ($_GET['q'] ?? ''));
    $includeUnavailable = ($_GET['include_unavailable'] ?? '') === '1' && Auth::currentStaff() !== null;

    $sql = 'SELECT id, slug, name, category, price_idr, is_verified_price, description, image_path, tag_label, is_featured, is_available, sort_order
            FROM menu_items WHERE 1=1';
    $params = [];

    if (!$includeUnavailable) {
        $sql .= ' AND is_available = 1';
    }
    if ($category !== '' && $category !== 'all') {
        $sql .= ' AND category = ?';
        $params[] = $category;
    }
    if ($query !== '') {
        $sql .= ' AND (LOWER(name) LIKE ? OR LOWER(description) LIKE ?)';
        $like = '%' . strtolower($query) . '%';
        $params[] = $like;
        $params[] = $like;
    }

    $sql .= ' ORDER BY sort_order ASC, id ASC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $items = $stmt->fetchAll();

    foreach ($items as &$item) {
        $item['id'] = (int) $item['id'];
        $item['price_idr'] = (int) $item['price_idr'];
        $item['is_verified_price'] = (bool) $item['is_verified_price'];
        $item['is_featured'] = (bool) $item['is_featured'];
        $item['is_available'] = (bool) $item['is_available'];
    }

    Helpers::jsonResponse([
        'items' => $items,
        'category_labels' => Helpers::categoryLabels(),
    ]);
}

Auth::requireStaffJson();
$body = Helpers::readJsonBody();
$csrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($body['csrf_token'] ?? null);
if (!Auth::verifyCsrf(is_string($csrf) ? $csrf : null)) {
    Helpers::jsonResponse(['error' => 'Token keamanan tidak valid. Muat ulang halaman admin.'], 403);
}

$allowedCategories = array_keys(Helpers::categoryLabels());
$allowedImages = [
    '/assets/images/fianda-booster.jpg',
    '/assets/images/iga-bakar.jpg',
    '/assets/images/vietnam-drip.jpg',
    '/assets/images/eatery-snack.jpg',
    '/assets/images/hero-roastery.jpg',
];

if ($method === 'POST') {
    $name = trim((string) ($body['name'] ?? ''));
    $category = trim((string) ($body['category'] ?? ''));
    $price = (int) ($body['price_idr'] ?? 0);
    $description = trim((string) ($body['description'] ?? ''));
    $imagePath = trim((string) ($body['image_path'] ?? '/assets/images/fianda-booster.jpg'));
    $tagLabel = trim((string) ($body['tag_label'] ?? ''));
    $isFeatured = !empty($body['is_featured']) ? 1 : 0;

    if (mb_strlen($name) < 2 || mb_strlen($name) > 80) {
        Helpers::jsonResponse(['error' => 'Nama menu wajib diisi (2 hingga 80 karakter).'], 422);
    }
    if (!in_array($category, $allowedCategories, true)) {
        Helpers::jsonResponse(['error' => 'Kategori menu tidak valid.'], 422);
    }
    if ($price < 1000 || $price > 2000000) {
        Helpers::jsonResponse(['error' => 'Harga harus antara Rp 1.000 hingga Rp 2.000.000.'], 422);
    }
    if (mb_strlen($description) < 8 || mb_strlen($description) > 320) {
        Helpers::jsonResponse(['error' => 'Deskripsi menu wajib diisi (8 hingga 320 karakter).'], 422);
    }
    if (!in_array($imagePath, $allowedImages, true)) {
        $imagePath = '/assets/images/fianda-booster.jpg';
    }

    $baseSlug = Helpers::slugify($name);
    $slug = $baseSlug;
    $check = $pdo->prepare('SELECT COUNT(*) FROM menu_items WHERE slug = ?');
    $suffix = 2;
    while (true) {
        $check->execute([$slug]);
        if ((int) $check->fetchColumn() === 0) {
            break;
        }
        $slug = $baseSlug . '-' . $suffix++;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO menu_items (slug, name, category, price_idr, is_verified_price, description, image_path, tag_label, is_featured, is_available, sort_order)
         VALUES (?, ?, ?, ?, 1, ?, ?, ?, ?, 1, 50)'
    );
    $stmt->execute([
        $slug,
        $name,
        $category,
        $price,
        $description,
        $imagePath,
        $tagLabel !== '' ? $tagLabel : null,
        $isFeatured,
    ]);

    $id = (int) $pdo->lastInsertId();
    $created = $pdo->prepare('SELECT * FROM menu_items WHERE id = ?');
    $created->execute([$id]);
    Helpers::jsonResponse(['item' => $created->fetch()], 201);
}

if ($method === 'PATCH') {
    $id = (int) ($body['id'] ?? 0);
    if ($id <= 0) {
        Helpers::jsonResponse(['error' => 'ID menu tidak valid.'], 422);
    }
    $existingStmt = $pdo->prepare('SELECT * FROM menu_items WHERE id = ?');
    $existingStmt->execute([$id]);
    $existing = $existingStmt->fetch();
    if (!$existing) {
        Helpers::jsonResponse(['error' => 'Menu tidak ditemukan.'], 404);
    }

    $name = isset($body['name']) ? trim((string) $body['name']) : $existing['name'];
    $category = isset($body['category']) ? trim((string) $body['category']) : $existing['category'];
    $price = isset($body['price_idr']) ? (int) $body['price_idr'] : (int) $existing['price_idr'];
    $description = isset($body['description']) ? trim((string) $body['description']) : $existing['description'];
    $isAvailable = array_key_exists('is_available', $body) ? ($body['is_available'] ? 1 : 0) : (int) $existing['is_available'];
    $isFeatured = array_key_exists('is_featured', $body) ? ($body['is_featured'] ? 1 : 0) : (int) $existing['is_featured'];
    $isVerifiedPrice = isset($body['price_idr']) ? 1 : (int) $existing['is_verified_price'];

    if (mb_strlen($name) < 2 || !in_array($category, $allowedCategories, true) || $price < 1000) {
        Helpers::jsonResponse(['error' => 'Data pembaruan menu tidak valid.'], 422);
    }

    $upd = $pdo->prepare(
        'UPDATE menu_items SET name = ?, category = ?, price_idr = ?, is_verified_price = ?, description = ?, is_available = ?, is_featured = ? WHERE id = ?'
    );
    $upd->execute([$name, $category, $price, $isVerifiedPrice, $description, $isAvailable, $isFeatured, $id]);

    $existingStmt->execute([$id]);
    Helpers::jsonResponse(['item' => $existingStmt->fetch()]);
}

if ($method === 'DELETE') {
    $id = (int) ($body['id'] ?? ($_GET['id'] ?? 0));
    if ($id <= 0) {
        Helpers::jsonResponse(['error' => 'ID menu tidak valid.'], 422);
    }
    $del = $pdo->prepare('DELETE FROM menu_items WHERE id = ?');
    $del->execute([$id]);
    Helpers::jsonResponse(['deleted' => true, 'id' => $id]);
}

Helpers::jsonResponse(['error' => 'Metode HTTP tidak didukung.'], 405);
