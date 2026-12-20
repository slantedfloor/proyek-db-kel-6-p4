<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
wajib_owner();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !ctype_digit($_POST['id'] ?? '')) {
    header('Location: index.php?err=' . urlencode('Permintaan hapus tidak valid.'));
    exit;
}
$id = (int)$_POST['id'];

function tabelAda($conn, $nama) {
    $r = pg_query_params($conn, "SELECT to_regclass($1) IS NOT NULL AS ada", [$nama]);
    $row = $r ? pg_fetch_assoc($r) : null;
    return $row && $row['ada'] === 't';
}

pg_query($conn, 'BEGIN');
$ok = true;
foreach (['order_item', 'payment', 'delivery', 'wa_order', 'gojek_order'] as $tabel) {
    if (tabelAda($conn, $tabel)) {
        if (!pg_query_params($conn, "DELETE FROM $tabel WHERE id_order = $1", [$id])) { $ok = false; break; }
    }
}
if ($ok) {
    $ok = (bool) pg_query_params($conn, "DELETE FROM orders WHERE id_order = $1", [$id]);
}

if ($ok) {
    pg_query($conn, 'COMMIT');
    header('Location: index.php?msg=' . urlencode("Pesanan #$id berhasil dihapus."));
} else {
    $pesan = pg_last_error($conn);
    pg_query($conn, 'ROLLBACK');
    header('Location: index.php?err=' . urlencode('Gagal menghapus: ' . $pesan));
}
exit;
