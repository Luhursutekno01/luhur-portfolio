<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/config.php";

if (!isset($_SESSION['admin_login'])) {

    header("Location: " . BASE_URL . "admin/");

    exit;

}