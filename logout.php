<?php
session_start();

// Kustutame kõik sessiooniandmed
session_unset();
session_destroy();

// Suuname tagasi sisselogimise lehele
header("Location: login.php");
exit();
?>