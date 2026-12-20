<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';

$filter = $_GET['status'] ?? '';
if (!in_array($filter, ['Pending', 'Lunas'], true)) $filter = '';

$res = pg_query_params($conn, "
    SELECT p.id_payment, p.id_order, c.nama AS pelanggan, p.tanggal_bayar,
           p.jumlah, p.metode_pembayaran, p.status
    FROM payment p
    JOIN orders o ON o.id_order = p.id_order
    JOIN customer c ON c.id_customer = o.id_customer
    WHERE $1 = '' OR p.status = $1
    ORDER BY p.id_payment DESC
", [$filter]);
$rows = $res ? (pg_fetch_all($res) ?: []) : [];

$judul = 'Data Pembayaran'; $aktif = 'payment';
require __DIR__ . '/../layout/header.php';
?>
<div class="page-head">
    <h1>💳 Data Pembayaran</h1>
    <a class="btn add" href="create.php">+ Tambah Pembayaran</a>
</div>
<?php flash(); ?>
<form class="search" method="get">
    <select name="status" style="padding:9px 12px;border:1px solid #d1d5db;border-radius:8px;font:inherit">
        <option value="">Semua status</option>
        <option value="Pending" <?= $filter === 'Pending' ? 'selected' : '' ?>>Pending</option>
        <option value="Lunas" <?= $filter === 'Lunas' ? 'selected' : '' ?>>Lunas</option>
    </select>
    <button class="btn" type="submit">Filter</button>
    <?php if ($filter !== ''): ?><a class="btn gray" href="index.php">Reset</a><?php endif; ?>
</form>
<div class="panel">
<?php if ($rows): ?>
    <table>
        <tr><th>ID</th><th>Pesanan</th><th>Pelanggan</th><th>Jumlah</th><th>Metode</th><th>Tgl Bayar</th><th>Status</th><th>Aksi</th></tr>
        <?php foreach ($rows as $r): ?>
        <tr>
            <td><?= e($r['id_payment']) ?></td>
            <td>#<?= e($r['id_order']) ?></td>
            <td><?= e($r['pelanggan']) ?></td>
            <td><?= rupiah($r['jumlah']) ?></td>
            <td><?= e($r['metode_pembayaran']) ?></td>
            <td><?= $r['tanggal_bayar'] ? e(date('d M Y H:i', strtotime($r['tanggal_bayar']))) : '-' ?></td>
            <td><?= badge($r['status']) ?></td>
            <td class="actions">
                <a class="btn edit" href="edit.php?id=<?= (int)$r['id_payment'] ?>">Edit</a>
                <?php if (adalah_owner()): ?>
                <form method="post" action="delete.php" onsubmit="return confirm('Yakin hapus pembayaran #<?= (int)$r['id_payment'] ?>?');">
                    <input type="hidden" name="id" value="<?= (int)$r['id_payment'] ?>">
                    <button type="submit" class="btn del">Delete</button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <div class="empty">Belum ada data pembayaran.</div>
<?php endif; ?>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
