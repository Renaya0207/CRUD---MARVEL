<?php
require __DIR__ . '/inc/db.php';
require __DIR__ . '/inc/helpers.php';

// Ambil ID dari URL
$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header('Location: index.php');
    exit;
}

// Ambil data karakter berdasarkan ID
$stmt = $pdo->prepare("SELECT * FROM characters WHERE id = :id");
$stmt->execute([':id' => $id]);
$row = $stmt->fetch();

if (!$row) {
    set_flash('error', 'Data tidak ditemukan.');
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Detail Karakter — <?= e($row['name']) ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <!-- Header -->
  <div class="header">
    <div class="logo">MARVEL</div>
    <div class="subtitle">Detail Karakter</div>
  </div>

  <div class="container">
    <div class="card">
      <div style="display:flex;gap:20px;align-items:flex-start;flex-wrap:wrap">
        <div style="min-width:200px">
          <?php if ($row['image']): ?>
            <img src="uploads/<?= e($row['image']) ?>" alt="<?= e($row['name']) ?>" style="width:220px;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,0.6)">
          <?php else: ?>
            <div class="small">- Tidak ada gambar -</div>
          <?php endif; ?>
        </div>

        <div>
          <h2 style="margin-bottom:6px">
            <?= e($row['name']) ?> 
            <?php if ($row['alias']): ?>
              <span class="small">(<?= e($row['alias']) ?>)</span>
            <?php endif; ?>
          </h2>

          <p><strong>Asal:</strong> <?= e($row['origin']) ?: '-' ?></p>
          <p><strong>Kekuatan:</strong><br><?= nl2br(e($row['power'] ?: '-')) ?></p>
          <p class="small">Dibuat: <?= e($row['created_at']) ?></p>

          <div style="margin-top:16px;display:flex;gap:8px;flex-wrap:wrap">
            <a class="btn" href="edit.php?id=<?= e($row['id']) ?>">Edit</a>
            <a class="btn btn-danger" href="delete.php?id=<?= e($row['id']) ?>" onclick="return confirm('Yakin ingin menghapus karakter ini?')">Hapus</a>
            <a class="btn btn-ghost" href="index.php">Kembali</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
