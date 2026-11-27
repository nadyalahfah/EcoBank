<?php
require_once __DIR__ . '/helper.php';
$me = current_user();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    if ($me['role'] === 'MASYARAKAT') {
        $stmt = db()->prepare('
            SELECT p.*, r.nama AS reward_nama, r.poin AS reward_poin
            FROM penukaran p JOIN reward r ON r.id = p.reward_id
            WHERE p.user_id = ? ORDER BY p.created_at DESC');
        $stmt->execute([$me['id']]);
    } else {
        $stmt = db()->query('
            SELECT p.*, r.nama AS reward_nama, r.poin AS reward_poin, u.nama AS user_nama
            FROM penukaran p JOIN reward r ON r.id = p.reward_id JOIN users u ON u.id = p.user_id
            ORDER BY p.created_at DESC');
    }
    respond($stmt->fetchAll());
}

if ($method === 'POST') {
    current_user(['MASYARAKAT']);
    $d = body();
    $rewardId = (int)($d['rewardId'] ?? 0);

    $pdo = db();
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('SELECT * FROM reward WHERE id=? AND aktif=1 FOR UPDATE');
        $stmt->execute([$rewardId]);
        $reward = $stmt->fetch();
        if (!$reward) throw new Exception('Reward tidak ada');
        if ($reward['stok'] <= 0) throw new Exception('Stok habis');

        $stmt = $pdo->prepare('SELECT poin FROM users WHERE id=? FOR UPDATE');
        $stmt->execute([$me['id']]);
        $user = $stmt->fetch();
        if ($user['poin'] < $reward['poin']) throw new Exception('Poin kurang');

        $pdo->prepare('UPDATE users SET poin = poin - ? WHERE id = ?')->execute([$reward['poin'], $me['id']]);
        $pdo->prepare('UPDATE reward SET stok = stok - 1 WHERE id = ?')->execute([$rewardId]);
        $pdo->prepare('INSERT INTO penukaran (user_id, reward_id, status) VALUES (?,?, "DISETUJUI")')
            ->execute([$me['id'], $rewardId]);

        $id = (int)$pdo->lastInsertId();
        $pdo->commit();
        respond(['id' => $id, 'status' => 'DISETUJUI']);
    } catch (Exception $e) {
        $pdo->rollBack();
        fail($e->getMessage(), 400);
    }
}
fail('Method not allowed', 405);