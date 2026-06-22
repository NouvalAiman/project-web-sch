<?php

$title = 'SMK Miftahul Jannah';

$styles = [
    '/src/pages/landing-page/css/style-data-statistik.css',
    '/src/pages/landing-page/css/style-ekstrakurikuler.css',
    '/src/pages/landing-page/css/style-home.css',
    '/src/pages/landing-page/css/style-keunggulan.css',
    '/src/pages/landing-page/css/style-program-kejuruan.css',
    '/src/pages/landing-page/css/style-profile.css',
    '/src/components/css/footer.css',
    '/src/components/css/nav.css'
];
?>


<!DOCTYPE html>
<html lang="id">


<head>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <?php include __DIR__ . '/../../components/layouts/head.php'; ?>
</head>

<body>
    <?php include 'src/components/layouts/nav.php'; ?>
    
        
    <main>

        <section id="home" class="home">
            
            <div class="home-bg"></div>
            <div class="home-overlay"></div>
            

                
                <!-- Content -->
                <div class="home-content">
                    <p class="home-subtitle">SELAMAT DATANG DI SMK MIFTAHUL JANNAH</p>
                    <h1 class="home-title">
                        Membentuk Generasi Unggul Berkarakter dan Siap Kerja
                    </h1>
                    <a href="/registrasi" class="home-btn">Daftar Sekarang</a>
                </div>

        </section>


        <section id="about" class="profile">

            <div class="profile-content luxury-reveal">

                <div class="container-profile">

                    <div class="profile-top">

                        <div class="profile-text">

                            <p class="label">PROFIL SEKOLAH</p>
                            <h1>MENGENAL SEKOLAH<br>MIFTAHUL JANNAH</h1>
                            <p class="description">
                                Sekolah Yayasan adalah lembaga pendidikan yang didirikan dengan tujuan
                                memberikan pendidikan berkualitas tinggi kepada siswa. Sekolah ini
                                menawarkan berbagai program akademik dan ekstrakurikuler untuk
                                mendukung perkembangan holistik siswa.
                            </p>

                        </div>
                        
                        <div class="profil-image">
                            <img src="/src/assets/image.png" alt="Sekolah" class="luxury-reveal">
                        </div>

                    </div>


                    <div class="profile-cards">
                        <div class="card">
                            <div class="icon">🏢</div>
                            <h3>VISI & MISI</h3>
                            <p>
                                Visi: Menjadi lembaga pendidikan unggul yang menghasilkan lulusan
                                berkualitas dan berkarakter. Misi: Menyediakan lingkungan belajar
                                yang inspiratif, mendukung pengembangan potensi siswa, dan
                                mempersiapkan mereka untuk menghadapi tantangan global.
                            </p>
                        </div>

                        <div class="card">
                            <div class="icon">📚</div>
                            <h3>PROGRAM PENDIDIKAN</h3>
                            <p>
                                Sekolah Yayasan menawarkan program pendidikan yang komprehensif,
                                termasuk kurikulum nasional dan internasional, serta berbagai
                                kegiatan ekstrakurikuler untuk mendukung perkembangan siswa.
                            </p>
                        </div>

                        <div class="card">
                            <div class="icon">👩‍🏫</div>
                            <h3>FASILITAS</h3>
                            <p>
                                Sekolah Yayasan dilengkapi dengan fasilitas modern, seperti laboratorium
                                komputer, perpustakaan, ruang olahraga, dan ruang seni untuk mendukung
                                proses belajar mengajar yang efektif.
                            </p>

                        </div>

                    </div>

                </div>

            </div>
            
        </section>



        <section id="jurusan" class="jurusan">
             <h2 class="jurusan-title luxury-reveal">Program Kejuruan</h2>
        
                <div class="jurusan-grid">
        
                    <div class="jurusan-card luxury-reveal">
                        <div class="jurusan-card-header">
                            <i class="fas fa-laptop-code"></i>
                            <h3>TKJ</h3>
                        </div>
                        <p>Fokus pada jaringan, komputer, dan teknologi modern.</p>
                    </div>
        
                    <div class="jurusan-card">
                        <div class="jurusan-card-header">
                            <i class="fas fa-chart-line"></i>
                            <h3>AKL</h3>
                        </div>
                        <p>Keuangan, akuntansi, dan manajemen bisnis profesional.</p>
                    </div>
        
                    <div class="jurusan-card">
                        <div class="jurusan-card-header">
                            <i class="fas fa-capsules"></i>
                            <h3>Farmasi</h3>
                        </div>
                        <p>Pengolahan, distribusi, dan analisis obat modern.</p>
                    </div>
        
                    <div class="jurusan-card">
                        <div class="jurusan-card-header">
                            <i class="fas fa-folder-open"></i>
                            <h3>OTKP</h3>
                        </div>
                        <p>Administrasi digital dan manajemen perkantoran.</p>
                    </div>

                    <div class="jurusan-card">
                        <div class="jurusan-card-header">
                            <i class="fas fa-cogs"></i>
                            <h3>MEKANIK</h3>
                        </div>
                        <p>Teknologi otomotif, perawatan, dan inovasi mekanik.</p>
                    </div>

                    <div class="jurusan-card">
                        <div class="jurusan-card-header">
                            <i class="fas fa-palette"></i>
                            <h3>RPL</h3>
                        </div>
                        <p>Pengembangan perangkat lunak, coding, dan teknologi digital.</p>
                    </div>

                    <div class="jurusan-card">
                        <div class="jurusan-card-header">
                            <i class="fas fa-briefcase"></i>
                            <h3>BDP</h3>
                        </div>
                        <p>Bisnis, manajemen, dan kewirausahaan untuk masa depan sukses.</p>
                    </div>

                    <div class="jurusan-card">
                        <div class="jurusan-card-header">
                            <i class="fas fa-briefcase"></i>
                            <h3>Multimedia</h3>
                        </div>
                        <p>Desain grafis, animasi, dan produksi media kreatif.</p>
                    </div>

        
                </div>
         </section>
        

         <section id="keunggulan" class="keunggulan">
             <h2 class="luxury-reveal">KEUNGGULAN</h2>
             
             <div class="grid">
                 
                 <div class="card">
                     <div class="icon">📘</div>
                    <h3>Standar Bahasa Internasional</h3>
                    <p>
                        Seluruh peserta didik wajib mengikuti sertifikasi TOEFL, TOEIC,
                        dan IELTS sebagai bagian dari University Preparation Curriculum.
                    </p>
                </div>
                
                <div class="card">
                    <div class="icon">🏛️</div>
                    <h3>University Preparation Curriculum</h3>
                    <p>
                        Program pendidikan yang dirancang untuk mempersiapkan siswa menghadapi tantangan pendidikan tinggi di level internasional.
                    </p>
                </div>
                
                <div class="card">
                    <div class="icon">🌐</div>
                    <h3>Program Bilingual</h3>
                    <p>
                        Pengembangan bahasa Arab dan Inggris secara intensif di sekolah
                        maupun asrama.
                    </p>
                </div>
                
                <div class="card">
                    <div class="icon">📊</div>
                    <h3>Scholastic Assessment Test (SAT)</h3>
                    <p>
                        Pembinaan intensif dan simulasi untuk menghadapi seleksi masuk
                        perguruan tinggi internasional.
                    </p>
                </div>

                <div class="card">
                    <div class="icon">🕌</div>
                    <h3>Dibimbing langsung Syeikh</h3>
                    <p>
                        Program takhassus dibimbing langsung oleh Syeikh Muhammad Mahdi
                        Al-Yamani.
                    </p>
                </div>
                
                <div class="card">
                    <div class="icon">📖</div>
                    <h3>Tahfizh 30 Juz Bersanad</h3>
                    <p>
                        Bimbingan tahfizh 20–30 juz dengan sanad riwayat Hafs dan lainnya.
                    </p>
                </div>
            </div>
        </section>

        
        
        <section id="ekstrakulikuler" class="ekstrakulikuler">
            <h2 class="luxury-reveal">Ekstrakurikuler</h2>
            
            <div class="grid">
                
                <a href="https://www.instagram.com/osissmkmj?igsh=NmYwd2wzOTAxZzd5" target="_blank" class="card-link" rel="noopener noreferrer">
                    <div class="osis_card" onclick="ubahCard_osis(this)">
                        <div class="icon">👨‍🏫</div>
                        <h3>OSIS</h3>
                        <p>
                            Organisasi Siswa Intra Sekolah untuk mengembangkan kepemimpinan siswa.
                        </p>
                    </div>
                </a>
                
                <div class="paskibra_card">
                    <div class="icon">🇮🇩</div>
                    <h3>PASKIBRA</h3>
                    <p>
                        Kegiatan paskibra untuk melatih kedisiplinan dan semangat nasionalisme siswa.
                    </p>
                </div>
                
                <div class="pramuka_card">
                    <div class="icon">⚜️</div>
                    <h3>PRAMUKA</h3>
                    <p>
                        Kegiatan pramuka untuk mengembangkan keterampilan bertahan hidup dan kepemimpinan siswa.
                    </p>
                </div>
                
                <div class="pmr_card">
                    <div class="icon">🇨🇭</div>
                    <h3>PMR</h3>
                    <p>
                        Kegiatan PMR untuk mengembangkan keterampilan pertolongan pertama dan kepedulian sosial siswa.
                    </p>
                </div>
                
                <div class="rohis_card">
                    <div class="icon">🫓</div>
                    <h3>ROHIS</h3>
                    <p>
                        Kegiatan ROHIS untuk mengembangkan keimanan dan ketakwaan siswa melalui kegiatan keagamaan.
                    </p>
                </div>
                
                <div class="futsal_card">
                    <div class="icon">⚽︎</div>
                    <h3>FUTSAL</h3>
                    <p>
                        Kegiatan futsal untuk mengembangkan kemampuan fisik dan kerja sama tim siswa.
                    </p>
                </div>
                
                <div class="voli_card">
                    <div class="icon">🏐</div>
                    <h3>VOLI</h3>
                    <p>
                        Kegiatan voli untuk mengembangkan kemampuan fisik dan kerja sama tim siswa.
                    </p>
                </div>
                
                <div class="hadroh_card">
                    <div class="icon">🪘</div>
                    <h3>HADROH</h3>
                    <p>
                        Kegiatan hadroh untuk mengembangkan kemampuan seni dan keagamaan siswa.
                    </p>
                </div>
                
                
            </div>
        </section>
        
        <section id="statistik" class="statistik">
    
            <div class="statistik-container">
                <!-- LEFT -->
                <div class="statistik-left">
                    <h2 class="luxury-reveal">DATA STATISTIK</h2>
                    <p class="luxury-reveal">
                        Data yang memberikan gambaran kuantitatif tentang jumlah siswa, guru,
                        mata pelajaran, dan fasilitas sebagai profil singkat sekolah.
                    </p>
    
                    <div class="statistik-image">
                        <img src="/src/assets/image.png" alt="Kegiatan siswa" class="luxury-reveal">
                    </div>
                </div>
    
                <!-- RIGHT -->
                <div class="statistik-right">
    
                    <div class="statistik-card">
                        <div class="statistik-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>1.078</h3>
                        <span>PESERTA DIDIK</span>
                    </div>
    
                    <div class="statistik-card">
                        <div class="statistik-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h3>18</h3>
                        <span>MATA PELAJARAN</span>
                    </div>
    
                    <div class="statistik-card">
                        <div class="statistik-icon">
                            <i class="fas fa-school"></i>
                        </div>
                        <h3>27</h3>
                        <span>RUANG KELAS</span>
                    </div>
    
                    <div class="statistik-card">
                        <div class="statistik-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <h3>68</h3>
                        <span>PERSONIL GURU</span>
                    </div>
    
                </div>
    
            </div>
        </section>

    </main>


    <?php include 'src/components/layouts/footer.php'; ?>





</body>

</html>