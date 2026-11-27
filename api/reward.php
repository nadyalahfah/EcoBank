<?php
require_once __DIR__ . '/helper.php';
$me = current_user();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    respond(db()->query('SELECT * FROM reward WHERE aktif=1')->fetchAll());
}
if ($method === 'POST') {
    current_user(['ADMIN']);
    $d = body();
    $stmt = db()->prepare('INSERT INTO reward (nama, deskripsi, poin, stok) VALUES (?,?,?,?)');
    $stmt->execute([$d['nama'], $d['deskripsi'] ?? null, $d['poin'], $d['stok'] ?? 0]);
    respond(['id' => (int)db()->lastInsertId()]);
}
fail('Method not allowed', 405);