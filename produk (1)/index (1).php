<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';

$q = trim($_GET['q'] ?? '');
$res = pg_query_params($conn, "
    SELECT p.id_product, p.nama_produk, p.deskripsi, p.status_aktif,
           (SELECT COUNT(*) FROM product_variant v WHERE v.id_product = p.id_product) AS jml_varian,
           (SELECT COALESCE(SUM(v.stok),0) FROM product_variant v WHERE v.id_product = p.id_product) AS total_stok
    FROM product p
    WHERE $1 = '' OR p.nama_produk ILIKE '%' || $1 || '%'
    ORDER BY p.id_product
", [$q]);
$rows = $res ? (pg_fetch_all($res) ?: []) : [];

$judul = 'Data Produk'; $aktif = 'produk';
require __DIR__ . '/../layout/header.php';
?>
<div class="page-head">
    <h1>🥟 Data Produk</h1>
    <?php if (adalah_owner()): ?><a class="btn add" href="create.php">+ Tambah Produk</a><?php endif; ?>
</div>
<?php flash(); ?>
<form class="search" method="get">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Cari nama produk...">
    <button class="btn" type="submit">Cari</button>
    <?php if ($q !== ''): ?><a class="btn gray" href="index.php">Reset</a><?php endif; ?>
</form>
<div class="panel">
<?php if ($rows): ?>
    <table>
        <tr><th>ID</th><th>Nama Produk</th><th>Deskripsi</th><th>Varian</th><th>Total Stok</th><th>Status</th><th>Aksi</th></tr>
        <?php foreach ($rows as $r): ?>
        <tr>
            <td><?= e($r['id_product']) ?></td>
            <td><?= e($r['nama_produk']) ?></td>
            <td><?= e($r['deskripsi']) ?></td>
            <td><?= e($r['jml_varian']) ?></td>
            <td><?= e($r['total_stok']) ?></td>
            <td><?= $r['status_aktif'] === 't' ? '<span class="badge ok">Aktif</span>' : '<span class="badge bad">Nonaktif</span>' ?></td>
            <td class="actions">
                <a class="btn green" href="varian.php?id=<?= (int)$r['id_product'] ?>">Varian</a>
                <?php if (adalah_owner()): ?>
                <a class="btn edit" href="edit.php?id=<?= (int)$r['id_product'] ?>">Edit</a>
                <form method="post" action="delete.php" onsubmit="return confirm('Yakin hapus produk <?= e(addslashes($r['nama_produk'])) ?> beserta semua variannya?');">
                    <input type="hidden" name="id" value="<?= (int)$r['id_product'] ?>">
                    <button type="submit" class="btn del">Delete</button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <div class="empty">Data produk tidak ditemukan.</div>
<?php endif; ?>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
