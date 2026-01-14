<?php
require_once 'config.php';
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>

<?php require_once 'header.php'; ?>

<h2>Форум</h2>

<!-- БУТОН ЗА СЪЗДАВАНЕ НА ТЕМА -->
<p>
    <a href="add_post.php" style="font-weight:bold;">➕ Създай нова тема</a>
</p>

<hr>

<?php
$sql = "
SELECT posts.*, users.username
FROM posts
JOIN users ON posts.user_id = users.id
WHERE posts.is_hidden = 0
ORDER BY posts.is_important DESC, posts.created_at DESC
";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) === 0) {
    echo "<p>Все още няма теми.</p>";
}

while ($post = mysqli_fetch_assoc($result)):
?>

<div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
    <h3>
        <?php if ($post['is_important']): ?>
            ⭐
        <?php endif; ?>
        <?= htmlspecialchars($post['title']) ?>
    </h3>

    <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>

    <small>
        Публикувано от <b><?= htmlspecialchars($post['username']) ?></b>
        на <?= $post['created_at'] ?>
    </small>

    <?php if (!empty($_SESSION['is_admin'])): ?>
        <div>
            <a href="toggle_important.php?id=<?= $post['id'] ?>">⭐ Важно</a> |
            <a href="delete_post.php?id=<?= $post['id'] ?>" onclick="return confirm('Сигурна ли си?')">❌ Изтрий</a>
        </div>
    <?php endif; ?>
</div>

<?php endwhile; ?>

<?php require_once 'footer.php'; ?>
