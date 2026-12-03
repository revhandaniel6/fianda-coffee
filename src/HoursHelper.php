<?php

declare(strict_types=1);

namespace Fianda;

use DateTimeImmutable;
use DateTimeZone;

final class HoursHelper
{
    public const SCHEDULE = [
        1 => ['day' => 'Senin', 'open' => '09:00', 'close' => '23:00', 'display' => '09.00 - 23.00 WIB'],
        2 => ['day' => 'Selasa', 'open' => '09:00', 'close' => '23:00', 'display' => '09.00 - 23.00 WIB'],
        3 => ['day' => 'Rabu', 'open' => '09:00', 'close' => '23:00', 'display' => '09.00 - 23.00 WIB'],
        4 => ['day' => 'Kamis', 'open' => '09:00', 'close' => '23:00', 'display' => '09.00 - 23.00 WIB'],
        5 => ['day' => 'Jumat', 'open' => '09:00', 'close' => '23:30', 'display' => '09.00 - 23.30 WIB'],
        6 => ['day' => 'Sabtu', 'open' => '09:00', 'close' => '23:00', 'display' => '09.00 - 23.00 WIB'],
        7 => ['day' => 'Minggu', 'open' => '09:00', 'close' => '23:00', 'display' => '09.00 - 23.00 WIB'],
    ];

    public static function currentStatus(): array
    {
        $tz = new DateTimeZone('Asia/Jakarta');
        $now = new DateTimeImmutable('now', $tz);
        $dayNum = (int) $now->format('N');
        $today = self::SCHEDULE[$dayNum];

        $currentMinutes = ((int) $now->format('H')) * 60 + (int) $now->format('i');
        [$openH, $openM] = array_map('intval', explode(':', $today['open']));
        [$closeH, $closeM] = array_map('intval', explode(':', $today['close']));
        $openMinutes = $openH * 60 + $openM;
        $closeMinutes = $closeH * 60 + $closeM;

        $isOpen = $currentMinutes >= $openMinutes && $currentMinutes < $closeMinutes;

        if ($isOpen) {
            $statusText = 'Buka sekarang sampai ' . str_replace(':', '.', $today['close']) . ' WIB';
        } elseif ($currentMinutes < $openMinutes) {
            $statusText = 'Tutup sementara, buka hari ini pukul ' . str_replace(':', '.', $today['open']) . ' WIB';
        } else {
            $nextDayNum = $dayNum === 7 ? 1 : $dayNum + 1;
            $nextDay = self::SCHEDULE[$nextDayNum];
            $statusText = 'Sudah tutup, buka lagi ' . $nextDay['day'] . ' pukul ' . str_replace(':', '.', $nextDay['open']) . ' WIB';
        }

        return [
            'is_open' => $isOpen,
            'day_name' => $today['day'],
            'today_hours' => $today['display'],
            'current_time' => $now->format('H.i') . ' WIB',
            'status_text' => $statusText,
            'schedule' => self::SCHEDULE,
        ];
    }
}
