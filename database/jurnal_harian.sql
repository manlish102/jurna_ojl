-- =============================================
-- Database: jurnal_harian
-- Sistem Jurnal Harian OJL PM 2025
-- SMP Negeri 23 Balikpapan - SPENDIGA HEBAT
-- Created: 2025-01-20
-- =============================================

-- Membuat database
CREATE DATABASE IF NOT EXISTS jurnal_harian;
USE jurnal_harian;

-- =============================================
-- Tabel Users
-- =============================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role ENUM('guru', 'kepala_sekolah') NOT NULL,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- Tabel Isi Jurnal
-- =============================================
CREATE TABLE isi_jurnal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    tanggal DATE NOT NULL,
    kegiatan TEXT NOT NULL,
    catatan_penting TEXT,
    bukti_dukung JSON,
    status ENUM('draft', 'final') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Foreign key constraint
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    
    -- Index untuk performa
    INDEX idx_user_tanggal (user_id, tanggal),
    INDEX idx_tanggal (tanggal),
    INDEX idx_status (status)
);

-- =============================================
-- Data Sample Users
-- =============================================
INSERT INTO users (username, password, nama_lengkap, role) VALUES
('guru', MD5('guru123'), 'Siti Nurhaliza, S.Pd', 'guru'),
('kepsek', MD5('kepsek123'), 'Dr. Ahmad Suryadi, M.Pd', 'kepala_sekolah'),
('guru2', MD5('guru123'), 'Budi Santoso, S.Pd', 'guru'),
('guru3', MD5('guru123'), 'Rina Wati, S.Pd', 'guru');

-- =============================================
-- Data Sample Jurnal
-- =============================================
INSERT INTO isi_jurnal (user_id, tanggal, kegiatan, catatan_penting, bukti_dukung, status) VALUES
(1, '2025-01-20', 'Pembelajaran Matematika tentang Aljabar Linear. Siswa diberikan penjelasan konsep dasar dan latihan soal.', 'Beberapa siswa masih kesulitan memahami konsep variabel', '["foto_papan_tulis.jpg", "lembar_kerja.pdf"]', 'final'),
(1, '2025-01-19', 'Ulangan harian Matematika materi Fungsi Linear. Diikuti 32 siswa.', 'Hasil cukup memuaskan, rata-rata nilai 78', '["soal_ulangan.pdf", "hasil_nilai.jpg"]', 'final'),
(1, '2025-01-18', 'Review materi sebelumnya dan persiapan ulangan harian.', 'Siswa antusias mengikuti review', '["rangkuman_materi.pdf"]', 'final'),
(3, '2025-01-20', 'Pembelajaran Bahasa Indonesia tentang Teks Eksposisi. Siswa membuat outline teks eksposisi.', NULL, '["contoh_teks.pdf"]', 'draft'),
(3, '2025-01-19', 'Diskusi kelompok tentang struktur teks eksposisi.', 'Perlu lebih banyak contoh untuk siswa', '["hasil_diskusi.jpg"]', 'final');

-- =============================================
-- Query untuk testing
-- =============================================

-- Melihat semua users
SELECT * FROM users;

-- Melihat jurnal dengan nama guru
SELECT 
    j.id,
    u.nama_lengkap,
    j.tanggal,
    j.kegiatan,
    j.status,
    j.created_at
FROM isi_jurnal j
JOIN users u ON j.user_id = u.id
ORDER BY j.tanggal DESC;

-- Statistik jurnal per user
SELECT 
    u.nama_lengkap,
    COUNT(j.id) as total_jurnal,
    COUNT(CASE WHEN j.status = 'final' THEN 1 END) as jurnal_final,
    COUNT(CASE WHEN j.status = 'draft' THEN 1 END) as jurnal_draft
FROM users u
LEFT JOIN isi_jurnal j ON u.id = j.user_id
WHERE u.role = 'guru'
GROUP BY u.id, u.nama_lengkap;

-- =============================================
-- End of SQL File
-- =============================================