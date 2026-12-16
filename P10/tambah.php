<?php
require 'auth.php';
wajib_login();

$error = '';
$judul = $penulis = $edisi = '';
$stok = 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $judul   = trim($_POST['judul'] ?? '');
    $penulis = trim($_POST['penulis'] ?? '');
    $edisi   = trim($_POST['edisi'] ?? '');
    $stok    = (int)($_POST['stok'] ?? 0);

    if ($judul === '' || $penulis === '') {
        $error = 'Judul dan penulis wajib diisi.';
    } elseif ($stok < 0) {
        $error = 'Stok tidak boleh kurang dari 0.';
    } else {
        $stmt = $db->prepare("INSERT INTO koleksi (judul, penulis, edisi, stok) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('sssi', $judul, $penulis, $edisi, $stok);
        $stmt->execute();
        header('Location: index.php?pesan=' . urlencode('Buku berhasil ditambahkan.'));
        exit;
    }
}
tampil_atas('Tambah Buku');
?>
<div class="panel">
  <h2>Tambah buku</h2>
  <?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <?= csrf_input() ?>
    <label for="judul">Judul</label>
    <input type="text" id="judul" name="judul" value="<?= e($judul) ?>">
    <label for="penulis">Penulis</label>
    <input type="text" id="penulis" name="penulis" value="<?= e($penulis) ?>">
    <label for="edisi">Edisi</label>
    <input type="text" id="edisi" name="edisi" value="<?= e($edisi) ?>" placeholder="Cetakan ke-1">
    <label for="stok">Stok</label>
    <input type="number" id="stok" name="stok" min="0" value="<?= (int)$stok ?>">
    <div class="form-act">
      <button class="btn primary" type="submit">Simpan buku</button>
      <a class="btn" href="index.php">Batal</a>
    </div>
  </form>
</div>
<?php tampil_bawah(); ?>
