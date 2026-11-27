<?php
require_once __DIR__ . '/helper.php';
$me = current_user(['PETUGAS','ADMIN']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('Method not allowed', 405);

$d = body();
$setoranId = (int)($d['setoranId'] ?? 0);
$items = $d['items'] ?? []; 

if (!$setoranId || !is_array($items) || count($items) === 0) fail('Data tidak lengkap');

$pdo = db();
$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare('SELECT * FROM setoran WHERE id = ? FOR UPDATE');
    $stmt->execute([$setoranId]);
    $setoran = $stmt->fetch();
    if (!$setoran) throw new Exception('Setoran tidak ada');
    if ($setoran['status'] === 'SELESAI') throw new Exception('Setoran sudah selesai');

    $totalBerat = 0; $totalRupiah = 0; $totalPoin = 0;

    foreach ($items as $it) {
        $katId = (int)$it['kategoriId'];
        $berat = (float)$it['berat'];
        if ($berat <= 0) continue;

        $stmt = $pdo->prepare('SELECT * FROM kategori_sampah WHERE id=? AND aktif=1');
        $stmt->execute([$katId]);
        $kat = $stmt->fetch();
        if (!$kat) throw new Exception('Kategori tidak valid');

        $harga = (float)$kat['harga_per_kg'] * $berat;
        $poin = (int)round($kat['poin_per_kg'] * $berat);

        $ins = $pdo->prepare('INSERT INTO setoran_detail (setoran_id, kategori_id, berat, harga, poin) VALUES (?,?,?,?,?)');
        $ins->execute([$setoranId, $katId, $berat, $harga, $poin]);

        $totalBerat += $berat;
        $totalRupiah += $harga;
        $totalPoin += $poin;
    }

    $upd = $pdo->prepare('UPDATE setoran SET status="SELESAI", total_berat=?, total_rupiah=?, total_poin=?, petugas_id=?, selesai_at=NOW() WHERE id=?');
    $upd->execute([$totalBerat, $totalRupiah, $totalPoin, $me['id'], $setoranId]);

    $updUser = $pdo->prepare('UPDATE users SET saldo = saldo + ?, poin = poin + ? WHERE id = ?');
    $updUser->execute([$totalRupiah, $totalPoin, $setoran['user_id']]);

    $pdo->commit();
    respond([
        'setoranId' => $setoranId, 'totalBerat' => $totalBerat,
        'totalRupiah' => $totalRupiah, 'totalPoin' => $totalPoin, 'status' => 'SELESAI'
    ]);
} catch (Exception $e) {
    $pdo->rollBack();
    fail($e->getMessage(), 400);
}