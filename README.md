# Website Penjualan -- PHP Native

## 📌 Deskripsi Proyek

Website ini adalah aplikasi penjualan sederhana yang dibangun
menggunakan **PHP Native** tanpa framework. Aplikasi ini dirancang untuk
menampilkan daftar produk, mengelola data penjualan, dan menyediakan
halaman dashboard untuk admin.

Proyek ini cocok untuk: - Tugas sekolah / kuliah - Sistem penjualan
sederhana - Belajar dasar CRUD PHP tanpa framework

## ✨ Fitur Utama

### 👨‍💻 Admin

-   Login & Logout
-   CRUD Produk (Create, Read, Update, Delete)
-   CRUD Data Penjualan
-   Upload foto produk
-   Dashboard ringkasan penjualan

### 👤 User

-   Melihat daftar produk
-   Melihat detail produk
-   Menambahkan produk ke keranjang
-   Melakukan checkout sederhana

## 🧰 Teknologi yang Digunakan

-   PHP Native (Tanpa Framework)
-   MySQL
-   HTML5, CSS3, JavaScript
-   Bootstrap (opsional)
-   PHPMailer (opsional)

## 📁 Struktur Folder

    /public
        index.php
    /app
        controllers/
        models/
        views/
    /config
        database.php
    /uploads
    /vendor

## ⚙️ Cara Install & Menjalankan

### 1. Clone atau Download Project

    git clone https://github.com/username/nama-project.git

### 2. Siapkan Database

1.  Buat database di phpMyAdmin
2.  Import file `database.sql`

### 3. Konfigurasi Koneksi Database

Edit file:

    /config/database.php

``` php
$hostname = "localhost";
$username = "root";
$password = "";
$database = "penjualan_db";
```

### 4. Jalankan Server

Jika menggunakan PHP built-in:

    php -S localhost:8000 -t public

Jika XAMPP:

    http://localhost/nama-project/public

## 🧪 Cara Menggunakan

### 🔑 Login Admin

Akses:

    http://localhost/nama-project/login

Admin dapat mengelola produk & penjualan.

### 👤 User

User dapat melihat produk, detail, keranjang, dan checkout.

## 🙌 Kontribusi

Pull request dipersilakan. Bug dapat diajukan di Issues.

## 📄 Lisensi

Project ini bebas digunakan untuk pembelajaran.
