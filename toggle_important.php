<?php
require_once 'config.php';
require_once 'db.php';
if (!is_admin()) { header('Location: index.php'); exit; }

$id = intval($_GET['id'] ?? 0);
$action = $_GET['action'] ?? '';

if ($id > 0) {
    if ($action === 'set') {
        $stmt = mysqli_prepare($conn, "UPDATE posts SET is_important = 1 WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE posts SET is_important = 0 WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
    }
}
header('Location: forum.php');
exit;
