<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/src/bootstrap.php';

use Fianda\Database;
use Fianda\Helpers;
use Fianda\HoursHelper;

$pdo = Database::connect();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    $code = strtoupper(trim((string) ($_GET['code'] ?? '')));
    $phone = Helpers::normalizePhone((string) ($_GET['phone'] ?? ''));

    if ($code === '' && $phone === '') {
        Helpers::jsonResponse(['error' => 'Masukkan kode reservasi (misal RSV-...) atau nomor WhatsApp.'], 422);
    }

    if ($code !== '') {
        $stmt = $pdo->prepare('SELECT * FROM reservations WHERE UPPER(booking_code) = ? LIMIT 1');
        $stmt->execute([$code]);
        $rows = $stmt->fetchAll();
    } else {
        if (strlen($phone) < 6) {
            Helpers::jsonResponse(['error' => 'Masukkan minimal 6 digit nomor WhatsApp.'], 422);
        }
        $suffix = substr($phone, -8);
        $stmt = $pdo->prepare('SELECT * FROM reservations WHERE customer_phone LIKE ? ORDER BY id DESC LIMIT 10');
        $stmt->execute(['%' . $suffix]);
        $rows = $stmt->fetchAll();
    }

    if (count($rows) === 0) {
        Helpers::jsonResponse(['reservations' => [], 'status_labels' => Helpers::reservationStatusLabels()], 404);
    }

    Helpers::jsonResponse([
        'reservations' => $rows,
        'status_labels' => Helpers::reservationStatusLabels(),
    ]);
}

if ($method === 'POST') {
    $body = Helpers::readJsonBody();
    $customerName = trim((string) ($body['customer_name'] ?? ''));
    $customerPhone = Helpers::normalizePhone((string) ($body['customer_phone'] ?? ''));
    $dateStr = trim((string) ($body['reservation_date'] ?? ''));
    $timeStr = trim((string) ($body['reservation_time'] ?? ''));
    $partySize = (int) ($body['party_size'] ?? 0);
    $seatingArea = trim((string) ($body['seating_area'] ?? ''));
    $notes = trim((string) ($body['notes'] ?? ''));

    if (mb_strlen($customerName) < 2 || mb_strlen($customerName) > 80) {
        Helpers::jsonResponse(['error' => 'Nama tamu wajib diisi (minimal 2 karakter).'], 422);
    }
    if (strlen($customerPhone) < 8 || strlen($customerPhone) > 16) {
        Helpers::jsonResponse(['error' => 'Nomor WhatsApp aktif wajib diisi (8 hingga 16 digit).'], 422);
    }

    $tz = new DateTimeZone('Asia/Jakarta');
    $parsedDate = DateTimeImmutable::createFromFormat('!Y-m-d', $dateStr, $tz);
    $today = new DateTimeImmutable('today', $tz);
    if (!$parsedDate || $parsedDate->format('Y-m-d') !== $dateStr) {
        Helpers::jsonResponse(['error' => 'Format tanggal reservasi tidak valid.'], 422);
    }
    if ($parsedDate < $today) {
        Helpers::jsonResponse(['error' => 'Tanggal reservasi tidak boleh di masa lalu.'], 422);
    }

    if (!preg_match('/^([01]\d|2[0-3]):([0-5]\d)$/', $timeStr, $m)) {
        Helpers::jsonResponse(['error' => 'Format jam kedatangan tidak valid (HH:MM).'], 422);
    }

    $dayNum = (int) $parsedDate->format('N');
    $daySchedule = HoursHelper::SCHEDULE[$dayNum];
    $reqMinutes = ((int) $m[1]) * 60 + (int) $m[2];
    [$openH, $openM] = array_map('intval', explode(':', $daySchedule['open']));
    [$closeH, $closeM] = array_map('intval', explode(':', $daySchedule['close']));
    $openMinutes = $openH * 60 + $openM;
    $lastBookingMinutes = $closeH * 60 + $closeM - 30;

    if ($reqMinutes < $openMinutes || $reqMinutes > $lastBookingMinutes) {
        Helpers::jsonResponse([
            'error' => sprintf(
                'Pada hari %s, Fianda buka %s. Pilih jam kedatangan antara %s hingga %02d:%02d WIB.',
                $daySchedule['day'],
                $daySchedule['display'],
                $daySchedule['open'],
                intdiv($lastBookingMinutes, 60),
                $lastBookingMinutes % 60
            ),
        ], 422);
    }

    if ($partySize < 1 || $partySize > 25) {
        Helpers::jsonResponse(['error' => 'Jumlah tamu harus antara 1 hingga 25 orang.'], 422);
    }
    if (!in_array($seatingArea, ['Indoor', 'Outdoor', 'Rooftop'], true)) {
        Helpers::jsonResponse(['error' => 'Pilih area tempat duduk: Indoor, Outdoor, atau Rooftop.'], 422);
    }

    $bookingCode = Helpers::generateCode('RSV');
    $stmt = $pdo->prepare(
        'INSERT INTO reservations (booking_code, customer_name, customer_phone, reservation_date, reservation_time, party_size, seating_area, notes, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $bookingCode,
        $customerName,
        $customerPhone,
        $dateStr,
        $timeStr,
        $partySize,
        $seatingArea,
        mb_substr($notes, 0, 300),
        'terjadwal',
    ]);

    Helpers::jsonResponse([
        'reservation' => [
            'id' => (int) $pdo->lastInsertId(),
            'booking_code' => $bookingCode,
            'customer_name' => $customerName,
            'customer_phone' => $customerPhone,
            'reservation_date' => $dateStr,
            'reservation_time' => $timeStr,
            'party_size' => $partySize,
            'seating_area' => $seatingArea,
            'notes' => mb_substr($notes, 0, 300),
            'status' => 'terjadwal',
        ],
    ], 201);
}

Helpers::jsonResponse(['error' => 'Metode HTTP tidak didukung.'], 405);
