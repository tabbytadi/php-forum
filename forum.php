<?php
require_once 'config.php';
require_once 'db.php';
require_once 'header.php';

// филтри (GET)
$filter_user = trim($_GET['user'] ?? '');
$filter_q = trim($_GET['q'] ?? '');
$order = (($_GET['order'] ?? 'desc') === 'asc') ? 'ASC' : 'DESC';

// БАЗОВ SQL
$sql = "SELECT p.*, u.username FROM posts p JOIN users u ON p.user_id = u.id WHERE p.is_hidden = 0";
if ($filter_user !== '') {
    $fu = mysqli_real_escape_string($conn, $filter_user);
    $sql .= " AND u.username = '$fu'";
}
if ($filter_q !== '') {
    $fq = mysqli_real_escape_string($conn, $filter_q);
    $sql .= " AND p.content LIKE '%$fq%'";
}
$sql .= " ORDER BY p.created_at $order LIMIT 500";

$res = mysqli_query($conn, $sql);
$posts = mysqli_fetch_all($res, MYSQLI_ASSOC);

// users for filter dropdown
$ul = mysqli_query($conn, "SELECT username FROM users ORDER BY username");
$usersList = mysqli_fetch_all($ul, MYSQLI_COLUMN);
?>

<h3>Форум</h3>

<form method="GET" class="filter">
    Търси: <input type="text" name="q" value="<?=htmlspecialchars($filter_q)?>">
    Публикувал:
    <select name="user">
        <option value="">(всички)</option>
        <?php foreach($usersList as $u): ?>
            <option value="<?=htmlspecialchars($u)?>" <?= $filter_user===$u ? 'selected' : '' ?>><?=htmlspecialchars($u)?></option>
        <?php endforeach; ?>
    </select>
    Подреждане:
    <select name="order">
        <option value="desc" <?= $order==='DESC' ? 'selected' : '' ?>>Най-нови първо</option>
        <option value="asc" <?= $order==='ASC' ? 'selected' : '' ?>>Най-стари първо</option>
    </select>
    <button class="btn" type="submit">Филтрирай</button>

    <!-- Export видим за ВСЕКИ -->
    <a style="margin-left:10px" href="export_svg.php?q=<?=urlencode($filter_q)?>&user=<?=urlencode($filter_user)?>&order=<?=urlencode($_GET['order'] ?? '')?>" class="action-btn">Export SVG</a>
</form>

<?php if (is_logged()): ?>
    <h4>Добави тема</h4>
    <form method="POST" action="add_post.php">
        <input type="text" name="title" placeholder="Заглавие" required>
        <textarea name="content" rows="4" required></textarea><br>
        <button type="submit">Публикувай</button>
    </form>
<?php else: ?>
    <p>За да публикуваш, влез или регистрирай се.</p>
<?php endif; ?>

<h3>Теми</h3>

<?php if (empty($posts)): ?>
    <p>Няма теми.</p>
<?php else: ?>
    <?php foreach($posts as $p): ?>
        <div style="border-bottom:1px solid #ddd;padding:8px 0;<?= $p['is_important'] ? 'background:#fff8e1;border-left:4px solid #ffcc00;padding:6px;' : '' ?>">
            <div class="meta"><strong><?=htmlspecialchars($p['username'])?></strong> — <em><?=$p['created_at']?></em>
                <?php if (is_admin()): ?>
                    | <a href="delete_post.php?id=<?=$p['id']?>" onclick="return confirm('Сигурен ли си?')">[изтрий]</a>
                <?php endif; ?>
            </div>
            <div class="text"><strong><?=htmlspecialchars($p['title'])?></strong><br><?=nl2br(htmlspecialchars($p['content']))?></div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once 'footer.php'; ?>
