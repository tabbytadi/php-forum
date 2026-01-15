<?php
$DB_HOST = '127.0.0.1';
$DB_USER = 'adelina'; 
$DB_PASS = 'B1234@#d12!--@';
$DB_NAME = 'forum_db';
$DB_PORT = 3307;

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');
?>
