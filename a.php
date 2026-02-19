<?php
require 'baglan.php';

// ekle butonuna basıldıgında
if (isset($_POST['ekle'])) {
    $sql = "INSERT INTO sayilarimiz (deger, is_deleted) VALUES (?, 0)";
    $sorgu = $pdo->prepare($sql);
    $sorgu->execute([$_POST['deger']]);
    header("Location: a.php");
    exit;
}

// gösterme
$aktifler = $pdo->query("SELECT * FROM sayilarimiz WHERE is_deleted = 0 ORDER BY deger DESC");
$cop_kutusu = $pdo->query("SELECT * FROM sayilarimiz WHERE is_deleted = 1 ORDER BY deger DESC ");
?>

<form method="POST" onsubmit="return confirm('Sure about for add this number?');">
    Number: <input type="number" name="deger" required>
    <button type="submit" name="ekle">Add</button>
</form>

<hr>

<h3>Current List</h3>
<table border="1">
    <tr> <th>ID</th> <th>Value</th> <th>Options</th> </tr>

    <?php foreach ($aktifler as $satir) { ?>
        <tr>
            <td> <?php echo $satir['id']; ?> </td>
            <td> <?php echo $satir['deger']; ?> </td>
            <td>
                <a href="duzenle.php?id=<?php echo $satir['id']; ?>">Edit</a>
                |
                <a href="sil.php?id=<?php echo $satir['id']; ?>"
                    onclick="return confirm('Sure about for the delete this number?');">
                    Delete
                </a>
            </td>
        </tr>
    <?php } ?>
</table>

<h3>Deleted Numbers</h3>
<table border="1">
    <tr> <th>ID</th> <th>Value</th> <th>Options</th> </tr>

    <?php foreach ($cop_kutusu as $cop) { ?>
        <tr>
            <td> <?php echo $cop['id']; ?> </td>
            <td> <?php echo $cop['deger']; ?> </td>
            <td>
                <a href="geri_yukle.php?id=<?php echo $cop['id']; ?>"
                   onclick="return confirm('Undo this record?');">
                    Undo
                </a>
            </td>
        </tr>
    <?php } ?>
</table>