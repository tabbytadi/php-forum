<?php
require_once 'config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = !empty($_POST['remember']);

    if ($username === '' || $password === '') {
        $error = "Всички полета са задължителни.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, password, is_admin FROM users WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($res);

        if (!$user || !password_verify($password, $user['password'])) {
            $error = "Невалидно потребителско име или парола.";
        } else {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $username;
            $_SESSION['is_admin'] = $user['is_admin'];

            if ($remember) {
                $token = bin2hex(random_bytes(16));
                $upd = mysqli_prepare($conn, "UPDATE users SET remember_token = ? WHERE id = ?");
                mysqli_stmt_bind_param($upd, "si", $token, $user['id']);
                mysqli_stmt_execute($upd);
                setcookie('remember', $token, time() + 60*60*24*30, "/");
            }

            header('Location: dashboard.php');
            exit;
        }
    }
}
?>

<?php require_once 'header.php'; ?>

<h3>Вход във форума</h3>
<?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST" action="index.php">
    <input type="text" name="username" placeholder="Потребителско име" required>
    <input type="password" name="password" placeholder="Парола" required>
    <div class="remember">
        <label><input type="checkbox" name="remember"> Запомни ме</label>
    </div>
    <button type="submit">Вход</button>
</form>

<p>Нямаш акаунт? <a href="register.php">Регистрирай се</a></p>

<?php require_once 'footer.php'; ?>
