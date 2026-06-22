<?php
$title = ' SMK Mifahul Jannah | Kesisawaan';

$styles = [
    '/src/pages/kesiswaan/style-kesiswaan.css',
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

   <section class="kesiswaan">
        <div class="content-box">
            
            <h2 class="title-page">PROGRAM KERJA KESISWAAN</h2>
            
            <div class="pdf-wrapper">
                <iframe 
                    src="/src/assets/docoment/Ch-001-Takopis-Original-Sin.pdf" 
                    class="pdf-iframe">
                </iframe>
            </div>

        </div>
    </section>

    <?php include 'src/components/layouts/footer.php' ?>

</body>
</html>