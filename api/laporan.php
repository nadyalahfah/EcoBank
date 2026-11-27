<?php
require_once __DIR__ . '/helper.php';
$me = current_user(['ADMIN','PETUGAS','MASYARAKAT']);
$action = $_GET['action'] ?? 'ringkasan';

if ($action === 'ringkasan') {
    current_user(['ADMIN','PETUGAS']);
    $totalUser = (int)db()->query('SELECT COUNT(*) FROM users WHERE role="MASYARAKAT"')->fetchColumn();
    $totalSetoran = (int)db()->query('SELECT COUNT(*) FROM setoran WHERE status="SELESAI"')->fetchColumn();
    $row = db()->query('SELECT COALESCE(SUM(total_berat),0) AS berat, COALESCE(SUM(total_rupiah),0) AS rupiah FROM setoran WHERE status="SELESAI"')->fetch();
    $totalPenukaran = (int)db()->query('SELECT COUNT(*) FROM penukaran')->fetchColumn();
    respond([
        'totalUser' => $totalUser, 'totalSetoran' => $totalSetoran,
        'totalBerat' => (float)$row['berat'], 'totalRupiah' => (float)$row['rupiah'],
        'totalPenukaran' => $totalPenukaran
    ]);
}

if ($action === 'me') {
    $stmt = db()->prepare('SELECT saldo, poin FROM users WHERE id=?');
    $stmt->execute([$me['id']]);
    respond($stmt->fetch());
}

if ($action === 'export') {
    current_user(['ADMIN']);
    $rows = db()->query('
        SELECT s.id, s.created_at, u.nama, s.total_berat, s.total_rupiah, s.total_poin
        FROM setoran s JOIN users u ON u.id = s.user_id
        WHERE s.status = "SELESAI" ORDER BY s.created_at DESC')->fetchAll();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="laporan-setoran.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID','Tanggal','Nama','Berat(kg)','Rupiah','Poin']);
    foreach ($rows as $r) {
        fputcsv($out, [$r['id'], $r['created_at'], $r['nama'], $r['total_berat'], $r['total_rupiah'], $r['total_poin']]);
    }
    fclose($out);
    exit;
}

fail('Action tidak dikenal', 400);