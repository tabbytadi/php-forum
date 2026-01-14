<?php
// config.php
session_start();

// включваме грешки за тест (можеш да ги изключиш по-късно)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/db.php';

// restore session from remember cookie
if (!isset($_SESSION['user_id']) && !empty($_COOKIE['remember'])) {
    $token = $_COOKIE['remember'];
    $stmt = mysqli_prepare($conn, "SELECT id, username, is_admin FROM users WHERE remember_token = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $token);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($res)) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['is_admin'] = $row['is_admin'];
    }
}

function is_logged() {
    return !empty($_SESSION['user_id']);
}
function is_admin() {
    return !empty($_SESSION['is_admin']);
}
function current_user_id() {
    return $_SESSION['user_id'] ?? null;
}
function current_username() {
    return $_SESSION['username'] ?? null;
}
?>
