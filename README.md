# 🎓 Sistem PPDB (Penerimaan Peserta Didik Baru) Online

Sistem informasi berbasis web untuk mengelola proses Penerimaan Peserta Didik Baru (PPDB) secara online, memudahkan calon siswa mendaftar dan admin mengelola seleksi.

![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat&logo=php)
![Livewire](https://img.shields.io/badge/Livewire-3.x-FB70A9?style=flat&logo=livewire)
![Tailwind CSS](https://img.shields.io/badge/Tailwind-3.x-38B2AC?style=flat&logo=tailwind-css)

---

## 📋 Deskripsi Sistem

Sistem PPDB Online adalah aplikasi web yang dirancang untuk mengotomatisasi dan mempermudah proses penerimaan peserta didik baru di sekolah. Sistem ini menyediakan platform digital yang efisien untuk pendaftaran, verifikasi berkas, dan pengumuman hasil seleksi.

### 🎯 Tujuan Sistem

- **Efisiensi**: Mengurangi waktu dan biaya administrasi manual
- **Transparansi**: Memberikan informasi real-time kepada calon siswa
- **Akurasi**: Meminimalkan kesalahan data dengan validasi otomatis
- **Aksesibilitas**: Dapat diakses kapan saja, dimana saja melalui internet

### 👥 Pengguna Sistem

1. **Calon Siswa/Orang Tua** - Mendaftar online, upload berkas, cek pengumuman
2. **Administrator Sekolah** - Mengelola pendaftaran, verifikasi berkas, publikasi hasil

---

## ✨ Fitur Utama

### 🔐 Autentikasi & Otorisasi

- Login/Register dengan validasi email
- Role-based access control (Admin & User)
- Session management yang aman
- Password reset via email

### 📝 Modul Pendaftaran (User)

- **Wizard Pendaftaran Multi-step**:
  1. Data Peserta Didik (biodata lengkap)
  2. Data Periodik (kesehatan, tinggi, berat badan)
  3. Data Orang Tua (Ayah & Ibu)
  4. Data Wali (opsional)
  5. Upload Berkas (Kartu Keluarga, Akta Kelahiran, dll)
  
- **Validasi Real-time**: Setiap field divalidasi sebelum lanjut
- **Progress Tracking**: Indikator langkah pendaftaran
- **Auto-save**: Data tersimpan otomatis
- **Nomor Peserta Otomatis**: Format YYYYXXXX (contoh: 20250001)

### 🎫 Kartu Pendaftaran

- **PDF Download**: Kartu pendaftaran dalam format PDF
- **QR Code**: Kode QR untuk validasi (opsional, memerlukan Imagick)
- **Informasi Lengkap**: Nomor peserta, biodata, jadwal seleksi
- **Professional Layout**: Desain profesional untuk di-print

### 📊 Dashboard User

- **Profil Lengkap**: Lihat semua data yang telah didaftarkan
- **Status Real-time**: Monitoring status verifikasi berkas
- **Smooth Navigation**: Scroll otomatis ke section yang diklik
- **Responsive Design**: Optimal di desktop, tablet, dan mobile
- **Upload Berkas**: Akses cepat untuk upload dokumen

### 🔔 Notifikasi

- **Email Notification**:
  - Konfirmasi pendaftaran berhasil
  - Notifikasi verifikasi berkas
  - Pengumuman hasil seleksi
- **In-app Notification**: Bell icon dengan badge counter
- **Real-time Updates**: Notifikasi langsung di sistem

### 🎓 Pengumuman Hasil Seleksi

- **Cek Pengumuman**: Masukkan nomor peserta atau NISN
- **Status Seleksi**: Diterima / Cadangan / Tidak Diterima
- **Catatan Tambahan**: Keterangan untuk setiap peserta
- **Public Access**: Dapat diakses tanpa login

### 🛠️ Panel Admin

#### 📋 Kelola Pendaftaran

- **Daftar Pendaftaran**: Tabel lengkap semua pendaftar
- **Detail Lengkap**: View semua data + berkas yang diupload
- **Export Data**: Download data dalam format CSV
- **Search & Filter**: Cari berdasarkan nama, nomor peserta, dll

#### ✅ Verifikasi Berkas

- **Review Dokumen**: Lihat semua berkas yang diupload
- **Update Status**: Terverifikasi / Ditolak
- **Catatan Verifikasi**: Berikan keterangan untuk setiap keputusan
- **History**: Log waktu dan admin yang verifikasi

#### 📢 Kelola Pengumuman

- **Import dari CSV**: Upload file CSV untuk pengumuman massal
- **Template Download**: Template otomatis berisi semua peserta terverifikasi
- **Validasi Otomatis**: Cek format dan status seleksi
- **Detail Error**: Laporan lengkap jika ada yang gagal
- **Petunjuk Lengkap**: Instruksi di header template

---

## 🏗️ Teknologi & Stack

### Backend

- **Framework**: Laravel 12.x
- **PHP**: 8.2+
- **Database**: MySQL 5.7+ / MariaDB
- **Authentication**: Laravel Breeze
- **ORM**: Eloquent ORM
- **Validation**: Laravel Form Request

### Frontend

- **CSS Framework**: Tailwind CSS 3.x
- **JavaScript**: Alpine.js 3.x
- **Icons**: Heroicons
- **Live Components**: Livewire 3.x
- **Build Tool**: Vite

### Libraries & Packages

- **PDF Generation**: DomPDF
- **QR Code**: SimpleSoftwareIO/simple-qrcode
- **Image Processing**: GD Library / Imagick (optional)
- **CSV Handling**: Native PHP (fgetcsv/fputcsv)
- **Notifications**: Laravel Mail

---

## 📊 Struktur Database

### Tabel Utama

| Tabel | Deskripsi |
|-------|-----------|
| `users` | Data akun pengguna (admin & user) |
| `pendaftaran` | Data pendaftaran utama dengan nomor peserta |
| `peserta_didik` | Biodata lengkap calon siswa |
| `data_periodik` | Data kesehatan dan periodik |
| `orang_tua` | Data orang tua (ayah & ibu) |
| `wali_murid` | Data wali (opsional) |
| `berkas_peserta` | File upload berkas dokumen |
| `konfirmasi_pemberkasan` | Status verifikasi berkas |
| `pengumuman_hasil` | Hasil seleksi PPDB |
| `relasi_id` | Relasi antar tabel untuk integritas data |
| `notifications` | Notifikasi in-app |

### Relasi Database

```
users (1) ----< (N) pendaftaran
pendaftaran (1) ---- (1) peserta_didik
pendaftaran (1) ---- (1) relasi_id
peserta_didik (1) ---- (1) data_periodik
peserta_didik (1) ---- (1) orang_tua
peserta_didik (1) ---- (0..1) wali_murid
peserta_didik (1) ----< (N) berkas_peserta
pendaftaran (1) ---- (1) konfirmasi_pemberkasan
peserta_didik (1) ---- (0..1) pengumuman_hasil
```

---

## 🚀 Spesifikasi Teknis

### Kebutuhan Server

#### Minimum Requirements

- **PHP**: 8.2 atau lebih tinggi
- **Web Server**: Apache 2.4+ / Nginx 1.18+
- **Database**: MySQL 5.7+ / MariaDB 10.3+
- **Memory**: 512 MB RAM
- **Storage**: 500 MB disk space

#### Recommended Requirements

- **PHP**: 8.3+
- **Web Server**: Apache 2.4+ / Nginx 1.20+
- **Database**: MySQL 8.0+ / MariaDB 10.6+
- **Memory**: 1 GB RAM
- **Storage**: 2 GB disk space (untuk file upload)

### PHP Extensions Required

```
- OpenSSL
- PDO
- Mbstring
- Tokenizer
- XML
- Ctype
- JSON
- BCMath
- Fileinfo
- GD (untuk QR Code)
- Imagick (opsional, untuk QR Code berkualitas tinggi)
```

### Browser Support

- ✅ Chrome 90+
- ✅ Firefox 88+
- ✅ Safari 14+
- ✅ Edge 90+
- ✅ Mobile browsers (iOS Safari, Chrome Mobile)

---

## 📥 Instalasi

### 1. Clone atau Download Project

```bash
git clone <repository-url>
cd ppdb_sekolah_lv2
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Setup Environment

```bash
# Copy file .env
copy .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Konfigurasi Database

Edit file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ppdb_sekolah
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Konfigurasi Email (Opsional)

Untuk fitur notifikasi email:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

### 6. Migrasi Database

```bash
php artisan migrate --seed
```

### 7. Storage Link

```bash
php artisan storage:link
```

### 8. Build Assets

```bash
npm run build
```

### 9. Jalankan Server

```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

---

## 👤 Akun Default

### Administrator

- **Email**: admin@ppdb.com
- **Password**: password

> ⚠️ **PENTING**: Ganti password default setelah login pertama!

---

## 📖 Panduan Penggunaan

### Untuk Calon Siswa/Orang Tua

#### 1. Registrasi Akun

- Klik "Register" di halaman utama
- Isi email dan password
- Verifikasi email (jika diaktifkan)

#### 2. Login & Mulai Pendaftaran

- Login dengan akun yang telah dibuat
- Klik "Mulai Pendaftaran"
- Ikuti wizard pendaftaran 5 langkah

#### 3. Lengkapi Data

- Isi semua form dengan lengkap dan benar
- Upload berkas yang diperlukan
- Pastikan file dalam format JPG/PNG/PDF
- Maksimal ukuran file 2 MB

#### 4. Submit & Download Kartu

- Setelah submit, download kartu pendaftaran
- Simpan nomor peserta untuk cek pengumuman
- Tunggu verifikasi dari admin

#### 5. Cek Status & Pengumuman

- Login untuk cek status verifikasi berkas
- Cek pengumuman hasil seleksi (dengan/tanpa login)
- Lihat notifikasi untuk update terbaru

### Untuk Administrator

#### 1. Login Dashboard Admin

- Login dengan akun admin
- Akses menu "Kelola Pendaftaran"

#### 2. Verifikasi Berkas

- Klik "Detail" pada setiap pendaftar
- Review semua berkas yang diupload
- Klik "Verifikasi" atau "Tolak" dengan catatan

#### 3. Export Data

- Klik "Export Data" untuk download CSV
- Data bisa diimpor ke Excel/Google Sheets

#### 4. Kelola Pengumuman

- Download template CSV (sudah berisi semua peserta terverifikasi)
- Edit file CSV:
  - Kolom 1: `no_peserta` (jangan diubah)
  - Kolom 2: `status_seleksi` (Diterima/Cadangan/Tidak Diterima)
  - Kolom 3: `catatan` (keterangan tambahan, opsional)
- Hapus baris komentar (diawali #)
- Import kembali ke sistem

#### 5. Monitoring

- Dashboard menampilkan statistik real-time
- Lihat total pendaftar, terverifikasi, diterima

---

## 🔧 Konfigurasi Lanjutan

### Custom Email Template

Edit file: `resources/views/emails/`
- `registration-success.blade.php`
- `verification-completed.blade.php`
- `announcement-published.blade.php`

### Custom PDF Layout

Edit file: `resources/views/pdf/registration-card.blade.php`

### Validasi File Upload

Edit: `app/Livewire/RegistrationWizard.php`

```php
protected $rules = [
    'berkasKK' => 'required|mimes:jpg,jpeg,png,pdf|max:2048',
    // ... sesuaikan kebutuhan
];
```

### Format Nomor Peserta

Edit: `app/Services/RegistrationService.php`

```php
private function generateNomorPeserta(): string
{
    // Format: YYYYXXXX
    $year = date('Y');
    $lastNumber = Pendaftaran::whereYear('created_at', $year)->count();
    return $year . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
}
```

---

## 🎨 Customization

### Theme Colors

Edit: `tailwind.config.js`

```javascript
theme: {
    extend: {
        colors: {
            primary: '#3B82F6', // Blue
            // Ganti sesuai branding sekolah
        }
    }
}
```

### Logo & Branding

- Logo: `public/images/logo.png`
- Favicon: `public/favicon.ico`
- App Name: edit `.env` → `APP_NAME`

---

## 📁 Struktur Folder

```
ppdb_sekolah_lv2/
├── app/
│   ├── Http/Controllers/        # Controllers (Admin & User)
│   ├── Livewire/               # Livewire Components
│   ├── Models/                 # Eloquent Models
│   ├── Services/               # Business Logic Layer
│   ├── Exports/                # Export Data Classes
│   ├── Notifications/          # Email Notifications
│   └── FormObjects/            # Form Data Objects
├── database/
│   ├── migrations/             # Database Migrations
│   └── seeders/                # Database Seeders
├── resources/
│   ├── views/                  # Blade Templates
│   │   ├── admin/             # Admin Views
│   │   ├── user/              # User Views
│   │   ├── pdf/               # PDF Templates
│   │   └── emails/            # Email Templates
│   ├── css/                    # Stylesheets
│   └── js/                     # JavaScript
├── routes/
│   ├── web.php                # Web Routes
│   ├── api.php                # API Routes (jika ada)
│   └── auth.php               # Authentication Routes
├── storage/
│   └── app/public/berkas/     # Uploaded Files
├── public/                     # Public Assets
└── tests/                      # Unit & Feature Tests
```

---

## 🧪 Testing

### Run Tests

```bash
php artisan test
```

### Manual Testing Checklist

#### User Flow

- [ ] Register & Login
- [ ] Lengkapi form pendaftaran (5 step)
- [ ] Upload semua berkas
- [ ] Download kartu pendaftaran
- [ ] Cek status di dashboard
- [ ] Cek pengumuman

#### Admin Flow

- [ ] Login admin
- [ ] Lihat daftar pendaftaran
- [ ] View detail pendaftar
- [ ] Verifikasi berkas
- [ ] Export data ke CSV
- [ ] Download template pengumuman
- [ ] Import pengumuman
- [ ] Lihat hasil import

---

## 🐛 Troubleshooting

### Storage Link Error

```bash
# Hapus symlink lama
rm public/storage

# Buat ulang
php artisan storage:link
```

### Permission Error (Linux/Mac)

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### QR Code Not Showing

QR Code menggunakan GD Library atau Imagick. Jika tidak tersedia, QR Code akan di-skip otomatis. Install salah satu:

```bash
# GD Library (usually pre-installed)
apt-get install php-gd

# Atau Imagick (optional, better quality)
apt-get install php-imagick
```

### Email Not Sending

1. Pastikan konfigurasi MAIL di `.env` benar
2. Untuk Gmail, gunakan App Password, bukan password biasa
3. Test dengan: `php artisan tinker` → `Mail::raw('Test', function($m) { $m->to('test@example.com')->subject('Test'); });`

### Import CSV Failed

- Pastikan format CSV sesuai template
- Status harus **PERSIS**: `Diterima`, `Cadangan`, `Tidak Diterima`
- Hapus baris komentar (dimulai `#`)
- Gunakan UTF-8 encoding
- Pastikan no_peserta ada di database

---

## 🔒 Security

### Best Practices Implemented

- ✅ CSRF Protection (Laravel default)
- ✅ SQL Injection Prevention (Eloquent ORM)
- ✅ XSS Protection (Blade escaping)
- ✅ Password Hashing (bcrypt)
- ✅ File Upload Validation
- ✅ Role-based Access Control
- ✅ Session Security

### Production Checklist

- [ ] Ganti `APP_KEY`
- [ ] Set `APP_DEBUG=false`
- [ ] Set `APP_ENV=production`
- [ ] Ganti password admin default
- [ ] Setup SSL/HTTPS
- [ ] Setup backup database otomatis
- [ ] Batasi file upload size di server
- [ ] Enable rate limiting
- [ ] Setup monitoring & logging

---

## 📈 Performance Tips

### Optimasi Laravel

```bash
# Cache config
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

### Database Optimization

- Buat index pada kolom yang sering di-query
- Gunakan eager loading untuk relationships
- Implementasi pagination untuk list data

### Frontend Optimization

```bash
# Build production assets
npm run build

# Minify dan compress
```

---

## 📄 License

Project ini dikembangkan untuk keperluan pendidikan dan dapat digunakan secara bebas untuk institusi pendidikan.

---

## 👨‍💻 Developer

**Project**: Sistem PPDB Online  
**Framework**: Laravel 12 + Livewire 3  
**Version**: 1.0.0  
**Year**: 2025

---

## 📞 Support

Untuk pertanyaan atau bantuan:

- 📧 Email: admin@ppdb.sch.id
- 📖 Dokumentasi: Lihat file `INSTALL_GUIDE.md` dan `DEPLOYMENT_GUIDE.md`
- 🐛 Issues: Laporkan masalah melalui repository

---

## 🙏 Acknowledgments

- Laravel Framework
- Livewire
- Tailwind CSS
- Heroicons
- DomPDF
- SimpleSoftwareIO QR Code

---

## 📝 Changelog

### Version 1.0.0 (2025-01-14)

- ✨ Initial release
- ✅ Multi-step registration wizard
- ✅ Admin panel untuk verifikasi
- ✅ Export/Import CSV
- ✅ Email notifications
- ✅ PDF registration card dengan QR code
- ✅ Public announcement page
- ✅ Responsive design

---

**© 2025 Sistem PPDB Online. All rights reserved.**
