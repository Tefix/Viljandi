<?php
session_start();
include 'config.php';

// Kui kasutaja on juba sisse logitud, suuname avalehele
if (isset($_SESSION['kasutaja_id'])) {
    header("Location: index.php");
    exit();
}

// Muutujad teadete jaoks
$teade = '';
$teate_klass = '';

// Kontrollime, kas vorm saadeti
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Võtame vormiandmed
    $kasutajanimi = trim($_POST['kasutajanimi']);
    $parool = trim($_POST['parool']);

    // Kontrollime tühje välju
    if ($kasutajanimi === '' || $parool === '') {
        $teade = 'Palun täida kõik väljad.';
        $teate_klass = 'message-error';
    } else {
        // Otsime kasutaja andmebaasist
        $paring = $yhendus->prepare("SELECT id, kasutajanimi, parool, roll FROM kasutajad WHERE kasutajanimi = ? LIMIT 1");

        if ($paring) {
            $paring->bind_param("s", $kasutajanimi);
            $paring->execute();
            $tulemus = $paring->get_result();

            if ($tulemus && $tulemus->num_rows === 1) {
                $kasutaja = $tulemus->fetch_assoc();

                // Kontrollime parooli
                if (password_verify($parool, $kasutaja['parool'])) {
                    // Salvestame kasutaja andmed sessiooni
                    $_SESSION['kasutaja_id'] = $kasutaja['id'];
                    $_SESSION['kasutajanimi'] = $kasutaja['kasutajanimi'];
                    $_SESSION['roll'] = $kasutaja['roll'];

                    header("Location: index.php");
                    exit();
                } else {
                    $teade = 'Vale kasutajanimi või parool.';
                    $teate_klass = 'message-error';
                }
            } else {
                $teade = 'Vale kasutajanimi või parool.';
                $teate_klass = 'message-error';
            }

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
    <title>Viljaladu - Sisselogimine</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <?php include 'menu.php'; ?>

        <h1>Sisselogimine</h1>
        <p>Palun logi süsteemi sisse.</p>

        <?php if (!empty($teade)): ?>
            <div class="<?php echo htmlspecialchars($teate_klass); ?>">
                <?php echo htmlspecialchars($teade); ?>
            </div>
        <?php endif; ?>

        <form action="" method="post">
            <label for="kasutajanimi">Kasutajanimi</label>
            <input type="text" name="kasutajanimi" id="kasutajanimi"
                   value="<?php echo isset($kasutajanimi) ? htmlspecialchars($kasutajanimi) : ''; ?>">

            <label for="parool">Parool</label>
            <input type="password" name="parool" id="parool">

            <input type="submit" value="Logi sisse">
        </form>

        <div class="info-box">
            <p><strong>Testkasutajad:</strong></p>
            <p>Admin: admin / admin123</p>
            <p>Tavakasutaja: user / user123</p>
        </div>
    </div>
</body>
</html>