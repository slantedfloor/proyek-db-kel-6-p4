<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
wajib_owner();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !ctype_digit($_POST['id'] ?? '')) {
    header('Location: index.php?err=' . urlencode('Permintaan hapus tidak valid.')); exit;
}
$id = (int)$_POST['id'];

$r = pg_fetch_assoc(pg_query_params($conn, "SELECT COUNT(*) AS n FROM orders WHERE id_customer = $1", [$id]));
if ((int)$r['n'] > 0) {
    header('Location: index.php?err=' . urlencode('Pelanggan tidak bisa dihapus karena masih memiliki ' . $r['n'] . ' pesanan.'));
    exit;
}

if (pg_query_params($conn, "DELETE FROM customer WHERE id_customer = $1", [$id])) {
    header('Location: index.php?msg=' . urlencode('Pelanggan berhasil dihapus.'));
} else {
    header('Location: index.php?err=' . urlencode('Gagal menghapus: ' . pg_last_error($conn)));
}
exit;
