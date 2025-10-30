<?php
require __DIR__ . '/inc/db.php';
require __DIR__ . '/inc/helpers.php';

try {
    // Pastikan metode POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Metode tidak diizinkan.');
    }

    // Validasi token CSRF
    if (!csrf_validate($_POST['csrf_token'] ?? '')) {
        throw new Exception('Token CSRF tidak valid.');
    }

    // Ambil data dari form
    $id     = (int)($_POST['id'] ?? 0);
    $name   = trim($_POST['name'] ?? '');
    $alias  = trim($_POST['alias'] ?? '');
    $origin = trim($_POST['origin'] ?? '');
    $power  = trim($_POST['power'] ?? '');

    if (!$id) throw new Exception('ID tidak valid.');
    if ($name === '') throw new Exception('Nama wajib diisi.');

    // Ambil data lama untuk tahu gambar sebelumnya
    $stmt = $pdo->prepare("SELECT image FROM characters WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $old = $stmt->fetch();
    if (!$old) throw new Exception('Data tidak ditemukan.');

    $imageName = $old['image'];

    // Jika ada upload gambar baru
    if (!empty($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $newImage = handle_image_upload($_FILES['image']); // upload file baru

        // Hapus file lama jika ada
        if ($imageName && file_exists(__DIR__ . '/uploads/' . $imageName)) {
            @unlink(__DIR__ . '/uploads/' . $imageName);
        }
        $imageName = $newImage;
    }

    // Update data ke database
    $stmt = $pdo->prepare("
        UPDATE characters 
        SET name = :name, alias = :alias, origin = :origin, power = :power, image = :image 
        WHERE id = :id
    ");
    $stmt->execute([
        ':name'   => $name,
        ':alias'  => $alias,
        ':origin' => $origin,
        ':power'  => $power,
        ':image'  => $imageName,
        ':id'     => $id
    ]);

    set_flash('success', 'Data karakter berhasil diperbarui!');
    header('Location: index.php');
    exit;

} catch (Exception $e) {
    set_flash('error', $e->getMessage());
    header('Location: edit.php?id=' . intval($_POST['id'] ?? 0));
    exit;
}
