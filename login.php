<?php
$halamanPublik = true;
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

if (sudah_login()) {
    header('Location: index.php');
    exit;
}

function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

$flash = $_SESSION['flash_login'] ?? [];
unset($_SESSION['flash_login']);
$msg = $flash['msg'] ?? '';
$error = $flash['error'] ?? '';
$username = $flash['username'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = (string)($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $res = @pg_query_params($conn, "SELECT id_user, username, password_hash, nama, role, id_employee FROM app_user WHERE username = $1", [$username]);
        if ($res === false) {
            $error = 'Tabel app_user belum ada. Jalankan database/auth_sinkron.sql di DBeaver terlebih dahulu.';
        } else {
            $u = pg_fetch_assoc($res);
            if ($u && password_verify($password, $u['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id'          => (int)$u['id_user'],
                    'username'    => $u['username'],
                    'nama'        => $u['nama'],
                    'role'        => $u['role'],
                    'id_employee' => $u['id_employee'] !== null ? (int)$u['id_employee'] : null,
                ];
                header('Location: index.php');
                exit;
            }
            $error = 'Username atau password salah.';
        }
    }
    $_SESSION['flash_login'] = ['error' => $error, 'username' => $username];
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Sarang Dimsum</title>
    <link rel="stylesheet" href="layout/style.css">
</head>
<body class="login-page">
<div class="login-box">
    <div class="login-brand">Sarang Dimsum</div>
    <p class="sub">Masuk sebagai owner atau karyawan</p>
    <?php if ($msg): ?><div class="flash ok"><?= h($msg) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="flash err"><?= h($error) ?></div><?php endif; ?>
    <form class="f" method="post" autocomplete="off">
        <label for="username">Username</label>
        <input type="text" name="username" id="username" value="<?= h($username) ?>" autofocus>
        <label for="password">Password</label>
        <input type="password" name="password" id="password">
        <div class="form-actions">
            <button type="submit" class="btn" style="width:100%;padding:9px">Masuk</button>
        </div>
    </form>
</div>
</body>
</html>
