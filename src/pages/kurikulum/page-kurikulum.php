<?php

$title = 'SMK Miftahul Jannah | SPMB 2026';

$styles = [
    '/src/pages/kurikulum/style-kurikulum.css',
    '/src/components/css/footer.css',
    '/src/components/css/nav.css'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <?php include __DIR__ . '/../../components/layouts/head.php'; ?>
</head>
<body>
    <?php include 'src/components/layouts/nav.php' ?>
    
    <section class="hero-kurikulum">

        <div class="hero-content-kurikulum">

            <div class="hero-left">
                <div class="hero-title-kurikulum">
                    <h2>Kurikulum yang Relevan, <br><span>Siap untuk Masa Depan</span></h2>
                    <p class="hero-desc">Kurikulum SMK Harapan Bangsa dirancang sesuai standar nasional dan kebutuhan
                        dunia kerja industri.</p>
                </div>

                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z">
                                </path>
                            </svg>
                        </div>
                        <span>Berbasis Kompetensi</span>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                </path>
                            </svg>
                        </div>
                        <span>Relevan dengan Industri</span>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <span>Praktik Lebih Banyak</span>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <span>Pengembangan Karakter</span>
                    </div>
                </div>
            </div>


        </div>
    </section>

    <div class="dashboard-container">
        <div class="row-top">
            <section class="kurikulum-box">
                <h3 class="section-title-kurikulum">Struktur Kurikulum</h3>
                <div class="kurikulum-content">
                    <div class="chart-mock">
                        <div class="chart-label lbl-praktik">60%<br>Praktik</div>
                        <div class="chart-label lbl-teori">30%<br>Teori</div>
                        <div class="chart-label lbl-proyek">10%<br>Proyek</div>
                        <div class="chart-inner">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                </path>
                            </svg>
                        </div>
                    </div>

                    <div class="kurikulum-list">
                        <div class="kurikulum-card">
                            <div class="icon-circle bg-blue">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div class="card-info-kurikulum">
                                <h4>Praktik 60%</h4>
                                <p>Pembelajaran berbasis praktik di laboratorium, bengkel, dan industri.</p>
                            </div>
                        </div>
                        <div class="kurikulum-card">
                            <div class="icon-circle bg-orange">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                    </path>
                                </svg>
                            </div>
                            <div class="card-info-kurikulum">
                                <h4>Teori 30%</h4>
                                <p>Pembelajaran teori yang terstruktur, relevan, dan aplikatif.</p>
                            </div>
                        </div>
                        <div class="kurikulum-card">
                            <div class="icon-circle bg-green">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
                                    </path>
                                </svg>
                            </div>
                            <div class="card-info-kurikulum">
                                <h4>Proyek 10%</h4>
                                <p>Proyek berbasis problem solving untuk mengembangkan kreativitas dan inovasi.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="pendekatan-box">
                <h3 class="section-title-kurikulum">Pendekatan Pembelajaran</h3>
                <div class="pendekatan-grid">
                    <div class="pendekatan-card">
                        <svg class="pendekatan-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <h4>Student Centered</h4>
                        <p>Siswa menjadi pusat dari proses pembelajaran.</p>
                    </div>
                    <div class="pendekatan-card">
                        <svg class="pendekatan-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
                            </path>
                        </svg>
                        <h4>Project Learning</h4>
                        <p>Belajar melalui proyek nyata dan kolaboratif.</p>
                    </div>
                    <div class="pendekatan-card">
                        <svg class="pendekatan-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                            </path>
                        </svg>
                        <h4>Industry Linkage</h4>
                        <p>Terhubung dengan dunia kerja dan dunia usaha.</p>
                    </div>
                    <div class="pendekatan-card">
                        <svg class="pendekatan-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>
                        </svg>
                        <h4>Digital & Teknologi</h4>
                        <p>Memanfaatkan teknologi untuk pembelajaran modern.</p>
                    </div>
                </div>
            </section>
        </div>

        <div class="panel-blue">
            <div>
                <h3 class="section-title-kurikulum">Kompetensi yang Dicapai</h3>
                <div class="kompetensi-grid">
                    <div class="kompetensi-item">
                        <div class="icon-square">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
                                </path>
                            </svg>
                        </div>
                        <div class="kompetensi-text">
                            <h4>Penguasaan Keahlian</h4>
                            <p>Sesuai bidang kejuruan yang dipilih.</p>
                        </div>
                    </div>
                    <div class="kompetensi-item">
                        <div class="icon-square">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                        </div>
                        <div class="kompetensi-text">
                            <h4>Komunikasi & Kerja Sama</h4>
                            <p>Mampu bekerja dalam tim solid.</p>
                        </div>
                    </div>
                    <div class="kompetensi-item">
                        <div class="icon-square">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <div class="kompetensi-text">
                            <h4>Berpikir Kritis & Solutif</h4>
                            <p>Mampu memecahkan masalah industri.</p>
                        </div>
                    </div>
                    <div class="kompetensi-item">
                        <div class="icon-square">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                </path>
                            </svg>
                        </div>
                        <div class="kompetensi-text">
                            <h4>Etika Kerja & Sikap Profesional</h4>
                            <p>Siap bersaing di dunia kerja nyata.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="media-wrapper">
                <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&q=80&w=600"
                    alt="Siswa SMK di Bengkel">
                <div class="quote-card">
                    <div class="quote-icon">“</div>
                    <p class="quote-text">Kurikulum kami membekali siswa dengan keterampilan, pengetahuan, dan karakter
                        untuk menjadi generasi yang unggul.</p>
                </div>
            </div>
        </div>
    </div>

    <?php include 'src/components/layouts/footer.php'; ?>

</body>
</html>