<?php

declare(strict_types=1);

namespace Fianda;

final class Helpers
{
    public static function jsonResponse(array $payload, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, no-cache, must-revalidate');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function readJsonBody(): array
    {
        $raw = file_get_contents('php://input');
        if ($raw === false || trim($raw) === '') {
            return [];
        }
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            self::jsonResponse(['error' => 'Format JSON permintaan tidak valid.'], 400);
        }
        return $decoded;
    }

    public static function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function formatIdr(int $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    public static function slugify(string $text): string
    {
        $slug = strtolower(trim($text));
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
        $slug = trim($slug, '-');
        return $slug !== '' ? $slug : 'menu-' . substr(bin2hex(random_bytes(4)), 0, 6);
    }

    public static function generateCode(string $prefix): string
    {
        $datePart = date('ymd');
        $randPart = strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
        return $prefix . '-' . $datePart . '-' . $randPart;
    }

    public static function normalizePhone(string $phone): string
    {
        return preg_replace('/[^0-9+]/', '', trim($phone)) ?? '';
    }

    public static function categoryLabels(): array
    {
        return [
            'kopi-susu' => 'Kopi Susu',
            'manual-brew' => 'Manual Brew & Espresso',
            'non-kopi' => 'Non-Kopi',
            'makanan' => 'Makanan & Camilan',
            'roastery-beans' => 'Biji Sangrai',
        ];
    }

    public static function orderStatusLabels(): array
    {
        return [
            'menunggu' => 'Menunggu Konfirmasi',
            'diproses' => 'Sedang Disiapkan',
            'siap' => 'Siap Disajikan / Diantar',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];
    }

    public static function reservationStatusLabels(): array
    {
        return [
            'terjadwal' => 'Menunggu Konfirmasi',
            'dikonfirmasi' => 'Meja Dikonfirmasi',
            'selesai' => 'Selesai Berkunjung',
            'dibatalkan' => 'Dibatalkan',
        ];
    }
}
