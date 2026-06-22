<?php

$title = 'SMK Miftahul Jannah | Gallery';

$styles = [
    '/src/pages/gallery/style-gallery.css',
    '/src/components/css/footer.css',
    '/src/components/css/nav.css'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/../../components/layouts/head.php'; ?>
</head>
<body>
     <?php include 'src/components/layouts/nav.php';?>

     <section class="hero-gallery">
        <div class="hero-content-gallery">
            <h2>Galeri Foto & Kegiatan</h2>
            <p>galeri foto dan kegiatan sekolah</p>
        </div>
    </section>
        
        <main class="main-wrapper">
            
            <section class="gallery-section">
                <h1 class="section-title">Galeri Foto & Kegiatan</h1>
                
                <div class="filter-container">
                    <button class="filter-btn active">Semua</button>
                    <button class="filter-btn">Akademik</button>
                    <button class="filter-btn">Eskul</button>
                    <button class="filter-btn">Fasilitas</button>
                    <button class="filter-btn">Acara Sekolah</button>
                    <button class="filter-btn">Video</button>
                </div>
        
                <div class="gallery-grid">
                    <?php
                    // Data dummy untuk kartu galeri sesuai gambar
                    $galleries = [
                        ['img' => 'https://via.placeholder.com/400x250', 'title' => 'Teknik Mesin Praktik', 'tag' => 'Administrasi', 'type' => 'image'],
                        ['img' => 'https://via.placeholder.com/400x250', 'title' => 'Kelas RPL', 'tag' => 'RPL', 'type' => 'image'],
                        ['img' => 'https://via.placeholder.com/400x250', 'title' => 'Pentas Seni 2024', 'tag' => 'Eskul', 'type' => 'image'],
                        ['img' => 'https://via.placeholder.com/400x250', 'title' => 'Video Profil Sekolah', 'tag' => '', 'type' => 'video'],
                        ['img' => 'https://via.placeholder.com/400x250', 'title' => 'Eskul Olahraga', 'tag' => 'Olahraga', 'type' => 'image'],
                        ['img' => 'https://via.placeholder.com/400x250', 'title' => 'Proyek Inovasi Siswa', 'tag' => 'Eskul', 'type' => 'image'],
                    ];
        
                    foreach ($galleries as $item): ?>
                        <div class="gallery-card">
                            <div class="card-media">
                                <img src="<?= $item['img'] ?>" alt="<?= $item['title'] ?>">
                                <?php if ($item['type'] === 'video'): ?>
                                    <div class="play-button"><i class="fa-solid fa-circle-play"></i></div>
                                <?php endif; ?>
                            </div>
                            <div class="card-footer-gallery">
                                <span class="card-title"><?= $item['title'] ?></span>
                                <?php if (!empty($item['tag'])): ?>
                                    <span class="card-tag"><?= $item['tag'] ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        
            <aside class="sidebar-section">
                <div class="sidebar-card">
                    <div class="sidebar-header">
                        <h3>Highlight Kegiatan Terbaru</h3>
                        <div class="action-icons">
                            <button><i class="fa-regular fa-thumbs-up"></i></button>
                            <button><i class="fa-regular fa-thumbs-down"></i></button>
                            <button><i class="fa-solid fa-share-nodes"></i></button>
                        </div>
                    </div>
                    
                    <div class="sidebar-list">
                        <?php
                        $highlights = [
                            'Teknik Mesin Praktik', 'Kelas RPL', 'Pentas Seni 2024', 
                            'Pentas Seni 2024', 'Pentas Inouli Siswa', 'Proyek Inovasi Siswa'
                        ];
                        foreach ($highlights as $hl): ?>
                            <div class="sidebar-item">
                                <img src="https://via.placeholder.com/50x50" alt="thumb">
                                <span><?= $hl ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </aside>
        
        </main>
        
        <?php include 'src/components/layouts/footer.php'; ?>
</body>
</html>
