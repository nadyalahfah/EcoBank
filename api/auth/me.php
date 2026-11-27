<?php
require_once __DIR__ . '/../helper.php';

$me = current_user();

$stmt = db()->prepare('SELECT id, nama, email, role, alamat, no_hp, saldo, poin FROM users WHERE id = ?');
$stmt->execute([$me['id']]);
$user = $stmt->fetch();

if (!$user) fail('User tidak ditemukan', 404);

respond($user);