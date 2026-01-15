<?php
require_once 'config.php';
require_once 'db.php';

if (is_logged()) {
    header("Location: dashboard.php");
    exit;
}

$error = '';
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = "Невалиден CSRF токен.";
    } else {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $password2 = $_POST['password2'] ?? '';

        if ($username === '' || $email === '' || $password === '' || $password2 === '') {
            $error = "Всички полета са задължителни.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Невалиден email.";
        } elseif ($password !== $password2) {
            $error = "Паролите не съвпадат.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare($conn,
             "SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1");
            mysqli_stmt_bind_param($stmt, "ss", $username, $email);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            if (mysqli_fetch_assoc($res)) {
                $error = "Потребителското име или email вече съществува.";
            } else {
                $ins = mysqli_prepare($conn,
                 "INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
                mysqli_stmt_bind_param($ins, "sss", $username, $email, $hash);
                if (mysqli_stmt_execute($ins)) {
                    header("Location: index.php");
                    exit;
                } else {
                    $error = "Грешка при регистрация.";
                }
            }
        }
    }
}

$csrf = csrf_token();
require_once 'header.php';
?>
<section class="card auth">
    <h3>Регистрация</h3>
    <?php if ($error): ?><p class="error"><?=htmlspecialchars($error)?></p><?php endif; ?>

    <form method="POST" action="register.php" class="form">
        <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrf)?>">
        <label>Потребителско име
            <input type="text" name="username" value="<?=htmlspecialchars($username)?>" placeholder="Потребителско име" required>
        </label>
        <label>Email
            <input type="email" name="email" value="<?=htmlspecialchars($email)?>" placeholder="Email" required>
        </label>
        <label>Парола
            <input type="password" name="password" placeholder="Парола" required>
        </label>
        <label>Повтори парола
            <input type="password" name="password2" placeholder="Повтори парола" required>
        </label>
        <div class="actions">
            <button type="submit" class="btn">Регистрация</button>
            <a class="btn ghost" href="index.php">Вече имаш акаунт?</a>
        </div>
    </form>
</section>

<?php require_once 'footer.php'; ?>
