**CRUD — MARVEL (PHP Native + MySQL)**

# 🦸‍♂️ MARVEL CRUD — PHP Native + MySQL

Proyek ini adalah aplikasi **CRUD (Create, Read, Update, Delete)** sederhana dengan **tema Marvel**, dibuat menggunakan **PHP Native**, **MySQL**, dan **HTML/CSS** tanpa framework.  
Cocok untuk latihan dasar CRUD, koneksi database, dan styling web dengan tema superhero Marvel.

---

## 🚀 Fitur Utama
- 🔍 **Cari Karakter** berdasarkan nama atau alias  
- 📋 **Tampilkan Daftar** karakter lengkap  
- ➕ **Tambah Data** karakter baru  
- ✏️ **Edit Data** karakter yang sudah ada  
- ❌ **Hapus Data** karakter  
- 🖼️ **Upload Gambar** karakter (opsional)  
- 📆 **Pagination** agar tampilan rapi  
- 🎨 **Tema Marvel Style** — dominan merah & hitam

---

## 🧱 Struktur Folder

```

marvel-crud/
│
├── inc/
│   ├── db.php          → File koneksi ke database (MySQL)
│   ├── helpers.php     → Fungsi bantu (escape HTML, flash message, dll)
│
├── css/
│   └── style.css       → File tampilan tema Marvel
│
├── uploads/            → Folder tempat menyimpan gambar karakter
│
├── index.php           → Halaman utama (list & search karakter)
├── create.php          → Tambah karakter baru
├── edit.php            → Ubah karakter
├── delete.php          → Hapus karakter
├── detail.php          → Detail karakter
│
└── README.md           → Dokumentasi proyek

````

---

## 🗄️ Struktur Database (MySQL)

Nama database: **`marvel_db`**

Tabel: **`characters`**

```sql
CREATE TABLE characters (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  alias VARCHAR(150),
  origin VARCHAR(150),
  power TEXT,
  image VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
);
````

Contoh data awal:

```sql
INSERT INTO characters (name, alias, origin, power) VALUES
('Tony Stark', 'Iron Man', 'New York, USA', 'Armor suit, genius-level intellect, advanced weapons'),
('Steve Rogers', 'Captain America', 'Brooklyn, USA', 'Super soldier serum, enhanced strength, leadership'),
('Thor Odinson', 'Thor', 'Asgard', 'God of Thunder, lightning control, wields Mjolnir hammer'),
('Natasha Romanoff', 'Black Widow', 'Russia', 'Expert combatant, espionage, agility, martial arts'),
('Bruce Banner', 'Hulk', 'Dayton, Ohio, USA', 'Superhuman strength, regeneration, transforms into Hulk when angry');
```

---

## ⚙️ Cara Menjalankan

### 1️⃣ Jalankan Server XAMPP

* Aktifkan **Apache** dan **MySQL** di XAMPP Control Panel.

### 2️⃣ Buat Database di phpMyAdmin atau MySQL Workbench

* Buat database baru bernama `marvel_db`
* Jalankan SQL di atas untuk membuat tabel dan contoh data.

### 3️⃣ Simpan Folder Project

Letakkan folder `marvel-crud` di:

```
C:\xampp\htdocs\
```

### 4️⃣ Buka di Browser

Akses:

```
http://localhost/marvel-crud/
```

---

## 💾 Konfigurasi Database (`inc/db.php`)

Pastikan file `inc/db.php` berisi pengaturan sesuai MySQL kamu:

```php
$DB_HOST = '127.0.0.1';
$DB_PORT = '3306';
$DB_NAME = 'marvel_db';
$DB_USER = 'root';
$DB_PASS = ''; // isi jika MySQL kamu pakai password
```

---

## 🎨 Tema Marvel

Tampilan menggunakan kombinasi warna:

* Merah (`#c10000`)
* Hitam (`#111`)
* Aksen abu (`#1b1b1b`)

Dengan gaya modern seperti Marvel Studios intro — minimalis, bold, dan kontras.

---

## 🧑‍💻 Pengembang

**Renaya Putri Alika**
📚 Tugas Proyek CRUD — Tema Marvel
🗓️ 2025

---

## 🛠️ Teknologi yang Digunakan

| Teknologi    | Fungsi                     |
| ------------ | -------------------------- |
| PHP 8+       | Logika backend CRUD        |
| MySQL        | Penyimpanan data karakter  |
| HTML5 & CSS3 | Tampilan antarmuka         |
| XAMPP        | Server lokal               |
| PDO          | Koneksi database yang aman |

---

## 🦸‍♀️ Preview

Tampilan daftar karakter Marvel:
<img width="1874" height="894" alt="image" src="https://github.com/user-attachments/assets/97284134-43c1-468c-9e73-9a62e96548ec" />

---

> “The hero’s journey always begins with one line of code.”
> — Tony Stark (probably)

```

---

## 💡 Penjelasan

- Format sudah **Markdown GitHub-friendly**.
- Kamu bisa ubah nama developer, tahun, atau tambahkan badge GitHub (misal: “Built with PHP”).
- Sudah mencakup:
  - Cara instalasi
  - Struktur file
  - Struktur database
  - Konfigurasi koneksi
  - Preview Marvel style  
