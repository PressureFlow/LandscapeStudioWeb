<?php
session_start();

require_once "../config/db.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {

        $error = "Заполните все поля";

    } else {

        $sql = "SELECT id, name, email, password_hash, role
                FROM users
                WHERE email = ? AND role = 'admin'";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();

        if ($admin && password_verify($password, $admin['password_hash'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $admin['id'];
            $_SESSION['user_name'] = $admin['name'];
            $_SESSION['user_role'] = $admin['role'];

            header("Location: index.php");
            exit;

        } else {

            $error = "Неверная почта или пароль";

        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Вход в админ-панель</title>

    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

    <div class="login-container">

        <div class="login-card">

            <div class="login-icon">
                <i class="fa-solid fa-leaf"></i>
            </div>

            <h1>Панель управления</h1>

            <p>Войдите в аккаунт администратора</p>

            <?php if ($error !== ''): ?>
                <div class="error-message">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label>Email</label>

                    <input
                        type="email"
                        name="email"
                        required
                        placeholder="Введите почту"
                    >
                </div>

                <div class="form-group">
                    <label>Пароль</label>

                    <input
                        type="password"
                        name="password"
                        required
                        placeholder="Введите пароль"
                    >
                </div>

                <button type="submit">
                    Войти
                </button>

            </form>

            <a href="../index.php" class="back-link">
                Вернуться на сайт
            </a>

        </div>

    </div>

</body>
</html>