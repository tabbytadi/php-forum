<?php
$DB_HOST = '127.0.0.1';
$DB_USER = 'adelina';        // или друг MySQL потребител
$DB_PASS = 'B1234@#d12!--@'; // паролата на потребителя
$DB_NAME = 'forum_db';       // името на базата
$DB_PORT = 3307;

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

echo "Database connection successful!";
?>
