<?php
require __DIR__ . '/inc/db.php';
require __DIR__ . '/inc/helpers.php';

try {
    // Ambil ID dari URL
    $id = (int)($_GET['id'] ?? 0);
    if (!$id) {
        set_flash('error', 'ID tidak valid.');
        header('Location: index.php');
        exit;
    }

    // Ambil data gambar dulu (untuk dihapus nanti)
    $stmt = $pdo->prepare("SELECT image FROM characters WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();

    if (!$row) {
        set_flash('error', 'Data tidak ditemukan.');
        header('Location: index.php');
        exit;
    }

    // Hapus data dari database
    $stmt = $pdo->prepare("DELETE FROM characters WHERE id = :id");
    $stmt->execute([':id' => $id]);

    // Jika ada gambar, hapus juga dari folder uploads
    if ($row['image'] && file_exists(__DIR__ . '/uploads/' . $row['image'])) {
        @unlink(__DIR__ . '/uploads/' . $row['image']);
    }

    set_flash('success', 'Karakter berhasil dihapus.');
    header('Location: index.php');
    exit;

} catch (Exception $e) {
    set_flash('error', 'Gagal menghapus: ' . $e->getMessage());
    header('Location: index.php');
    exit;
}
