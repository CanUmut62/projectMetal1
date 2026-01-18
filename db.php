<?php
$host = 'localhost';
$dbname = 'yenikent_db'; // Veritabanı adın
$username = 'root';      // Veritabanı kullanıcı adın (Sunucuda genelde farklıdır)
$password = '596259';          // Veritabanı şifren

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}
