<?php

/**
 * STRUKTUR ORGANISASI SEKOLAH MAJU BERSAMA
 * File: index.php
 * Fungsi: File utama untuk menampilkan struktur organisasi sekolah
 */
 
// === KONEKSI DATABASE (OPTIONAL) ===
// Jika menggunakan database, uncomment kode di bawah ini
// $host = 'localhost';
// $user = 'root';
// $password = '';
// $database = 'sekolah_db';
// $conn = new mysqli($host, $user, $password, $database);
 
// === DATA STRUKTUR ORGANISASI (Bisa diganti dari database) ===
// Struktur organisasi disimpan dalam array untuk kemudahan
 
$strukturOrganisasi = array(
    // Level 1: Pimpinan Yayasan
    'pimpinan_yayasan' => array(
        'nama' => 'Drs. Heru Susanto, M.M.',
        'jabatan' => 'Pimpinan Yayasan',
        'foto' => 'https://via.placeholder.com/80/4C63A8/FFFFFF?text=HS',
        'icon' => '🏢'
    ),
    
    // Level 2: Kepala Sekolah
    'kepala_sekolah' => array(
        'nama' => 'Hj. Ratno Sari, S.Pd., M.Pd.',
        'jabatan' => 'Kepala Sekolah',
        'foto' => 'https://via.placeholder.com/80/7B68B5/FFFFFF?text=RS',
        'icon' => '📚'
    ),
    
    // Level 3: Wakil Kepala Sekolah
    'wakil_kepala' => array(
        'nama' => 'Bpk. M. Ridwan, S.Kom.',
        'jabatan' => 'Wakil Kepala Sekolah',
        'sub_jabatan' => 'Asdisistan',
        'foto' => 'https://via.placeholder.com/80/6B9BD1/FFFFFF?text=MR',
        'icon' => '⭐'
    ),
    
    // Level 4: Kepala Bidang (5 Bidang)
    'kepala_bidang' => array(
        array(
            'bidang' => 'TATA USAHA',
            'nama' => '5 Orang',
            'foto' => 'https://via.placeholder.com/70/4C63A8/FFFFFF?text=TU',
            'icon' => '📋'
        ),
        array(
            'bidang' => 'DAPODIK',
            'nama' => 'Dapodik',
            'foto' => 'https://via.placeholder.com/70/5B7BB8/FFFFFF?text=DP',
            'icon' => '💻'
        ),
        array(
            'bidang' => 'KESISWAAN',
            'nama' => 'Kesiswaan',
            'foto' => 'https://via.placeholder.com/70/6B8BC8/FFFFFF?text=KS',
            'icon' => '👨‍🎓'
        ),
        array(
            'bidang' => 'KURIKULUM',
            'nama' => 'Kurikulum',
            'foto' => 'https://via.placeholder.com/70/7B9BD8/FFFFFF?text=KK',
            'icon' => '📖'
        ),
        array(
            'bidang' => 'HUMAS',
            'nama' => 'Humas',
            'foto' => 'https://via.placeholder.com/70/8BABE8/FFFFFF?text=HM',
            'icon' => '📢'
        )
    ),
    
    // Level 5: Kepala Prodi (7 Kepala Prodi)
    'kaprodi' => array(
        array(
            'nama' => 'Tim PM',
            'jabatan' => 'Kepala Prodi',
            'sub_jabatan' => 'Timeseeker',
            'foto' => 'https://via.placeholder.com/70/4C63A8/FFFFFF?text=PM'
        ),
        array(
            'nama' => 'Merry Sati',
            'jabatan' => 'Kepala Prodi',
            'sub_jabatan' => 'Timeseeker',
            'foto' => 'https://via.placeholder.com/70/5B7BB8/FFFFFF?text=MS'
        ),
        array(
            'nama' => 'Antos Sudijon',
            'jabatan' => 'Kepala Prodi',
            'sub_jabatan' => 'Timeseeker',
            'foto' => 'https://via.placeholder.com/70/6B8BC8/FFFFFF?text=AS'
        ),
        array(
            'nama' => 'Utep Rohman',
            'jabatan' => 'Kepala Prodi',
            'sub_jabatan' => 'Timeseeker',
            'foto' => 'https://via.placeholder.com/70/7B9BD8/FFFFFF?text=UR'
        ),
        array(
            'nama' => 'Ranu Suryatma',
            'jabatan' => 'Kepala Prodi',
            'sub_jabatan' => 'Timeseeker',
            'foto' => 'https://via.placeholder.com/70/8BABE8/FFFFFF?text=RS'
        ),
        array(
            'nama' => 'Fandi Ahmad',
            'jabatan' => 'Kepala Prodi',
            'sub_jabatan' => 'Timeseeker',
            'foto' => 'https://via.placeholder.com/70/9BBBE8/FFFFFF?text=FA'
        ),
        array(
            'nama' => 'Unknown',
            'jabatan' => 'Kepala Prodi',
            'sub_jabatan' => 'Timeseeker',
            'foto' => 'https://via.placeholder.com/70/ABCBE8/FFFFFF?text=UN'
        )
    )
);
 

