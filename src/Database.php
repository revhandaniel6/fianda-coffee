<?php

declare(strict_types=1);

namespace Fianda;

use PDO;

final class Database
{
    private static ?PDO $instance = null;

    public static function dbPath(): string
    {
        return dirname(__DIR__) . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'fianda.sqlite';
    }

    public static function connect(): PDO
    {
        if (self::$instance !== null) {
            return self::$instance;
        }

        $path = self::dbPath();
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $pdo = new PDO('sqlite:' . $path, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        // Enable WAL and foreign keys so concurrent storefront requests stay consistent.
        $pdo->exec('PRAGMA journal_mode = WAL;');
        $pdo->exec('PRAGMA foreign_keys = ON;');

        self::migrate($pdo);
        self::seedIfEmpty($pdo);

        self::$instance = $pdo;
        return $pdo;
    }

    private static function migrate(PDO $pdo): void
    {
        $pdo->exec(<<<'SQL'
            CREATE TABLE IF NOT EXISTS menu_items (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                slug TEXT NOT NULL UNIQUE,
                name TEXT NOT NULL,
                category TEXT NOT NULL,
                price_idr INTEGER NOT NULL,
                is_verified_price INTEGER NOT NULL DEFAULT 0,
                description TEXT NOT NULL,
                image_path TEXT NOT NULL,
                tag_label TEXT DEFAULT NULL,
                is_featured INTEGER NOT NULL DEFAULT 0,
                is_available INTEGER NOT NULL DEFAULT 1,
                sort_order INTEGER NOT NULL DEFAULT 100,
                created_at TEXT NOT NULL DEFAULT (datetime('now', 'localtime'))
            );

            CREATE TABLE IF NOT EXISTS orders (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                order_code TEXT NOT NULL UNIQUE,
                customer_name TEXT NOT NULL,
                customer_phone TEXT NOT NULL,
                service_type TEXT NOT NULL CHECK (service_type IN ('dine_in', 'pickup', 'delivery')),
                table_or_address TEXT NOT NULL,
                notes TEXT DEFAULT '',
                total_idr INTEGER NOT NULL,
                status TEXT NOT NULL DEFAULT 'menunggu' CHECK (status IN ('menunggu', 'diproses', 'siap', 'selesai', 'dibatalkan')),
                created_at TEXT NOT NULL DEFAULT (datetime('now', 'localtime'))
            );

            CREATE TABLE IF NOT EXISTS order_items (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                order_id INTEGER NOT NULL,
                menu_item_id INTEGER DEFAULT NULL,
                item_name TEXT NOT NULL,
                unit_price_idr INTEGER NOT NULL,
                qty INTEGER NOT NULL,
                subtotal_idr INTEGER NOT NULL,
                FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
                FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE SET NULL
            );

            CREATE TABLE IF NOT EXISTS reservations (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                booking_code TEXT NOT NULL UNIQUE,
                customer_name TEXT NOT NULL,
                customer_phone TEXT NOT NULL,
                reservation_date TEXT NOT NULL,
                reservation_time TEXT NOT NULL,
                party_size INTEGER NOT NULL,
                seating_area TEXT NOT NULL CHECK (seating_area IN ('Indoor', 'Outdoor', 'Rooftop')),
                notes TEXT DEFAULT '',
                status TEXT NOT NULL DEFAULT 'terjadwal' CHECK (status IN ('terjadwal', 'dikonfirmasi', 'selesai', 'dibatalkan')),
                created_at TEXT NOT NULL DEFAULT (datetime('now', 'localtime'))
            );

            CREATE TABLE IF NOT EXISTS guest_notes (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                author_name TEXT NOT NULL,
                source_label TEXT NOT NULL,
                rating INTEGER NOT NULL CHECK (rating BETWEEN 1 AND 5),
                comment TEXT NOT NULL,
                is_verified_google INTEGER NOT NULL DEFAULT 0,
                created_at TEXT NOT NULL DEFAULT (datetime('now', 'localtime'))
            );

            CREATE TABLE IF NOT EXISTS staff_users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username TEXT NOT NULL UNIQUE,
                display_name TEXT NOT NULL,
                role TEXT NOT NULL,
                password_hash TEXT NOT NULL,
                created_at TEXT NOT NULL DEFAULT (datetime('now', 'localtime'))
            );
        SQL);
    }

