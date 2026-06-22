<?php

$title = 'SMK Miftahul Jannah | Fasilitas';

$styles = [
    '/src/pages/fasilitas/style-fasilitas.css',
    '/src/components/css/footer.css',
    '/src/components/css/nav.css'
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php include __DIR__ . '/../../components/layouts/head.php'; ?>
</head>
<body>
    <?php include 'src/components/layouts/nav.php'; ?>
    
    <section class="hero-section">
        <div class="hero-container">
            <div class="hero-content">
                <h1 class="hero-title">Fasilitas Lengkap untuk<br>Ruangan Praktik</h1>
                <p class="hero-desc">
                    SMK Harapan Bangsa menyediakan fasilitas modern dan lengkap untuk menunjang proses pembelajaran berbasis praktik sesuai dengan kebutuhan industri.
                </p>
            </div>
            
            <div class="stats-card">
                <div class="stats-item">
                    <div class="stats-icon"><i class="fa-solid fa-building"></i></div>
                    <div class="stats-info">
                        <h3>20+</h3>
                        <p>Ruang & Laboratorium</p>
                    </div>
                </div>
                <div class="stats-item">
                    <div class="stats-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                    <div class="stats-info">
                        <h3>Peralatan Modern</h3>
                        <p>Sesuai Industri</p>
                    </div>
                </div>
                <div class="stats-item">
                    <div class="stats-icon"><i class="fa-solid fa-shield-halved"></i></div>
                    <div class="stats-info">
                        <h3>Aman & Nyaman</h3>
                        <p>Standar Keamanan Tinggi</p>
                    </div>
                </div>
                <div class="stats-item">
                    <div class="stats-icon"><i class="fa-solid fa-wifi"></i></div>
                    <div class="stats-info">
                        <h3>Internet Cepat</h3>
                        <p>Untuk Pembelajaran</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="main-facilities">
        <div class="section-header">
            <h2>Fasilitas Unggulan</h2>
        </div>

        <div class="facilities-grid">
            <div class="facility-card">
                <div class="card-img-wrapper">
                    <div class="img-placeholder"><i class="fa-solid fa-gears"></i></div>
                    <div class="card-icon"><i class="fa-solid fa-gear"></i></div>
                </div>
                <div class="card-body">
                    <h3>Laboratorium Teknik Mesin</h3>
                    <p>Dilengkapi mesin bubut, frais, las, dan peralatan praktik sesuai standar industri.</p>
                    <a href="#" class="btn-more">Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="facility-card">
                <div class="card-img-wrapper">
                    <div class="img-placeholder"><i class="fa-solid fa-laptop-code"></i></div>
                    <div class="card-icon"><i class="fa-solid fa-code"></i></div>
                </div>
                <div class="card-body">
                    <h3>Laboratorium Komputer</h3>
                    <p>Komputer spek tinggi, jaringan cepat, dan software pendukung pembelajaran.</p>
                    <a href="#" class="btn-more">Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="facility-card">
                <div class="card-img-wrapper">
                    <div class="img-placeholder"><i class="fa-solid fa-microchip"></i></div>
                    <div class="card-icon"><i class="fa-solid fa-microchip"></i></div>
                </div>
                <div class="card-body">
                    <h3>Laboratorium Teknik Elektronika</h3>
                    <p>Peralatan lengkap untuk praktik elektronika analog, digital, dan mikrokontroler.</p>
                    <a href="#" class="btn-more">Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="facility-card">
                <div class="card-img-wrapper">
                    <div class="img-placeholder"><i class="fa-solid fa-bolt"></i></div>
                    <div class="card-icon"><i class="fa-solid fa-bolt"></i></div>
                </div>
                <div class="card-body">
                    <h3>Bengkel Teknik Listrik</h3>
                    <p>Instalasi listrik, panel kontrol, dan peralatan praktik kelistrikan lengkap.</p>
                    <a href="#" class="btn-more">Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="facility-card">
                <div class="card-img-wrapper">
                    <div class="img-placeholder"><i class="fa-solid fa-car"></i></div>
                    <div class="card-icon"><i class="fa-solid fa-car"></i></div>
                </div>
                <div class="card-body">
                    <h3>Bengkel Otomotif</h3>
                    <p>Lift mobil, scanner, engine stand, dan peralatan praktik otomotif modern.</p>
                    <a href="#" class="btn-more">Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="facility-card">
                <div class="card-img-wrapper">
                    <div class="img-placeholder"><i class="fa-solid fa-briefcase"></i></div>
                    <div class="card-icon"><i class="fa-solid fa-users"></i></div>
                </div>
                <div class="card-body">
                    <h3>Ruang Praktik Bisnis</h3>
                    <p>Ruang praktik administrasi, akuntansi, pemasaran, dan kewirausahaan.</p>
                    <a href="#" class="btn-more">Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="facility-card">
                <div class="card-img-wrapper">
                    <div class="img-placeholder"><i class="fa-solid fa-video"></i></div>
                    <div class="card-icon"><i class="fa-solid fa-camera"></i></div>
                </div>
                <div class="card-body">
                    <h3>Studio Multimedia</h3>
                    <p>Studio foto & video, green screen, dan peralatan editing profesional.</p>
                    <a href="#" class="btn-more">Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="facility-card">
                <div class="card-img-wrapper">
                    <div class="img-placeholder"><i class="fa-solid fa-book-open"></i></div>
                    <div class="card-icon"><i class="fa-solid fa-book-open"></i></div>
                </div>
                <div class="card-body">
                    <h3>Perpustakaan</h3>
                    <p>Koleksi buku lengkap, ruang baca nyaman, dan akses digital learning.</p>
                    <a href="#" class="btn-more">Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <footer class="bottom-features">
        <div class="bottom-container">
            <div class="b-feature-item">
                <div class="bf-icon"><i class="fa-solid fa-building-shield"></i></div>
                <div class="bf-text">
                    <h4>Fasilitas Terawat</h4>
                    <p>Perawatan rutin dan standar keselamatan tinggi</p>
                </div>
            </div>
            <div class="b-feature-item">
                <div class="bf-icon"><i class="fa-solid fa-compass-drafting"></i></div>
                <div class="bf-text">
                    <h4>Peralatan Modern</h4>
                    <p>Update peralatan sesuai perkembangan industri</p>
                </div>
            </div>
            <div class="b-feature-item">
                <div class="bf-icon"><i class="fa-solid fa-laptop-house"></i></div>
                <div class="bf-text">
                    <h4>Pembelajaran Praktik 70%</h4>
                    <p>Lebih banyak praktik untuk kompetensi nyata</p>
                </div>
            </div>
            <div class="b-feature-item">
                <div class="bf-icon"><i class="fa-solid fa-seedling"></i></div>
                <div class="bf-text">
                    <h4>Lingkungan Nyaman</h4>
                    <p>Ruang belajar bersih, aman, dan kondusif</p>
                </div>
            </div>
        </div>
    </footer>

    <?php include 'src/components/layouts/footer.php'; ?>
</body>
</html>