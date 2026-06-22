-- ============================================
-- DATABASE SCRIPT - STRUKTUR ORGANISASI SEKOLAH
-- ============================================
-- 
-- FUNGSI: File ini berisi SQL commands untuk membuat
-- database dan table yang digunakan untuk menyimpan
-- data struktur organisasi
--
-- CARA MENGGUNAKAN:
-- 1. Buka phpMyAdmin atau MySQL Client
-- 2. Copy-paste seluruh kode ini
-- 3. Jalankan (Execute/Run)
--
-- ============================================

-- ============================================
-- 1. MEMBUAT DATABASE
-- ============================================

/**
 * PENJELASAN:
 * - DROP DATABASE IF EXISTS: Hapus database lama jika ada (untuk reset)
 * - CREATE DATABASE: Membuat database baru
 * - CHARACTER SET utf8: Encoding UTF-8 untuk support Indonesia
 * - COLLATE: Urutan sorting data
 */

DROP DATABASE IF EXISTS sekolah_db;

CREATE DATABASE sekolah_db 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Gunakan database yang baru dibuat
USE sekolah_db;

-- ============================================
-- 2. MEMBUAT TABEL ORGANISASI
-- ============================================

/**
 * PENJELASAN STRUKTUR TABEL:
 * 
 * id (PRIMARY KEY): 
 *   - AUTO_INCREMENT: Otomatis +1 untuk setiap data baru
 *   - Unique identifier untuk setiap record
 * 
 * level (INT):
 *   - 1: Pimpinan Yayasan
 *   - 2: Kepala Sekolah
 *   - 3: Wakil Kepala Sekolah
 *   - 4: Kepala Bidang
 *   - 5: Kepala Prodi
 * 
 * nama (VARCHAR):
 *   - Nama lengkap orang
 *   - VARCHAR(255): Maksimal 255 karakter
 * 
 * jabatan (VARCHAR):
 *   - Posisi/jabatan orang
 * 
 * sub_jabatan (VARCHAR):
 *   - Jabatan tambahan/asisten
 * 
 * foto (VARCHAR):
 *   - URL atau path file foto
 *   - Opsional, bisa kosong
 * 
 * icon (VARCHAR):
 *   - Emoji atau icon untuk kategori
 * 
 * created_at (TIMESTAMP):
 *   - Waktu data dibuat otomatis
 * 
 * updated_at (TIMESTAMP):
 *   - Waktu data terakhir diubah
 */

