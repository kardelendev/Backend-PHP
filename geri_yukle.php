<?php
require 'baglan.php';

if (isset($_GET['id'])) {
    // is_deleted'i 0 yaparak tekrar aktif ediyoruz
    $sorgu = $pdo->prepare("UPDATE sayilarimiz SET is_deleted = 0 WHERE id = ?");
    $sorgu->execute([$_GET['id']]);
}

header("Location: a.php");
exit;
?>