    private static function seedIfEmpty(PDO $pdo): void
    {
        $menuCount = (int) $pdo->query('SELECT COUNT(*) FROM menu_items')->fetchColumn();
        if ($menuCount === 0) {
            $items = [
                [
                    'fianda-booster',
                    'Fianda Booster',
                    'kopi-susu',
                    20000,
                    1,
                    'Kopi susu signature Fianda Coffee dengan gula aren lokal dan double shot espresso sangrai harian. Siap dinikmati di tempat atau dikirim ke rumah.',
                    '/assets/images/fianda-booster.jpg',
                    'Signature Google',
                    1,
                    1,
                    1,
                ],
                [
                    'iga-bakar',
                    'Iga Bakar',
                    'makanan',
                    35000,
                    1,
                    'Iga sapi bakar berbumbu kecap rempah, disajikan bersama nasi putih hangat, sambal cabai merah, dan lalapan.',
                    '/assets/images/iga-bakar.jpg',
                    'Menu Andalan',
                    1,
                    1,
                    2,
                ],
                [
                    'es-kopi-susu',
                    'Es Kopi Susu',
                    'kopi-susu',
                    22000,
                    0,
                    'Racikan espresso house blend Payakumbuh dan susu segar dingin dengan tingkat manis seimbang.',
                    '/assets/images/fianda-booster.jpg',
                    'Favorit',
                    0,
                    1,
                    3,
                ],
                [
                    'kopi-kekinian',
                    'Kopi Kekinian',
                    'kopi-susu',
                    24000,
                    0,
                    'Es kopi susu creamy pilihan untuk menemani waktu kerja maupun kumpul sore di kafe.',
                    '/assets/images/fianda-booster.jpg',
                    null,
                    0,
                    1,
                    4,
                ],
                [
                    'vietnam-drip',
                    'Vietnam Drip',
                    'manual-brew',
                    22000,
                    0,
                    'Seduhan lambat melalui saringan phin langsung ke atas susu kental manis dengan karakter bodi kopi yang tebal.',
                    '/assets/images/vietnam-drip.jpg',
                    'Manual Brew',
                    0,
                    1,
                    5,
                ],
                [
                    'americano-coffee',
                    'Americano Coffee',
                    'manual-brew',
                    20000,
                    0,
                    'Espresso murni diseduh bersama air panas atau es batu tanpa tambahan gula untuk rasa kopi yang bersih.',
                    '/assets/images/vietnam-drip.jpg',
                    null,
                    0,
                    1,
                    6,
                ],
                [
                    'single-origin-beans',
                    'Single Origin Roastery Beans',
                    'roastery-beans',
                    70000,
                    0,
                    'Biji kopi sangrai hasil roastery internal Fianda Payakumbuh. Tersedia dalam pilihan gilingan atau biji utuh.',
                    '/assets/images/vietnam-drip.jpg',
                    'Roastery',
                    0,
                    1,
                    7,
                ],
                [
                    'thai-iced-tea',
                    'Thai Iced Tea',
                    'non-kopi',
                    22000,
                    0,
                    'Seduhan teh Thailand dengan campuran susu evaporasi dan es batu bagi pengunjung non-kopi.',
                    '/assets/images/fianda-booster.jpg',
                    'Non-Kopi',
                    0,
                    1,
                    8,
                ],
                [
                    'nasi-goreng',
                    'Nasi Goreng',
                    'makanan',
                    28000,
                    0,
                    'Nasi goreng hangat racikan dapur eatery lengkap dengan telur mata sapi, kerupuk, dan irisan timun.',
                    '/assets/images/eatery-snack.jpg',
                    'Makanan Berat',
                    0,
                    1,
                    9,
                ],
                [
                    'kentang-goreng',
                    'Kentang Goreng',
                    'makanan',
                    20000,
                    0,
                    'Kentang goreng renyah porsi berbagi untuk pendamping obrolan di area indoor maupun rooftop.',
                    '/assets/images/eatery-snack.jpg',
                    'Camilan',
                    0,
                    1,
                    10,
                ],
                [
                    'chocolate-chip-cookie',
                    'Chocolate Chip Cookie',
                    'makanan',
                    18000,
                    0,
                    'Kue panggang mentega dengan potongan cokelat hitam, cocok disandingkan dengan Americano atau kopi susu.',
                    '/assets/images/eatery-snack.jpg',
                    'Pastry',
                    0,
                    1,
                    11,
                ],
            ];

            $stmt = $pdo->prepare(
                'INSERT INTO menu_items (slug, name, category, price_idr, is_verified_price, description, image_path, tag_label, is_featured, is_available, sort_order)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            foreach ($items as $item) {
                $stmt->execute($item);
            }
        }

        $reviewsCount = (int) $pdo->query('SELECT COUNT(*) FROM guest_notes')->fetchColumn();
        if ($reviewsCount === 0) {
            $reviews = [
                [
                    'Prabi Laura',
                    'Ulasan Google Maps',
                    5,
                    'Kopi enak, suasana nyaman, view bagus, makanan lumayan enak.',
                    1,
                ],
                [
                    'Bang_74cK',
                    'Ulasan Google Maps',
                    4,
                    'Saran aja area rooftop dipoles lebih nyaman lagi.',
                    1,
                ],
                [
                    'Robbie Marley',
                    'Ulasan Google Maps',
                    3,
                    'Pengamen datang silih berganti, pengunjung jadi krg menikmati waktu santainya',
                    1,
                ],
            ];
            $stmt = $pdo->prepare(
                'INSERT INTO guest_notes (author_name, source_label, rating, comment, is_verified_google)
                 VALUES (?, ?, ?, ?, ?)'
            );
            foreach ($reviews as $review) {
                $stmt->execute($review);
            }
        }

        $staffCount = (int) $pdo->query('SELECT COUNT(*) FROM staff_users')->fetchColumn();
        if ($staffCount === 0) {
            $stmt = $pdo->prepare(
                'INSERT INTO staff_users (username, display_name, role, password_hash) VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([
                'kasir',
                'Kasir & Barista Fianda',
                'kasir',
                password_hash('fianda146', PASSWORD_DEFAULT),
            ]);
        }
    }
}
