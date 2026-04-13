-- Database: 27_Muhammad_Meganata_Dafa_Wardana

CREATE DATABASE IF NOT EXISTS 27_Muhammad_Meganata_Dafa_Wardana;
USE 27_Muhammad_Meganata_Dafa_Wardana;

-- Table: admin
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin (username: admin, password: Dlanggu)
-- Password is hashed using MD5 for simplicity
INSERT INTO admin (username, password) VALUES ('admin', '21232f297a57a5a743894a0e4a801fc3');

-- Table: kegiatan
CREATE TABLE IF NOT EXISTS kegiatan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    deskripsi TEXT,
    gambar VARCHAR(255),
    tanggal DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample activities
INSERT INTO kegiatan (judul, deskripsi, gambar, tanggal) VALUES
('Pelaksanaan LKS Tingkat Kabupaten', 'Siswa-siswa SMK Negeri 1 Dlanggu berpartisipasi dalam Lomba Kompetensi Siswa (LKS) tingkat kabupaten dengan berbagai kompetisi keahlian.', 'pelaksanaanLKS.jpeg', '2024-03-15'),
('Kegiatan PSAJ (Praktik Kerja Lapangan)', 'Kegiatan Pembekalan Siswa sebelum melaksanakan Praktik Kerja Lapangan (PSAJ) di berbagai industri mitra.', 'kegiatanPSAJ.jpeg', '2024-02-20'),
('Halal Bihalal 2024', 'Acara Halal Bihalal bersama seluruh civitas akademika SMK Negeri 1 Dlanggu untuk mempererat silaturahmi.', 'halalbihalal.jpeg', '2024-04-10'),
('24 Siswa Lolos SNBP', 'Selamat kepada 24 siswa SMK Negeri 1 Dlanggu yang berhasil lolos seleksi SNBP tahun 2024.', '24siswalolossnbp.jpeg', '2024-03-01');