<?php
session_start();
include 'config.php';

if (!isset($_SESSION['kasutaja_id'])) {
    header("Location: login.php");
    exit();
}

// Algväärtused
$autonr = '';
$teade = '';
$teate_klass = '';
$koik_reisid = null;
$reisi_arv = 0;
$kogu_toodud_vili = 0;

// Kontrollime, kas autonr on URL-ist olemas
if (isset($_GET['autonr'])) {
    $autonr = trim($_GET['autonr']);
}

// Kui autonr puudub, kuvame vea
if ($autonr === '') {
    $teade = 'Auto numbrit ei ole määratud.';
    $teate_klass = 'message-error';
} else {
    // Prepared statement konkreetse auto reiside leidmiseks
    $paring = $yhendus->prepare("SELECT id, autonr, sisenemismass, lahkumismass FROM koormad WHERE autonr = ? ORDER BY id DESC");

    if ($paring) {
        $paring->bind_param("s", $autonr);
        $paring->execute();
        $koik_reisid = $paring->get_result();

        // Kui leiti kirjeid, arvutame statistika
        if ($koik_reisid && $koik_reisid->num_rows > 0) {
            $reisi_arv = $koik_reisid->num_rows;

            // Arvutame kogu toodud vilja ainult nendest kirjetest,
            // kus lahkumismass ei ole NULL
            while ($rida = $koik_reisid->fetch_assoc()) {
                if ($rida['lahkumismass'] !== null) {
                    $kogu_toodud_vili += ((float)$rida['sisenemismass'] - (float)$rida['lahkumismass']);
                }
            }

            // Liigume tulemuste algusesse tagasi,
            // et saaksime need uuesti tabelis kuvada
            $koik_reisid->data_seek(0);
        } else {
            $teade = 'Selle auto kohta andmeid ei leitud.';
            $teate_klass = 'message-error';
        }

        $paring->close();
    } else {
        $teade = 'Päringu ettevalmistamine ebaõnnestus.';
        $teate_klass = 'message-error';
    }
}
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <title>Viljaladu - Auto andmed</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <?php include 'menu.php'; ?>

    <h1>Auto reisid</h1>

    <?php if ($autonr !== ''): ?>
        <p>Valitud auto number: <strong><?php echo htmlspecialchars($autonr); ?></strong></p>
    <?php endif; ?>

    <?php if (!empty($teade)): ?>
        <div class="<?php echo htmlspecialchars($teate_klass); ?>">
            <?php echo htmlspecialchars($teade); ?>
        </div>
    <?php endif; ?>

    <?php if ($koik_reisid && $koik_reisid->num_rows > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Auto number</th>
                <th>Sisenemismass</th>
                <th>Lahkumismass</th>
                <th>Toodud vili</th>
            </tr>

            <?php while ($rida = $koik_reisid->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($rida['id']); ?></td>
                    <td><?php echo htmlspecialchars($rida['autonr']); ?></td>
                    <td><?php echo htmlspecialchars($rida['sisenemismass']); ?> kg</td>
                    <td>
                        <?php
                        if ($rida['lahkumismass'] !== null) {
                            echo htmlspecialchars($rida['lahkumismass']) . ' kg';
                        } else {
                            echo 'Puudub';
                        }
                        ?>
                    </td>
                    <td>
                        <?php
                        if ($rida['lahkumismass'] !== null) {
                            $toodud_vili = (float)$rida['sisenemismass'] - (float)$rida['lahkumismass'];
                            echo htmlspecialchars(number_format($toodud_vili, 2, '.', '')) . ' kg';
                        } else {
                            echo 'Puudub';
                        }
                        ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>

        <div class="info-box">
            <p><strong>Mitu reisi:</strong> <?php echo htmlspecialchars($reisi_arv); ?></p>
            <p><strong>Kogu toodud vili:</strong> <?php echo htmlspecialchars(number_format($kogu_toodud_vili, 2, '.', '')); ?> kg</p>
        </div>
    <?php endif; ?>
</div>
</body>
</html>