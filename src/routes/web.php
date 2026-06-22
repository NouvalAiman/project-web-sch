<?php
// File: src/routes/web.php

$request_url = $_SERVER['REQUEST_URI'];
$request_url = strtok($request_url, '?');

switch ($request_url) {
    case '/':
    case '/home':
        require 'src/pages/landing-page/page.php';
        break;
    case '/tentang-sekolah':
        require 'src/pages/tentang-sekolah/page-tentang-sekolah.php';
        break;
    case '/visi-misi':
        require 'src/pages/visi-misi/page-visi-misi.php'; // Perhatikan jika nama filenya pakai simbol &
        break;
    case '/fasilitas':
        require 'src/pages/fasilitas/page-fasilitas.php';
        break;
    case '/logo-sekolah':
        require 'src/pages/logo-sekolah/page-logo-sekolah.php';
        break;
    case '/spmb':
        require 'src/pages/spmb-2026/page-spmb.php';
        break;
    case '/contact':
        require 'src/pages/contact/page-contact.php';
        break;
    case '/kurikulum':
        require 'src/pages/kurikulum/page-kurikulum.php';
        break;
    case '/gallery':
        require 'src/pages/gallery/page-gallery.php';
        break;
    case '/struktur-sekolah':
        require 'src/pages/struktur-sekolah/page-struktur-sekolah.php';
        break;
    case '/sambutan-kepala-sekolah':
        require 'src/pages/sambutan-kepala-sekolah/page-sambutan-kepala-sekolah.php';
        break;
    case '/registrasi':
        require 'src/pages/registrasi/page-registrasi.php';
        break;
    case '/kesiswaan':
        require 'src/pages/kesiswaan/page-kesiswaan.php';
        break;


}