<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
wajib_owner();

$id = $_GET['id'] ?? '';
if (!ctype_digit((string)$id)) { header('Location: index.php?err=' . urlencode('ID tidak valid.')); exit; }

$res = pg_query_params($conn, "SELECT * FROM product WHERE id_product = $1", [(int)$id]);
$old = $res ? pg_fetch_assoc($res) : false;
if (!$old) { header('Location: index.php?err=' . urlencode('Produk tidak ditemukan.')); exit; }

$data = ['nama_produk' => $old['nama_produk'], 'deskripsi' => $old['deskripsi'] ?? '', 'status_aktif' => $old['status_aktif']];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $k => $v) $data[$k] = trim($_POST[$k] ?? '');
    if ($data['nama_produk'] === '') $errors['nama_produk'] = 'Nama produk wajib diisi.';
    if (!in_array($data['status_aktif'], ['t', 'f'], true)) $data['status_aktif'] = 't';

    if (!$errors) {
        $ok = pg_query_params($conn,
            "UPDATE product SET nama_produk = $1, deskripsi = $2, status_aktif = $3 WHERE id_product = $4",
            [$data['nama_produk'], $data['deskripsi'], $data['status_aktif'], (int)$id]);
        if ($ok) {
            header('Location: index.php?msg=' . urlencode('Produk berhasil diperbarui.'));
            exit;
        }
        $errors['db'] = pg_last_error($conn);
    }
}

$judul = 'Edit Produk'; $aktif = 'produk'; $judulForm = 'Edit Produk #' . (int)$id;
require __DIR__ . '/../layout/header.php';
if (isset($errors['db'])) echo '<div class="flash err">' . e($errors['db']) . '</div>';
require __DIR__ . '/_form.php';
require __DIR__ . '/../layout/footer.php';
