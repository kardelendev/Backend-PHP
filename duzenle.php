<?php
require 'baglan.php';


// butona basıldıgında gunelliyoruz
if (isset($_POST['guncelle'])) {
    $sql = "UPDATE sayilarimiz SET deger = ? WHERE id = ?";
    $sorgu = $pdo->prepare($sql);
    $sorgu->execute([$_POST['deger'], $_POST['id']]);
    header("Location: a.php");
    exit;
}

// veriyi çekiyoruz
$sorgu = $pdo->prepare("SELECT * FROM sayilarimiz WHERE id = ?");
$sorgu->execute([$_GET['id']]);
$veri = $sorgu->fetch();
?>

<form method="POST" onsubmit="return confirm('Shall we make the changes?');">
    <input type="hidden" name="id" value="<?php echo $veri['id']; ?>">

    Old Value: <input type="number" name="deger" value="<?php echo $veri['deger']; ?>">
    <button type="submit" name="guncelle">Uptade</button>
</form>