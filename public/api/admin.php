<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/src/bootstrap.php';

use Fianda\Auth;
use Fianda\Database;
use Fianda\Helpers;

$pdo = Database::connect();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'POST') {
    $body = Helpers::readJsonBody();
    $action = trim((string) ($body['action'] ?? ''));

    if ($action === 'login') {
        $username = trim((string) ($body['username'] ?? ''));
        $password = (string) ($body['password'] ?? '');
        $staff = Auth::login($username, $password);
        if ($staff === null) {
            Helpers::jsonResponse(['error' => 'Username atau kata sandi kasir tidak sesuai.'], 401);
        }
        Helpers::jsonResponse([
            'staff' => $staff,
            'csrf_token' => Auth::csrfToken(),
        ]);
    }

    if ($action === 'logout') {
        $csrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($body['csrf_token'] ?? null);
        if (!Auth::verifyCsrf(is_string($csrf) ? $csrf : null)) {
            Helpers::jsonResponse(['error' => 'Token keamanan tidak valid.'], 403);
        }
        Auth::logout();
        Helpers::jsonResponse(['logged_out' => true]);
    }

    Helpers::jsonResponse(['error' => 'Aksi tidak dikenali.'], 400);
}

Auth::requireStaffJson();

if ($method === 'GET') {
    $activeOrders = (int) $pdo->query("SELECT COUNT(*) FROM orders WHERE status IN ('menunggu', 'diproses', 'siap')")->fetchColumn();
    $todayOrders = (int) $pdo->query("SELECT COUNT(*) FROM orders WHERE date(created_at) = date('now', 'localtime')")->fetchColumn();
    $todayRevenue = (int) $pdo->query("SELECT COALESCE(SUM(total_idr), 0) FROM orders WHERE date(created_at) = date('now', 'localtime') AND status != 'dibatalkan'")->fetchColumn();
    $upcomingReservations = (int) $pdo->query("SELECT COUNT(*) FROM reservations WHERE status IN ('terjadwal', 'dikonfirmasi') AND reservation_date >= date('now', 'localtime')")->fetchColumn();
    $availableMenu = (int) $pdo->query('SELECT COUNT(*) FROM menu_items WHERE is_available = 1')->fetchColumn();

    $orders = $pdo->query('SELECT * FROM orders ORDER BY id DESC LIMIT 50')->fetchAll();
    $itemStmt = $pdo->prepare('SELECT item_name, unit_price_idr, qty, subtotal_idr FROM order_items WHERE order_id = ?');
    foreach ($orders as &$order) {
        $order['id'] = (int) $order['id'];
        $order['total_idr'] = (int) $order['total_idr'];
        $itemStmt->execute([$order['id']]);
        $order['items'] = $itemStmt->fetchAll();
    }

    $reservations = $pdo->query('SELECT * FROM reservations ORDER BY reservation_date ASC, reservation_time ASC, id DESC LIMIT 50')->fetchAll();
    foreach ($reservations as &$res) {
        $res['id'] = (int) $res['id'];
        $res['party_size'] = (int) $res['party_size'];
    }

    $menuItems = $pdo->query('SELECT * FROM menu_items ORDER BY sort_order ASC, id ASC')->fetchAll();
    foreach ($menuItems as &$item) {
        $item['id'] = (int) $item['id'];
        $item['price_idr'] = (int) $item['price_idr'];
        $item['is_verified_price'] = (bool) $item['is_verified_price'];
        $item['is_featured'] = (bool) $item['is_featured'];
        $item['is_available'] = (bool) $item['is_available'];
    }

    Helpers::jsonResponse([
        'stats' => [
            'active_orders' => $activeOrders,
            'today_orders' => $todayOrders,
            'today_revenue_idr' => $todayRevenue,
            'upcoming_reservations' => $upcomingReservations,
            'available_menu_count' => $availableMenu,
        ],
        'orders' => $orders,
        'reservations' => $reservations,
        'menu_items' => $menuItems,
        'order_status_labels' => Helpers::orderStatusLabels(),
        'reservation_status_labels' => Helpers::reservationStatusLabels(),
        'category_labels' => Helpers::categoryLabels(),
    ]);
}

if ($method === 'PATCH') {
    $body = Helpers::readJsonBody();
    $csrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($body['csrf_token'] ?? null);
    if (!Auth::verifyCsrf(is_string($csrf) ? $csrf : null)) {
        Helpers::jsonResponse(['error' => 'Token keamanan tidak valid. Muat ulang halaman admin.'], 403);
    }

    $entity = trim((string) ($body['entity'] ?? ''));
    $id = (int) ($body['id'] ?? 0);
    $status = trim((string) ($body['status'] ?? ''));

    if ($id <= 0) {
        Helpers::jsonResponse(['error' => 'ID tidak valid.'], 422);
    }

    if ($entity === 'order') {
        $allowed = array_keys(Helpers::orderStatusLabels());
        if (!in_array($status, $allowed, true)) {
            Helpers::jsonResponse(['error' => 'Status pesanan tidak valid.'], 422);
        }
        $stmt = $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
        Helpers::jsonResponse(['updated' => true, 'entity' => 'order', 'id' => $id, 'status' => $status]);
    }

    if ($entity === 'reservation') {
        $allowed = array_keys(Helpers::reservationStatusLabels());
        if (!in_array($status, $allowed, true)) {
            Helpers::jsonResponse(['error' => 'Status reservasi tidak valid.'], 422);
        }
        $stmt = $pdo->prepare('UPDATE reservations SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
        Helpers::jsonResponse(['updated' => true, 'entity' => 'reservation', 'id' => $id, 'status' => $status]);
    }

    Helpers::jsonResponse(['error' => 'Jenis entitas tidak valid.'], 422);
}

Helpers::jsonResponse(['error' => 'Metode HTTP tidak didukung.'], 405);
