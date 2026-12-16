<?php
require 'auth.php';

if (sudah_login()) {
    header('Location: index.php');
    exit;
}

$error    = '';
$username = '';
$pesan    = $_SESSION['pesan_login'] ?? ($_GET['pesan'] ?? '');
unset($_SESSION['pesan_login']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $username = strtolower(trim($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    // Pembatasan percobaan: 5 kali gagal -> tunggu 60 detik
    $kunci = $_SESSION['kunci_sampai'] ?? 0;
    if ($kunci > time()) {
        $error = 'Terlalu banyak percobaan. Coba lagi dalam ' . ($kunci - time()) . ' detik.';
    } else {
        $stmt = $db->prepare("SELECT id, nama, password FROM pengguna WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        // Selalu jalankan password_verify agar waktu respons seragam
        $hash = $user['password'] ?? '$2y$10$usesomesillystringforsalt$abcdefghijklmnopqrstuuuuuuuuuuuuuuuuu';
        $cocok = password_verify($password, $hash);

        if ($user && $cocok) {
            if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
                $baru = password_hash($password, PASSWORD_DEFAULT);
                $up = $db->prepare("UPDATE pengguna SET password = ? WHERE id = ?");
                $up->bind_param('si', $baru, $user['id']);
                $up->execute();
            }
            unset($_SESSION['gagal_login'], $_SESSION['kunci_sampai']);
            masuk_sebagai($user);
            header('Location: index.php?pesan=' . urlencode('Selamat datang, ' . $user['nama'] . '.'));
            exit;
        }

        $_SESSION['gagal_login'] = ($_SESSION['gagal_login'] ?? 0) + 1;
        if ($_SESSION['gagal_login'] >= 5) {
            $_SESSION['kunci_sampai'] = time() + 60;
            $_SESSION['gagal_login']  = 0;
        }
        $error = 'Username atau kata sandi salah.';
    }
}
tampil_atas('Masuk');
?>
<div class="panel narrow">
  <h2>Masuk</h2>
  <?php if ($pesan): ?><div class="pesan"><?= e($pesan) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" autocomplete="on">
    <?= csrf_input() ?>
    <label for="username">Username</label>
    <input type="text" id="username" name="username" value="<?= e($username) ?>" autocomplete="username" autofocus>
    <label for="password">Kata sandi</label>
    <input type="password" id="password" name="password" autocomplete="current-password">
    <div class="form-act">
      <button class="btn primary" type="submit">Masuk</button>
      <a class="btn" href="register.php">Daftar akun</a>
    </div>
  </form>
</div>
<?php tampil_bawah(); ?>
