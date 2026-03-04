# 📱 POS SmartCell

![CI3](https://img.shields.io/badge/CodeIgniter-3.x-red?logo=codeigniter)
![PHP](https://img.shields.io/badge/PHP-7.x-blue?logo=php)
![MySQL](https://img.shields.io/badge/MySQL-Database-orange?logo=mysql)
![Status](https://img.shields.io/badge/status-active-success)

**POS SmartCell** adalah aplikasi **Point of Sale (POS) berbasis web** yang dibuat untuk membantu operasional toko gadget seperti penjualan handphone dan aksesoris.
Sistem ini dibangun menggunakan **CodeIgniter 3** dengan tujuan menghadirkan proses transaksi yang cepat, pencatatan rapi, dan laporan penjualan yang akurat.

---

## ✨ Fitur Utama

* 🔐 Login & Manajemen Hak Akses
* 📦 Manajemen Produk (HP & Aksesoris)
* 🧾 Transaksi Penjualan
* 👥 Manajemen Pelanggan
* 🏷️ Manajemen Kategori
* 📊 Laporan Penjualan
* 💰 Rekap Pendapatan
* 🖨️ Cetak Struk

---

## 🧰 Tech Stack

* **Backend:** CodeIgniter 3
* **Frontend:** HTML, CSS, JavaScript, Bootstrap
* **Database:** MySQL / MariaDB
* **Web Server:** Apache (XAMPP / Laragon)

---

## ⚙️ Instalasi

### 1️⃣ Clone Repository

```bash
git clone https://github.com/AgiteElhan/SmartCell.git
cd SmartCell
```

### 2️⃣ Pindahkan ke Web Server

* XAMPP → `htdocs`
* Laragon → `www`

---

### 3️⃣ Buat Database

Buat database baru di phpMyAdmin:

```
smartcell
```

Import file `.sql` yang tersedia di folder project.

---

### 4️⃣ Konfigurasi Database

Edit:

```
application/config/database.php
```

```php
'hostname' => 'localhost',
'username' => 'root',
'password' => '',
'database' => 'smartcell',
```

---

### 5️⃣ Set Base URL

Edit:

```
application/config/config.php
```

```php
$config['base_url'] = 'http://localhost/smartcell/';
```

---

### 6️⃣ Jalankan Aplikasi

Buka di browser:

```
http://localhost/smartcell
```

---

## 🔑 Akun Default

| Role  | Username | Password |
| ----- | -------- | -------- |
| Admin | admin    | admin123 |

> ⚠️ Disarankan segera mengganti password setelah login.

---

## 📂 Struktur Project

```
pos-smartcell/
├── application/
│   ├── controllers/
│   ├── models/
│   └── views/
├── assets/
└── database/
```

---

## 📸 Preview

> Tambahkan screenshot aplikasi di sini agar repo lebih menarik.

Contoh:

```
<img width="1912" height="894" alt="image" src="https://github.com/user-attachments/assets/015a7edf-b304-41c0-9116-72876ffe4e98" />
<img width="1897" height="871" alt="image" src="https://github.com/user-attachments/assets/7f0bb6d7-a723-4b82-86fa-69a666b3e379" />


```


## 📄 Lisensi

Project ini dibuat untuk kebutuhan pembelajaran dan pengembangan internal.

---

## 👨‍💻 Author

**SmartCell Developer**
Jika project ini bermanfaat, jangan lupa ⭐ repo ini ya!
