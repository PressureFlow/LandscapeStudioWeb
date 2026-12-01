<?php

require_once "../includes/auth.php";
require_once "../../config/db.php";

$errors = [];

$title = '';
$slug = '';
$description = '';
$location = '';
$area_sqm = '';
$total_cost = '';
$style_id = '';
$completed_at = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        die("Ошибка проверки безопасности");
    }

    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $area_sqm = trim($_POST['area_sqm'] ?? '');
    $total_cost = trim($_POST['total_cost'] ?? '');
    $style_id = ($_POST['style_id'] ?? '') !== ''
        ? (int)$_POST['style_id']
        : null;
    $completed_at = trim($_POST['completed_at'] ?? '');

    if ($title === '') {
        $errors[] = "Введите название проекта";
    }

    if ($slug === '') {
        $errors[] = "Введите адрес проекта (slug)";
    }

    if ($area_sqm !== '' && (!is_numeric($area_sqm) || (float)$area_sqm < 0)) {
        $errors[] = "Некорректная площадь";
    }

    if ($total_cost !== '' && (!is_numeric($total_cost) || (float)$total_cost < 0)) {
        $errors[] = "Некорректная стоимость";
    }

    if ($style_id !== null) {
        $check = $conn->prepare("SELECT id FROM styles WHERE id = ?");
        $check->bind_param("i", $style_id);
        $check->execute();

        if (!$check->get_result()->fetch_assoc()) {
            $errors[] = "Выбранный стиль не существует";
        }
    }

    if (empty($errors)) {

        $sql = "INSERT INTO projects
                (title, slug, description, location, area_sqm,
                 total_cost, style_id, is_published, completed_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, 0, ?)";

        $stmt = $conn->prepare($sql);

        $area_value = $area_sqm !== '' ? $area_sqm : null;
        $cost_value = $total_cost !== '' ? $total_cost : null;

        $stmt->bind_param(
            "ssssssis",
            $title,
            $slug,
            $description,
            $location,
            $area_value,
            $cost_value,
            $style_id,
            $completed_at
        );

        if ($stmt->execute()) {
            $project_id = $conn->insert_id;

            header("Location: edit.php?id=" . $project_id . "&created=1");
            exit;
        }

        $errors[] = "Ошибка сохранения проекта: " . $stmt->error;
    }
}

// Получаем стили из базы
$styles = $conn->query("SELECT id, name FROM styles ORDER BY name");

// Создаём CSRF-токен
if (($_SESSION['csrf_token'] ?? null) === null) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Добавить проект</title>

    <link rel="stylesheet" href="../assets/css/dashboard.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="admin-layout">

    <aside class="sidebar">

            <div class="sidebar-logo">
                <i class="fa-solid fa-leaf"></i>
                <span>LandscapeStudio</span>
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

                <a href="index.php" class="active">
                    <i class="fa-solid fa-images"></i>
                    Проекты
                </a>

                <a href="../services/index.php">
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

        <header class="admin-header">

            <div>
                <h1>Добавление проекта</h1>
                <p>Заполните информацию о новом проекте</p>
            </div>

            <a href="index.php" class="view-link">
                <i class="fa-solid fa-arrow-left"></i>
                Назад
            </a>

        </header>


        <section class="project-form-card">

            <h2>Информация о проекте</h2>

            <?php if (!empty($errors)): ?>

                <div class="form-errors">

                    <?php foreach ($errors as $error): ?>

                        <p>
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <?= htmlspecialchars($error) ?>
                        </p>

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

                    <label for="title">Название проекта *</label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="<?= htmlspecialchars($title) ?>"
                        placeholder="Например, Современный сад"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="slug">URL проекта *</label>

                    <input
                        type="text"
                        id="slug"
                        name="slug"
                        value="<?= htmlspecialchars($slug) ?>"
                        placeholder="modern-garden"
                        required
                    >

                    <small>
                        Используется для уникального адреса проекта.
                    </small>

                </div>


                <div class="form-group">

                    <label for="description">Описание проекта</label>

                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        placeholder="Расскажите о проекте..."
                    ><?= htmlspecialchars($description) ?></textarea>

                </div>


                <div class="form-group">

                    <label for="location">Местоположение</label>

                    <input
                        type="text"
                        id="location"
                        name="location"
                        value="<?= htmlspecialchars($location) ?>"
                        placeholder="Например, г. Котлас"
                    >

                </div>


                <div class="form-row">

                    <div class="form-group">

                        <label for="area_sqm">Площадь (м²)</label>

                        <input
                            type="number"
                            id="area_sqm"
                            name="area_sqm"
                            min="0"
                            step="0.01"
                            value="<?= htmlspecialchars($area_sqm) ?>"
                        >

                    </div>


                    <div class="form-group">

                        <label for="total_cost">Стоимость проекта (₽)</label>

                        <input
                            type="number"
                            id="total_cost"
                            name="total_cost"
                            min="0"
                            step="0.01"
                            value="<?= htmlspecialchars($total_cost) ?>"
                        >

                    </div>

                </div>


                <div class="form-group">

                    <label for="style_id">Стиль ландшафта</label>

                    <select id="style_id" name="style_id">

                        <option value="">Без стиля</option>

                        <?php while ($style = $styles->fetch_assoc()): ?>

                            <option
                                value="<?= (int)$style['id'] ?>"
                                <?= (string)$style_id === (string)$style['id'] ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($style['name']) ?>
                            </option>

                        <?php endwhile; ?>

                    </select>

                </div>


                <div class="form-group">

                    <label for="completed_at">Дата завершения</label>

                    <input
                        type="date"
                        id="completed_at"
                        name="completed_at"
                        value="<?= htmlspecialchars($completed_at) ?>"
                    >

                </div>


                <button type="submit" class="save-button">
                    <i class="fa-solid fa-plus"></i>
                    Создать проект
                </button>

            </form>

        </section>

    </main>

</div>

</body>
</html>

