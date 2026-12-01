<?php

require_once "../includes/auth.php";
require_once "../../config/db.php";

if (($_SESSION['csrf_token'] ?? null) === null) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errors = [];

$title = '';
$description = '';
$full_description = '';
$icon_class = 'fa-solid fa-seedling';
$is_active = 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !hash_equals(
            $_SESSION['csrf_token'],
            $_POST['csrf_token'] ?? ''
        )
    ) {
        die("Ошибка проверки безопасности.");
    }

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $full_description = trim($_POST['full_description'] ?? '');
    $icon_class = trim($_POST['icon_class'] ?? '');
    $is_active = (int)($_POST['is_active'] ?? 0);

    if ($title === '') {
        $errors[] = "Введите название услуги.";
    }

    if ($description === '') {
        $errors[] = "Введите краткое описание.";
    }

    if ($icon_class === '') {
        $icon_class = 'fa-solid fa-seedling';
    }

    if (!in_array($is_active, [0, 1], true)) {
        $is_active = 0;
    }

    if (count($errors) === 0) {

        $sql = "INSERT INTO services
                (title, description, full_description, icon_class, is_active)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ssssi",
            $title,
            $description,
            $full_description,
            $icon_class,
            $is_active
        );

        if ($stmt->execute()) {
            $service_id = $conn->insert_id;

            header("Location: edit.php?id=" . $service_id . "&created=1");
            exit;
        } else {
            $errors[] = "Не удалось добавить услугу.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Добавление услуги</title>

   <link rel="stylesheet" href="../assets/css/dashboard.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="admin-layout">

    <aside class="sidebar">

            <div class="sidebar-logo">
                <i class="fa-solid fa-leaf"></i>
                LandscapeStudio
            </div>

            <nav class="sidebar-nav">

                <a href="../index.php">
                    <i class="fa-solid fa-house"></i>
                    Главная
                </a>

                <a href="../requests/index.php">
                    <i class="fa-solid fa-clipboard-list"></i>
                    Заявки
                </a>

                <a href="../projects/index.php">
                    <i class="fa-solid fa-images"></i>
                    Проекты
                </a>

                <a href="index.php" class="active">
                    <i class="fa-solid fa-briefcase"></i>
                    Услуги
                </a>
            </nav>
            <div class="sidebar-bottom">

                <a href="../../index.php">
                    <i class="fa-solid fa-globe"></i>
                    На сайт
                </a>

                <a href="../logout.php" class="sidebar-logout">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Выйти
                </a>
            </div>

        </aside>

    <main class="admin-main">

        <h1>Добавление услуги</h1>

        <div class="project-form-card">

            <?php if (count($errors) > 0): ?>
                <div class="form-errors">
                    <?php foreach ($errors as $error): ?>
                        <p><?= htmlspecialchars($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
                >

                <div class="form-group">
                    <label>Название услуги</label>

                    <input
                        type="text"
                        name="title"
                        value="<?= htmlspecialchars($title) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Краткое описание</label>

                    <textarea
                        name="description"
                        rows="3"
                        required
                    ><?= htmlspecialchars($description) ?></textarea>
                </div>

                <div class="form-group">
                    <label>Полное описание</label>

                    <textarea
                        name="full_description"
                        rows="7"
                    ><?= htmlspecialchars($full_description) ?></textarea>
                </div>

                <div class="form-group">
                    <label>Класс иконки Font Awesome</label>

                    <input
                        type="text"
                        name="icon_class"
                        value="<?= htmlspecialchars($icon_class) ?>"
                    >

                    <small>Например: fa-solid fa-seedling</small>
                </div>

                <div class="form-group">
                    <label>Статус услуги</label>

                    <select name="is_active">
                        <option value="1" selected>Активна</option>
                        <option value="0">Скрыта</option>
                    </select>
                </div>

                <button type="submit" class="save-button">
                    Добавить услугу
                </button>

                <a href="index.php" class="view-link">
                    Назад к услугам
                </a>

            </form>

        </div>

    </main>

</div>

</body>
</html>
