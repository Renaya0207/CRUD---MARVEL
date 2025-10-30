<?php
require __DIR__ . '/inc/helpers.php';
$token = csrf_token(); // token CSRF untuk keamanan form
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Tambah Karakter — Marvel CRUD</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <!-- Header -->
  <div class="header">
    <div class="logo">MARVEL</div>
    <div class="subtitle">Tambah Karakter Baru</div>
  </div>

  <div class="container">
    <div class="card">
      <h3>Tambah Karakter</h3>

      <?php if ($err = get_flash('error')): ?>
        <div style="margin-top:10px;padding:10px;border-radius:6px;background:#3b0000;color:#ffbaba">
          <?= e($err) ?>
        </div>
      <?php endif; ?>

      <form action="store.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e($token) ?>">

        <div class="form-row">
          <label>Nama</label>
          <input type="text" name="name" placeholder="Contoh: Tony Stark" required>
        </div>

        <div class="form-row">
          <label>Alias</label>
          <input type="text" name="alias" placeholder="Contoh: Iron Man">
        </div>

        <div class="form-row">
          <label>Asal</label>
          <input type="text" name="origin" placeholder="Contoh: New York, USA">
        </div>

        <div class="form-row">
          <label>Kekuatan</label>
          <textarea name="power" rows="4" placeholder="Contoh: Armor suit, teknologi canggih, kecerdasan tinggi"></textarea>
        </div>

        <div class="form-row">
          <label>Gambar (jpg/png/gif, max 2MB)</label>
          <input type="file" name="image" accept="image/*">
        </div>

        <div class="form-actions">
          <button class="btn btn-primary" type="submit">Simpan</button>
          <a class="btn" href="index.php">Batal</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
