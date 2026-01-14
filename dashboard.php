<?php
require_once 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Пример: показване на теми и постове (можеш да добавиш таблица forum_posts)
$sql = "SELECT * FROM posts ORDER BY created_at DESC";
$res = mysqli_query($conn, $sql);
$posts = mysqli_fetch_all($res, MYSQLI_ASSOC);
?>

<?php require_once 'header.php'; ?>

<h3>Добре дошъл, <?php echo $_SESSION['username']; ?>!</h3>

<?php if (!empty($_SESSION['is_admin'])): ?>
<p><a href="admin.php">Admin панел</a></p>
<?php endif; ?>

<h4>Темите във форума</h4>
<ul>
<?php foreach ($posts as $post): ?>
    <li>
        <strong><?php echo htmlspecialchars($post['title']); ?></strong>
        <p><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
    </li>
<?php endforeach; ?>
</ul>

<p><a href="logout.php">Изход</a></p>

<?php require_once 'footer.php'; ?>
