<?php
require 'koneksi.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM koleksi WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$buku = $stmt->get_result()->fetch_assoc();

if (!$buku) {
    header('Location: index.php?pesan=' . urlencode('Buku tidak ditemukan.'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul   = trim($_POST['judul'] ?? '');
    $penulis = trim($_POST['penulis'] ?? '');
    $edisi   = trim($_POST['edisi'] ?? '');
    $stok    = (int)($_POST['stok'] ?? 0);

    if ($judul === '' || $penulis === '') {
        $error = 'Judul dan penulis wajib diisi.';
    } elseif ($stok < 0) {
        $error = 'Stok tidak boleh kurang dari 0.';
    } else {
        $upd = $db->prepare("UPDATE koleksi SET judul = ?, penulis = ?, edisi = ?, stok = ? WHERE id = ?");
        $upd->bind_param('sssii', $judul, $penulis, $edisi, $stok, $id);
        $upd->execute();
        header('Location: index.php?pesan=' . urlencode('Data buku diperbarui.'));
        exit;
    }
    // Tampilkan kembali isian yang tadi diketik
    $buku['judul']   = $judul;
    $buku['penulis'] = $penulis;
    $buku['edisi']   = $edisi;
    $buku['stok']    = $stok;
}
tampil_atas('Ubah Buku');
?>
<div class="panel">
  <h2>Ubah data buku</h2>
  <?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <input type="hidden" name="id" value="<?= $id ?>">
    <label for="judul">Judul</label>
    <input type="text" id="judul" name="judul" value="<?= e($buku['judul']) ?>">
    <label for="penulis">Penulis</label>
    <input type="text" id="penulis" name="penulis" value="<?= e($buku['penulis']) ?>">
    <label for="edisi">Edisi</label>
    <input type="text" id="edisi" name="edisi" value="<?= e($buku['edisi']) ?>">
    <label for="stok">Stok</label>
    <input type="number" id="stok" name="stok" min="0" value="<?= (int)$buku['stok'] ?>">
    <div class="form-act">
      <button class="btn primary" type="submit">Simpan perubahan</button>
      <a class="btn" href="index.php">Batal</a>
    </div>
  </form>
</div>
<?php tampil_bawah(); ?>