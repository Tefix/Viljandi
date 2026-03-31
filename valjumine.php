<?php
session_start();
include 'config.php';

// Ainult admin saab väljumismassi märkida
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

// Kui vorm saadeti, siis uuendame valitud kirje väljumismassi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id']);
    $lahkumismass = trim($_POST['lahkumismass']);

    // Kontrollime, kas vajalikud väljad on täidetud
    if ($id === '' || $lahkumismass === '') {
        $teade = 'Palun vali kirje ja sisesta väljumismass.';
        $teate_klass = 'message-error';
    }
    // Kontrollime, kas id on täisarv
    elseif (!ctype_digit($id)) {
        $teade = 'Valitud kirje ID ei ole korrektne.';
        $teate_klass = 'message-error';
    }
    // Kontrollime, kas väljumismass on arv
    elseif (!is_numeric($lahkumismass)) {
        $teade = 'Väljumismass peab olema arv.';
        $teate_klass = 'message-error';
    }
    // Kontrollime, et väljumismass ei oleks negatiivne
    elseif ((float)$lahkumismass < 0) {
        $teade = 'Väljumismass ei tohi olla negatiivne.';
        $teate_klass = 'message-error';
    }
    else {
        // Prepared statement kirje uuendamiseks
        $paring = $yhendus->prepare("UPDATE koormad SET lahkumismass = ? WHERE id = ? AND lahkumismass IS NULL");

        if ($paring) {
            $lahkumismass_float = (float)$lahkumismass;
            $id_int = (int)$id;

            // d = double, i = integer
            $paring->bind_param("di", $lahkumismass_float, $id_int);

            if ($paring->execute()) {
                if ($paring->affected_rows > 0) {
                    $teade = 'Väljumismass salvestati edukalt.';
                    $teate_klass = 'message-success';
                } else {
                    $teade = 'Kirjet ei uuendatud. Võimalik, et väljumismass on juba märgitud.';
                    $teate_klass = 'message-error';
                }
            } else {
                $teade = 'Andmete uuendamisel tekkis viga.';
                $teate_klass = 'message-error';
            }

            $paring->close();
        } else {
            $teade = 'Päringu ettevalmistamine ebaõnnestus.';
            $teate_klass = 'message-error';
        }
    }
}

// Toome andmebaasist kõik kirjed, kus lahkumismass on veel puuduv
$tulemus = $yhendus->query("SELECT id, autonr, sisenemismass FROM koormad WHERE lahkumismass IS NULL ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <title>Viljaladu - Märgi väljumismass</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <?php include 'menu.php'; ?>

    <h1>Märgi väljumismass</h1>

    <p>Vali koorem, millele soovid lisada väljumismassi.</p>

    <?php if (!empty($teade)): ?>
        <div class="<?php echo htmlspecialchars($teate_klass); ?>">
            <?php echo htmlspecialchars($teade); ?>
        </div>
    <?php endif; ?>

    <?php if ($tulemus && $tulemus->num_rows > 0): ?>
        <form action="" method="post">
            <label for="id">Vali koorem</label>
            <select name="id" id="id">
                <option value="">-- Vali koorem --</option>
                <?php while ($rida = $tulemus->fetch_assoc()): ?>
                    <option value="<?php echo htmlspecialchars($rida['id']); ?>">
                        <?php
                        echo 'ID: ' . htmlspecialchars($rida['id']) .
                            ' | Auto: ' . htmlspecialchars($rida['autonr']) .
                            ' | Sisenemismass: ' . htmlspecialchars($rida['sisenemismass']) . ' kg';
                        ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="lahkumismass">Väljumismass (kg)</label>
            <input type="number" step="0.01" name="lahkumismass" id="lahkumismass">

            <input type="submit" value="Salvesta väljumismass">
        </form>
    <?php else: ?>
        <div class="info-box">
            Kõikidel koormatel on väljumismass juba märgitud või kirjed puuduvad.
        </div>
    <?php endif; ?>
</div>
</body>
</html>