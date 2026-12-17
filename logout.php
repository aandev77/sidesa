<?php
require_once 'config.php';
if (isset($_SESSION['login'])) {
    $db = new Database();
    log_aktivitas('Logout');
}
session_destroy();
header("location: ./");
