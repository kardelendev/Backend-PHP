<?php
require 'baglan.php';

if (isset($_GET['id'])) {
    // is_deleted'i 1 yaparak çöpe atıyoruz
    $sorgu = $pdo->prepare("UPDATE sayilarimiz SET is_deleted = 1 WHERE id = ?");
    $sorgu->execute([$_GET['id']]);
}

header("Location: a.php");
exit;
?>