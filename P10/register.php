<?php
require 'auth.php';

if (sudah_login()) {
    header('Location: index.php');
    exit;
}

$error = '';
$nama = $username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $nama      = trim($_POST['nama'] ?? '');
    $username  = strtolower(trim($_POST['username'] ?? ''));
    $password  = (string) ($_POST['password'] ?? '');
    $konfirmasi = (string) ($_POST['konfirmasi'] ?? '');

    if ($nama === '' || $username === '' || $password === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (mb_strlen($nama) > 100) {
        $error = 'Nama maksimal 100 karakter.';
    } elseif (!preg_match('/^[a-z0-9_]{3,30}$/', $username)) {
        $error = 'Username 3–30 karakter: huruf kecil, angka, dan garis bawah (_).';
    } elseif (strlen($password) < 8) {
        $error = 'Kata sandi minimal 8 karakter.';
    } elseif (strlen($password) > 72) {
        $error = 'Kata sandi maksimal 72 karakter.';
    } elseif ($password !== $konfirmasi) {
        $error = 'Konfirmasi kata sandi tidak sama.';
    } else {
        $cek = $db->prepare("SELECT id FROM pengguna WHERE username = ?");
        $cek->bind_param('s', $username);
        $cek->execute();

        if ($cek->get_result()->fetch_assoc()) {
            $error = 'Username sudah dipakai.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            try {
                $ins = $db->prepare("INSERT INTO pengguna (nama, username, password) VALUES (?, ?, ?)");
                $ins->bind_param('sss', $nama, $username, $hash);
                $ins->execute();
                $id = $db->insert_id;
                masuk_sebagai(['id' => $id, 'nama' => $nama]);
                header('Location: index.php?pesan=' . urlencode('Akun berhasil dibuat. Selamat datang, ' . $nama . '.'));
                exit;
            } catch (mysqli_sql_exception $ex) {
                // 1062 = duplikat (balapan antar permintaan)
                $error = $ex->getCode() === 1062 ? 'Username sudah dipakai.' : 'Pendaftaran gagal, coba lagi.';
            }
        }
    }
}
tampil_atas('Daftar');
?>
<div class="panel narrow">
  <h2>Daftar akun</h2>
  <?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" autocomplete="on">
    <?= csrf_input() ?>
    <label for="nama">Nama lengkap</label>
    <input type="text" id="nama" name="nama" value="<?= e($nama) ?>" autocomplete="name" autofocus>
    <label for="username">Username</label>
    <input type="text" id="username" name="username" value="<?= e($username) ?>" autocomplete="username" placeholder="huruf kecil, angka, _">
    <label for="password">Kata sandi</label>
    <input type="password" id="password" name="password" autocomplete="new-password" placeholder="minimal 8 karakter">
    <label for="konfirmasi">Ulangi kata sandi</label>
    <input type="password" id="konfirmasi" name="konfirmasi" autocomplete="new-password">
    <div class="form-act">
      <button class="btn primary" type="submit">Daftar</button>
      <a class="btn" href="login.php">Sudah punya akun</a>
    </div>
  </form>
</div>
<?php tampil_bawah(); ?>
