<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../sinkron.php';

$orders = pg_fetch_all(pg_query($conn, "
    SELECT o.id_order, c.nama,
           COALESCE((SELECT SUM(oi.kuantitas * oi.harga_saat_order) FROM order_item oi WHERE oi.id_order = o.id_order),0) AS total
    FROM orders o JOIN customer c ON c.id_customer = o.id_customer
    WHERE NOT EXISTS (SELECT 1 FROM payment p WHERE p.id_order = o.id_order)
    ORDER BY o.id_order DESC")) ?: [];

$data = ['id_order' => '', 'jumlah' => '', 'metode_pembayaran' => '', 'status' => 'Pending', 'tanggal_bayar' => ''];
$errors = [];

$pre = $_GET['id_order'] ?? '';
if (ctype_digit((string)$pre)) {
    foreach ($orders as $o) {
        if ((string)$o['id_order'] === (string)$pre) {
            $data['id_order'] = (string)$pre;
            $data['jumlah'] = (string)(float)$o['total'];
            break;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $k => $v) $data[$k] = trim($_POST[$k] ?? '');

    if (!ctype_digit($data['id_order'])) $errors['id_order'] = 'Pesanan wajib dipilih.';
    if (!is_numeric($data['jumlah']) || $data['jumlah'] < 0) $errors['jumlah'] = 'Jumlah harus angka >= 0.';
    if ($data['metode_pembayaran'] === '') $errors['metode_pembayaran'] = 'Metode pembayaran wajib diisi.';
    elseif (mb_strlen($data['metode_pembayaran']) > 20) $errors['metode_pembayaran'] = 'Maksimal 20 karakter.';
    if (!in_array($data['status'], ['Pending', 'Lunas'], true)) $errors['status'] = 'Status tidak valid.';

    if (!$errors && $data['status'] === 'Lunas' && status_order_saat_ini($conn, (int)$data['id_order']) === 'Dibatalkan') {
        $errors['status'] = 'Pesanan yang Dibatalkan tidak bisa dilunasi.';
    }

    $tgl = null;
    if ($data['status'] === 'Lunas') {
        if ($data['tanggal_bayar'] === '' || !strtotime($data['tanggal_bayar'])) $errors['tanggal_bayar'] = 'Tanggal bayar wajib diisi untuk status Lunas.';
        else $tgl = date('Y-m-d H:i:s', strtotime($data['tanggal_bayar']));
    }

    if (!$errors) {
        $ok = pg_query_params($conn,
            "INSERT INTO payment (id_order, tanggal_bayar, jumlah, metode_pembayaran, status)
             VALUES ($1, $2, $3, $4, $5)",
            [(int)$data['id_order'], $tgl, $data['jumlah'], $data['metode_pembayaran'], $data['status']]);
        if ($ok) {
            header('Location: index.php?msg=' . urlencode('Pembayaran berhasil ditambahkan.'));
            exit;
        }
        $errors['db'] = pg_last_error($conn);
    }
}

$judul = 'Tambah Pembayaran'; $aktif = 'payment'; $judulForm = 'Tambah Pembayaran';
require __DIR__ . '/../layout/header.php';
if (isset($errors['db'])) echo '<div class="flash err">' . e($errors['db']) . '</div>';
require __DIR__ . '/_form.php';
require __DIR__ . '/../layout/footer.php';
