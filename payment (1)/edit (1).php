<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../sinkron.php';

$id = $_GET['id'] ?? '';
if (!ctype_digit((string)$id)) { header('Location: index.php?err=' . urlencode('ID tidak valid.')); exit; }

$res = pg_query_params($conn, "SELECT * FROM payment WHERE id_payment = $1", [(int)$id]);
$old = $res ? pg_fetch_assoc($res) : false;
if (!$old) { header('Location: index.php?err=' . urlencode('Pembayaran tidak ditemukan.')); exit; }

$orders = pg_fetch_all(pg_query_params($conn, "
    SELECT o.id_order, c.nama,
           COALESCE((SELECT SUM(oi.kuantitas * oi.harga_saat_order) FROM order_item oi WHERE oi.id_order = o.id_order),0) AS total
    FROM orders o JOIN customer c ON c.id_customer = o.id_customer
    WHERE o.id_order = $1 OR NOT EXISTS (SELECT 1 FROM payment p WHERE p.id_order = o.id_order)
    ORDER BY o.id_order DESC", [(int)$old['id_order']])) ?: [];

$data = [
    'id_order' => $old['id_order'], 'jumlah' => $old['jumlah'],
    'metode_pembayaran' => $old['metode_pembayaran'], 'status' => $old['status'],
    'tanggal_bayar' => $old['tanggal_bayar'] ? date('Y-m-d\TH:i', strtotime($old['tanggal_bayar'])) : '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $k => $v) $data[$k] = trim($_POST[$k] ?? '');

    if (!ctype_digit($data['id_order'])) $errors['id_order'] = 'Pesanan wajib dipilih.';
    if (!is_numeric($data['jumlah']) || $data['jumlah'] < 0) $errors['jumlah'] = 'Jumlah harus angka >= 0.';
    if ($data['metode_pembayaran'] === '') $errors['metode_pembayaran'] = 'Metode pembayaran wajib diisi.';
    elseif (mb_strlen($data['metode_pembayaran']) > 20) $errors['metode_pembayaran'] = 'Maksimal 20 karakter.';
    if (!in_array($data['status'], ['Pending', 'Lunas'], true)) $errors['status'] = 'Status tidak valid.';

    if (!$errors) {
        $statusOrderLama = status_order_saat_ini($conn, (int)$old['id_order']);
        if ($statusOrderLama === 'Selesai' && ($data['status'] !== 'Lunas' || (int)$data['id_order'] !== (int)$old['id_order'])) {
            $errors['status'] = 'Pesanan #' . (int)$old['id_order'] . ' berstatus Selesai, pembayarannya harus tetap Lunas. Ubah status pesanan terlebih dahulu.';
        } elseif ($data['status'] === 'Lunas' && status_order_saat_ini($conn, (int)$data['id_order']) === 'Dibatalkan') {
            $errors['status'] = 'Pesanan yang Dibatalkan tidak bisa dilunasi.';
        }
    }

    $tgl = null;
    if ($data['status'] === 'Lunas') {
        if ($data['tanggal_bayar'] === '' || !strtotime($data['tanggal_bayar'])) $errors['tanggal_bayar'] = 'Tanggal bayar wajib diisi untuk status Lunas.';
        else $tgl = date('Y-m-d H:i:s', strtotime($data['tanggal_bayar']));
    }

    if (!$errors) {
        $ok = pg_query_params($conn,
            "UPDATE payment SET id_order = $1, tanggal_bayar = $2, jumlah = $3, metode_pembayaran = $4, status = $5
             WHERE id_payment = $6",
            [(int)$data['id_order'], $tgl, $data['jumlah'], $data['metode_pembayaran'], $data['status'], (int)$id]);
        if ($ok) {
            header('Location: index.php?msg=' . urlencode('Pembayaran berhasil diperbarui.'));
            exit;
        }
        $errors['db'] = pg_last_error($conn);
    }
}

$judul = 'Edit Pembayaran'; $aktif = 'payment'; $judulForm = 'Edit Pembayaran #' . (int)$id;
require __DIR__ . '/../layout/header.php';
if (isset($errors['db'])) echo '<div class="flash err">' . e($errors['db']) . '</div>';
require __DIR__ . '/_form.php';
require __DIR__ . '/../layout/footer.php';
