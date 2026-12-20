<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
wajib_owner();

$id = $_GET['id'] ?? '';
$kondisi = $_GET['kondisi'] ?? '';
if (!ctype_digit((string)$id) || !in_array($kondisi, ['Matang', 'Frozen'], true)) {
    header('Location: index.php?err=' . urlencode('Parameter tidak valid.')); exit;
}

$res = pg_query_params($conn,
    "SELECT v.*, p.nama_produk FROM product_variant v JOIN product p ON p.id_product = v.id_product
     WHERE v.id_product = $1 AND v.kondisi = $2", [(int)$id, $kondisi]);
$old = $res ? pg_fetch_assoc($res) : false;
if (!$old) { header('Location: varian.php?id=' . (int)$id . '&err=' . urlencode('Varian tidak ditemukan.')); exit; }

$data = [
    'ukuran_porsi' => $old['ukuran_porsi'], 'harga' => $old['harga'],
    'stok' => $old['stok'], 'kapasitas_harian' => $old['kapasitas_harian'],
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $k => $v) $data[$k] = trim($_POST[$k] ?? '');

    if ($data['ukuran_porsi'] === '') $errors['ukuran_porsi'] = 'Ukuran porsi wajib diisi.';
    elseif (mb_strlen($data['ukuran_porsi']) > 20) $errors['ukuran_porsi'] = 'Maksimal 20 karakter.';
    if (!is_numeric($data['harga']) || $data['harga'] < 0) $errors['harga'] = 'Harga harus angka >= 0.';
    if (!ctype_digit($data['stok'])) $errors['stok'] = 'Stok harus bilangan bulat >= 0.';
    if (!ctype_digit($data['kapasitas_harian'])) $errors['kapasitas_harian'] = 'Kapasitas harus bilangan bulat >= 0.';

    if (!$errors) {
        $ok = pg_query_params($conn,
            "UPDATE product_variant SET ukuran_porsi = $1, harga = $2, stok = $3, kapasitas_harian = $4
             WHERE id_product = $5 AND kondisi = $6",
            [$data['ukuran_porsi'], $data['harga'], (int)$data['stok'], (int)$data['kapasitas_harian'], (int)$id, $kondisi]);
        if ($ok) {
            header('Location: varian.php?id=' . (int)$id . '&msg=' . urlencode('Varian berhasil diperbarui.'));
            exit;
        }
        $errors['db'] = pg_last_error($conn);
    }
}

$judul = 'Edit Varian'; $aktif = 'produk';
require __DIR__ . '/../layout/header.php';
?>
<div class="page-head"><h1>Edit Varian <?= e($kondisi) ?>: <?= e($old['nama_produk']) ?></h1></div>
<?php if (isset($errors['db'])): ?><div class="flash err"><?= e($errors['db']) ?></div><?php endif; ?>
<div class="panel">
<form class="f" method="post" novalidate>
    <label>Kondisi</label>
    <input type="text" value="<?= e($kondisi) ?>" disabled>

    <label for="ukuran_porsi">Ukuran Porsi *</label>
    <input type="text" name="ukuran_porsi" id="ukuran_porsi" maxlength="20" value="<?= e($data['ukuran_porsi']) ?>">
    <?php if (isset($errors['ukuran_porsi'])): ?><div class="err-text"><?= e($errors['ukuran_porsi']) ?></div><?php endif; ?>

    <label for="harga">Harga (Rp) *</label>
    <input type="number" name="harga" id="harga" min="0" step="any" value="<?= e($data['harga']) ?>">
    <?php if (isset($errors['harga'])): ?><div class="err-text"><?= e($errors['harga']) ?></div><?php endif; ?>

    <label for="stok">Stok *</label>
    <input type="number" name="stok" id="stok" min="0" value="<?= e($data['stok']) ?>">
    <?php if (isset($errors['stok'])): ?><div class="err-text"><?= e($errors['stok']) ?></div><?php endif; ?>

    <label for="kapasitas_harian">Kapasitas Harian *</label>
    <input type="number" name="kapasitas_harian" id="kapasitas_harian" min="0" value="<?= e($data['kapasitas_harian']) ?>">
    <?php if (isset($errors['kapasitas_harian'])): ?><div class="err-text"><?= e($errors['kapasitas_harian']) ?></div><?php endif; ?>

    <div class="form-actions">
        <button type="submit" class="btn">Simpan</button>
        <a class="btn gray" href="varian.php?id=<?= (int)$id ?>">Batal</a>
    </div>
</form>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
