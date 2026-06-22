<?php

// Konfigurasi Data Sekolah agar dinamis
$nama_sekolah = "SMK Miftahul Jannah";
$slogan_sekolah = "Berilmu, Berkarakter, Berinovasi";
$nama_kepsek = "Prof. Dr. Nouval, S.T. M.T";
$jabatan_kepsek = "Kepala SMK Miftahul Jannah";

$title = "SMK Miftahul Jannah | Sambutan Kepala Sekolah";

$styles = [
    '/src/pages/sambutan-kepala-sekolah/style-sambutan-kepala-sekolah.css',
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
    
    <section class="hero-sambutan-kepala-sekolah">
        
        <div class="hero-content-sambutan-kepala-sekolah">
            <h1>Sambutan Kepala Sekolah</h1>
            <p>Berikut adalah sambutan dari Kepala Sekolah <?php echo $nama_kepsek; ?>.</p>
        </div>
            
    </section>
    <main class="container main-content">
        <div class="content-left">
            <div class="photo-bg-decorator"></div>
            <div class="photo-wrapper">
                <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Foto <?php echo $nama_kepsek; ?>" class="kepsek-img">
            </div>
            
            <div class="name-tag">
                <div class="name-top">
                    <h3><?php echo $nama_kepsek; ?></h3>
                </div>
                <div class="name-bottom">
                    <p><?php echo $jabatan_kepsek; ?></p>
                </div>
            </div>
        </div>
        
        <div class="content-right">
            <h1 class="page-title">Sambutan Kepala Sekolah</h1>
            <h2 class="page-subtitle"><?php echo $nama_sekolah; ?></h2>
    
            <div class="quote-box">
                <i class="fa-solid fa-quote-left quote-icon"></i>
                <p class="quote-text">"Visi kami adalah mencetak generasi vokasi yang unggul, berkarakter kuat, dan siap kerja secara global."</p>
            </div>
    
            <div class="speech-text">
                <p>Assalamualaikum Wr. Wb.</p>
                <p>Salam Sejahtera bagi kita semua...</p>
                <p>Selamat datang di website resmi <?php echo $nama_sekolah; ?>. Suatu kehormatan dan kebanggaan bagi kami untuk dapat menyajikan informasi seputar kegiatan sekolah melalui media digital ini kepada seluruh lapisan masyarakat, khususnya bagi para peserta didik, orang tua, dan calon siswa baru.</p>
                <p>Dalam upaya menuju era keterbukaan informasi, kami berkomitmen untuk terus berinovasi dalam mencetak generasi unggul, terampil, dan siap bersaing. Melalui berbagai program keahlian yang selaras dengan kebutuhan industri, kami berharap sekolah ini dapat menjadi jembatan kesuksesan masa depan anak bangsa.</p>
            </div>
    
            <div class="flex-footer-content">
                <div class="signature-section">
                    <p>Salam Hormat,</p>
                    <div class="signature-font">Prof. Nouval, S.T. M.T</div>
                    <p class="signature-name"><?php echo $nama_kepsek; ?></p>
                </div>
    
                <div class="vision-card">
                    <h4 class="vision-title">Visi & Misi Unggulan</h4>
                    <div class="vision-icons">
                        <div class="icon-item">
                            <div class="icon-circle"><i class="fa-solid fa-shield-check"></i></div>
                            <span>Karakter<br>Kuat</span>
                        </div>
                        <div class="icon-item">
                            <div class="icon-circle"><i class="fa-solid fa-globe"></i></div>
                            <span>Skill<br>Global</span>
                        </div>
                        <div class="icon-item">
                            <div class="icon-circle"><i class="fa-regular fa-lightbulb"></i></div>
                            <span>Inovasi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
        
    
    <?php include 'src/components/layouts/footer.php'; ?>
    
</body>
</html>


