<?php
require_once 'config.php';
require_once 'db.php';
if (!is_logged()) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        die('Невалиден CSRF токен.');
    }

    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    if ($title === '' || $content === '') {
        $_SESSION['flash_error'] = "Заглавие и съдържание са задължителни.";
        header('Location: forum.php');
        exit;
    }

    $uid = current_user_id();
    $stmt = mysqli_prepare($conn, 
    "INSERT INTO posts (title, content, user_id) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssi", $title, $content, $uid);
    mysqli_stmt_execute($stmt);
    header('Location: forum.php');
    exit;
}

$csrf = csrf_token();
require_once 'header.php';
?>
<section class="card">
    <h3>Създай тема</h3>
    <form method="POST" action="add_post.php" class="form">
        <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrf)?>">
        <label>Заглавие
            <input type="text" name="title" maxlength="255" required>
        </label>
        <label>Съдържание
            <textarea name="content" rows="8" required></textarea>
        </label>
        <div class="actions">
            <button class="btn" type="submit">Публикувай</button>
            <a class="btn ghost" href="forum.php">Отказ</a>
        </div>
    </form>
</section>
<?php require_once 'footer.php'; ?>
