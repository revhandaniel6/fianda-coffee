<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/src/bootstrap.php';

use Fianda\Database;
use Fianda\Helpers;

$pdo = Database::connect();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    $stmt = $pdo->query('SELECT id, author_name, source_label, rating, comment, is_verified_google, created_at FROM guest_notes ORDER BY is_verified_google DESC, id DESC LIMIT 30');
    $notes = $stmt->fetchAll();
    foreach ($notes as &$note) {
        $note['id'] = (int) $note['id'];
        $note['rating'] = (int) $note['rating'];
        $note['is_verified_google'] = (bool) $note['is_verified_google'];
    }
    Helpers::jsonResponse([
        'notes' => $notes,
        'google_summary' => [
            'rating' => 4.7,
            'review_count' => 185,
            'source' => 'Google Business Profile',
        ],
    ]);
}

if ($method === 'POST') {
    $body = Helpers::readJsonBody();
    $author = trim((string) ($body['author_name'] ?? ''));
    $rating = (int) ($body['rating'] ?? 0);
    $comment = trim((string) ($body['comment'] ?? ''));

    if (mb_strlen($author) < 2 || mb_strlen($author) > 60) {
        Helpers::jsonResponse(['error' => 'Nama pengunjung wajib diisi (2 hingga 60 karakter).'], 422);
    }
    if ($rating < 1 || $rating > 5) {
        Helpers::jsonResponse(['error' => 'Pilih penilaian bintang antara 1 hingga 5.'], 422);
    }
    if (mb_strlen($comment) < 5 || mb_strlen($comment) > 400) {
        Helpers::jsonResponse(['error' => 'Catatan atau ulasan wajib diisi (5 hingga 400 karakter).'], 422);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO guest_notes (author_name, source_label, rating, comment, is_verified_google)
         VALUES (?, ?, ?, ?, 0)'
    );
    $stmt->execute([$author, 'Catatan Pengunjung Web', $rating, $comment]);
    $id = (int) $pdo->lastInsertId();

    $rowStmt = $pdo->prepare('SELECT id, author_name, source_label, rating, comment, is_verified_google, created_at FROM guest_notes WHERE id = ?');
    $rowStmt->execute([$id]);
    $created = $rowStmt->fetch();
    $created['id'] = (int) $created['id'];
    $created['rating'] = (int) $created['rating'];
    $created['is_verified_google'] = false;

    Helpers::jsonResponse(['note' => $created], 201);
}

Helpers::jsonResponse(['error' => 'Metode HTTP tidak didukung.'], 405);
