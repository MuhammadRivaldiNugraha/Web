<?php
require_once 'koneksi.php';

const BATAS_IDLE = 1800; // sesi berakhir setelah 30 menit tidak aktif

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Sesi kedaluwarsa jika terlalu lama tidak aktif
if (isset($_SESSION['aktif_terakhir']) && time() - $_SESSION['aktif_terakhir'] > BATAS_IDLE) {
    $_SESSION = [];
    session_destroy();
    session_start();
    $_SESSION['pesan_login'] = 'Sesi berakhir, silakan masuk kembali.';
}
$_SESSION['aktif_terakhir'] = time();

function sudah_login()
{
    return !empty($_SESSION['pengguna_id']);
}

function wajib_login()
{
    if (!sudah_login()) {
        header('Location: login.php');
        exit;
    }
}

function masuk_sebagai(array $pengguna)
{
    session_regenerate_id(true); // cegah session fixation
    $_SESSION['pengguna_id']   = (int) $pengguna['id'];
    $_SESSION['pengguna_nama'] = $pengguna['nama'];
    $_SESSION['csrf']          = bin2hex(random_bytes(32));
}

function keluar()
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_input()
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_cek()
{
    $kirim = $_POST['csrf'] ?? '';
    if (!is_string($kirim) || !hash_equals(csrf_token(), $kirim)) {
        http_response_code(419);
        exit('Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}
