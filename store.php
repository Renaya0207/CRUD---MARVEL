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

    // Ambil dan sanitasi input
    $name   = trim($_POST['name'] ?? '');
    $alias  = trim($_POST['alias'] ?? '');
    $origin = trim($_POST['origin'] ?? '');
    $power  = trim($_POST['power'] ?? '');

    // Validasi wajib isi
    if ($name === '') throw new Exception('Nama karakter wajib diisi.');

    // Proses upload gambar (opsional)
    $imageName = null;
    if (!empty($_FILES['image'])) {
        $imageName = handle_image_upload($_FILES['image']); // fungsi dari helpers.php
    }

    // Simpan ke database
    $stmt = $pdo->prepare("INSERT INTO characters (name, alias, origin, power, image) VALUES (:name, :alias, :origin, :power, :image)");
    $stmt->execute([
        ':name'   => $name,
        ':alias'  => $alias,
        ':origin' => $origin,
        ':power'  => $power,
        ':image'  => $imageName
    ]);

    // Pesan sukses
    set_flash('success', 'Karakter berhasil ditambahkan!');
    header('Location: index.php');
    exit;

} catch (Exception $e) {
    // Tangkap error dan kirim pesan ke form
    set_flash('error', $e->getMessage());
    header('Location: create.php');
    exit;
}
