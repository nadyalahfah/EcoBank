<?php
require_once __DIR__ . '/helper.php';

$updates = [
    'admin@ecobank.id'   => 'admin123',
    'petugas@ecobank.id' => 'petugas123',
    'warga@ecobank.id'   => 'warga123',
];

$pdo = db();
$stmt = $pdo->prepare('UPDATE users SET password = ? WHERE email = ?');

foreach ($updates as $email => $plain) {
    $hash = password_hash($plain, PASSWORD_BCRYPT);
    $stmt->execute([$hash, $email]);
}

respond([
    'ok' => true,
    'message' => 'Password demo berhasil di-set',
    'akun' => [
        ['role' => 'ADMIN',      'email' => 'admin@ecobank.id',   'password' => 'admin123'],
        ['role' => 'PETUGAS',    'email' => 'petugas@ecobank.id', 'password' => 'petugas123'],
        ['role' => 'MASYARAKAT', 'email' => 'warga@ecobank.id',   'password' => 'warga123'],
    ]
]);