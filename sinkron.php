<?php
function status_bayar_order($conn, $idOrder) {
    if (!$idOrder) return null;
    $r = pg_query_params($conn, "SELECT status FROM payment WHERE id_order = $1 LIMIT 1", [(int)$idOrder]);
    $row = $r ? pg_fetch_assoc($r) : false;
    return $row ? $row['status'] : null;
}

function order_sudah_lunas($conn, $idOrder) {
    return status_bayar_order($conn, $idOrder) === 'Lunas';
}

function status_order_saat_ini($conn, $idOrder) {
    $r = pg_query_params($conn, "SELECT status_order FROM orders WHERE id_order = $1", [(int)$idOrder]);
    $row = $r ? pg_fetch_assoc($r) : false;
    return $row ? $row['status_order'] : null;
}
