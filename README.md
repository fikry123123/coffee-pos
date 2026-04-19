# ☕ Coffee POS - Sistem Kasir Kafe

Aplikasi web untuk mengelola transaksi kafe. Built with PHP, MySQL, dan JavaScript.

## ⚙️ Requirement

- Apache (XAMPP/WAMP/Laragon)
- PHP 7.4+
- MySQL 5.7+

## 🚀 Instalasi

### 1. Copy Project
```bash
# Copy folder ke htdocs
c:\xampp\htdocs\coffee-pos
```

### 2. Import Database
**Opsi A - phpMyAdmin:**
- Buka `http://localhost/phpmyadmin`
- Klik **Import**
- Pilih file `database.sql`
- Klik **Go**

**Opsi B - Command Line:**
```bash
mysql -u root < database.sql
```

### 3. Verifikasi `config.php`
```php
$host = 'localhost';
$db   = 'coffee_shop';
$user = 'root';
$pass = '';  // Sesuaikan dengan MySQL Anda
```

### 4. Buka Aplikasi
```
http://localhost/coffee-pos
```

## 📂 Struktur File

| File | Fungsi |
|------|--------|
| `index.php` | Halaman kasir/POS |
| `menu.php` | Manajemen menu |
| `riwayat.php` | Laporan transaksi |
| `dashboard.php` | Dashboard statistik |
| `database.sql` | Script database |
| `config.php` | Konfigurasi MySQL |

## 📋 Fitur

- ✅ Sistem Kasir dengan filter kategori (Kopi, Non-Kopi, Snack)
- ✅ Manajemen Menu & Upload Gambar
- ✅ Riwayat Transaksi Lengkap
- ✅ Cetak Struk Otomatis
- ✅ Dashboard Penjualan

## 💾 Cara Copy Project (Backup & Restore)

### Backup ke Komputer Lain

**Opsi 1 - ZIP (Paling Mudah):**
```bash
# Windows - Klik kanan folder coffee-pos
# Send to > Compressed (zipped) folder
```

**Opsi 2 - Command Line:**
```powershell
cd c:\xampp\htdocs
Compress-Archive -Path 'coffee-pos' -DestinationPath 'coffee-pos-backup.zip'
```

### Restore di Komputer Baru

1. Extract file `.zip` ke `c:\xampp\htdocs\`
2. Import `database.sql` via phpMyAdmin
3. Update credential di `config.php` (jika berbeda)
4. Akses: `http://localhost/coffee-pos`

## 🔧 Troubleshooting

| Masalah | Solusi |
|---------|--------|
| **Koneksi gagal** | Pastikan MySQL running, cek `config.php` |
| **Database not found** | Import `database.sql` ke MySQL |
| **Gambar tidak muncul** | Pastikan folder `uploads/` ada dan writable |

## 📝 Catatan

- Timezone sudah di-set ke **Asia/Jakarta** di `config.php`
- Folder `uploads/` untuk gambar menu
- Backup database secara berkala
- Untuk production, tambahkan authentication & ganti password database

---

**Selamat menggunakan! ☕**
