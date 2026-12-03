<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/src/bootstrap.php';

use Fianda\Database;
use Fianda\Helpers;
use Fianda\HoursHelper;

try {
    $pdo = Database::connect();
    $menuCount = (int) $pdo->query('SELECT COUNT(*) FROM menu_items WHERE is_available = 1')->fetchColumn();
    Helpers::jsonResponse([
        'status' => 'ok',
        'menu_count' => $menuCount,
        'hours' => HoursHelper::currentStatus(),
    ]);
} catch (Throwable $e) {
    Helpers::jsonResponse(['status' => 'error', 'error' => 'Gagal terhubung ke database SQLite.'], 500);
}
