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
git clone https://github.com/username/pos-smartcell.git
cd pos-smartcell
```

### 2️⃣ Pindahkan ke Web Server

* XAMPP → `htdocs`
* Laragon → `www`

---

### 3️⃣ Buat Database

Buat database baru di phpMyAdmin:

```
smartcell_pos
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
'database' => 'smartcell_pos',
```

---

### 5️⃣ Set Base URL

Edit:

```
application/config/config.php
```

```php
$config['base_url'] = 'http://localhost/pos-smartcell/';
```

---

### 6️⃣ Jalankan Aplikasi

Buka di browser:

```
http://localhost/pos-smartcell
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
/docs/dashboard.png
/docs/transaksi.png
```

---

## 🚀 Roadmap (Opsional)

* [ ] Export laporan ke Excel
* [ ] Dashboard grafik penjualan
* [ ] Multi-cabang
* [ ] PWA / Mobile support

---

## 🤝 Kontribusi

Pull request dan masukan sangat terbuka.

1. Fork repo
2. Buat branch fitur
3. Commit perubahan
4. Open Pull Request

---

## 📄 Lisensi

Project ini dibuat untuk kebutuhan pembelajaran dan pengembangan internal.

---

## 👨‍💻 Author

**SmartCell Developer**
Jika project ini bermanfaat, jangan lupa ⭐ repo ini ya!
