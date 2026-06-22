<?php

$title = 'SMK Miftahul Jannah | Logo Sekolah';

$styles = [
    '/src/pages/logo-sekolah/style-logo-sekolah.css',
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
<body>
    <?php include 'src/components/layouts/nav.php'; ?>

    <section class="hero-logo-sekolah">
        <div class="hero-content-logo-sekolah">
            <h2>Logo Sekolah</h2>
            <p>Selamat datang di halaman logo sekolah kami. Di sini Anda dapat menemukan <br>
                informasi tentang logo resmi SMK Miftahul Jannah, termasuk makna desainnya dan <br>
                bagaimana logo ini mencerminkan nilai-nilai serta identitas sekolah kami.</p>
        </div>
    </section>


    <div style="text-align: center; padding: 400px;">
        <h1>Logo Sekolah</h1>
        <p>Informasi tentang logo sekolah akan ditampilkan di sini.</p>
    </div>

    <?php include 'src/components/layouts/footer.php'; ?> 
</body>
</html>
</body>
</html>