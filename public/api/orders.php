<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/src/bootstrap.php';

use Fianda\Database;
use Fianda\Helpers;

$pdo = Database::connect();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    $code = strtoupper(trim((string) ($_GET['code'] ?? '')));
    $phone = Helpers::normalizePhone((string) ($_GET['phone'] ?? ''));

    if ($code === '' && $phone === '') {
        Helpers::jsonResponse(['error' => 'Masukkan kode pesanan (misal FND-...) atau nomor WhatsApp.'], 422);
    }

    if ($code !== '') {
        $stmt = $pdo->prepare('SELECT * FROM orders WHERE UPPER(order_code) = ? LIMIT 1');
        $stmt->execute([$code]);
        $rows = $stmt->fetchAll();
    } else {
        if (strlen($phone) < 6) {
            Helpers::jsonResponse(['error' => 'Masukkan minimal 6 digit nomor WhatsApp untuk pencarian.'], 422);
        }
        $suffix = substr($phone, -8);
        $stmt = $pdo->prepare('SELECT * FROM orders WHERE customer_phone LIKE ? ORDER BY id DESC LIMIT 10');
        $stmt->execute(['%' . $suffix]);
        $rows = $stmt->fetchAll();
    }

    if (count($rows) === 0) {
        Helpers::jsonResponse(['orders' => [], 'status_labels' => Helpers::orderStatusLabels()], 404);
    }

    $itemStmt = $pdo->prepare('SELECT item_name, unit_price_idr, qty, subtotal_idr FROM order_items WHERE order_id = ?');
    foreach ($rows as &$row) {
        $row['id'] = (int) $row['id'];
        $row['total_idr'] = (int) $row['total_idr'];
        $itemStmt->execute([$row['id']]);
        $row['items'] = $itemStmt->fetchAll();
    }

    Helpers::jsonResponse([
        'orders' => $rows,
        'status_labels' => Helpers::orderStatusLabels(),
    ]);
}

if ($method === 'POST') {
    $body = Helpers::readJsonBody();
    $customerName = trim((string) ($body['customer_name'] ?? ''));
    $customerPhone = Helpers::normalizePhone((string) ($body['customer_phone'] ?? ''));
    $serviceType = trim((string) ($body['service_type'] ?? ''));
    $tableOrAddress = trim((string) ($body['table_or_address'] ?? ''));
    $notes = trim((string) ($body['notes'] ?? ''));
    $items = $body['items'] ?? [];

    if (mb_strlen($customerName) < 2 || mb_strlen($customerName) > 80) {
        Helpers::jsonResponse(['error' => 'Nama pemesan wajib diisi (minimal 2 karakter).'], 422);
    }
    if (strlen($customerPhone) < 8 || strlen($customerPhone) > 16) {
        Helpers::jsonResponse(['error' => 'Nomor WhatsApp aktif wajib diisi (8 hingga 16 digit).'], 422);
    }
    if (!in_array($serviceType, ['dine_in', 'pickup', 'delivery'], true)) {
        Helpers::jsonResponse(['error' => 'Pilih metode pesanan: Dine-in, Ambil di Tempat, atau Kirim ke Rumah.'], 422);
    }
    if ($serviceType === 'dine_in' && mb_strlen($tableOrAddress) < 1) {
        Helpers::jsonResponse(['error' => 'Isi nomor meja atau area duduk (Indoor / Outdoor / Rooftop).'], 422);
    }
    if ($serviceType === 'delivery' && mb_strlen($tableOrAddress) < 6) {
        Helpers::jsonResponse(['error' => 'Isi alamat lengkap pengantaran di area Payakumbuh.'], 422);
    }
    if ($serviceType === 'pickup' && $tableOrAddress === '') {
        $tableOrAddress = 'Ambil di kasir Jl. Tan Malaka No.146';
    }
    if (!is_array($items) || count($items) === 0) {
        Helpers::jsonResponse(['error' => 'Keranjang pesanan masih kosong. Pilih minimal satu menu.'], 422);
    }

    $pdo->beginTransaction();
    try {
        $menuStmt = $pdo->prepare('SELECT id, name, price_idr, is_available FROM menu_items WHERE id = ? LIMIT 1');
        $resolvedItems = [];
        $totalIdr = 0;

        foreach ($items as $entry) {
            $menuId = (int) ($entry['id'] ?? 0);
            $qty = (int) ($entry['qty'] ?? 0);
            if ($menuId <= 0 || $qty < 1 || $qty > 50) {
                throw new RuntimeException('Jumlah item pesanan harus antara 1 hingga 50.');
            }
            $menuStmt->execute([$menuId]);
            $menuRow = $menuStmt->fetch();
            if (!$menuRow) {
                throw new RuntimeException('Salah satu menu tidak ditemukan di katalog.');
            }
            if ((int) $menuRow['is_available'] !== 1) {
                throw new RuntimeException('Menu "' . $menuRow['name'] . '" sedang habis. Hapus dari keranjang untuk melanjutkan.');
            }
            $unitPrice = (int) $menuRow['price_idr'];
            $subtotal = $unitPrice * $qty;
            $totalIdr += $subtotal;
            $resolvedItems[] = [
                'menu_item_id' => (int) $menuRow['id'],
                'item_name' => $menuRow['name'],
                'unit_price_idr' => $unitPrice,
                'qty' => $qty,
                'subtotal_idr' => $subtotal,
            ];
        }

        $orderCode = Helpers::generateCode('FND');
        $orderStmt = $pdo->prepare(
            'INSERT INTO orders (order_code, customer_name, customer_phone, service_type, table_or_address, notes, total_idr, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $orderStmt->execute([
            $orderCode,
            $customerName,
            $customerPhone,
            $serviceType,
            $tableOrAddress,
            mb_substr($notes, 0, 300),
            $totalIdr,
            'menunggu',
        ]);
        $orderId = (int) $pdo->lastInsertId();

        $itemInsert = $pdo->prepare(
            'INSERT INTO order_items (order_id, menu_item_id, item_name, unit_price_idr, qty, subtotal_idr)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        foreach ($resolvedItems as $line) {
            $itemInsert->execute([
                $orderId,
                $line['menu_item_id'],
                $line['item_name'],
                $line['unit_price_idr'],
                $line['qty'],
                $line['subtotal_idr'],
            ]);
        }

        $pdo->commit();

        Helpers::jsonResponse([
            'order' => [
                'id' => $orderId,
                'order_code' => $orderCode,
                'customer_name' => $customerName,
                'customer_phone' => $customerPhone,
                'service_type' => $serviceType,
                'table_or_address' => $tableOrAddress,
                'notes' => mb_substr($notes, 0, 300),
                'total_idr' => $totalIdr,
                'status' => 'menunggu',
                'items' => $resolvedItems,
            ],
        ], 201);
    } catch (RuntimeException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        Helpers::jsonResponse(['error' => $e->getMessage()], 422);
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        Helpers::jsonResponse(['error' => 'Terjadi kesalahan saat menyimpan pesanan. Silakan coba lagi.'], 500);
    }
}

Helpers::jsonResponse(['error' => 'Metode HTTP tidak didukung.'], 405);
