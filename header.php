<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <title>Forum</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <header class="topbar">
        <h1><a href="forum.php">Forum</a></h1>
        <nav>
            <?php if (is_logged()): ?>
                <span class="who">Влязъл: <strong><?=htmlspecialchars(current_username())?></strong></span>
                <a class="link" href="dashboard.php">Dashboard</a>
                <a class="link" href="forum.php">Форум</a>
                <a class="link" href="add_post.php">+ Тема</a>
                <a class="link" href="logout.php">Изход</a>
            <?php else: ?>
                <a class="link" href="index.php">Вход</a>
                <a class="link" href="register.php">Регистрация</a>
            <?php endif; ?>
            <?php if (!empty($_SESSION['is_admin'])): ?>
                <a class="link admin" href="admin.php">Admin</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>
