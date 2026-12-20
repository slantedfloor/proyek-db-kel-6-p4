<?php
$base  = url_dasar();
$aktif = $aktif ?? '';

if (!function_exists('e')) {
    function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
}
if (!function_exists('rupiah')) {
    function rupiah($n) { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
}
if (!function_exists('badge')) {
    function badge($status) {
        $map = ['Pending'=>'warn','Diproses'=>'info','Selesai'=>'ok','Dibatalkan'=>'bad','Lunas'=>'ok','Belum Ada'=>'bad'];
        return '<span class="badge ' . ($map[$status] ?? 'info') . '">' . e($status) . '</span>';
    }
}
if (!function_exists('flash')) {
    function flash() {
        if (!empty($_GET['msg'])) echo '<div class="flash ok">' . e($_GET['msg']) . '</div>';
        if (!empty($_GET['err'])) echo '<div class="flash err">' . e($_GET['err']) . '</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul ?? 'Sarang Dimsum') ?> - Sarang Dimsum</title>
    <link rel="stylesheet" href="<?= $base ?>/layout/style.css">
</head>
<body>
<header>
    <div class="wrap topbar">
        <a class="brand" href="<?= $base ?>/index.php">Sarang Dimsum</a>
        <nav>
            <a href="<?= $base ?>/index.php" class="<?= $aktif === 'home' ? 'active' : '' ?>">Beranda</a>
            <a href="<?= $base ?>/orders/index.php" class="<?= $aktif === 'orders' ? 'active' : '' ?>">Pesanan</a>
            <a href="<?= $base ?>/customer/index.php" class="<?= $aktif === 'customer' ? 'active' : '' ?>">Pelanggan</a>
            <a href="<?= $base ?>/produk/index.php" class="<?= $aktif === 'produk' ? 'active' : '' ?>">Produk</a>
            <a href="<?= $base ?>/payment/index.php" class="<?= $aktif === 'payment' ? 'active' : '' ?>">Pembayaran</a>
            <?php $pgn = pengguna(); if ($pgn): ?>
            <span class="userbox"><?= e($pgn['nama']) ?> <span class="role-tag"><?= e($pgn['role']) ?></span><a href="<?= $base ?>/logout.php">Keluar</a></span>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="wrap">