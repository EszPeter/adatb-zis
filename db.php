<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "szerviz_bolt";

$kapcsolat = mysqli_connect($host, $user, $pass, $db);

if (!$kapcsolat) {
    die("Adatbázis hiba: " . mysqli_connect_error());
}


mysqli_set_charset($kapcsolat, "utf8mb4");
?>