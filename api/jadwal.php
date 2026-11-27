<?php
require_once __DIR__ . '/helper.php';
$me = current_user();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    respond(db()->query('SELECT * FROM jadwal ORDER BY tanggal ASC')->fetchAll());
}
if ($method === 'POST') {
    current_user(['ADMIN','PETUGAS']);
    $d = body();
    $stmt = db()->prepare('INSERT INTO jadwal (tanggal, jam_mulai, jam_selesai, lokasi, petugas_id, catatan) VALUES (?,?,?,?,?,?)');
    $stmt->execute([
        $d['tanggal'], $d['jamMulai'], $d['jamSelesai'], $d['lokasi'],
        $d['petugasId'] ?? null, $d['catatan'] ?? null
    ]);
    respond(['id' => (int)db()->lastInsertId()]);
}
fail('Method not allowed', 405);

if ($method === 'DELETE') {
    current_user(['ADMIN','PETUGAS']);
    $id = (int)($_GET['id'] ?? 0);
    db()->prepare('DELETE FROM jadwal WHERE id=?')->execute([$id]);
    respond(['ok' => true]);
}