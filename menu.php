<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="menu">
    <ul>
        <li><a href="index.php">Avaleht</a></li>

        <?php if (isset($_SESSION['kasutaja_id'])): ?>
            <li><a href="lisa.php">Lisa koorem</a></li>
            <li><a href="valjumine.php">Märgi väljumismass</a></li>
            <li><a href="vaata.php">Vaata kõiki koormaid</a></li>

            <?php if ($_SESSION['roll'] === 'admin'): ?>
                <li><a href="auto.php">Auto otsing</a></li>
            <?php endif; ?>

            <li><a href="logout.php">Logi välja</a></li>
        <?php else: ?>
            <li><a href="login.php">Logi sisse</a></li>
        <?php endif; ?>
    </ul>
</nav>

<?php if (isset($_SESSION['kasutaja_id'])): ?>
    <p>
        Sisse logitud:
        <strong><?php echo htmlspecialchars($_SESSION['kasutajanimi']); ?></strong>
        (<?php echo htmlspecialchars($_SESSION['roll']); ?>)
    </p>
<?php endif; ?>