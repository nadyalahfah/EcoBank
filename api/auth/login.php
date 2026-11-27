<?php
require_once __DIR__ . '/../helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('Method not allowed', 405);

$d = body();
$email = trim($d['email'] ?? '');
$password = $d['password'] ?? '';

$stmt = db()->prepare('SELECT * FROM users WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    fail('Email atau password salah', 401);
}

$token = make_token([
    'id' => (int)$user['id'],
    'role' => normalize_role($user['role']),
    'nama' => $user['nama'],
    'exp' => time() + 30 * 86400
]);

respond([
    'token' => $token,
    'user' => [
        'id' => (int)$user['id'],
        'nama' => $user['nama'],
        'role' => normalize_role($user['role']),
        'saldo' => (float)$user['saldo'],
        'poin' => (int)$user['poin']
    ]
]);
