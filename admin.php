<?php
require_once 'config.php';
require_once 'db.php';
if (!is_admin()) { header('Location: index.php'); exit; }

$totalPosts = (int)(mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM posts"))['c'] ?? 0);
$totalUsers = (int)(mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM users"))['c'] ?? 0);

$res = mysqli_query($conn, "SELECT p.id, p.title, u.username, p.created_at, p.is_important FROM posts p JOIN users u ON p.user_id=u.id ORDER BY p.created_at DESC");
$allPosts = mysqli_fetch_all($res, MYSQLI_ASSOC);

require_once 'header.php';
?>
<section class="card">
    <h3>Admin панел</h3>
    <div class="stats">
      <div class="card small"><h4>Всички теми</h4><p><?=$totalPosts?></p></div>
      <div class="card small"><h4>Потребители</h4><p><?=$totalUsers?></p></div>
    </div>

    <h3>Всички постове</h3>
    <table class="logs-table">
      <tr><th>id</th><th>title</th><th>user</th><th>created</th><th>important</th><th>action</th></tr>
      <?php foreach($allPosts as $p): ?>
      <tr>
        <td><?=htmlspecialchars($p['id'])?></td>
        <td><?=htmlspecialchars($p['title'])?></td>
        <td><?=htmlspecialchars($p['username'])?></td>
        <td><?=htmlspecialchars($p['created_at'])?></td>
        <td><?= $p['is_important'] ? 'YES' : 'NO'?></td>
        <td>
          <a class="btn small danger" href="delete_post.php?id=<?=$p['id']?>" onclick="return confirm('Сигурни ли сте?')">[delete]</a>
          | <a class="btn small" href="toggle_important.php?id=<?=$p['id']?>&action=<?= $p['is_important'] ? 'un' : 'set' ?>">[toggle]</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
</section>

<?php require_once 'footer.php'; ?>