CREATE TABLE organisasi (
    -- Kolom ID (Primary Key)
    id INT AUTO_INCREMENT PRIMARY KEY COMMENT 'ID unik untuk setiap data',
    
    -- Kolom Level Organisasi
    level INT NOT NULL COMMENT 'Level organisasi (1-5)',
    
    -- Kolom Data Pribadi
    nama VARCHAR(255) NOT NULL COMMENT 'Nama lengkap',
    jabatan VARCHAR(255) NOT NULL COMMENT 'Jabatan utama',
    sub_jabatan VARCHAR(255) DEFAULT '' COMMENT 'Jabatan tambahan/asisten',
    
    -- Kolom Media
    foto VARCHAR(500) DEFAULT '' COMMENT 'URL atau path foto profil',
    icon VARCHAR(50) DEFAULT '' COMMENT 'Emoji atau icon',
    
    -- Kolom Timestamp
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu data dibuat',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Waktu data diperbarui',
    
    -- Index untuk performa query
    INDEX idx_level (level) COMMENT 'Index untuk pencarian berdasarkan level'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabel data struktur organisasi';

-- ============================================
-- 3. INSERT DATA SAMPLE
-- ============================================

/**
 * PENJELASAN:
 * INSERT INTO: Menambahkan data baru ke table
 * VALUES: Data yang akan ditambahkan
 * 
 * Struktur data:
 * (id, level, nama, jabatan, sub_jabatan, foto, icon)
 * 
 * ID bisa dikosongkan (akan auto-increment)
 */

-- LEVEL 1: PIMPINAN YAYASAN
INSERT INTO organisasi (level, nama, jabatan, sub_jabatan, foto, icon) VALUES
(1, 'Drs. Heru Susanto, M.M.', 'Pimpinan Yayasan', 'Yayasan Penuh Anugerah', 'https://via.placeholder.com/80/4C63A8/FFFFFF?text=HS', '🏢');

-- LEVEL 2: KEPALA SEKOLAH
INSERT INTO organisasi (level, nama, jabatan, sub_jabatan, foto, icon) VALUES
(2, 'Hj. Ratno Sari, S.Pd., M.Pd.', 'Kepala Sekolah', '', 'https://via.placeholder.com/80/6B8BB8/FFFFFF?text=RS', '📚');

-- LEVEL 3: WAKIL KEPALA SEKOLAH
INSERT INTO organisasi (level, nama, jabatan, sub_jabatan, foto, icon) VALUES
(3, 'Bpk. M. Ridwan, S.Kom.', 'Wakil Kepala Sekolah', 'Asdisistan', 'https://via.placeholder.com/80/8BA8C8/FFFFFF?text=MR', '⭐');

-- LEVEL 4: KEPALA BIDANG (5 BIDANG)
INSERT INTO organisasi (level, nama, jabatan, sub_jabatan, foto, icon) VALUES
(4, 'Tata Usaha', 'Kepala Bidang', '5 Orang Staff', 'https://via.placeholder.com/70/4C63A8/FFFFFF?text=TU', '📋'),
(4, 'Dapodik', 'Kepala Bidang', 'Operator Data', 'https://via.placeholder.com/70/5B7BB8/FFFFFF?text=DP', '💻'),
(4, 'Kesiswaan', 'Kepala Bidang', 'Pembina Siswa', 'https://via.placeholder.com/70/6B8BC8/FFFFFF?text=KS', '👨‍🎓'),
(4, 'Kurikulum', 'Kepala Bidang', 'Pengembang Kurikulum', 'https://via.placeholder.com/70/7B9BD8/FFFFFF?text=KK', '📖'),
(4, 'Humas', 'Kepala Bidang', 'Hubungan Masyarakat', 'https://via.placeholder.com/70/8BABE8/FFFFFF?text=HM', '📢');

-- LEVEL 5: KEPALA PRODI (7 KEPALA PRODI)
INSERT INTO organisasi (level, nama, jabatan, sub_jabatan, foto, icon) VALUES
(5, 'Tim PM', 'Kepala Prodi', 'Timeseeker', 'https://via.placeholder.com/70/4C63A8/FFFFFF?text=PM', '🎯'),
(5, 'Merry Sati', 'Kepala Prodi', 'Timeseeker', 'https://via.placeholder.com/70/5B7BB8/FFFFFF?text=MS', '📱'),
(5, 'Antos Sudijon', 'Kepala Prodi', 'Timeseeker', 'https://via.placeholder.com/70/6B8BC8/FFFFFF?text=AS', '💼'),
(5, 'Utep Rohman', 'Kepala Prodi', 'Timeseeker', 'https://via.placeholder.com/70/7B9BD8/FFFFFF?text=UR', '🔧'),
(5, 'Ranu Suryatma', 'Kepala Prodi', 'Timeseeker', 'https://via.placeholder.com/70/8BABE8/FFFFFF?text=RS', '🎨'),
(5, 'Fandi Ahmad', 'Kepala Prodi', 'Timeseeker', 'https://via.placeholder.com/70/9BBBE8/FFFFFF?text=FA', '🌟'),
(5, 'Unknown', 'Kepala Prodi', 'Timeseeker', 'https://via.placeholder.com/70/ABCBE8/FFFFFF?text=UN', '❓');

-- ============================================
-- 4. VERIFIKASI DATA
-- ============================================

/**
 * PENJELASAN:
 * Query ini untuk memastikan data sudah terinput dengan benar
 * Jalankan untuk cek hasilnya
 */

-- Lihat semua data
SELECT * FROM organisasi;

-- Lihat data per level
-- SELECT * FROM organisasi WHERE level = 1;
-- SELECT * FROM organisasi WHERE level = 2;
-- SELECT * FROM organisasi WHERE level = 3;
-- SELECT * FROM organisasi WHERE level = 4;
-- SELECT * FROM organisasi WHERE level = 5;

-- Hitung jumlah data per level
-- SELECT level, COUNT(*) as total FROM organisasi GROUP BY level;

-- ============================================
-- 5. QUERY-QUERY BERGUNA (REFERENCE)
-- ============================================

/**
 * Berikut adalah beberapa query berguna yang bisa Anda gunakan
 * Uncomment untuk menggunakannya
 */

-- A. MENAMPILKAN DATA BERDASARKAN LEVEL
-- SELECT * FROM organisasi WHERE level = 1 LIMIT 1;

-- B. MENAMPILKAN SEMUA DATA TERURUT BERDASARKAN LEVEL
-- SELECT * FROM organisasi ORDER BY level ASC, id ASC;

-- C. MENGHITUNG TOTAL DATA
-- SELECT COUNT(*) as total FROM organisasi;

-- D. MENCARI DATA BERDASARKAN NAMA
-- SELECT * FROM organisasi WHERE nama LIKE '%Ahmad%';

-- E. UPDATE DATA (CONTOH: Ubah nama orang dengan ID 1)
-- UPDATE organisasi SET nama = 'Nama Baru' WHERE id = 1;

-- F. DELETE DATA (CONTOH: Hapus data dengan ID 15)
-- DELETE FROM organisasi WHERE id = 15;

-- G. STATISTICS: Lihat data tertua dan terbaru
-- SELECT 
--     (SELECT nama FROM organisasi ORDER BY created_at ASC LIMIT 1) as data_tertua,
--     (SELECT nama FROM organisasi ORDER BY created_at DESC LIMIT 1) as data_terbaru;

-- ============================================
-- 6. BACKUP & RESTORE TIPS
-- ============================================

/**
 * BACKUP DATABASE (dari command line):
 * mysqldump -u root -p sekolah_db > backup.sql
 * 
 * RESTORE DATABASE:
 * mysql -u root -p sekolah_db < backup.sql
 * 
 * EXPORT KE CSV (phpMyAdmin):
 * 1. Buka phpMyAdmin
 * 2. Select database sekolah_db
 * 3. Select table organisasi
 * 4. Export -> CSV -> Go
 */

-- ============================================
-- SELESAI - DATABASE SIAP DIGUNAKAN!
-- ============================================

/**
 * CATATAN PENTING:
 * 
 * 1. Database sudah dibuat dan siap digunakan
 * 2. Data sample sudah terinsert
 * 3. Sekarang Anda bisa:
 *    - Mengubah data melalui PHP
 *    - Query data dari aplikasi
 *    - Menambah data baru
 *    - Membuat reports
 * 
 * 4. Jika ada error:
 *    - Pastikan MySQL sudah running
 *    - Pastikan username/password benar
 *    - Cek error message di phpMyAdmin
 * 
 * GOOD LUCK! 🎉
 */