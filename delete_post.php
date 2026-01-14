<?php
require_once 'config.php';
require_once 'db.php';
if (!is_admin()) {
    header('Location: index.php'); exit;
}
$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = mysqli_prepare($conn, "DELETE FROM posts WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}
header('Location: forum.php');
exit;
