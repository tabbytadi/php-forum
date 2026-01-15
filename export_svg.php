<?php
require_once 'config.php';
require_once 'db.php';

$filter_user = trim($_GET['user'] ?? '');
$filter_q = trim($_GET['q'] ?? '');
$order = (($_GET['order'] ?? 'desc') === 'asc') ? 'ASC' : 'DESC';

$sql = "SELECT p.*, u.username FROM posts p 
        JOIN users u ON p.user_id = u.id 
        WHERE p.is_hidden = 0";

if ($filter_user !== '') {
    $fu = mysqli_real_escape_string($conn, $filter_user);
    $sql .= " AND u.username = '{$fu}'";
}

if ($filter_q !== '') {
    $fq = mysqli_real_escape_string($conn, $filter_q);
    $sql .= " AND (p.title LIKE '%{$fq}%' OR p.content LIKE '%{$fq}%')";
}

$sql .= " ORDER BY p.is_important DESC, p.created_at {$order} LIMIT 500";

$res = mysqli_query($conn, $sql);
$posts = mysqli_fetch_all($res, MYSQLI_ASSOC);

function esc($s) {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$padding = 14;
$lineHeight = 18;
$width = 900;

$y = $padding + 30;

header('Content-Type: image/svg+xml');
header('Content-Disposition: attachment; filename="forum_export.svg"');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo "<svg xmlns='http://www.w3.org/2000/svg' width='{$width}' height='1000' viewBox='0 0 {$width} 1000'>\n";
echo "<style>
        text {font-family:Arial,Helvetica,sans-serif;font-size:13px;fill:#222}
        .meta {font-size:12px;fill:#555}
      </style>\n";
echo "<rect x='0' y='0' width='100%' height='100%' fill='#faf9f9' />\n";
echo "<text x='{$padding}' y='".($padding+16)."' font-weight='bold' font-size='16'>Forum export — ".date('Y-m-d H:i')."</text>\n";

foreach ($posts as $m) {
    $user = esc($m['username']);
    $date = esc($m['created_at']);
    $title = esc($m['title']);
    $content = esc($m['content']);

    if (mb_strlen($content) > 140) {
        $content = mb_substr($content, 0, 140) . '...';
    }

    $postHeight = $lineHeight*3 + 16;

    if ($m['is_important']) {
        echo "<rect x='10' y='{$y}' width='".($width-20)."' height='{$postHeight}' fill='#fff8e1' stroke='#ffcc00' stroke-width='1'/>\n";
    }

    echo "<text x='".($padding+4)."' y='{$y}' class='meta'>{$user} — {$date}</text>\n";
    $y += $lineHeight;

    echo "<text x='".($padding+4)."' y='{$y}' font-weight='bold'>{$title}</text>\n";
    $y += $lineHeight;

    echo "<text x='".($padding+4)."' y='{$y}'>{$content}</text>\n";
    $y += $lineHeight + 12;
}

$height = $y + $padding;
echo "<script type='text/javascript'>console.log('SVG height: {$height}')</script>";
echo "</svg>";
exit;
