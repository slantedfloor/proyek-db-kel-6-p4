<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

$error = null;
$stat = [
    'order_total'   => 0,
    'order_pending' => 0,
    'customer'      => 0,
    'produk'        => 0,
    'pendapatan'    => 0,
    'selesai_belum_lunas' => 0,
];
$stokMenipis  = [];
$orderTerbaru = [];

function fetchAll($conn, $sql) {
    $res = @pg_query($conn, $sql);
    if (!$res) {
        throw new Exception(pg_last_error($conn));
    }
    return pg_fetch_all($res) ?: [];
}

function fetchValue($conn, $sql) {
    $rows = fetchAll($conn, $sql);
    return $rows ? array_values($rows[0])[0] : 0;
}

try {
    if (!isset($conn) || !$conn) {
        throw new Exception('Koneksi database tidak tersedia. Cek db.php.');
    }

    $stat['order_total']   = (int) fetchValue($conn, "SELECT COUNT(*) FROM orders");
    $stat['order_pending'] = (int) fetchValue($conn, "SELECT COUNT(*) FROM orders WHERE status_order = 'Pending'");
    $stat['customer']      = (int) fetchValue($conn, "SELECT COUNT(*) FROM customer");
    $stat['produk']        = (int) fetchValue($conn, "SELECT COUNT(*) FROM product WHERE status_aktif = TRUE");
    $stat['pendapatan']    = (float) fetchValue($conn, "SELECT COALESCE(SUM(jumlah),0) FROM payment WHERE status = 'Lunas'");

    $stat['selesai_belum_lunas'] = (int) fetchValue($conn, "SELECT COUNT(*) FROM orders o WHERE o.status_order = 'Selesai' AND NOT EXISTS (SELECT 1 FROM payment p WHERE p.id_order = o.id_order AND p.status = 'Lunas')");

    $stokMenipis = fetchAll($conn, "
        SELECT p.nama_produk, v.kondisi, v.ukuran_porsi, v.stok
        FROM product_variant v
        JOIN product p ON p.id_product = v.id_product
        WHERE v.stok <= 5
        ORDER BY v.stok ASC
        LIMIT 5
    ");

    $orderTerbaru = fetchAll($conn, "
        SELECT o.id_order, c.nama, o.tanggal_order, o.status_order
        FROM orders o
        JOIN customer c ON c.id_customer = o.id_customer
        ORDER BY o.tanggal_order DESC
        LIMIT 5
    ");
} catch (Exception $e) {
    $error = $e->getMessage();
}

$judul = 'Beranda';
$aktif = 'home';
require __DIR__ . '/layout/header.php';
?>

<div class="page-head">
    <h1>Ringkasan</h1>
</div>

<?php flash(); ?>
<?php if ($stat['selesai_belum_lunas'] > 0): ?>
    <div class="flash warn"><strong>Perhatian:</strong> ada <?= $stat['selesai_belum_lunas'] ?> pesanan berstatus Selesai yang belum Lunas. Lunasi pembayarannya atau ubah status pesanan.</div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="flash err"><strong>Gagal memuat data:</strong> <?= e($error) ?></div>
<?php endif; ?>

<section class="stats">
    <div class="stat"><div class="label">Total Pesanan</div><div class="value"><?= $stat['order_total'] ?></div></div>
    <div class="stat"><div class="label">Pesanan Pending</div><div class="value"><?= $stat['order_pending'] ?></div></div>
    <div class="stat"><div class="label">Pelanggan</div><div class="value"><?= $stat['customer'] ?></div></div>
    <div class="stat"><div class="label">Produk Aktif</div><div class="value"><?= $stat['produk'] ?></div></div>
    <div class="stat"><div class="label">Pendapatan (Lunas)</div><div class="value" style="font-size:1.25rem"><?= rupiah($stat['pendapatan']) ?></div></div>
</section>

<section class="grid2">
    <div class="panel">
        <div class="panel-head">
            <h3>Pesanan Terbaru</h3>
            <a class="more" href="orders/index.php">Lihat semua</a>
        </div>
        <?php if ($orderTerbaru): ?>
            <table>
                <tr><th>ID</th><th>Pelanggan</th><th>Tanggal</th><th>Status</th></tr>
                <?php foreach ($orderTerbaru as $o): ?>
                    <tr>
                        <td>#<?= e($o['id_order']) ?></td>
                        <td><?= e($o['nama']) ?></td>
                        <td><?= e(date('d M Y H:i', strtotime($o['tanggal_order']))) ?></td>
                        <td><?= badge($o['status_order']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <div class="empty">Belum ada pesanan.</div>
        <?php endif; ?>
    </div>

    <div class="panel">
        <div class="panel-head">
            <h3>Stok Menipis (≤ 5)</h3>
            <a class="more" href="produk/index.php">Kelola produk</a>
        </div>
        <?php if ($stokMenipis): ?>
            <table>
                <tr><th>Produk</th><th>Kondisi</th><th>Porsi</th><th>Stok</th></tr>
                <?php foreach ($stokMenipis as $s): ?>
                    <tr>
                        <td><?= e($s['nama_produk']) ?></td>
                        <td><?= e($s['kondisi']) ?></td>
                        <td><?= e($s['ukuran_porsi']) ?></td>
                        <td><strong><?= e($s['stok']) ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <div class="empty">Semua stok aman.</div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/layout/footer.php'; ?>