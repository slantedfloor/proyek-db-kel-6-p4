<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../sinkron.php';
wajib_owner();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !ctype_digit($_POST['id'] ?? '')) {
    header('Location: index.php?err=' . urlencode('Permintaan hapus tidak valid.')); exit;
}
$p = pg_query_params($conn, "SELECT id_order FROM payment WHERE id_payment = $1", [(int)$_POST['id']]);
$pRow = $p ? pg_fetch_assoc($p) : false;
if ($pRow && status_order_saat_ini($conn, $pRow['id_order']) === 'Selesai') {
    header('Location: index.php?err=' . urlencode('Pembayaran tidak bisa dihapus karena pesanan #' . $pRow['id_order'] . ' berstatus Selesai. Ubah status pesanan terlebih dahulu.')); exit;
}
if (pg_query_params($conn, "DELETE FROM payment WHERE id_payment = $1", [(int)$_POST['id']])) {
    header('Location: index.php?msg=' . urlencode('Pembayaran berhasil dihapus.'));
} else {
    header('Location: index.php?err=' . urlencode('Gagal menghapus: ' . pg_last_error($conn)));
}
exit;
