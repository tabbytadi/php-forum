<?php
require_once 'config.php';
require_once 'db.php';

if (is_logged()) {
    header("Location: dashboard.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if ($username === '' || $email === '' || $password === '' || $password2 === '') {
        $error = "Всички полета са задължителни.";
    } elseif ($password !== $password2) {
        $error = "Паролите не съвпадат.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        // проверка за съществуващо име или email
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ? OR email = ?");
        mysqli_stmt_bind_param($stmt, "ss", $username, $email);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if (mysqli_fetch_assoc($res)) {
            $error = "Потребителското име или email вече съществува.";
        } else {
            $ins = mysqli_prepare($conn, "INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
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
?>
<?php require_once 'header.php'; ?>

<h3>Регистрация</h3>
<?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST" action="register.php">
    <input type="text" name="username" placeholder="Потребителско име" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Парола" required>
    <input type="password" name="password2" placeholder="Повтори парола" required>
    <button type="submit">Регистрация</button>
</form>

<p>Вече имаш акаунт? <a href="index.php">Вход</a></p>

<?php require_once 'footer.php'; ?>
