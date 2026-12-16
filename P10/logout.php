<?php
require 'auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    keluar();
    session_start();
    $_SESSION['pesan_login'] = 'Anda sudah keluar.';
    header('Location: login.php');
} else {
    header('Location: index.php');
}
exit;
