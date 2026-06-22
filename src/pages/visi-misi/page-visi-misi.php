<?php

$title = 'SMK Miftahul Jannah | Visi & Misi';

$styles = [
    '/src/pages/visi-misi/style-visi-misi.css',
    '/src/components/css/footer.css',
    '/src/components/css/nav.css'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php include __DIR__ . '/../../components/layouts/head.php'; ?>
</head>
<body>
    <?php include 'src/components/layouts/nav.php'; ?>


  <section class="hero-visi-misi">
        <div class="hero-content-visi-misi">
            <h2>Visi & Misi</h2>
            <p>Komitmen kami untuk mencetak generasi yang berilmu, berkarakter, dan berprestasi.</p>
        </div>
    </section>

    <main class="main-container-visi-misi">
        
        <section class="visi-misi-grid">
            <div class="card-visi">
                <div class="visi-icon-circle">
                    <div class="visi-icon-inner">
                        <i class="fa-solid fa-crosshairs"></i>
                    </div>
                </div>
                <h3>Visi</h3>
                <p>Menjadi sekolah unggulan yang mencetak generasi berilmu, berkarakter, berprestasi, dan berwawasan global.</p>
                <div class="visi-line"></div>
            </div>

            <div class="card-misi">
                <div class="misi-header">MISI</div>
                <div class="misi-list">
                    
                    <div class="misi-item">
                        <div class="misi-icon-box"><i class="fa-solid fa-book-open"></i></div>
                        <div class="misi-number">01</div>
                        <div class="misi-text">Menyelenggarakan pendidikan berkualitas sesuai standar nasional dan internasional.</div>
                    </div>

                    <div class="misi-item">
                        <div class="misi-icon-box"><i class="fa-solid fa-user-check"></i></div>
                        <div class="misi-number">02</div>
                        <div class="misi-text">Membentuk karakter siswa yang berakhlak mulia, disiplin, dan bertanggung jawab.</div>
                    </div>

                    <div class="misi-item">
                        <div class="misi-icon-box"><i class="fa-solid fa-graduation-cap"></i></div>
                        <div class="misi-number">03</div>
                        <div class="misi-text">Mengembangkan potensi akademik dan non-akademik siswa secara optimal.</div>
                    </div>

                    <div class="misi-item">
                        <div class="misi-icon-box"><i class="fa-solid fa-lightbulb"></i></div>
                        <div class="misi-number">04</div>
                        <div class="misi-text">Menumbuhkan budaya literasi, inovasi, dan kreativitas di lingkungan sekolah.</div>
                    </div>

                    <div class="misi-item">
                        <div class="misi-icon-box"><i class="fa-solid fa-earth-americas"></i></div>
                        <div class="misi-number">05</div>
                        <div class="misi-text">Mempersiapkan siswa untuk menghadapi tantangan global dengan kompetensi abad 21.</div>
                    </div>

                </div>
            </div>
        </section>

        <section class="tujuan-section">
            <h3 class="section-title">Tujuan Sekolah</h3>
            <div class="tujuan-grid">
                
                <div class="card-tujuan">
                    <div class="tujuan-icon-circle"><i class="fa-solid fa-book-open"></i></div>
                    <h4>Pendidikan Berkualitas</h4>
                    <p>Memberikan pembelajaran bermutu tinggi yang relevan dengan perkembangan zaman.</p>
                </div>

                <div class="card-tujuan">
                    <div class="tujuan-icon-circle"><i class="fa-solid fa-user-gear"></i></div>
                    <h4>Karakter Kuat</h4>
                    <p>Membentuk kepribadian siswa yang berintegritas, disiplin, dan berempati.</p>
                </div>

                <div class="card-tujuan">
                    <div class="tujuan-icon-circle"><i class="fa-solid fa-trophy"></i></div>
                    <h4>Prestasi Optimal</h4>
                    <p>Mendorong siswa untuk meraih prestasi akademik maupun non-akademik.</p>
                </div>

                <div class="card-tujuan">
                    <div class="tujuan-icon-circle"><i class="fa-solid fa-globe"></i></div>
                    <h4>Wawasan Global</h4>
                    <p>Menyiapkan siswa menjadi pembelajar sepanjang hayat dengan perspektif global.</p>
                </div>

                <div class="card-tujuan">
                    <div class="tujuan-icon-circle"><i class="fa-solid fa-hand-holding-heart"></i></div>
                    <h4>Kontribusi Positif</h4>
                    <p>Menjadi agen perubahan yang memberi manfaat bagi masyarakat dan lingkungan.</p>
                </div>

            </div>
        </section>

        <footer class="quote-banner">
            <div class="quote-content">
                <i class="fa-solid fa-quote-left"></i> 
                Bersama membangun masa depan gemilang melalui pendidikan yang menginspirasi dan memberdayakan setiap siswa. 
                <i class="fa-solid fa-quote-right"></i>
            </div>
        </footer>

    </main>



    </div>
    <?php include 'src/components/layouts/footer.php'; ?>
</body>
</html>