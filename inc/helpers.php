<?php
// inc/helpers.php
// Kumpulan fungsi bantu untuk CRUD Marvel

// Mulai session untuk flash message & CSRF
session_start();

/**
 * e()
 * Mencegah XSS dengan menampilkan teks yang sudah di-escape
 */
function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * set_flash()
 * Simpan pesan sementara ke session (misal: sukses / error)
 */
function set_flash($key, $msg) {
    $_SESSION['flash'][$key] = $msg;
}

/**
 * get_flash()
 * Ambil pesan dari session, lalu hapus agar tidak muncul dua kali
 */
function get_flash($key) {
    if (!isset($_SESSION['flash'][$key])) return null;
    $v = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);
    return $v;
}

/**
 * csrf_token()
 * Buat token acak untuk mencegah serangan CSRF
 */
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['csrf_token'];
}

/**
 * csrf_validate()
 * Validasi token CSRF dari form
 */
function csrf_validate($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * handle_image_upload()
 * Proses upload gambar (jpg/png/gif, max 2MB)
 * - Validasi tipe file
 * - Simpan ke folder uploads/
 * - Kembalikan nama file baru
 */
function handle_image_upload($file) {
    if (empty($file) || $file['error'] === UPLOAD_ERR_NO_FILE) return null;

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Gagal mengunggah file.');
    }

    // Validasi ukuran file (maks. 2MB)
    if ($file['size'] > 2 * 1024 * 1024) {
        throw new Exception('Ukuran gambar maksimal 2MB.');
    }

    // Validasi MIME type
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif'
    ];

    if (!array_key_exists($mime, $allowed)) {
        throw new Exception('Tipe gambar tidak diperbolehkan (hanya jpg/png/gif).');
    }

    // Generate nama unik
    $ext = $allowed[$mime];
    $baseName = bin2hex(random_bytes(8));
    $filename = $baseName . '.' . $ext;

    // Pastikan folder uploads ada
    $destDir = __DIR__ . '/../uploads';
    if (!is_dir($destDir)) {
        mkdir($destDir, 0755, true);
    }

    $dest = $destDir . '/' . $filename;

    // Pindahkan file ke folder uploads
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new Exception('Gagal menyimpan file ke folder uploads.');
    }

    return $filename;
}
