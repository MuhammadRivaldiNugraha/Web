<?php
// READ: menampilkan semua buku (dengan pencarian)
require 'auth.php';
wajib_login();

$q = trim($_GET['q'] ?? '');
$cari = '%' . $q . '%';
$stmt = $db->prepare("SELECT * FROM koleksi WHERE judul LIKE ? OR penulis LIKE ? ORDER BY id DESC");
$stmt->bind_param('ss', $cari, $cari);
$stmt->execute();
$hasil = $stmt->get_result();

$ringkas = $db->query("SELECT COUNT(*) AS judul, COALESCE(SUM(stok),0) AS total, COALESCE(SUM(stok=0),0) AS habis FROM koleksi")->fetch_assoc();

tampil_atas('Daftar Buku');
?>
<?php if (!empty($_GET['pesan'])): ?>
  <div class="pesan"><?= e($_GET['pesan']) ?></div>
<?php endif; ?>

<div class="stats">
  <div class="stat"><b><?= $ringkas['judul'] ?></b><span>Judul buku</span></div>
  <div class="stat"><b><?= $ringkas['total'] ?></b><span>Total eksemplar</span></div>
  <div class="stat"><b><?= $ringkas['habis'] ?></b><span>Stok habis</span></div>
</div>

<div class="panel">
  <h2>Daftar buku</h2>
  <form class="bar" method="get">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari judul atau penulis">
    <button class="btn" type="submit">Cari</button>
    <a class="btn primary" href="tambah.php">Tambah buku</a>
  </form>

  <div class="tablebox">
  <table>
    <thead><tr><th>Buku</th><th>Edisi</th><th>Stok</th><th></th></tr></thead>
    <tbody>
    <?php if ($hasil->num_rows === 0): ?>
      <tr><td colspan="4" class="empty">Belum ada buku yang cocok.</td></tr>
    <?php endif; ?>
    <?php while ($b = $hasil->fetch_assoc()): ?>
      <tr>
        <td><strong><?= e($b['judul']) ?></strong><div class="sub"><?= e($b['penulis']) ?></div></td>
        <td><?= e($b['edisi'] ?: '-') ?></td>
        <td>
          <?= (int)$b['stok'] ?>
          <?php if ($b['stok'] == 0): ?><div class="low">Stok habis</div>
          <?php elseif ($b['stok'] <= 2): ?><div class="low">Stok menipis</div><?php endif; ?>
        </td>
        <td>
          <div class="acts">
            <a class="btn sm" href="edit.php?id=<?= $b['id'] ?>">Ubah</a>
            <form method="post" action="hapus.php" onsubmit="return confirm('Hapus buku ini?');">
              <?= csrf_input() ?>
              <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
              <button class="btn sm danger" type="submit">Hapus</button>
            </form>
          </div>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
  </div>
</div>
<?php tampil_bawah(); ?>
