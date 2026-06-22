# STRUKTUR ORGANISASI SEKOLAH MAJU BERSAMA

Dokumentasi lengkap untuk implementasi Struktur Organisasi Sekolah menggunakan PHP dan CSS Vanilla.

## 📋 Daftar Isi
1. [Pengenalan](#pengenalan)
2. [Persyaratan Sistem](#persyaratan-sistem)
3. [Instalasi](#instalasi)
4. [Struktur File](#struktur-file)
5. [Penjelasan Kode](#penjelasan-kode)
6. [Cara Menggunakan Database](#cara-menggunakan-database)
7. [Responsive & Browser Support](#responsive--browser-support)
8. [Troubleshooting](#troubleshooting)

---

## 🎯 Pengenalan

Proyek ini adalah implementasi struktur organisasi sekolah yang responsif dan modern menggunakan:
- **Backend**: PHP (untuk data management)
- **Frontend**: HTML5 dan CSS3 Vanilla
- **Fitur**: Fully responsive, hover effects, smooth animations

### Struktur Organisasi yang Ditampilkan:
```
Level 1: Pimpinan Yayasan
   ↓
Level 2: Kepala Sekolah
   ↓
Level 3: Wakil Kepala Sekolah
   ↓
Level 4: 5 Kepala Bidang (Tata Usaha, Dapodik, Kesiswaan, Kurikulum, Humas)
   ↓
Level 5: 7 Kepala Prodi
```

---

## 💻 Persyaratan Sistem

### Minimum Requirements:
- **Server**: Apache/Nginx dengan PHP 7.0+
- **Browser**: Chrome, Firefox, Safari, Edge (semua versi terbaru)
- **Memory**: 256MB RAM minimum
- **Disk Space**: 10MB untuk file project

### Recommended:
- PHP 8.0+
- MySQL/MariaDB (untuk database - optional)
- Modern browser dengan support ES6

---

## 🚀 Instalasi

### Opsi 1: Menggunakan Local Server (XAMPP/WAMP)

1. **Download & Install XAMPP**
   - Download dari: https://www.apachefriends.org/
   - Instalasi sesuai OS Anda

2. **Copy File Project**
   ```bash
   # Windows
   Copy file ke: C:\xampp\htdocs\sekolah_organisasi\
   
   # Linux
   Copy file ke: /opt/lampp/htdocs/sekolah_organisasi/
   
   # macOS
   Copy file ke: /Applications/XAMPP/htdocs/sekolah_organisasi/
   ```

3. **Jalankan Apache**
   - Buka XAMPP Control Panel
   - Klik "Start" pada Apache

4. **Akses via Browser**
   ```
   http://localhost/sekolah_organisasi/
   ```

### Opsi 2: Menggunakan PHP Built-in Server

```bash
# Navigate ke folder project
cd sekolah_organisasi

# Jalankan built-in server
php -S localhost:8000

# Akses browser
# http://localhost:8000/
```

### Opsi 3: Menggunakan Web Hosting

1. Upload file via FTP/SFTP ke folder public_html
2. Pastikan server support PHP
3. Akses via domain Anda

---

## 📁 Struktur File

```
sekolah_organisasi/
├── index.php          # File utama (PHP + HTML)
├── styles.css         # Stylesheet lengkap
├── database.php       # Config database (optional)
├── data.json          # Data struktur organisasi (alternative)
├── README.md          # File dokumentasi ini
└── images/            # Folder untuk foto (optional)
    ├── person1.jpg
    ├── person2.jpg
    └── ...
```

---

## 📖 Penjelasan Kode

### A. File: index.php

#### 1. **Bagian Data Struktur Organisasi**
```php
$strukturOrganisasi = array(
    'pimpinan_yayasan' => array(
        'nama' => 'Drs. Heru Susanto, M.M.',
        'jabatan' => 'Pimpinan Yayasan',
        'foto' => 'https://via.placeholder.com/80/4C63A8/FFFFFF?text=HS',
        'icon' => '🏢'
    ),
    // ... data lainnya
);
```

**PENJELASAN:**
- Menyimpan semua data organisasi dalam array PHP
- Memudahkan untuk mengubah data tanpa edit HTML
- Setiap orang memiliki: nama, jabatan, foto, dan icon
- Data bisa diganti dari database dengan query SQL

#### 2. **Bagian HTML Loop untuk Dinamis**
```php
<?php foreach($strukturOrganisasi['kepala_bidang'] as $index => $bidang): ?>
    <div class="card card-level-4">
        <h4 class="bidang-name"><?php echo $bidang['bidang']; ?></h4>
        <p class="bidang-subtitle"><?php echo $bidang['nama']; ?></p>
    </div>
<?php endforeach; ?>
```

**PENJELASAN:**
- `foreach` loop menampilkan data berkali-kali sesuai jumlah data
- `echo` untuk mencetak data dari array ke HTML
- Jika ada 5 kepala bidang, otomatis membuat 5 kartu
- Lebih efisien dan flexible dibanding hardcode

#### 3. **Koneksi Database (Optional)**
```php
// Uncomment untuk menggunakan database
// $conn = new mysqli($host, $user, $password, $database);
// $result = $conn->query("SELECT * FROM organisasi");
// while($row = $result->fetch_assoc()) { ... }
```

**PENJELASAN:**
- Bagian ini untuk koneksi MySQL (optional)
- Bisa diganti dengan file JSON atau API
- Fleksibel untuk berbagai sumber data

---

### B. File: styles.css

#### 1. **CSS Variables (Variabel Warna & Spacing)**
```css
:root {
    --color-primary: #4C63A8;
    --color-secondary: #6B8BB8;
    --spacing-lg: 20px;
}
```

**PENJELASAN:**
- Menggunakan CSS Variables untuk maintainability
- Mengubah warna = cukup ubah di :root
- Konsistensi spacing di seluruh halaman
- Mudah di-customize

#### 2. **Card Styling (Gaya Kotak)**
```css
.card {
    padding: var(--spacing-lg);
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}
```

**PENJELASAN:**
- `box-shadow`: Memberikan efek 3D pada kartu
- `border-radius`: Membuat sudut kartu melengkung
- `:hover`: Efek ketika mouse di atas kartu
- `transition`: Animasi smooth saat hover
- `transform: translateY(-5px)`: Kartu naik 5px saat hover

#### 3. **Grid Layout (Tata Letak Responsif)**
```css
.cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: var(--spacing-lg);
}
```

**PENJELASAN:**
- `display: grid`: Menggunakan CSS Grid
- `auto-fit`: Otomatis sesuai lebar layar
- `minmax(140px, 1fr)`: Minimum 140px, maksimal 1 bagian
- Responsive otomatis di berbagai ukuran layar

#### 4. **Media Query (Responsive Design)**
```css
@media (max-width: 768px) {
    .card {
        min-width: 160px;
        padding: var(--spacing-md);
    }
    .cards-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}
```

**PENJELASAN:**
- `@media`: Aturan berbeda untuk ukuran layar tertentu
- `(max-width: 768px)`: Untuk tablet & mobile
- Menyesuaikan ukuran dan jumlah kolom di mobile
- Meningkatkan UX di berbagai device

---

## 🔄 Cara Menggunakan Database

### Opsi 1: Menggunakan MySQL

#### Step 1: Buat Database
```sql
CREATE DATABASE sekolah_db;

CREATE TABLE organisasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    level INT,
    nama VARCHAR(100),
    jabatan VARCHAR(100),
    sub_jabatan VARCHAR(100),
    foto VARCHAR(255),
    icon VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO organisasi (level, nama, jabatan, icon) VALUES
(1, 'Drs. Heru Susanto, M.M.', 'Pimpinan Yayasan', '🏢'),
(2, 'Hj. Ratno Sari, S.Pd., M.Pd.', 'Kepala Sekolah', '📚');
```

#### Step 2: Modifikasi index.php
```php
// Ganti bagian data array dengan query database
$query = "SELECT * FROM organisasi WHERE level = 1 LIMIT 1";
$result = $conn->query($query);
$pimpinan = $result->fetch_assoc();

// Gunakan di HTML
<h3><?php echo $pimpinan['nama']; ?></h3>
```

### Opsi 2: Menggunakan JSON File (Lebih sederhana)

#### Buat file: data.json
```json
{
  "pimpinan_yayasan": {
    "nama": "Drs. Heru Susanto, M.M.",
    "jabatan": "Pimpinan Yayasan",
    "icon": "🏢"
  },
  "kepala_bidang": [
    {"bidang": "TATA USAHA", "nama": "5 Orang"},
    {"bidang": "DAPODIK", "nama": "Dapodik"}
  ]
}
```

#### Load di PHP:
```php
$data = json_decode(file_get_contents('data.json'), true);
$strukturOrganisasi = $data;
```

### Opsi 3: Menggunakan REST API

```php
// Di index.php
$api_url = 'https://your-api.com/organisasi';
$response = file_get_contents($api_url);
$strukturOrganisasi = json_decode($response, true);
```

---

## 📱 Responsive & Browser Support

### Breakpoints (Titik Responsive):
```css
Desktop:      > 1024px  (Layout penuh)
Tablet:       768px - 1024px  (3 kolom)
Mobile:       < 768px   (2 kolom)
Small Phone:  < 480px   (Kolom tunggal atau 2)
```

### Browser Support:
| Browser | Support | Version |
|---------|---------|---------|
| Chrome  | ✅ Full  | 80+     |
| Firefox | ✅ Full  | 75+     |
| Safari  | ✅ Full  | 12+     |
| Edge    | ✅ Full  | 80+     |
| IE 11   | ⚠️ Partial | CSS Grid limited |

---

## 🎨 Customize Desain

### 1. Mengubah Warna
Edit di styles.css:
```css
:root {
    --color-primary: #4C63A8;    /* Ubah warna utama di sini */
    --color-secondary: #6B8BB8;  /* Ubah warna sekunder */
}
```

### 2. Mengubah Font
```css
body {
    font-family: 'Arial', sans-serif;  /* Ubah font di sini */
}
```

### 3. Mengubah Spacing
```css
:root {
    --spacing-lg: 30px;  /* Ubah jarak/spasi */
}
```

### 4. Mengubah Border Radius (Kelengkungan)
```css
.card {
    border-radius: 20px;  /* Ubah angka untuk lebih/kurang curved */
}
```

---

## 🔧 Troubleshooting

### Problem 1: Halaman Blank / Error
**Solusi:**
- Pastikan PHP sudah terinstall: `php -v`
- Periksa error log di browser (F12 > Console)
- Pastikan file styles.css ter-link dengan benar

### Problem 2: Gambar/Foto Tidak Muncul
**Solusi:**
- Ganti URL placeholder dengan URL foto real
- Pastikan folder images/ sudah ada
- Check URL di browser (copy-paste URL)

### Problem 3: Layout Berantakan
**Solusi:**
- Clear browser cache (Ctrl+Shift+Delete)
- Coba di browser lain
- Periksa media query CSS sesuai ukuran layar

### Problem 4: Foto Tidak Responsive
**Solusi:**
Tambahkan di styles.css:
```css
img {
    max-width: 100%;
    height: auto;
    display: block;
}
```

---

## 📚 Referensi & Resources

### Dokumentasi:
- [PHP Official Docs](https://www.php.net/manual/)
- [CSS Grid Guide](https://css-tricks.com/snippets/css/complete-guide-grid/)
- [MDN Web Docs](https://developer.mozilla.org/)

### Tools:
- [Placeholder Images](https://via.placeholder.com)
- [Color Palette Generator](https://coolors.co)
- [CSS Gradient Maker](https://cssgradient.io)

---

## 💡 Tips & Best Practices

1. **Performance**: Gunakan foto dengan ukuran kecil (<200KB)
2. **SEO**: Tambahkan meta tags untuk deskripsi halaman
3. **Security**: Validasi input data sebelum display
4. **Maintenance**: Update data secara berkala
5. **Backup**: Backup database & file secara rutin

---

## 📄 Lisensi & Hak Cipta

Proyek ini bebas digunakan untuk keperluan pendidikan dan komersial.

---

## 📞 Dukungan

Jika ada pertanyaan atau menemukan bug, silakan hubungi atau buat issue.

---

## ✨ Changelog

### v1.0.0 (2024)
- Initial release
- Support untuk 5 level organisasi
- Responsive design
- Hover effects dan animations

---

**Last Updated**: 2024
**Version**: 1.0.0
**Status**: Stable ✅