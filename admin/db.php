<?php
// =====================================================
// DATABASE CONFIGURATION
// Uses admin/db_config.php when available (helps local XAMPP setups)
// =====================================================

// Default LIVE server credentials (fallback)
$default_db_host = 'sql105.infinityfree.com';
$default_db_user = 'if0_41173292';
$default_db_pass = 'Metamonk2026';
$default_db_name = 'if0_41173292_gardengreens';

// If a local db_config.php exists, load it to override defaults
if (file_exists(__DIR__ . '/db_config.php')) {
    require_once __DIR__ . '/db_config.php';
}

$db_host = defined('DB_HOST') ? DB_HOST : $default_db_host;
$db_user = defined('DB_USER') ? DB_USER : $default_db_user;
$db_pass = defined('DB_PASS') ? DB_PASS : $default_db_pass;
$db_name = defined('DB_NAME') ? DB_NAME : $default_db_name;

// Attempt connection
$conn = @mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    $db_error = "Database connection failed: " . mysqli_connect_error();
    // Log DB connection errors to a file for live debugging (ensure this file is writable)
    @file_put_contents(__DIR__ . '/db_error.log', date('Y-m-d H:i:s') . " - CONNECT ERROR: " . mysqli_connect_error() . PHP_EOL, FILE_APPEND);
    $conn = false;
}
?>
