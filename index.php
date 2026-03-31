<?php
session_start();
include 'config.php';

// Kontrollime, kas kasutaja on sisse logitud
if (!isset($_SESSION['kasutaja_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <title>Viljaladu - Avaleht</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <?php include 'menu.php'; ?>

    <h1>Viljaladu</h1>

    <p>
        Tere tulemast lihtsasse viljalao haldamise süsteemi.
    </p>

    <p>
        Selle projekti abil saab lisada uusi koormaid, märkida väljumismassi
        ning vaadata kõiki andmebaasi salvestatud kirjeid.
    </p>

    <div class="info-box">
        <h3>Võimalused</h3>
        <p>
            - Uue koorma lisamine<br>
            - Väljumismassi märkimine<br>
            - Kõigi koormate vaatamine<br>
            - Konkreetse auto kõikide reiside ülevaade
        </p>
    </div>
</div>
</body>
</html>