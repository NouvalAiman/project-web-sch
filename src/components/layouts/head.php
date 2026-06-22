<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= $title ?? 'SMK Miftahul Jannah' ?></title>

<link rel="icon" href="/favicon.ico">

<?php foreach ($styles ?? [] as $style): ?>
    <link rel="stylesheet" href="<?= $style ?>">
<?php endforeach; ?>    