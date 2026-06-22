<?php
// 1. Ambil URI/Rute URL yang sedang diakses saat ini
$current_uri = $_SERVER['REQUEST_URI'];
?>

<nav class="navbar <?php echo ($current_uri == '/' || strpos($current_uri, 'home') !== false || strpos($current_uri, 'landing-page') !== false) ? 'is-home' : ''; ?>">
    <div class="brand-wrapper">
        <img src="/src/assets/106619-removebg-preview.png" alt="Logo" class="logo-img">            
        <div class="brand-text">
            <span class="text-smk"> SMK MIFTAHUL JANNAH</span>
        </div>
    </div>
    

    <ul class="nav-menu">

        <li><a href="/home">HOME</a></li>

        <li class="dropdown">
            <a href="#" class="dropdown-toggle">
                PROFIL
                <span class="arrow">▾</span>
            </a>

            <ul class="dropdown-menu">
                <li><a href="/tentang-sekolah">Tentang Sekolah</a></li>
                <li><a href="/visi-misi">Visi & Misi</a></li>
                <li><a href="/logo-sekolah">Logo Sekolah</a></li>
                <li><a href="/sambutan-kepala-sekolah">Sambutan Kepala sekolah</a></li>
                <li><a href="/struktur-sekolah">Struktur Sekolah</a></li>
            </ul>
        </li>
        
        
        
        
        <li class="dropdown">
            <a href="#" class="dropdown-toggle">
                INFORMASI
                <span class="arrow">▾</span>
            </a>
            
            <ul class="dropdown-menu">
                <li><a href="/kurikulum">Kurikulum</a></li>
                <li><a href="/home#jurusan">Jurusan</a></li>
                <li><a href="/fasilitas">Fasilitas</a></li>
                <li><a href="/home#keunggulan">Keunggulan</a></li>
                <li><a href="/kesiswaan">Kesiswaan</a></li>
            </ul>
        </li>
    

        <li><a href="/spmb">SPMB <span></span> 2026</a></li>
        <li><a href="/contact">KONTAK</a></li>
        <li><a href="/gallery">GALLERY</a></li>

    </ul>

    <div class="menu-toggle" id="menu-toggle">
        ☰
    </div>

</nav>


<script>
    window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    
    // KETERANGAN: Script scroll hanya berjalan jika di halaman Home (punya class 'is-home')
    if (navbar.classList.contains('is-home')) {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }
});

    // =========================================================
    // SCRIPT BARU UNTUK MOBILE MENU (Tambahkan bagian ini)
    // =========================================================
    
    // 1. Logika untuk membuka tutup menu utama (Hamburger)
    const menuToggle = document.getElementById('menu-toggle');
    const navMenu = document.querySelector('.nav-menu');

    menuToggle.addEventListener('click', function() {
        navMenu.classList.toggle('active');
    });

    // 2. Logika untuk membuka tutup menu Dropdown (Profil & Informasi) di HP
    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');

    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            // Hanya jalankan logika ini jika dibuka di layar HP (lebar <= 992px)
            if (window.innerWidth <= 992) {
                e.preventDefault(); // Mencegah link '#' memicu reload/lompat halaman
                
                // Ambil elemen induknya (yaitu li.dropdown)
                const parentDropdown = this.parentElement;
                
                // Jalankan buka-tutup class active pada elemen induk tersebut
                parentDropdown.classList.toggle('active');
            }
        });
    });
</script>