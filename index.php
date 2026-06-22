<?php
// File: /index.php (Di folder paling luar proyek)

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Jalur yang bener: masuk ke src dulu, baru ke folder routes
require_once __DIR__ . '/src/routes/web.php';