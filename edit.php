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

$token = csrf_token();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Edit Karakter — Marvel CRUD</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <!-- Header -->
  <div class="header">
    <div class="logo">MARVEL</div>
    <div class="subtitle">Edit Karakter Marvel</div>
  </div>

  <div class="container">
    <div class="card">
      <h3>Edit Data Karakter</h3>

      <?php if ($err = get_flash('error')): ?>
        <div style="margin-top:10px;padding:10px;border-radius:6px;background:#3b0000;color:#ffbaba">
          <?= e($err) ?>
        </div>
      <?php endif; ?>

      <form action="update.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
        <input type="hidden" name="id" value="<?= e($row['id']) ?>">

        <div class="form-row">
          <label>Nama</label>
          <input type="text" name="name" required value="<?= e($row['name']) ?>">
        </div>

        <div class="form-row">
          <label>Alias</label>
          <input type="text" name="alias" value="<?= e($row['alias']) ?>">
        </div>

        <div class="form-row">
          <label>Asal</label>
          <input type="text" name="origin" value="<?= e($row['origin']) ?>">
        </div>

        <div class="form-row">
          <label>Kekuatan</label>
          <textarea name="power" rows="4"><?= e($row['power']) ?></textarea>
        </div>

        <div class="form-row">
          <label>Gambar Saat Ini</label>
          <?php if ($row['image']): ?>
            <img class="thumb" src="uploads/<?= e($row['image']) ?>" alt="">
          <?php else: ?>
            <div class="small">- Tidak ada gambar -</div>
          <?php endif; ?>
        </div>

        <div class="form-row">
          <label>Ganti Gambar (opsional)</label>
          <input type="file" name="image" accept="image/*">
        </div>

        <div class="form-actions">
          <button class="btn btn-primary" type="submit">Update</button>
          <a class="btn" href="index.php">Batal</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
