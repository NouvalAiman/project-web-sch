<?php
/**
 * DATABASE.PHP - KONFIGURASI DATABASE
 * 
 * FUNGSI: File ini berisi konfigurasi koneksi database dan fungsi-fungsi
 * yang digunakan untuk mengambil data dari MySQL
 * 
 * CATATAN: File ini bersifat OPTIONAL. Gunakan jika ingin integrate dengan database.
 */

// ============================================
// 1. KONFIGURASI DATABASE
// ============================================

/**
 * Definisi konstanta konfigurasi database
 * 
 * PENJELASAN:
 * - DB_HOST: Alamat server database (biasanya localhost)
 * - DB_USER: Username untuk login ke database
 * - DB_PASS: Password untuk login ke database
 * - DB_NAME: Nama database yang digunakan
 */

define('DB_HOST', 'localhost');      // Host database
define('DB_USER', 'root');           // Username database
define('DB_PASS', '');               // Password database (kosong untuk localhost)
define('DB_NAME', 'sekolah_db');     // Nama database

// ============================================
// 2. KONEKSI DATABASE
// ============================================

/**
 * PENJELASAN:
 * - new mysqli(): Membuat koneksi baru ke database
 * - $conn->connect_error: Cek apakah ada error saat koneksi
 * - die(): Menghentikan script jika koneksi gagal
 * - charset: Set encoding UTF-8 untuk support karakter Indonesia
 */

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi gagal atau tidak
if ($conn->connect_error) {
    die("❌ Koneksi Database Gagal: " . $conn->connect_error);
    // Response jika koneksi gagal
}

// Set charset UTF-8 untuk encoding Indonesia
$conn->set_charset("utf8");

// Jika koneksi berhasil (uncomment untuk debug)
// echo "✅ Koneksi Database Berhasil!";

// ============================================
// 3. FUNGSI-FUNGSI HELPER
// ============================================

/**
 * Fungsi: getPimpinanYayasan()
 * 
 * PENJELASAN:
 * Mengambil data Pimpinan Yayasan dari database
 * 
 * RETURN: Array dengan data pimpinan atau NULL jika tidak ada
 * 
 * QUERY SQL: 
 * - SELECT: Mengambil semua kolom
 * - FROM: Dari tabel organisasi
 * - WHERE level = 1: Filter untuk level 1 (Pimpinan Yayasan)
 * - LIMIT 1: Hanya ambil 1 data
 */

function getPimpinanYayasan($conn) {
    $query = "SELECT * FROM organisasi WHERE level = 1 LIMIT 1";
    $result = $conn->query($query);
    
    // Cek apakah query berhasil
    if (!$result) {
        echo "Error: " . $conn->error;
        return null;
    }
    
    // Ambil data sebagai array asosiatif
    return $result->fetch_assoc();
}

/**
 * Fungsi: getKepalaSekolah()
 * 
 * PENJELASAN:
 * Mengambil data Kepala Sekolah dari database
 * 
 * Level 2 = Kepala Sekolah
 */

function getKepalaSekolah($conn) {
    $query = "SELECT * FROM organisasi WHERE level = 2 LIMIT 1";
    $result = $conn->query($query);
    
    if (!$result) {
        echo "Error: " . $conn->error;
        return null;
    }
    
    return $result->fetch_assoc();
}

/**
 * Fungsi: getWakilKepala()
 * 
 * PENJELASAN:
 * Mengambil data Wakil Kepala Sekolah dari database
 * 
 * Level 3 = Wakil Kepala Sekolah
 */

function getWakilKepala($conn) {
    $query = "SELECT * FROM organisasi WHERE level = 3 LIMIT 1";
    $result = $conn->query($query);
    
    if (!$result) {
        echo "Error: " . $conn->error;
        return null;
    }
    
    return $result->fetch_assoc();
}

/**
 * Fungsi: getKepalaSetiapBidang()
 * 
 * PENJELASAN:
 * Mengambil data semua Kepala Bidang dari database
 * 
 * Level 4 = Kepala Bidang (ada 5)
 * 
 * RETURN: Array berisi 5 kepala bidang
 */

function getKepalaSetiapBidang($conn) {
    $query = "SELECT * FROM organisasi WHERE level = 4 ORDER BY id ASC";
    $result = $conn->query($query);
    
    if (!$result) {
        echo "Error: " . $conn->error;
        return array();
    }
    
    // fetch_all() mengambil semua data sekaligus sebagai array
    return $result->fetch_all(MYSQLI_ASSOC);
}

/**
 * Fungsi: getSemuaKaprodi()
 * 
 * PENJELASAN:
 * Mengambil data semua Kepala Prodi dari database
 * 
 * Level 5 = Kepala Prodi (ada 7)
 * 
 * RETURN: Array berisi 7 kaprodi
 */

function getSemuaKaprodi($conn) {
    $query = "SELECT * FROM organisasi WHERE level = 5 ORDER BY id ASC";
    $result = $conn->query($query);
    
    if (!$result) {
        echo "Error: " . $conn->error;
        return array();
    }
    
    return $result->fetch_all(MYSQLI_ASSOC);
}

