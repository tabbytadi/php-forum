<?php
require_once 'config.php';
require_once 'db.php';

if (is_logged()) {
    $uid = current_user_id();
    $stmt = mysqli_prepare($conn, "UPDATE users SET remember_token = NULL WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $uid);
    mysqli_stmt_execute($stmt);
}

$_SESSION = [];
session_destroy();
setcookie('remember', '', time() - 3600, '/', '', false, true);
header('Location: index.php');
exit;
