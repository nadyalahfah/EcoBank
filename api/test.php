<?php
require_once __DIR__ . '/config.php';

try {
    $pdo = db();
    $userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $katCount  = $pdo->query("SELECT COUNT(*) FROM kategori_sampah")->fetchColumn();
    $katList   = $pdo->query("SELECT id, nama, harga_per_kg, poin_per_kg FROM kategori_sampah")->fetchAll();

    header('Content-Type: application/json');
    echo json_encode([
        'ok' => true,
        'message' => 'Koneksi ke database ecobank BERHASIL ✅',
        'jumlah_user' => (int)$userCount,
        'jumlah_kategori' => (int)$katCount,
        'kategori' => $katList
    ], JSON_PRETTY_PRINT);
} catch (Exception $e) {
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}