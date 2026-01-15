<?php
require_once 'config.php';
require_once 'db.php';

if (!is_logged()) {
    header('Location: index.php');
    exit;
}

// filters
$filter_user = trim($_GET['user'] ?? '');
$filter_q = trim($_GET['q'] ?? '');
$order = (($_GET['order'] ?? 'desc') === 'asc') ? 'ASC' : 'DESC';
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 6;
$offset = ($page - 1) * $perPage;

$where = "p.is_hidden = 0";
$params = [];
$types = '';

if ($filter_user !== '') {
    $where .= " AND u.username = ?";
    $params[] = $filter_user;
    $types .= 's';
}
if ($filter_q !== '') {
    $where .= " AND (p.title LIKE ? OR p.content LIKE ?)";
    $like = "%{$filter_q}%";
    $params[] = $like;
    $params[] = $like;
    $types .= 'ss';
}

// count total
$countSql = "SELECT COUNT(*) AS c FROM posts p JOIN users u ON p.user_id = u.id WHERE $where";
$stmt = mysqli_prepare($conn, $countSql);
if ($types !== '') {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$total = (int)(mysqli_fetch_assoc($res)['c'] ?? 0);
$totalPages = (int)ceil($total / $perPage);

// fetch posts
$sql = "SELECT p.*, u.username FROM posts p JOIN users u ON p.user_id = u.id WHERE $where ORDER BY p.is_important DESC, p.created_at $order LIMIT ? OFFSET ?";
$stmt = mysqli_prepare($conn, $sql);
if ($types === '') {
    mysqli_stmt_bind_param($stmt, "ii", $perPage, $offset);
} else {
    // bind dynamic: types + ii
    $bindTypes = $types . 'ii';
    $bindParams = array_merge($params, [$perPage, $offset]);
    mysqli_stmt_bind_param($stmt, $bindTypes, ...$bindParams);
}
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$posts = mysqli_fetch_all($res, MYSQLI_ASSOC);

// for user dropdown
$usersRes = mysqli_query($conn, "SELECT username FROM users ORDER BY username ASC");
$allUsers = mysqli_fetch_all($usersRes, MYSQLI_ASSOC);

require_once 'header.php';
?>
<section class="controls card">
    <h3>Форум</h3>
    <div class="controls-row">
        <form method="GET" action="forum.php" class="filter-form">
            <label>Потребител
                <select name="user">
                    <option value="">Всички</option>
                    <?php foreach ($allUsers as $u): ?>
                        <option value="<?=htmlspecialchars($u['username'])?>" <?= $filter_user === $u['username'] ? 'selected' : '' ?>><?=htmlspecialchars($u['username'])?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Търсене
                <input type="search" name="q" value="<?=htmlspecialchars($filter_q)?>" placeholder="търси в заглавие или съдържание">
            </label>
            <label>Подреди
                <select name="order">
                    <option value="desc" <?= $order === 'DESC' ? 'selected' : '' ?>>Нови първо</option>
                    <option value="asc" <?= $order === 'ASC' ? 'selected' : '' ?>>Стари първо</option>
                </select>
            </label>
            <button class="btn" type="submit">Филтрирай</button>
            <a class="btn ghost" href="forum.php">Изчисти</a>
        </form>

        <div class="actions">
            <a class="btn" href="add_post.php">➕ Създай тема</a>
            <a class="btn" href="export_svg.php?<?=http_build_query(['user'=>$filter_user,'q'=>$filter_q,'order'=>strtolower($order)])?>">⬇️ Експорт SVG</a>
        </div>
    </div>
</section>

<section class="card posts">
    <?php if (count($posts) === 0): ?>
        <p>Все още няма теми.</p>
    <?php else: ?>
        <?php foreach ($posts as $post): ?>
            <article class="post <?= $post['is_important'] ? 'important' : '' ?>">
                <header>
                    <h4><?= htmlspecialchars($post['title']) ?> <?= $post['is_important'] ? '<span class="badge">ВАЖНО</span>' : '' ?></h4>
                    <div class="meta">
                        <span>От <strong><?=htmlspecialchars($post['username'])?></strong></span>
                        <span class="dot">•</span>
                        <time><?=htmlspecialchars($post['created_at'])?></time>
                    </div>
                </header>

                <div class="content"><?= nl2br(htmlspecialchars($post['content'])) ?></div>

                <footer class="post-actions">
                    <?php if ((int)$post['user_id'] === current_user_id() || is_admin()): ?>
                        <a class="btn small danger" href="delete_post.php?id=<?= (int)$post['id'] ?>" onclick="return confirm('Сигурни ли сте, че искате да изтриете този пост?');">Изтрий</a>
                    <?php endif; ?>

                    <?php if (is_admin()): ?>
                        <?php if ($post['is_important']): ?>
                            <a class="btn small" href="toggle_important.php?id=<?= (int)$post['id'] ?>&action=un">Премахни важност</a>
                        <?php else: ?>
                            <a class="btn small" href="toggle_important.php?id=<?= (int)$post['id'] ?>&action=set">Отметни като важно</a>
                        <?php endif; ?>
                    <?php endif; ?>
                </footer>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if ($totalPages > 1): ?>
        <nav class="pagination">
            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <a class="<?= $p === $page ? 'active' : '' ?>" href="?<?=http_build_query(array_merge($_GET, ['page'=>$p]))?>"><?= $p ?></a>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>
</section>

<?php require_once 'footer.php'; ?>
