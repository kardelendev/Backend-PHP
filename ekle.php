<?php
require 'baglan.php';

try {
    // 1. Tabloyu tamamen boşalt (ID'leri de sıfırlar)
    $pdo->exec("TRUNCATE TABLE sayilarimiz");
    echo "🧹 Eski veriler temizlendi.<br>";

    // 2. Hazırlık sorgusu
    $sorgu = $pdo->prepare("INSERT INTO sayilarimiz (deger, is_deleted) VALUES (?, 0)");

    // 3. 0'dan 100'e kadar ekle
    for ($i = 0; $i <= 100; $i++) {
        $sorgu->execute([$i]);
    }

    echo " 0-100 arası sayılar başarıyla eklendi! <br>";
    echo "<a href='a.php'>Listeye Dön</a>";

} catch (PDOException $e) {
    echo "Hata: " . $e->getMessage();
}
?>