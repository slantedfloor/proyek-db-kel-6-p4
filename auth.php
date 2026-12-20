<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

function url_dasar() {
    static $dasar = null;
    if ($dasar === null) {
        $root = str_replace('\\', '/', (string)realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
        $dir  = str_replace('\\', '/', (string)realpath(__DIR__));
        $dasar = '';
        if ($root !== '' && stripos($dir, $root) === 0) {
            $dasar = rtrim(substr($dir, strlen($root)), '/');
        }
    }
    return $dasar;
}

function pengguna() {
    return $_SESSION['user'] ?? null;
}

function sudah_login() {
    return !empty($_SESSION['user']);
}

function adalah_owner() {
    return sudah_login() && $_SESSION['user']['role'] === 'owner';
}

function wajib_login() {
    if (!sudah_login()) {
        header('Location: ' . url_dasar() . '/login.php');
        exit;
    }
}

function wajib_owner() {
    wajib_login();
    if (!adalah_owner()) {
        header('Location: ' . url_dasar() . '/index.php?err=' . urlencode('Akses ditolak. Fitur ini hanya untuk owner.'));
        exit;
    }
}

if (empty($halamanPublik)) {
    wajib_login();
}
