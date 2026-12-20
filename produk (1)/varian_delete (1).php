<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
wajib_owner();

$id = $_POST['id'] ?? '';
$kondisi = $_POST['kondisi'] ?? '';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !ctype_digit((string)$id) || !in_array($kondisi, ['Matang', 'Frozen'], true)) {
    header('Location: index.php?err=' . urlencode('Permintaan hapus tidak valid.')); exit;
}

$ok = pg_query_params($conn, "DELETE FROM product_variant WHERE id_product = $1 AND kondisi = $2", [(int)$id, $kondisi]);
if ($ok) {
    header('Location: varian.php?id=' . (int)$id . '&msg=' . urlencode("Varian $kondisi berhasil dihapus."));
} else {
    $err = pg_last_error($conn);
    $pesan = (stripos($err, 'foreign key') !== false)
        ? 'Varian tidak bisa dihapus karena sudah dipakai di pesanan.'
        : 'Gagal menghapus: ' . $err;
    header('Location: varian.php?id=' . (int)$id . '&err=' . urlencode($pesan));
}
exit;
