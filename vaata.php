<?php
session_start();
include 'config.php';

if (!isset($_SESSION['kasutaja_id'])) {
    header("Location: login.php");
    exit();
}

// Toome kõik kirjed andmebaasist
$tulemus = $yhendus->query("SELECT id, autonr, sisenemismass, lahkumismass FROM koormad ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <title>Viljaladu - Vaata kõiki koormaid</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <?php include 'menu.php'; ?>

    <h1>Kõik koormad</h1>

    <p>Siin on näha kõik andmebaasi salvestatud koormad.</p>

    <?php if ($tulemus && $tulemus->num_rows > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Auto number</th>
                <th>Sisenemismass</th>
                <th>Lahkumismass</th>
                <th>Toodud vili</th>
            </tr>

            <?php while ($rida = $tulemus->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($rida['id']); ?></td>

                    <td>
                        <a href="auto.php?autonr=<?php echo urlencode($rida['autonr']); ?>">
                            <?php echo htmlspecialchars($rida['autonr']); ?>
                        </a>
                    </td>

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
    <?php else: ?>
        <div class="info-box">
            Andmebaasis ei ole veel ühtegi koormat.
        </div>
    <?php endif; ?>
</div>
</body>
</html>