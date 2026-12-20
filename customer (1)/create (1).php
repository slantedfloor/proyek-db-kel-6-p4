<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';

$data = ['nama' => '', 'no_wa' => '', 'alamat' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $k => $v) $data[$k] = trim($_POST[$k] ?? '');

    if ($data['nama'] === '') $errors['nama'] = 'Nama wajib diisi.';
    if ($data['no_wa'] === '') $errors['no_wa'] = 'No. WhatsApp wajib diisi.';
    elseif (!preg_match('/^\+?[0-9\s-]{8,20}$/', $data['no_wa'])) $errors['no_wa'] = 'Format no. WA tidak valid (8-20 digit).';

    if (!$errors) {
        $ok = pg_query_params($conn,
            "INSERT INTO customer (nama, no_wa, alamat) VALUES ($1, $2, $3)",
            [$data['nama'], $data['no_wa'], $data['alamat']]);
        if ($ok) {
            header('Location: index.php?msg=' . urlencode('Pelanggan berhasil ditambahkan.'));
            exit;
        }
        $errors['db'] = pg_last_error($conn);
    }
}

$judul = 'Tambah Pelanggan'; $aktif = 'customer'; $judulForm = 'Tambah Pelanggan';
require __DIR__ . '/../layout/header.php';
if (isset($errors['db'])) echo '<div class="flash err">' . e($errors['db']) . '</div>';
require __DIR__ . '/_form.php';
require __DIR__ . '/../layout/footer.php';
