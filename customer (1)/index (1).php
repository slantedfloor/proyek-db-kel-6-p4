<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';

$q = trim($_GET['q'] ?? '');
$res = pg_query_params($conn, "
    SELECT c.id_customer, c.nama, c.no_wa, c.alamat,
           (SELECT COUNT(*) FROM orders o WHERE o.id_customer = c.id_customer) AS jml_order
    FROM customer c
    WHERE $1 = '' OR c.nama ILIKE '%' || $1 || '%' OR c.no_wa ILIKE '%' || $1 || '%'
    ORDER BY c.id_customer
", [$q]);
$rows = $res ? (pg_fetch_all($res) ?: []) : [];

$judul = 'Data Pelanggan';
$aktif = 'customer';
require __DIR__ . '/../layout/header.php';
?>
<div class="page-head">
    <h1>👤 Data Pelanggan</h1>
    <a class="btn add" href="create.php">+ Tambah Pelanggan</a>
</div>
<?php flash(); ?>
<form class="search" method="get">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Cari nama atau no. WA...">
    <button class="btn" type="submit">Cari</button>
    <?php if ($q !== ''): ?><a class="btn gray" href="index.php">Reset</a><?php endif; ?>
</form>
<div class="panel">
<?php if ($rows): ?>
    <table>
        <tr><th>ID</th><th>Nama</th><th>No. WA</th><th>Alamat</th><th>Jml Pesanan</th><th>Aksi</th></tr>
        <?php foreach ($rows as $r): ?>
        <tr>
            <td><?= e($r['id_customer']) ?></td>
            <td><?= e($r['nama']) ?></td>
            <td><?= e($r['no_wa']) ?></td>
            <td><?= e($r['alamat']) ?></td>
            <td><?= e($r['jml_order']) ?></td>
            <td class="actions">
                <a class="btn edit" href="edit.php?id=<?= (int)$r['id_customer'] ?>">Edit</a>
                <?php if (adalah_owner()): ?>
                <form method="post" action="delete.php" onsubmit="return confirm('Yakin hapus pelanggan <?= e(addslashes($r['nama'])) ?>?');">
                    <input type="hidden" name="id" value="<?= (int)$r['id_customer'] ?>">
                    <button type="submit" class="btn del">Delete</button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <div class="empty">Data pelanggan tidak ditemukan.</div>
<?php endif; ?>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
