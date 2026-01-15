<?php
require_once 'config.php';
require_once 'db.php';

if (is_logged()) {
    header("Location: dashboard.php");
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = "Невалиден CSRF токен.";
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember = !empty($_POST['remember']);

        if ($username === '' || $password === '') {
            $error = "Всички полета са задължителни.";
        } else {
            $stmt = mysqli_prepare(
                $conn,
                "SELECT id, password, is_admin FROM users WHERE username = ? LIMIT 1"
            );
            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            $user = mysqli_fetch_assoc($res);

            if (!$user || !password_verify($password, $user['password'])) {
                $error = "Невалидно потребителско име или парола.";
            } else {
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $username;
                $_SESSION['is_admin'] = (int)$user['is_admin'];

                // REMEMBER ME
                if ($remember) {
                    $token = bin2hex(random_bytes(32));

                    $upd = mysqli_prepare(
                        $conn,
                        "UPDATE users SET remember_token = ? WHERE id = ?"
                    );
                    mysqli_stmt_bind_param($upd, "si", $token, $user['id']);
                    mysqli_stmt_execute($upd);

                    setcookie(
                        'remember',
                        $token,
                        time() + 60 * 60 * 24 * 30,
                        '/',
                        '',
                        false,
                        true
                    );
                }

                header("Location: dashboard.php");
                exit;
            }
        }
    }
}

$csrf = csrf_token();
require_once 'header.php';
?>

<section class="card auth">
    <h3>Вход</h3>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php" class="form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

        <label>Потребителско име
            <input type="text" name="username" value="<?= htmlspecialchars($username) ?>" required>
        </label>

        <label>Парола
            <input type="password" name="password" required>
        </label>

        <!-- REMEMBER ME -->
        <label class="remember">
            <input type="checkbox" name="remember" value="1">
            Запомни ме
        </label>

        <div class="actions">
            <button class="btn" type="submit">Вход</button>
            <a class="btn ghost" href="register.php">Регистрация</a>
        </div>
    </form>
</section>

<?php require_once 'footer.php'; ?>
