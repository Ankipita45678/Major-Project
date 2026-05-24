<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: /major-project/html/login.html");
    exit();
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
?>
