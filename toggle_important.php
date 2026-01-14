<?php
require_once 'config.php';
if (!is_admin()) { header('Location: forum.php'); exit; }

$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    // Обръща стойността от 0 на 1 или от 1 на 0
    $stmt = mysqli_prepare($conn, "UPDATE posts SET is_important = NOT is_important WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}
header('Location: forum.php');
exit;