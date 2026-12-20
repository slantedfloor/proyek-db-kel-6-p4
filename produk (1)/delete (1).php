<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
wajib_owner();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !ctype_digit($_POST['id'] ?? '')) {
    header('Location: index.php?err=' . urlencode('Permintaan hapus tidak valid.')); exit;
}
$id = (int)$_POST['id'];

pg_query($conn, 'BEGIN');
$ok = pg_query_params($conn, "DELETE FROM product_variant WHERE id_product = $1", [$id])
   && pg_query_params($conn, "DELETE FROM product WHERE id_product = $1", [$id]);

if ($ok) {
    pg_query($conn, 'COMMIT');
    header('Location: index.php?msg=' . urlencode('Produk berhasil dihapus.'));
} else {
    $err = pg_last_error($conn);
    pg_query($conn, 'ROLLBACK');
    $pesan = (stripos($err, 'foreign key') !== false)
        ? 'Produk tidak bisa dihapus karena sudah dipakai di pesanan. Ubah statusnya menjadi Nonaktif saja.'
        : 'Gagal menghapus: ' . $err;
    header('Location: index.php?err=' . urlencode($pesan));
}
exit;
