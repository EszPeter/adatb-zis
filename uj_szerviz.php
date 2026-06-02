<?php 
include('db.php'); 

// Ha megnyomták a mentés gombot (POST kérés érkezett)
if (isset($_POST['mentes'])) {
    $ugyfel = $_POST['ugyfel_nev'];
    $gep = $_POST['gep_tipus'];
    $hiba = $_POST['hiba_leiras'];

    // SQL beszúró parancs
    $sql = "INSERT INTO szervizlapok (ugyfel_nev, gep_tipus, hiba_leiras) VALUES ('$ugyfel', '$gep', '$hiba')";
    
    if (mysqli_query($kapcsolat, $sql)) {
        // Ha sikerült, visszaugrik a főoldalra
        header("Location: index.php");
        exit();
    } else {
        echo "Hiba történt a mentés során: " . mysqli_error($kapcsolat);
    }
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Új Szervizlap</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Új szervizlap hozzáadása</h1>
    <a href="index.php" class="gomb" style="background-color: #7f8c8d;">Vissza a főoldalra</a>

    <form action="uj_szerviz.php" method="POST">
        <label>Ügyfél neve:</label>
        <input type="text" name="ugyfel_nev" required placeholder="Pl. Kis Péter">

        <label>Számítógép / Laptop típusa:</label>
        <input type="text" name="gep_tipus" required placeholder="Pl. Lenovo Legion 5">

        <label>Hiba pontos leírása:</label>
        <textarea name="hiba_leiras" rows="5" required placeholder="Mi a probléma a géppel?"></textarea>

        <button type="submit" name="mentes">Szervizlap mentése</button>
    </form>
</div>
</body>
</html>