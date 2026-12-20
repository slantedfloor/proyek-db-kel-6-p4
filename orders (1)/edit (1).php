<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../sinkron.php';

$statusList = ['Pending', 'Diproses', 'Selesai', 'Dibatalkan'];
$id = $_GET['id'] ?? '';
if (!ctype_digit((string)$id)) {
    header('Location: index.php?err=' . urlencode('ID pesanan tidak valid.'));
    exit;
}

$customers = pg_fetch_all(pg_query($conn, "SELECT id_customer, nama FROM customer ORDER BY nama")) ?: [];
$employees = pg_fetch_all(pg_query($conn, "SELECT id_employee, nama FROM employee ORDER BY nama")) ?: [];

$res = pg_query_params($conn, "SELECT * FROM orders WHERE id_order = $1", [(int)$id]);
$old = $res ? pg_fetch_assoc($res) : false;
if (!$old) {
    header('Location: index.php?err=' . urlencode('Pesanan tidak ditemukan.'));
    exit;
}

$data = [
    'id_customer'   => $old['id_customer'],
    'id_employee'   => $old['id_employee'],
    'tanggal_order' => date('Y-m-d\TH:i', strtotime($old['tanggal_order'])),
    'status_order'  => $old['status_order'],
    'catatan'       => $old['catatan'] ?? '',
];
$errors = [];
$bolehSelesai = order_sudah_lunas($conn, (int)$id);
$peringatan = ($old['status_order'] === 'Selesai' && !$bolehSelesai)
    ? 'Pesanan ini berstatus Selesai tetapi pembayarannya belum Lunas. Lunasi pembayaran dulu atau ubah statusnya.'
    : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $k => $v) {
        $data[$k] = trim($_POST[$k] ?? '');
    }
    if ($data['id_customer'] === '' || !ctype_digit($data['id_customer'])) $errors['id_customer'] = 'Pelanggan wajib dipilih.';
    if ($data['id_employee'] === '' || !ctype_digit($data['id_employee'])) $errors['id_employee'] = 'Karyawan wajib dipilih.';
    if ($data['tanggal_order'] === '' || !strtotime($data['tanggal_order'])) $errors['tanggal_order'] = 'Tanggal order wajib diisi dengan benar.';
    if (!in_array($data['status_order'], $statusList, true)) $errors['status_order'] = 'Status tidak valid.';
    elseif ($data['status_order'] === 'Selesai' && !$bolehSelesai) $errors['status_order'] = 'Status Selesai hanya bisa dipilih jika pembayaran pesanan ini sudah Lunas.';

    if (!$errors) {
        $ok = pg_query_params($conn,
            "UPDATE orders
             SET id_customer = $1, id_employee = $2, tanggal_order = $3, status_order = $4, catatan = $5
             WHERE id_order = $6",
            [
                (int)$data['id_customer'],
                (int)$data['id_employee'],
                date('Y-m-d H:i:s', strtotime($data['tanggal_order'])),
                $data['status_order'],
                $data['catatan'] === '' ? null : $data['catatan'],
                (int)$id,
            ]
        );
        if ($ok) {
            header('Location: index.php?msg=' . urlencode('Pesanan #' . (int)$id . ' berhasil diperbarui.'));
            exit;
        }
        $errors['db'] = pg_last_error($conn);
    }
}

$judul = 'Edit Pesanan';
$aktif = 'orders';
$judulForm = 'Edit Pesanan #' . (int)$id;
require __DIR__ . '/../layout/header.php';
if ($peringatan !== '' && $_SERVER['REQUEST_METHOD'] !== 'POST') echo '<div class="flash warn">' . e($peringatan) . '</div>';
if (isset($errors['db'])) echo '<div class="flash err">' . e($errors['db']) . '</div>';
require __DIR__ . '/_form.php';
require __DIR__ . '/../layout/footer.php';
