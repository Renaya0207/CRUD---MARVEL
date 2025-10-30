<?php
require __DIR__ . '/inc/db.php';
require __DIR__ . '/inc/helpers.php';

// Ambil parameter pencarian & halaman
$q = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 5;
$offset = ($page - 1) * $perPage;

// Hitung total data
if ($q !== '') {
    // gunakan dua nama parameter (:q1 dan :q2) agar tidak menimbulkan error pada beberapa driver PDO
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM characters WHERE name LIKE :q1 OR alias LIKE :q2");
    $countStmt->execute([
        ':q1' => "%$q%",
        ':q2' => "%$q%"
    ]);
} else {
    $countStmt = $pdo->query("SELECT COUNT(*) FROM characters");
}
$total = (int)$countStmt->fetchColumn();
$pages = max(1, ceil($total / $perPage));

// Ambil data karakter (dengan pencarian & pagination)
if ($q !== '') {
    $stmt = $pdo->prepare("SELECT * FROM characters WHERE name LIKE :q1 OR alias LIKE :q2 ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':q1', "%$q%", PDO::PARAM_STR);
    $stmt->bindValue(':q2', "%$q%", PDO::PARAM_STR);
    $stmt->bindValue(':limit', (int)$perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $stmt->execute();
} else {
    $stmt = $pdo->prepare("SELECT * FROM characters ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':limit', (int)$perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $stmt->execute();
}
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Marvel CRUD — Daftar Karakter</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <!-- Header -->
  <div class="header">
    <div class="logo">MARVEL</div>
    <div class="subtitle">CRUD Karakter — Tema Marvel</div>
  </div>

  <div class="container">
    <div class="card">
      <div style="display:flex;justify-content:space-between;align-items:center">
        <h3>Daftar Karakter</h3>
        <div>
          <a class="btn btn-primary" href="create.php">+ Tambah Karakter</a>
        </div>
      </div>

      <!-- Flash message -->
      <?php if ($msg = get_flash('success')): ?>
        <div style="margin-top:10px;padding:10px;border-radius:6px;background:#07311a;color:#bff0cf">
          <?= e($msg) ?>
        </div>
      <?php endif; ?>
      <?php if ($err = get_flash('error')): ?>
        <div style="margin-top:10px;padding:10px;border-radius:6px;background:#3b0000;color:#ffbaba">
          <?= e($err) ?>
        </div>
      <?php endif; ?>

      <!-- Form pencarian -->
      <form method="get" style="margin-top:12px;display:flex;gap:8px">
        <input type="text" name="q" placeholder="Cari nama atau alias..." value="<?= e($q) ?>">
        <button class="btn" type="submit">Cari</button>
        <a class="btn btn-ghost" href="index.php">Reset</a>
      </form>

      <!-- Tabel data -->
      <table class="table">
        <thead>
          <tr>
            <th>#</th>
            <th>Gambar</th>
            <th>Nama / Alias</th>
            <th>Asal</th>
            <th>Dibuat</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php if (count($rows) === 0): ?>
          <tr><td colspan="6" class="small">Tidak ada data.</td></tr>
        <?php else: foreach ($rows as $i => $r): ?>
          <tr>
            <td><?= e($offset + $i + 1) ?></td>
            <td>
              <?php if ($r['image']): ?>
                <img class="thumb" src="uploads/<?= e($r['image']) ?>" alt="">
              <?php else: ?>
                <div class="small">-no image-</div>
              <?php endif; ?>
            </td>
            <td>
              <strong><?= e($r['name']) ?></strong><br>
              <span class="small"><?= e($r['alias']) ?></span>
            </td>
            <td><?= e($r['origin']) ?></td>
            <td class="small"><?= e($r['created_at']) ?></td>
            <td>
              <a class="btn" href="detail.php?id=<?= e($r['id']) ?>">Detail</a>
              <a class="btn" href="edit.php?id=<?= e($r['id']) ?>">Edit</a>
              <a class="btn btn-danger" href="delete.php?id=<?= e($r['id']) ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>

      <!-- Pagination -->
      <div class="pagination">
        <?php if ($page > 1): ?>
          <a href="?<?= http_build_query(['q' => $q, 'page' => $page - 1]) ?>">&laquo; Prev</a>
        <?php endif; ?>

        <?php for ($p = 1; $p <= $pages; $p++): ?>
          <?php if ($p == $page): ?>
            <span class="current"><?= $p ?></span>
          <?php else: ?>
            <a href="?<?= http_build_query(['q' => $q, 'page' => $p]) ?>"><?= $p ?></a>
          <?php endif; ?>
        <?php endfor; ?>

        <?php if ($page < $pages): ?>
          <a href="?<?= http_build_query(['q' => $q, 'page' => $page + 1]) ?>">Next &raquo;</a>
        <?php endif; ?>
      </div>

    </div>
  </div>
</body>
</html>
