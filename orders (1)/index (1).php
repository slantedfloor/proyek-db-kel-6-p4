<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';

$res = pg_query($conn, "
    SELECT o.id_order, c.nama AS pelanggan, e.nama AS karyawan,
           o.tanggal_order, o.status_order, o.catatan,
           (SELECT p.status FROM payment p WHERE p.id_order = o.id_order LIMIT 1) AS status_bayar,
           (SELECT COUNT(*) FROM order_item oi WHERE oi.id_order = o.id_order) AS jml_item,
           COALESCE((SELECT SUM(oi.kuantitas * oi.harga_saat_order)
                     FROM order_item oi WHERE oi.id_order = o.id_order), 0) AS total
    FROM orders o
    JOIN customer c ON c.id_customer = o.id_customer
    JOIN employee e ON e.id_employee = o.id_employee
    ORDER BY o.id_order DESC
");
$rows = $res ? (pg_fetch_all($res) ?: []) : [];
$error = $res ? null : pg_last_error($conn);

$msg  = $_GET['msg'] ?? '';
$err  = $_GET['err'] ?? '';

$judul = 'Data Pesanan';
$aktif = 'orders';
require __DIR__ . '/../layout/header.php';
?>
<div class="page-head">
    <h1>📋 Data Pesanan</h1>
    <a class="btn add" href="create.php">+ Tambah Pesanan</a>
</div>

<?php if ($msg): ?><div class="flash ok"><?= e($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="flash err"><?= e($err) ?></div><?php endif; ?>
<?php if ($error): ?><div class="flash err">Gagal memuat data: <?= e($error) ?></div><?php endif; ?>

<div class="panel">
<?php if ($rows): ?>
    <table>
        <tr>
            <th>ID</th><th>Pelanggan</th><th>Karyawan</th><th>Tanggal</th>
            <th>Item</th><th>Total</th><th>Status</th><th>Pembayaran</th><th>Catatan</th><th>Aksi</th>
        </tr>
        <?php foreach ($rows as $r): ?>
        <tr>
            <td>#<?= e($r['id_order']) ?></td>
            <td><?= e($r['pelanggan']) ?></td>
            <td><?= e($r['karyawan']) ?></td>
            <td><?= e(date('d M Y H:i', strtotime($r['tanggal_order']))) ?></td>
            <td><?= e($r['jml_item']) ?></td>
            <td><?= rupiah($r['total']) ?></td>
            <td><?= badge($r['status_order']) ?></td>
            <td><?= badge($r['status_bayar'] ?? 'Belum Ada') ?></td>
            <td><?= e($r['catatan']) ?></td>
            <td class="actions">
                <a class="btn edit" href="edit.php?id=<?= (int)$r['id_order'] ?>">Edit</a>
                <?php if (($r['status_bayar'] ?? '') !== 'Lunas' && $r['status_order'] !== 'Dibatalkan'): ?>
                <a class="btn green" href="../payment/create.php?id_order=<?= (int)$r['id_order'] ?>">Bayar</a>
                <?php endif; ?>
                <?php if (adalah_owner()): ?>
                <form method="post" action="delete.php"
                      onsubmit="return confirm('Yakin hapus pesanan #<?= (int)$r['id_order'] ?>? Item, pembayaran, dan pengiriman terkait ikut terhapus.');">
                    <input type="hidden" name="id" value="<?= (int)$r['id_order'] ?>">
                    <button type="submit" class="btn del">Delete</button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <div class="empty">Belum ada data pesanan. Klik "Tambah Pesanan" untuk menambah.</div>
<?php endif; ?>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
