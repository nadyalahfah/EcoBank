<?php
require_once __DIR__ . '/helper.php';
$me = current_user();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    respond(db()->query('SELECT * FROM kategori_sampah WHERE aktif=1')->fetchAll());
}
if ($method === 'POST') {
    current_user(['ADMIN']);
    $d = body();
    $stmt = db()->prepare('INSERT INTO kategori_sampah (nama, harga_per_kg, poin_per_kg) VALUES (?,?,?)');
    $stmt->execute([$d['nama'], $d['hargaPerKg'], $d['poinPerKg']]);
    respond(['id' => (int)db()->lastInsertId()]);
}
if ($method === 'DELETE') {
    current_user(['ADMIN']);
    $id = (int)($_GET['id'] ?? 0);
    if ($id < 1) fail('Kategori tidak valid');
    $stmt = db()->prepare('UPDATE kategori_sampah SET aktif=0 WHERE id=? AND aktif=1');
    $stmt->execute([$id]);
    if (!$stmt->rowCount()) fail('Kategori tidak ditemukan atau sudah dihapus', 404);
    respond(['ok' => true]);
}
fail('Method not allowed', 405);
