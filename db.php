<?php
// db.php
$DB_HOST = '127.0.0.1';
$DB_USER = 'adelina';           // смени, ако е различно
$DB_PASS = 'B1234@#d12!--@';    // смени с твоята парола
$DB_NAME = 'forum_db';
$DB_PORT = 3307;

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
