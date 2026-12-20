<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';

$id = $_GET['id'] ?? '';
if (!ctype_digit((string)$id)) { header('Location: index.php?err=' . urlencode('ID produk tidak valid.')); exit; }

$res = pg_query_params($conn, "SELECT id_product, nama_produk FROM product WHERE id_product = $1", [(int)$id]);
$produk = $res ? pg_fetch_assoc($res) : false;
if (!$produk) { header('Location: index.php?err=' . urlencode('Produk tidak ditemukan.')); exit; }

$data = ['kondisi' => 'Matang', 'ukuran_porsi' => '', 'harga' => '', 'stok' => '0', 'kapasitas_harian' => '0'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && adalah_owner()) {
    foreach ($data as $k => $v) $data[$k] = trim($_POST[$k] ?? '');

    if (!in_array($data['kondisi'], ['Matang', 'Frozen'], true)) $errors['kondisi'] = 'Kondisi harus Matang atau Frozen.';
    if ($data['ukuran_porsi'] === '') $errors['ukuran_porsi'] = 'Ukuran porsi wajib diisi.';
    elseif (mb_strlen($data['ukuran_porsi']) > 20) $errors['ukuran_porsi'] = 'Maksimal 20 karakter.';
    if (!is_numeric($data['harga']) || $data['harga'] < 0) $errors['harga'] = 'Harga harus angka >= 0.';
    if (!ctype_digit($data['stok'])) $errors['stok'] = 'Stok harus bilangan bulat >= 0.';
    if (!ctype_digit($data['kapasitas_harian'])) $errors['kapasitas_harian'] = 'Kapasitas harus bilangan bulat >= 0.';

    if (!$errors) {
        $cek = pg_fetch_assoc(pg_query_params($conn,
            "SELECT COUNT(*) AS n FROM product_variant WHERE id_product = $1 AND kondisi = $2",
            [(int)$id, $data['kondisi']]));
        if ((int)$cek['n'] > 0) {
            $errors['kondisi'] = 'Varian ' . $data['kondisi'] . ' sudah ada untuk produk ini. Gunakan Edit.';
        }
    }

    if (!$errors) {
        $ok = pg_query_params($conn,
            "INSERT INTO product_variant (id_product, kondisi, ukuran_porsi, harga, stok, kapasitas_harian)
             VALUES ($1, $2, $3, $4, $5, $6)",
            [(int)$id, $data['kondisi'], $data['ukuran_porsi'], $data['harga'], (int)$data['stok'], (int)$data['kapasitas_harian']]);
        if ($ok) {
            header('Location: varian.php?id=' . (int)$id . '&msg=' . urlencode('Varian berhasil ditambahkan.'));
            exit;
        }
        $errors['db'] = pg_last_error($conn);
    }
}

$varian = pg_fetch_all(pg_query_params($conn,
    "SELECT * FROM product_variant WHERE id_product = $1 ORDER BY kondisi", [(int)$id])) ?: [];

$judul = 'Varian Produk'; $aktif = 'produk';
require __DIR__ . '/../layout/header.php';
?>
<div class="page-head">
    <h1>Varian: <?= e($produk['nama_produk']) ?></h1>
    <a class="btn gray" href="index.php">← Kembali ke Produk</a>
</div>
<?php flash(); ?>
<?php if (isset($errors['db'])): ?><div class="flash err"><?= e($errors['db']) ?></div><?php endif; ?>

<div class="panel">
<?php if ($varian): ?>
    <table>
        <tr><th>Kondisi</th><th>Ukuran Porsi</th><th>Harga</th><th>Stok</th><th>Kapasitas Harian</th><?php if (adalah_owner()): ?><th>Aksi</th><?php endif; ?></tr>
        <?php foreach ($varian as $v): ?>
        <tr>
            <td><?= e($v['kondisi']) ?></td>
            <td><?= e($v['ukuran_porsi']) ?></td>
            <td><?= rupiah($v['harga']) ?></td>
            <td><?= e($v['stok']) ?></td>
            <td><?= e($v['kapasitas_harian']) ?></td>
            <?php if (adalah_owner()): ?>
            <td class="actions">
                <a class="btn edit" href="varian_edit.php?id=<?= (int)$id ?>&kondisi=<?= urlencode($v['kondisi']) ?>">Edit</a>
                <form method="post" action="varian_delete.php" onsubmit="return confirm('Hapus varian <?= e($v['kondisi']) ?>?');">
                    <input type="hidden" name="id" value="<?= (int)$id ?>">
                    <input type="hidden" name="kondisi" value="<?= e($v['kondisi']) ?>">
                    <button type="submit" class="btn del">Delete</button>
                </form>
            </td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <div class="empty">Produk ini belum punya varian.</div>
<?php endif; ?>
</div>

<?php if (adalah_owner()): ?>
<h2 class="sec">Tambah Varian</h2>
<div class="panel">
<form class="f" method="post" novalidate>
    <div class="grid-form">
        <div>
            <label>Kondisi *</label>
            <select name="kondisi">
                <option value="Matang" <?= $data['kondisi'] === 'Matang' ? 'selected' : '' ?>>Matang</option>
                <option value="Frozen" <?= $data['kondisi'] === 'Frozen' ? 'selected' : '' ?>>Frozen</option>
            </select>
            <?php if (isset($errors['kondisi'])): ?><div class="err-text"><?= e($errors['kondisi']) ?></div><?php endif; ?>
        </div>
        <div>
            <label>Ukuran Porsi *</label>
            <input type="text" name="ukuran_porsi" maxlength="20" value="<?= e($data['ukuran_porsi']) ?>" placeholder="mis. 4 pcs">
            <?php if (isset($errors['ukuran_porsi'])): ?><div class="err-text"><?= e($errors['ukuran_porsi']) ?></div><?php endif; ?>
        </div>
        <div>
            <label>Harga (Rp) *</label>
            <input type="number" name="harga" min="0" step="any" value="<?= e($data['harga']) ?>">
            <?php if (isset($errors['harga'])): ?><div class="err-text"><?= e($errors['harga']) ?></div><?php endif; ?>
        </div>
        <div>
            <label>Stok *</label>
            <input type="number" name="stok" min="0" value="<?= e($data['stok']) ?>">
            <?php if (isset($errors['stok'])): ?><div class="err-text"><?= e($errors['stok']) ?></div><?php endif; ?>
        </div>
        <div>
            <label>Kapasitas Harian *</label>
            <input type="number" name="kapasitas_harian" min="0" value="<?= e($data['kapasitas_harian']) ?>">
            <?php if (isset($errors['kapasitas_harian'])): ?><div class="err-text"><?= e($errors['kapasitas_harian']) ?></div><?php endif; ?>
        </div>
    </div>
    <div class="form-actions"><button type="submit" class="btn">+ Tambah Varian</button></div>
</form>
</div>
<?php endif; ?>
<?php require __DIR__ . '/../layout/footer.php'; ?>
