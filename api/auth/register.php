<?php
require_once __DIR__ . '/../helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('Method not allowed', 405);

$d = body();
$nama = trim($d['nama'] ?? '');
$email = trim($d['email'] ?? '');
$password = $d['password'] ?? '';
$alamat = $d['alamat'] ?? null;
$no_hp = $d['noHp'] ?? null;

if (!$nama || !$email || !$password) fail('Nama, email, dan password wajib diisi');
if (strlen($password) < 6) fail('Password minimal 6 karakter');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) fail('Format email tidak valid');

$hash = password_hash($password, PASSWORD_BCRYPT);

try {
    $stmt = db()->prepare(
        'INSERT INTO users (nama, email, password, alamat, no_hp, role) 
         VALUES (?, ?, ?, ?, ?, "MASYARAKAT")'
    );
    $stmt->execute([$nama, $email, $hash, $alamat, $no_hp]);
    respond(['id' => (int)db()->lastInsertId(), 'email' => $email]);
} catch (PDOException $e) {
    fail('Email sudah dipakai, gunakan email lain', 400);
}