<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';

$id = $_GET['id'] ?? '';
if (!ctype_digit((string)$id)) { header('Location: index.php?err=' . urlencode('ID tidak valid.')); exit; }

$res = pg_query_params($conn, "SELECT * FROM customer WHERE id_customer = $1", [(int)$id]);
$old = $res ? pg_fetch_assoc($res) : false;
if (!$old) { header('Location: index.php?err=' . urlencode('Pelanggan tidak ditemukan.')); exit; }

$data = ['nama' => $old['nama'], 'no_wa' => $old['no_wa'], 'alamat' => $old['alamat'] ?? ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $k => $v) $data[$k] = trim($_POST[$k] ?? '');

    if ($data['nama'] === '') $errors['nama'] = 'Nama wajib diisi.';
    if ($data['no_wa'] === '') $errors['no_wa'] = 'No. WhatsApp wajib diisi.';
    elseif (!preg_match('/^\+?[0-9\s-]{8,20}$/', $data['no_wa'])) $errors['no_wa'] = 'Format no. WA tidak valid (8-20 digit).';

    if (!$errors) {
        $ok = pg_query_params($conn,
            "UPDATE customer SET nama = $1, no_wa = $2, alamat = $3 WHERE id_customer = $4",
            [$data['nama'], $data['no_wa'], $data['alamat'], (int)$id]);
        if ($ok) {
            header('Location: index.php?msg=' . urlencode('Data pelanggan berhasil diperbarui.'));
            exit;
        }
        $errors['db'] = pg_last_error($conn);
    }
}

$judul = 'Edit Pelanggan'; $aktif = 'customer'; $judulForm = 'Edit Pelanggan #' . (int)$id;
require __DIR__ . '/../layout/header.php';
if (isset($errors['db'])) echo '<div class="flash err">' . e($errors['db']) . '</div>';
require __DIR__ . '/_form.php';
require __DIR__ . '/../layout/footer.php';
