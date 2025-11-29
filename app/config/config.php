<?php

// Cek nama server/host yang sedang berjalan
if ($_SERVER['HTTP_HOST'] == 'localhost') {
    // URL untuk environment Lokal
    define('BASEURL', 'http://localhost/tether-stake/public'); // Jika ingin deploy  "http://localhost" nya ganti dengan domain anda
    
    // Setting DB Lokal
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'db_tether');

} else {
    // URL untuk environment Production (Hosting)
    // Ganti sesuai domain anda nanti, misal: 'https://tetherstake.com'
    define('BASEURL', 'https://nama-domain-kamu.com'); 
    
    // Setting DB Hosting
    define('DB_HOST', 'localhost'); 
    define('DB_USER', 'u123456_admin');
    define('DB_PASS', 'password_hosting_rumit');
    define('DB_NAME', 'u123456_db_mvc');
}