/**
 * Fungsi: getDataByLevel()
 * 
 * PENJELASAN:
 * Fungsi generic untuk mengambil data berdasarkan level
 * 
 * PARAMETER:
 * - $conn: Koneksi database
 * - $level: Nomor level (1-5)
 * 
 * RETURN: Array data
 */

function getDataByLevel($conn, $level) {
    // Gunakan prepared statement untuk security
    $query = "SELECT * FROM organisasi WHERE level = ? ORDER BY id ASC";
    
    // Prepare statement untuk prevent SQL injection
    $stmt = $conn->prepare($query);
    
    // Bind parameter (i = integer)
    $stmt->bind_param("i", $level);
    
    // Execute query
    $stmt->execute();
    
    // Get result
    $result = $stmt->get_result();
    
    // Return sebagai array
    return $result->fetch_all(MYSQLI_ASSOC);
}

/**
 * Fungsi: insertOrganisasi()
 * 
 * PENJELASAN:
 * Menambah data organisasi baru ke database
 * 
 * PARAMETER:
 * - $conn: Koneksi database
 * - $level: Level organisasi
 * - $nama: Nama orang
 * - $jabatan: Jabatan orang
 * - $sub_jabatan: Sub jabatan (optional)
 * - $foto: URL foto
 * - $icon: Icon emoji
 * 
 * RETURN: true jika berhasil, false jika gagal
 */

function insertOrganisasi($conn, $level, $nama, $jabatan, $sub_jabatan = '', $foto = '', $icon = '') {
    // Gunakan prepared statement untuk security
    $query = "INSERT INTO organisasi (level, nama, jabatan, sub_jabatan, foto, icon) 
              VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($query);
    
    // Bind parameters (i=int, s=string)
    $stmt->bind_param("isssss", $level, $nama, $jabatan, $sub_jabatan, $foto, $icon);
    
    // Execute
    if ($stmt->execute()) {
        return true;
    } else {
        echo "Error: " . $stmt->error;
        return false;
    }
}

/**
 * Fungsi: updateOrganisasi()
 * 
 * PENJELASAN:
 * Mengubah data organisasi yang sudah ada
 * 
 * PARAMETER:
 * - $conn: Koneksi database
 * - $id: ID data yang akan diubah
 * - $nama: Nama baru
 * - $jabatan: Jabatan baru
 * 
 * RETURN: true jika berhasil, false jika gagal
 */

function updateOrganisasi($conn, $id, $nama, $jabatan) {
    $query = "UPDATE organisasi SET nama = ?, jabatan = ? WHERE id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssi", $nama, $jabatan, $id);
    
    if ($stmt->execute()) {
        return true;
    } else {
        echo "Error: " . $stmt->error;
        return false;
    }
}

/**
 * Fungsi: deleteOrganisasi()
 * 
 * PENJELASAN:
 * Menghapus data organisasi dari database
 * 
 * PARAMETER:
 * - $conn: Koneksi database
 * - $id: ID data yang akan dihapus
 * 
 * RETURN: true jika berhasil, false jika gagal
 */

function deleteOrganisasi($conn, $id) {
    $query = "DELETE FROM organisasi WHERE id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        return true;
    } else {
        echo "Error: " . $stmt->error;
        return false;
    }
}

/**
 * Fungsi: getCountByLevel()
 * 
 * PENJELASAN:
 * Menghitung jumlah data per level
 * 
 * PARAMETER:
 * - $conn: Koneksi database
 * - $level: Nomor level
 * 
 * RETURN: Jumlah data (integer)
 */

function getCountByLevel($conn, $level) {
    $query = "SELECT COUNT(*) as total FROM organisasi WHERE level = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $level);
    $stmt->execute();
    
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    return $row['total'];
}

/**
 * Fungsi: closeConnection()
 * 
 * PENJELASAN:
 * Menutup koneksi database
 * 
 * IMPORTANT: Selalu tutup koneksi database setelah selesai
 */

function closeConnection($conn) {
    $conn->close();
}

// ============================================
// 4. CONTOH PENGGUNAAN
// ============================================

/**
 * UNCOMMENT KODE DI BAWAH UNTUK TEST
 * 
 * Ini menunjukkan cara menggunakan fungsi-fungsi di atas
 */

/*
// Test 1: Ambil Pimpinan Yayasan
$pimpinan = getPimpinanYayasan($conn);
if ($pimpinan) {
    echo "Pimpinan: " . $pimpinan['nama'] . "<br>";
} else {
    echo "Data pimpinan tidak ditemukan<br>";
}

// Test 2: Ambil semua kepala bidang
$kepala_bidang = getKepalaSetiapBidang($conn);
foreach ($kepala_bidang as $bidang) {
    echo "Bidang: " . $bidang['nama'] . "<br>";
}

// Test 3: Insert data baru
insertOrganisasi($conn, 6, "Ahmad Suryanto", "Staff IT", "", "", "💻");

// Tutup koneksi
closeConnection($conn);
*/

?>