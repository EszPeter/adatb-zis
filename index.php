<?php 
include('db.php'); 

// --- VÁSÁRLÁS LOGIKA ---
// Ha megnyomták a vásárlás gombot és kaptunk egy termék ID-t
if (isset($_GET['vasarlas_id'])) {
    $id = $_GET['vasarlas_id'];

    // 1. Megnézzük, van-e egyáltalán raktáron
    $ellenorzes = mysqli_query($kapcsolat, "SELECT keszlet FROM termekek WHERE id = $id");
    $termek = mysqli_fetch_assoc($ellenorzes);

    if ($termek['keszlet'] > 0) {
        // 2. Ha van, levonunk egyet (Készletcsökkentés SQL UPDATE-tel)
        $sql_csokkent = "UPDATE termekek SET keszlet = keszlet - 1 WHERE id = $id";
        mysqli_query($kapcsolat, $sql_csokkent);
    }
    
    // Frissítjük az oldalt, hogy eltűnjön a URL-ből a gomb nyoma
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>PC Bolt és Szerviz Rendszer</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Számítógép Bolt és Szerviz Nyilvántartás</h1>
    
    <a href="uj_szerviz.php" class="gomb">+ Új szervizlap felvétele</a>

    <h2>1. Áruházi Készlet (Bolt)</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Termék neve</th>
            <th>Ár</th>
            <th>Raktárkészlet</th>
            <th>Művelet</th>
        </tr>
        <?php
        $sql_bolt = "SELECT * FROM termekek";
        $eredmeny_bolt = mysqli_query($kapcsolat, $sql_bolt);

        while($sor = mysqli_fetch_assoc($eredmeny_bolt)) {
            echo "<tr>";
            echo "<td>" . $sor['id'] . "</td>";
            echo "<td>" . $sor['nev'] . "</td>";
            echo "<td>" . number_format($sor['ar'], 0, ',', ' ') . " Ft</td>";
            
            // Ha 0 a készlet, pirossal írjuk ki
            if ($sor['keszlet'] > 0) {
                echo "<td>" . $sor['keszlet'] . " db</td>";
                // A gomb valójában egy link, ami elküldi a termék ID-ját ennek az oldalnak
                echo "<td><a href='index.php?vasarlas_id=" . $sor['id'] . "' class='gomb' style='background-color: #2ecc71; margin:0;'>Vásárlás</a></td>";
            } else {
                echo "<td style='color: red; font-weight: bold;'>Elfogyott!</td>";
                echo "<td><button disabled style='background-color: #bdc3c7; cursor: not-allowed;'>Nem vehető</button></td>";
            }
            
            echo "</tr>";
        }
        ?>
    </table>

    <h2>2. Aktuális Szervizlapok</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Ügyfél neve</th>
            <th>Gép típusa</th>
            <th>Hiba leírása</th>
            <th>Státusz</th>
            <th>Behozatal dátuma</th>
        </tr>
        <?php
        $sql_szerviz = "SELECT * FROM szervizlapok ORDER BY datum DESC";
        $eredmeny_szerviz = mysqli_query($kapcsolat, $sql_szerviz);

        while($sor = mysqli_fetch_assoc($eredmeny_szerviz)) {
            echo "<tr>";
            echo "<td>#" . $sor['id'] . "</td>";
            echo "<td>" . $sor['ugyfel_nev'] . "</td>";
            echo "<td>" . $sor['gep_tipus'] . "</td>";
            echo "<td>" . $sor['hiba_leiras'] . "</td>";
            echo "<td><span class='statusz-kesz'>" . $sor['statusz'] . "</span></td>";
            echo "<td>" . $sor['datum'] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</div>
</body>
</html>