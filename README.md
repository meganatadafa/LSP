# Dashboard Informasi Kegiatan SMK Negeri 1 Dlanggu

Sistem informasi dashboard kegiatan untuk SMK Negeri 1 Dlanggu yang dibuat oleh **Muhammad Meganata Dafa Wardana** (Web Programmer Fullstack).

## Fitur Utama

### Frontend (Publik)

- **Home**: Menampilkan daftar kegiatan terbaru secara dinamis (diurutkan berdasarkan tanggal terbaru)
- **Hubungi Kami**: Informasi kontak lengkap termasuk:
  - Alamat: Jalan Jendral Ahmad Yani No.17 Kedunglengkong, Jabaran, Pohkecik, Kec. Dlanggu, Kabupaten Mojokerto, Jawa Timur 61371
  - Call Center: (0321) 513093
  - Informasi developer
- **Login**: Halaman login untuk administrator

### Backend (Administrator)

- **Dashboard**: Panel admin dengan statistik dan daftar kegiatan
- **Tambah Kegiatan**: Form untuk menambahkan kegiatan baru dengan upload gambar
- **Edit Kegiatan**: Mengubah data kegiatan yang sudah ada
- **Hapus Kegiatan**: Menghapus kegiatan yang tidak diperlukan
- **Logout**: Keluar dari panel admin dan redirect ke halaman utama

## Teknologi yang Digunakan

- **Backend**: PHP
- **Database**: MySQL
- **Frontend Framework**: Bootstrap 5.3
- **Icons**: Bootstrap Icons
- **Font**: Google Fonts (Poppins)
- **Desain**: Kombinasi warna ungu dan abu-abu sesuai logo SMKN 1 Dlanggu

## Persyaratan Sistem

- PHP 7.0 atau lebih tinggi
- MySQL 5.6 atau lebih tinggi
- Web server (Apache/Nginx)
- Browser modern (Chrome, Firefox, Safari, Edge)

## Instalasi

### 1. Setup Database

Import file `database.sql` ke dalam MySQL:

```bash
mysql -u root -p < database.sql
```

Atau gunakan phpMyAdmin:

1. Buka phpMyAdmin
2. Pilih tab Import
3. Upload file `database.sql`
4. Klik Go

Database akan terbuat dengan nama: `27_Muhammad_Meganata_Dafa_Wardana`

### 2. Konfigurasi Database

Pastikan file `config.php` sudah dikonfigurasi dengan benar:

```php
$host = 'localhost';
$username = 'root';
$password = 'root'; // Sesuaikan dengan password MySQL Anda
$dbname = '27_Muhammad_Meganata_Dafa_Wardana';
```

### 3. Struktur Folder

Pastikan struktur folder sebagai berikut:

```
27_Muhammad_Meganata_Dafa_Wardana/
├── admin/
│   ├── dashboard.php
│   ├── tambah_kegiatan.php
│   ├── edit_kegiatan.php
│   └── logout.php
├── assets/
│   ├── logo.jpeg
│   ├── halalbihalal.jpeg
│   ├── kegiatanPSAJ.jpeg
│   ├── pelaksanaanLKS.jpeg
│   ├── pelaksanaanLKS2.jpeg
│   └── pelaksanaanLKS3.jpeg
├── config.php
├── index.php
├── contact.php
├── login.php
├── database.sql
└── README.md
```

### 4. Running the Website

#### Menggunakan XAMPP/WAMP:

1. Copy folder `27_Muhammad_Meganata_Dafa_Wardana` ke `htdocs/` (XAMPP) atau `www/` (WAMP)
2. Start Apache dan MySQL
3. Buka browser dan akses: `http://localhost/27_Muhammad_Meganata_Dafa_Wardana/`

#### Menggunakan MAMP:

1. Copy folder ke `/Applications/MAMP/htdocs/`
2. Start MAMP
3. Buka browser dan akses: `http://localhost:8888/27_Muhammad_Meganata_Dafa_Wardana/`

## Login Administrator

- **Username**: `admin`
- **Password**: `Dlanggu`

## Penggunaan

### Sebagai Pengunjung

1. Buka halaman utama (`index.php`)
2. Lihat daftar kegiatan terbaru
3. Klik menu "Hubungi Kami" untuk informasi kontak
4. Klik menu "Login" untuk masuk sebagai administrator

### Sebagai Administrator

1. Login melalui menu "Login"
2. Masukkan username dan password
3. Di dashboard:
   - Lihat statistik kegiatan
   - Tambah kegiatan baru
   - Edit kegiatan yang ada
   - Hapus kegiatan
4. Klik tombol "Logout" untuk keluar

## Fitur Keamanan

- Session management untuk autentikasi admin
- Validasi input form
- SQL injection prevention dengan mysqli_real_escape_string
- File upload validation (hanya format gambar tertentu)
- Redirect otomatis jika belum login

## Desain dan UI

- Desain modern dan responsif
- Warna tema: Ungu (#6B46C1) dan Abu-abu
- Animasi halus pada hover
- Mobile-friendly
- Gradient effects
- Card-based layout
- Bootstrap 5 components

## Troubleshooting

### Masalah Koneksi Database

Jika muncul pesan "Koneksi gagal":

1. Pastikan MySQL server berjalan
2. Cek konfigurasi di `config.php`
3. Verifikasi username dan password MySQL

### Gambar Tidak Tampil

Jika gambar tidak muncul:

1. Pastikan folder `assets/` ada dan berisi file gambar
2. Cek permission folder (harus readable)
3. Pastikan nama file sesuai dengan database

### Login Gagal

Jika tidak bisa login:

1. Pastikan username: `admin`
2. Pastikan password: `Dlanggu` (case-sensitive)
3. Cek session di browser (pastikan cookies diaktifkan)

### Error Saat Upload Gambar

Jika upload gambar gagal:

1. Pastikan folder `assets/` writable (permission 755 atau 777)
2. Cek ukuran file (maksimal sesuai konfigurasi PHP)
3. Pastikan format file: JPG, JPEG, PNG, GIF, atau WEBP

## Credits

- **Web Developer**: Muhammad Meganata Dafa Wardana
- **School**: SMK Negeri 1 Dlanggu
- **Frameworks**: Bootstrap 5.3, Bootstrap Icons
- **Fonts**: Google Fonts (Poppins)

## Support

Untuk pertanyaan atau bantuan, hubungi:

- Email: info@smkn1dlanggu.sch.id
- Telepon: (0321) 513093

## License

Project ini dibuat untuk keperluan SMK Negeri 1 Dlanggu.

---

© 2026 SMK Negeri 1 Dlanggu. All rights reserved.
