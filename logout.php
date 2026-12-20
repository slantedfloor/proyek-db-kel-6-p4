<?php
$halamanPublik = true;
require_once __DIR__ . '/auth.php';

unset($_SESSION['user']);
session_regenerate_id(true);
$_SESSION['flash_login'] = ['msg' => 'Anda berhasil keluar.'];

header('Location: login.php');
exit;
