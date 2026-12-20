<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
wajib_owner();

$data = ['nama_produk' => '', 'deskripsi' => '', 'status_aktif' => 't'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $k => $v) $data[$k] = trim($_POST[$k] ?? '');
    if ($data['nama_produk'] === '') $errors['nama_produk'] = 'Nama produk wajib diisi.';
    if (!in_array($data['status_aktif'], ['t', 'f'], true)) $data['status_aktif'] = 't';

    if (!$errors) {
        $ok = pg_query_params($conn,
            "INSERT INTO product (nama_produk, deskripsi, status_aktif) VALUES ($1, $2, $3)",
            [$data['nama_produk'], $data['deskripsi'], $data['status_aktif']]);
        if ($ok) {
            header('Location: index.php?msg=' . urlencode('Produk berhasil ditambahkan. Tambahkan varian lewat tombol Varian.'));
            exit;
        }
        $errors['db'] = pg_last_error($conn);
    }
}

$judul = 'Tambah Produk'; $aktif = 'produk'; $judulForm = 'Tambah Produk';
require __DIR__ . '/../layout/header.php';
if (isset($errors['db'])) echo '<div class="flash err">' . e($errors['db']) . '</div>';
require __DIR__ . '/_form.php';
require __DIR__ . '/../layout/footer.php';
