<?php
// includes/config.php

// Conexión a la BD - ajusta si tu usuario/clave son distintos
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'barberian'); // <- tu BD se llama barberian
define('DB_USER', 'root');
define('DB_PASS', '');

// Ruta base web (para referencias absolutas a imágenes)
// Si tu proyecto está en http://localhost/barberia, dejar '/barberia'
define('BASE_URL', '/barberia');

// Directorio para vouchers (subidas)
define('VOUCHER_DIR', __DIR__ . '/../uploads/vouchers/');

// Crea la carpeta si no existe
if (!is_dir(VOUCHER_DIR)) {
    mkdir(VOUCHER_DIR, 0755, true);
}

try {
    $dsn = "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("DB connection failed: " . $e->getMessage());
}
