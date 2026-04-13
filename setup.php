<?php
// Setup Database untuk SMK Negeri 1 Dlanggu
// File ini akan membuat database dan tabel secara otomatis

// Konfigurasi MySQL
$host = 'localhost';
$username = 'root';
$password = 'root'; // Sesuaikan dengan password MySQL Anda
$dbname = '27_Muhammad_Meganata_Dafa_Wardana';

// Membuat koneksi tanpa memilih database dulu
$conn = mysqli_connect($host, $username, $password);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

echo "<h1>Setup Database SMK Negeri 1 Dlanggu</h1>";
echo "<p>Sedang memproses setup database...</p>";

// 1. Hapus database jika ada (untuk fresh install)
$drop_db = "DROP DATABASE IF EXISTS `$dbname`";
if (mysqli_query($conn, $drop_db)) {
    echo "<p>✅ Database lama berhasil dihapus (jika ada)</p>";
}

// 2. Buat database baru
$create_db = "CREATE DATABASE `$dbname`";
if (mysqli_query($conn, $create_db)) {
    echo "<p>✅ Database '$dbname' berhasil dibuat</p>";
} else {
    die("❌ Gagal membuat database: " . mysqli_error($conn));
}

// 3. Pilih database
mysqli_select_db($conn, $dbname);

// 4. Buat tabel admin
$sql_admin = "CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql_admin)) {
    echo "<p>✅ Tabel 'admin' berhasil dibuat</p>";
} else {
    echo "<p>❌ Gagal membuat tabel admin: " . mysqli_error($conn) . "</p>";
}

// 5. Insert admin default (username: admin, password: Dlanggu)
$admin_password = md5('Dlanggu');
$sql_insert_admin = "INSERT INTO admin (username, password) VALUES ('admin', '$admin_password')";

if (mysqli_query($conn, $sql_insert_admin)) {
    echo "<p>✅ Admin default berhasil dibuat (Username: admin, Password: Dlanggu)</p>";
} else {
    echo "<p>⚠️ Admin mungkin sudah ada</p>";
}

// 6. Buat tabel kegiatan
$sql_kegiatan = "CREATE TABLE IF NOT EXISTS kegiatan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    deskripsi TEXT,
    gambar VARCHAR(255),
    tanggal DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql_kegiatan)) {
    echo "<p>✅ Tabel 'kegiatan' berhasil dibuat</p>";
} else {
    echo "<p>❌ Gagal membuat tabel kegiatan: " . mysqli_error($conn) . "</p>";
}

// 7. Insert sample activities
$activities = [
    [
        'judul' => 'Pelaksanaan LKS Tingkat Kabupaten',
        'deskripsi' => 'Siswa-siswa SMK Negeri 1 Dlanggu berpartisipasi dalam Lomba Kompetensi Siswa (LKS) tingkat kabupaten dengan berbagai kompetisi keahlian.',
        'gambar' => 'pelaksanaanLKS.jpeg',
        'tanggal' => '2024-03-15'
    ],
    [
        'judul' => 'Kegiatan PSAJ (Praktik Kerja Lapangan)',
        'deskripsi' => 'Kegiatan Pembekalan Siswa sebelum melaksanakan Praktik Kerja Lapangan (PSAJ) di berbagai industri mitra.',
        'gambar' => 'kegiatanPSAJ.jpeg',
        'tanggal' => '2024-02-20'
    ],
    [
        'judul' => 'Halal Bihalal 2024',
        'deskripsi' => 'Acara Halal Bihalal bersama seluruh civitas akademika SMK Negeri 1 Dlanggu untuk mempererat silaturahmi.',
        'gambar' => 'halalbihalal.jpeg',
        'tanggal' => '2024-04-10'
    ],
    [
        'judul' => '24 Siswa Lolos SNBP',
        'deskripsi' => 'Selamat kepada 24 siswa SMK Negeri 1 Dlanggu yang berhasil lolos seleksi SNBP tahun 2024.',
        'gambar' => '24siswalolossnbp.jpeg',
        'tanggal' => '2024-03-01'
    ]
];

$count = 0;
foreach ($activities as $activity) {
    $judul = mysqli_real_escape_string($conn, $activity['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $activity['deskripsi']);
    $gambar = mysqli_real_escape_string($conn, $activity['gambar']);
    $tanggal = mysqli_real_escape_string($conn, $activity['tanggal']);

    $sql = "INSERT INTO kegiatan (judul, deskripsi, gambar, tanggal) 
            VALUES ('$judul', '$deskripsi', '$gambar', '$tanggal')";

    if (mysqli_query($conn, $sql)) {
        $count++;
    }
}

if ($count > 0) {
    echo "<p>✅ $count data sample kegiatan berhasil ditambahkan</p>";
}

// Tutup koneksi
mysqli_close($conn);

echo "<hr>";
echo "<h2>🎉 Setup Database Berhasil!</h2>";
echo "<p>Database dan tabel telah siap digunakan.</p>";
echo "<p><strong>Username Admin:</strong> admin</p>";
echo "<p><strong>Password Admin:</strong> Dlanggu</p>";
echo "<hr>";
echo "<p><a href='index.php' style='background: #6B46C1; color: white; padding: 15px 30px; text-decoration: none; border-radius: 10px; font-weight: bold;'>🚀 Buka Website Sekarang</a></p>";
echo "<p style='margin-top: 20px; color: #666;'>Setelah ini, Anda dapat menghapus file setup.php untuk keamanan.</p>";
