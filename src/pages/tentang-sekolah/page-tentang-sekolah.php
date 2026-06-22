<?php

$title = 'SMK Miftahul Jannah | Tentang Sekolah';

$styles = [
    '/src/pages/tentang-sekolah/style-tentang-sekolah.css',
    '/src/components/css/footer.css',
    '/src/components/css/nav.css'
];
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <?php include __DIR__ . '/../../components/layouts/head.php' ?>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <?php include 'src/components/layouts/nav.php'; ?>

    <!-- Hero -->
    <section class="hero-tentang-sekolah">
        <div class="hero-overlay"></div>

        <div class="container hero-content">

            <div class="hero-left">
                <h1>Tentang Sekolah</h1>

                
                <p>
                    SMK Miftahul Jannah hadir untuk membentuk generasi
                    berilmu, berkarakter, dan siap menghadapi masa depan.
                </p>

               
            </div>

        </div>
    </section>
    <!-- About -->
    <section class="about">
        <div class="container">

            <div class="about-grid">

                <!-- Left -->
                <div class="about-text">

                    <h2>Sekolah yang Membangun Masa Depan</h2>

                    <p>
                        SMK Miftahul Jannah adalah sekolah menengah kejuruan yang berkomitmen untuk memberikan pendidikan berkualitas 
                        melalui pembelajaran yang inovatif, lingkungan yang positif, serta pengembangan karakter siswa secara menyeluruh.
                    </p>

                    <p>
                        Kami percaya bahwa setiap siswa memiliki potensi yang
                        luar biasa. Tugas kami adalah membimbing, menginspirasi,
                        dan memberikan kesempatan terbaik agar mereka tumbuh
                        menjadi pribadi yang bermanfaat bagi masyarakat dan
                        bangsa.
                    </p>

                    <a href="#" class="btn-secondary">
                        Lebih Lanjut Tentang Kami
                    </a>

                </div>

               

                <!-- Right Features -->
                <div class="feature-grid">

                    <div class="feature-card">
                        <div class="icon">🏅</div>
                        <h3>Sekolah Berkualitas</h3>
                        <p>
                            Kurikulum standar dengan pendekatan pembelajaran
                            aktif dan inovatif.
                        </p>
                    </div>

                    <div class="feature-card">
                        <div class="icon">👨‍🏫</div>
                        <h3>Guru Profesional</h3>
                        <p>
                            Tenaga pendidik kompeten dan berdedikasi tinggi.
                        </p>
                    </div>

                    <div class="feature-card">
                        <div class="icon">🏫</div>
                        <h3>Fasilitas Lengkap</h3>
                        <p>
                            Sarana dan prasarana modern untuk mendukung belajar.
                        </p>
                    </div>

                    <div class="feature-card">
                        <div class="icon">⭐</div>
                        <h3>Pengembangan Diri</h3>
                        <p>
                            Beragam kegiatan untuk mengembangkan bakat siswa.
                        </p>
                    </div>

                </div>

            </div>

        </div>
    </section>

    <!-- Stats -->
    <section class="stats">
        <div class="container">

            <div class="stats-wrapper">

                <div class="stat-item">
                    <div class="stat-icon">🎓</div>

                    <div>
                        <h3>32+</h3>
                        <h4>Tahun Pengalaman</h4>
                        <p>Menyelenggarakan pendidikan berkualitas.</p>
                    </div>
                </div>

                <div class="stat-item">
                    <div class="stat-icon">👥</div>

                    <div>
                        <h3>1.250+</h3>
                        <h4>Siswa Aktif</h4>
                        <p>Siswa dari berbagai daerah.</p>
                    </div>
                </div>

                <div class="stat-item">
                    <div class="stat-icon">📖</div>

                    <div>
                        <h3>50+</h3>
                        <h4>Guru & Staff</h4>
                        <p>Tenaga pendidik profesional.</p>
                    </div>
                </div>

                <div class="stat-item">
                    <div class="stat-icon">🏆</div>

                    <div>
                        <h3>120+</h3>
                        <h4>Prestasi</h4>
                        <p>Diraih di tingkat nasional.</p>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <?php include 'src/components/layouts/footer.php'; ?>
    
</body>
</html>