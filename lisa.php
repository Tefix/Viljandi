<?php
session_start();
include 'config.php';

// Ainult admin saab uusi koormaid lisada
if (!isset($_SESSION['kasutaja_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['roll'] !== 'admin') {
    die('Ligipääs keelatud. Sellele lehele pääseb ainult admin.');
}


// Muutujad teadete jaoks
$teade = '';
$teate_klass = '';

// Kontrollime, kas vorm on saadetud
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Võtame vormist andmed ja eemaldame liigsed tühikud
    $autonr = trim($_POST['autonr']);
    $sisenemismass = trim($_POST['sisenemismass']);

    // Baaskontroll tühjade väljade jaoks
    if ($autonr === '' || $sisenemismass === '') {
        $teade = 'Palun täida kõik väljad.';
        $teate_klass = 'message-error';
    }
    // Kontrollime, kas sisenemismass on arv
    elseif (!is_numeric($sisenemismass)) {
        $teade = 'Sisenemismass peab olema arv.';
        $teate_klass = 'message-error';
    }
    // Kontrollime, et mass oleks positiivne
    elseif ((float)$sisenemismass <= 0) {
        $teade = 'Sisenemismass peab olema suurem kui 0.';
        $teate_klass = 'message-error';
    }
    else {
        // Koostame prepared statement päringu lisamiseks
        $paring = $yhendus->prepare("INSERT INTO koormad (autonr, sisenemismass) VALUES (?, ?)");

        if ($paring) {
            // Seome parameetrid: s = string, d = decimal/double
            $sisenemismass_float = (float)$sisenemismass;
            $paring->bind_param("sd", $autonr, $sisenemismass_float);

            // Käivitame päringu
            if ($paring->execute()) {
                $teade = 'Uus koorem lisati edukalt.';
                $teate_klass = 'message-success';

                // Tühjendame väljad pärast edukat salvestamist
                $autonr = '';
                $sisenemismass = '';
            } else {
                $teade = 'Andmete salvestamisel tekkis viga.';
                $teate_klass = 'message-error';
            }

            // Sulgeme prepared statementi
            $paring->close();
        } else {
            $teade = 'Päringu ettevalmistamine ebaõnnestus.';
            $teate_klass = 'message-error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <title>Viljaladu - Lisa koorem</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <?php include 'menu.php'; ?>

    <h1>Lisa uus koorem</h1>

    <p>Siin saad lisada uue auto saabumise andmed.</p>

    <?php if (!empty($teade)): ?>
        <div class="<?php echo htmlspecialchars($teate_klass); ?>">
            <?php echo htmlspecialchars($teade); ?>
        </div>
    <?php endif; ?>

    <form action="" method="post">
        <label for="autonr">Auto number</label>
        <input type="text" name="autonr" id="autonr"
               value="<?php echo isset($autonr) ? htmlspecialchars($autonr) : ''; ?>">

        <label for="sisenemismass">Sisenemismass (kg)</label>
        <input type="number" step="0.01" name="sisenemismass" id="sisenemismass"
               value="<?php echo isset($sisenemismass) ? htmlspecialchars($sisenemismass) : ''; ?>">

        <input type="submit" value="Salvesta koorem">
    </form>
</div>
</body>
</html>