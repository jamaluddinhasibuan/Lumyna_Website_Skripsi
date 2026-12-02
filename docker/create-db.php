<?php

// Membuat database (mis. "lumyna") di server MySQL/TiDB bila belum ada.
$opsi = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];
if ($ca = getenv('MYSQL_ATTR_SSL_CA')) {
    $opsi[PDO::MYSQL_ATTR_SSL_CA] = $ca;
}

$nama = preg_replace('/[^A-Za-z0-9_]/', '', (string) getenv('DB_DATABASE'));
if ($nama === '') {
    exit(0);
}

$pdo = new PDO(
    sprintf('mysql:host=%s;port=%s', getenv('DB_HOST'), getenv('DB_PORT') ?: '3306'),
    getenv('DB_USERNAME'),
    getenv('DB_PASSWORD'),
    $opsi
);
$pdo->exec("CREATE DATABASE IF NOT EXISTS `$nama` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
echo "Database $nama siap.\n";
