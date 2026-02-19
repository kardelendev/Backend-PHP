<?php
try {
    $host = 'localhost';
    $dbname = 'sayilar'; // Veritabanı adımız
    $username = 'root';
    $password = ''; // Mac/Homebrew kurulumunda şifre boştur

    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);

    // Hataları görmek için bu ayarı açıyoruz
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}
?>