$title = 'SMK Miftahul Jannah | Struktur Sekolah';

$styles = [
    '/src/pages/struktur-sekolah/style-struktur-sekolah.css',   
    '/src/components/css/footer.css',
    '/src/components/css/nav.css'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/../../components/layouts/head.php'; ?>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    
    <?php include 'src/components/layouts/nav.php'; ?>
    
    <section class="hero-struktur-sekolah">
        <div class="hero-content-struktur-sekolah">
            <h2 style="font-size: 42px; margin-bottom: 10px;">Struktur Sekolah</h2>
            <p>Struktur organisasi sekolah yang menjelaskan hierarki dan <br>
               tanggung jawab setiap elemen dalam pengelolaan dan operasional sekolah.</p>
        </div>
    </section>

 <!-- Container Utama -->
    <div class="container">
        
        <!-- Judul dan Header -->
        <div class="header">
            <h1 class="title">SEKOLAH MAJU BERSAMA</h1>
            <p class="subtitle">STRUKTUR ORGANISASI</p>
        </div>
        
        <!-- Konten Struktur Organisasi -->
        <div class="organizational-chart">
            
            <!-- LEVEL 1: PIMPINAN YAYASAN -->
            <div class="level level-1">
                <div class="card card-primary">
                    <div class="card-number">1. PIMPINAN YAYASAN</div>
                    <div class="card-icon"><?php echo $strukturOrganisasi['pimpinan_yayasan']['icon']; ?></div>
                    <img src="<?php echo $strukturOrganisasi['pimpinan_yayasan']['foto']; ?>" 
                         alt="<?php echo $strukturOrganisasi['pimpinan_yayasan']['nama']; ?>" 
                         class="card-photo">
                    <h3 class="card-name"><?php echo $strukturOrganisasi['pimpinan_yayasan']['nama']; ?></h3>
                    <p class="card-title"><?php echo $strukturOrganisasi['pimpinan_yayasan']['jabatan']; ?></p>
                </div>
            </div>
            
            <!-- Garis Penghubung Level 1 ke Level 2 -->
            <div class="connector connector-vertical"></div>
            
            <!-- LEVEL 2: KEPALA SEKOLAH -->
            <div class="level level-2">
                <div class="card card-secondary">
                    <div class="card-number">2. KEPALA SEKOLAH</div>
                    <div class="card-icon"><?php echo $strukturOrganisasi['kepala_sekolah']['icon']; ?></div>
                    <img src="<?php echo $strukturOrganisasi['kepala_sekolah']['foto']; ?>" 
                         alt="<?php echo $strukturOrganisasi['kepala_sekolah']['nama']; ?>" 
                         class="card-photo">
                    <h3 class="card-name"><?php echo $strukturOrganisasi['kepala_sekolah']['nama']; ?></h3>
                    <p class="card-title"><?php echo $strukturOrganisasi['kepala_sekolah']['jabatan']; ?></p>
                </div>
            </div>
            
            <!-- Garis Penghubung Level 2 ke Level 3 -->
            <div class="connector connector-vertical"></div>
            
            <!-- LEVEL 3: WAKIL KEPALA SEKOLAH -->
            <div class="level level-3">
                <div class="card card-tertiary">
                    <div class="card-number">3. WAKIL KEPALA SEKOLAH</div>
                    <div class="card-icon"><?php echo $strukturOrganisasi['wakil_kepala']['icon']; ?></div>
                    <img src="<?php echo $strukturOrganisasi['wakil_kepala']['foto']; ?>" 
                         alt="<?php echo $strukturOrganisasi['wakil_kepala']['nama']; ?>" 
                         class="card-photo">
                    <h3 class="card-name"><?php echo $strukturOrganisasi['wakil_kepala']['nama']; ?></h3>
                    <p class="card-title"><?php echo $strukturOrganisasi['wakil_kepala']['jabatan']; ?></p>
                    <p class="card-subtitle"><?php echo $strukturOrganisasi['wakil_kepala']['sub_jabatan']; ?></p>
                </div>
            </div>
            
            <!-- Garis Penghubung Level 3 ke Level 4 -->
            <div class="connector connector-vertical"></div>
            
            <!-- LEVEL 4: KEPALA BIDANG (5 BIDANG) -->
            <div class="level level-4">
                <div class="connector connector-horizontal-container">
                    <div class="connector connector-horizontal"></div>
                </div>
                
                <div class="cards-grid">
                    <?php 
                    // Loop untuk menampilkan 5 kepala bidang
                    foreach($strukturOrganisasi['kepala_bidang'] as $index => $bidang): 
                    ?>
                    <div class="card card-level-4">
                        <div class="connector connector-vertical-short"></div>
                        <div class="card-content">
                            <div class="card-icon large-icon"><?php echo $bidang['icon']; ?></div>
                            <h4 class="bidang-name"><?php echo $bidang['bidang']; ?></h4>
                            <p class="bidang-subtitle"><?php echo $bidang['nama']; ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Garis Penghubung Level 4 ke Level 5 -->
            <div class="connector connector-vertical"></div>
            
            <!-- LEVEL 5: KEPALA PRODI (7 ORANG) -->
            <div class="level level-5">
                <div class="kaprodi-header">
                    <h3>5. KAPRODI (7 ORANG)</h3>
                </div>
                
                <div class="connector connector-horizontal-container">
                    <div class="connector connector-horizontal"></div>
                </div>
                
                <div class="kaprodi-grid">
                    <?php 
                    // Loop untuk menampilkan 7 kaprodi
                    foreach($strukturOrganisasi['kaprodi'] as $kaprodi): 
                    ?>
                    <div class="kaprodi-card">
                        <div class="connector connector-vertical-short"></div>
                        <div class="kaprodi-content">
                            <img src="<?php echo $kaprodi['foto']; ?>" 
                                 alt="<?php echo $kaprodi['nama']; ?>" 
                                 class="kaprodi-photo">
                            <h5 class="kaprodi-name"><?php echo $kaprodi['nama']; ?></h5>
                            <p class="kaprodi-title"><?php echo $kaprodi['jabatan']; ?></p>
                            <p class="kaprodi-subtitle"><?php echo $kaprodi['sub_jabatan']; ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
        </div>
        <!-- End Struktur Organisasi -->
        
    </div>
    <!-- End Container -->




    

    <div class="struktur-sekolah">


        <!-- 3. LEADERSHIP SECTION (Layout Centered Card) -->
        <div class="section-title">
            <h2>Pimpinan Yayasan</h2>
        </div>

        <div class="leader-container">
            <div class="leader-avatar">
                <!-- Placeholder foto formal kepala sekolah -->
                <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=400&auto=format&fit=crop"
                    alt="Kepala Sekolah">
            </div>
            <div class="leader-info">
                <h3>Prof. Dr. Nouval, S.T. M.T</h3>
                <span class="title">Kepala Yayasan</span>
                <p>"Pendidikan bukan sekadar transfer ilmu, melainkan proses mengasah potensi, membangun karakter, dan
                    menyalakan rasa ingin tahu siswa agar mereka siap menjadi inovator di masa depan."</p>
            </div>

        </div>

         <div class="section-title">
            <h2>Kepala Sekolah</h2>
        </div>

         <div class="leader-container">
            <div class="leader-avatar">
                <!-- Placeholder foto formal kepala sekolah -->
                <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=400&auto=format&fit=crop"
                    alt="Kepala Sekolah">
            </div>
            <div class="leader-info">
                <h3>Prof. Dr. Aiman, S.T. M.T</h3>
                <span class="title">Kepala Sekolah</span>
                <p>"Pendidikan bukan sekadar transfer ilmu, melainkan proses mengasah potensi, membangun karakter, dan
                    menyalakan rasa ingin tahu siswa agar mereka siap menjadi inovator di masa depan."</p>
            </div>

        </div>

        <!-- 4. STATISTIK / INFORMASI CEPAT (Layout Grid Metric) -->
        <div class="section-title">
            <h2>Sekolah Dalam Angka</h2>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">1,200+</div>
                <div class="stat-label">Siswa Aktif</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">45</div>
                <div class="stat-label">Staf Pengajar Ahli</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">12</div>
                <div class="stat-label">Lab Komputer & Praktik</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">98%</div>
                <div class="stat-label">Keterserapan Kerja</div>
            </div>
        </div>

    </div>


   
        <div style="text-align: center; padding: 400px;">
        <h1>Struktur Sekolah</h1>
        <p>Informasi tentang struktur sekolah akan ditampilkan di sini.</p>
        </div>
    <?php include 'src/components/layouts/footer.php'; ?>

</body>
</html> 