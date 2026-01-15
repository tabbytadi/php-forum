<?php
require_once 'config.php';
require_once 'db.php';
if (!is_logged()) { header('Location: index.php'); exit; }

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: forum.php');
    exit;
}

// load post
$stmt = mysqli_prepare($conn,
 "SELECT user_id FROM posts WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$post = mysqli_fetch_assoc($res);

if (!$post) {
    header('Location: forum.php');
    exit;
}

$uid = current_user_id();
if (!is_admin() && (int)$post['user_id'] !== $uid) {
    // not allowed
    header('Location: forum.php');
    exit;
}

// delete
$stmt = mysqli_prepare($conn, "DELETE FROM posts WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

header('Location: forum.php');
exit;
