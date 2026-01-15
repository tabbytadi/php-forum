<?php
require_once 'config.php';
require_once 'db.php';
if (!is_logged()) {
    header("Location: index.php");
    exit;
}

$user_id = current_user_id();


$stmt = mysqli_prepare($conn,
 "SELECT p.*, u.username FROM posts p JOIN users u ON p.user_id=u.id ORDER BY p.created_at DESC LIMIT 10");
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$posts = mysqli_fetch_all($res, MYSQLI_ASSOC);

require_once 'header.php';
?>
<section class="card">
    <h3>Добре дошъл, <?=htmlspecialchars(current_username())?>!</h3>

    <?php if (is_admin()): ?>
        <p><a class="btn" href="admin.php">Admin панел</a></p>
    <?php endif; ?>

    <h4>Последни теми</h4>
    <ul class="mini-posts">
        <?php foreach ($posts as $post): ?>
            <li>
                <strong><?=htmlspecialchars($post['title'])?></strong>
                <div class="meta"><?=htmlspecialchars($post['username'])?> — <?=htmlspecialchars($post['created_at'])?></div>
            </li>
        <?php endforeach; ?>
    </ul>

    <p><a class="btn ghost" href="forum.php">Отиди във форума</a></p>
    <p><a class="btn" href="logout.php">Изход</a></p>
</section>

<?php require_once 'footer.php'; ?>
