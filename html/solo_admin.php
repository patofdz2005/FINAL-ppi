<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION["es_admin"])) {
    header("Location: index.php");
    exit();
}
?>