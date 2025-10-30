<?php
/**
 * File: inc/db.php
 * Fungsi: Menyambungkan PHP (XAMPP) ke database MySQL (Workbench)
 * ---------------------------------------------------------------
 * Pastikan kamu ubah konfigurasi sesuai setting di MySQL Workbench.
 */

// ======== KONFIGURASI DATABASE =========
$DB_HOST = '127.0.0.1';   // alamat server MySQL kamu (biasanya 127.0.0.1)
$DB_PORT = '3306';        // port MySQL (default Workbench biasanya 3306)
$DB_NAME = 'marvel_db';   // nama database yang kamu buat di Workbench
$DB_USER = 'root';        // username MySQL kamu (default: root)
$DB_PASS = '';            // password MySQL kamu (isi kalau kamu pakai password)
$DB_CHAR = 'utf8mb4';     // charset biar dukung emoji dan bahasa asing

// ======== MEMBUAT KONEKSI PDO =========
$dsn = "mysql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_NAME;charset=$DB_CHAR";

// Opsi koneksi PDO
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,     // error dalam bentuk Exception
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // hasil query dalam array asosiatif
    PDO::ATTR_EMULATE_PREPARES => false,              // prepared statement asli (lebih aman)
];

try {
    // Coba koneksi
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    // Kalau gagal konek, tampilkan pesan aman
    http_response_code(500);
    echo "<h2 style='color:red'>⚠️ Koneksi ke database gagal!</h2>";
    echo "<p>Pastikan:</p>";
    echo "<ul>
            <li>MySQL Workbench sedang <b>Running</b></li>
            <li>Database <code>$DB_NAME</code> sudah dibuat</li>
            <li>Port, user, dan password sesuai</li>
          </ul>";
    echo "<p><b>Error detail:</b> " . htmlspecialchars($e->getMessage()) . "</p>";
    exit;
}
?>
