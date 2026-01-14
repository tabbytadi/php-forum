<?php
require_once 'config.php';
require_once 'db.php';
if (!is_logged()) {
    header('Location: index.php'); exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    if ($title === '' || $content === '') {
        header('Location: forum.php'); exit;
    }
    $uid = current_user_id();
    $stmt = mysqli_prepare($conn, "INSERT INTO posts (title, content, user_id) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssi", $title, $content, $uid);
    mysqli_stmt_execute($stmt);
}
header('Location: forum.php');
exit;
