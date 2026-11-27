<?php
require_once __DIR__ . '/helper.php';
$me = current_user();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    if ($me['role'] === 'MASYARAKAT') {
        $stmt = db()->prepare('
            SELECT s.*, u.nama AS user_nama, j.tanggal, j.lokasi, j.jam_mulai, j.jam_selesai
            FROM setoran s
            JOIN users u ON u.id = s.user_id
            JOIN jadwal j ON j.id = s.jadwal_id
            WHERE s.user_id = ? ORDER BY s.created_at DESC');
        $stmt->execute([$me['id']]);
    } else {
        $stmt = db()->query('
            SELECT s.*, u.nama AS user_nama, j.tanggal, j.lokasi, j.jam_mulai, j.jam_selesai
            FROM setoran s
            JOIN users u ON u.id = s.user_id
            JOIN jadwal j ON j.id = s.jadwal_id
            ORDER BY s.created_at DESC');
    }
    respond($stmt->fetchAll());
}

if ($method === 'POST') {
    current_user(['MASYARAKAT']);
    $d = body();
    $jadwalId = (int)($d['jadwalId'] ?? 0);
    if ($jadwalId < 1) fail('Pilih jadwal setoran terlebih dahulu');
    $pdo = db();
    $check = $pdo->prepare('SELECT id FROM jadwal WHERE id = ?');
    $check->execute([$jadwalId]);
    if (!$check->fetch()) fail('Jadwal setoran tidak ditemukan. Muat ulang halaman dan pilih jadwal yang tersedia.');
    $stmt = $pdo->prepare('INSERT INTO setoran (user_id, jadwal_id, catatan) VALUES (?,?,?)');
    $stmt->execute([$me['id'], $jadwalId, $d['catatan'] ?? null]);
    respond(['id' => (int)$pdo->lastInsertId(), 'status' => 'MENUNGGU']);
}

if ($method === 'DELETE') {
    current_user(['MASYARAKAT']);
    $id = (int)($_GET['id'] ?? 0);
    $stmt = db()->prepare('SELECT * FROM setoran WHERE id=? AND user_id=? AND status="MENUNGGU"');
    $stmt->execute([$id, $me['id']]);
    if (!$stmt->fetch()) fail('Setoran tidak ditemukan atau sudah diproses', 400);
    db()->prepare('UPDATE setoran SET status="DIBATALKAN" WHERE id=?')->execute([$id]);
    respond(['ok' => true]);
}
fail('Method not allowed', 405);
