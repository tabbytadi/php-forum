<?php
require_once 'config.php';
require_once 'db.php';

// allow same filters as forum.php
$filter_user = trim($_GET['user'] ?? '');
$filter_q = trim($_GET['q'] ?? '');
$order = (($_GET['order'] ?? 'desc') === 'asc') ? 'ASC' : 'DESC';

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

// prepare SVG
function esc($s){ return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
$lineHeight = 18;
$padding = 14;
$width = 900;
$height = $padding*2 + max(60, count($posts) * ($lineHeight*2 + 10));

header('Content-Type: image/svg+xml');
header('Content-Disposition: attachment; filename="forum_export.svg"');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo "<svg xmlns='http://www.w3.org/2000/svg' width='{$width}' height='{$height}' viewBox='0 0 {$width} {$height}'>\n";
echo "<style>text{font-family:Arial,Helvetica,sans-serif;font-size:13px;fill:#222} .meta{font-size:12px;fill:#555}</style>\n";
echo "<rect x='0' y='0' width='100%' height='100%' fill='#faf9f9' />\n";
echo "<text x='{$padding}' y='".($padding+14)."' font-weight='bold' font-size='16'>Forum export — ".date('Y-m-d H:i')."</text>\n";

$y = $padding + 38;
foreach ($posts as $m) {
    $user = esc($m['username']);
    $date = esc($m['created_at']);
    $title = esc($m['title']);
    $content = esc($m['content']);
    // shorten content for display
    $maxLen = 140;
    if (mb_strlen($content) > $maxLen) $content = mb_substr($content, 0, $maxLen) . '...';
    if ($m['is_important']) {
        echo "<rect x='10' y='".($y-16)."' width='".($width-20)."' height='40' fill='#fff8e1' stroke='#ffcc00' stroke-width='1'/>\n";
    }
    echo "<text x='".($padding+4)."' y='{$y}' class='meta'>{$user} — {$date}</text>\n";
    $y += 18;
    echo "<text x='".($padding+4)."' y='{$y}' font-weight='bold'>{$title}</text>\n";
    $y += 18;
    echo "<text x='".($padding+4)."' y='{$y}'>{$content}</text>\n";
    $y += 24;
}

echo "</svg>";
exit;
