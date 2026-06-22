<?php

$title = 'SMK Miftahul Jannah | SPMB 2026';

$styles = [
    '/src/pages/contact/style-contact.css',
    '/src/components/css/footer.css',
    '/src/components/css/nav.css'
];
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <?php include __DIR__ . '/../../components/layouts/head.php' ?>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </head>  
      
<body>

<?php include 'src/components/layouts/nav.php'; ?>
    
    <section class="hero-contact">
        <div class="hero-content-contact">
            <h2>Hubungi Kami</h2>
            <p>Kami siap membantu Anda. Silakan hubungi kami <br>
            melalui informasi di bawah ini atau kirim pesan langsung.</p>
        </div>
    </section>
    
    <main class="main-container">
        
        <aside class="left-column">
            <div class="card-info">
                <div class="card-info-header">
                    <h3 class="card-title">Informasi Kontak</h3>
                </div>
                
                <div class="info-item">
                    <div class="info-icon icon-blue"><i class="fa-solid fa-phone"></i></div>
                    <div class="info-text">
                        <h4>Telepon</h4>
                        <p>(021) 1234 5678</p>
                    </div>
                </div>
    
                <div class="info-item">
                    <div class="info-icon icon-green"><i class="fa-brands fa-whatsapp"></i></div>
                    <div class="info-text">
                        <h4>WhatsApp</h4>
                        <p>0812 3456 7890</p>
                    </div>
                </div>
    
                <div class="info-item">
                    <div class="info-icon icon-orange"><i class="fa-solid fa-envelope"></i></div>
                    <div class="info-text">
                        <h4>Email</h4>
                        <p>smkmiftahuljannah@gmail.com</p>
                    </div>
                </div>
    
                <div class="info-item">
                    <div class="info-icon icon-red"><i class="fa-solid fa-location-dot"></i></div>
                    <div class="info-text">
                        <h4>Alamat</h4>
                        <p>Jl. Raya Serang, km 14.5, Kec. Cikupa, Kabupaten Tangerang, Banten 15710</p>
                    </div>
                </div>
    
                <div class="info-item">
                    <div class="info-icon icon-purple"><i class="fa-solid fa-clock"></i></div>
                    <div class="info-text">
                        <h4>Jam Operasional</h4>
                        <p>Senin - Jumat: 07.00 - 16.00<br>Sabtu: 07.00 - 12.00</p>
                    </div>
                </div>
            </div>

        </aside>
    
        <section class="right-column">
            <div class="form-cta-grid">
                <div class="card-form">
                    <h3 class="card-title" style="margin-bottom: 25px;">Kirim Pesan</h3>
                    <form>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <input type="text" placeholder="Masukkan nama lengkap Anda">
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" placeholder="Masukkan email Anda">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Subjek</label>
                            <select>
                                <option value="" disabled selected hidden>Pilih atau tulis subjek</option>
                                <option value="Pertanyaan Umum">Pertanyaan Umum</option>
                                <option value="PPDB">Informasi Pendaftaran (SPMB)</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Pesan</label>
                            <textarea rows="2" placeholder="Tulis pesan Anda di sini..."></textarea>
                        </div>
                        <button type="submit" class="btn-kirim">
                            <i class="fa-solid fa-paper-plane"></i> Kirim Pesan
                        </button>
                    </form>
                </div>
    
                <div class="card-cta-wa">
                    <h3>Butuh Bantuan Cepat?</h3>
                    <p>Hubungi kami langsung melalui WhatsApp untuk mendapatkan respon lebih cepat.</p>
                    <a href="#" class="btn-wa">
                        <i class="fa-brands fa-whatsapp"></i> Chat via WhatsApp
                    </a>
                </div>
            </div>
    
            <div class="map-container">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d247.89072655052067!2d106.52316919548335!3d-6.2305217794354!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e4207f8e5d724b1%3A0x3f3bc80f96a3f71!2sYAYASAN%20PENDIDIKAN%20MIFTAHUL%20JANNAH%201994!5e0!3m2!1sen!2sus!4v1778682403906!5m2!1sen!2sus" allowfullscreen="" loading="lazy"></iframe>
                <div class="map-floating-box">
                    <h4>Lokasi Kami</h4>
                    <p>Jl. Raya Serang No.km 14.5, Cikupa, Kec. Cikupa, Kabupaten Tangerang, Banten 15710</p>
                    <a href="#" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> Lihat di Google Maps</a>
                </div>
            </div>
        </section>
    
    </main>
    
    <footer class="footer-banner">
        <div class="footer-left">
            <div class="footer-icon-box">
                <i class="fa-solid fa-school"></i>
            </div>
            <div class="footer-text">
                <h3>Tertarik bergabung dengan kami?</h3>
                <p>Dapatkan informasi SPMB dan jadwal pendaftaran tahun ajaran terbaru.</p>
            </div>
        </div>
        <a href="/src/pages/spmb-2026/page-spmb.php" class="btn-spmb">Lihat Informasi SPMB <i class="fa-solid fa-arrow-right"></i></a>
    </footer>
    
    <?php include 'src/components/layouts/footer.php'; ?>

   
</head>
<body>
