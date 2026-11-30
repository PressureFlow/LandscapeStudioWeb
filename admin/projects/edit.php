<?php

require_once "../includes/auth.php";
require_once "../../config/database.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id <= 0) {
    die("Некорректный ID проекта");
}

// Получаем проект
$sql = "SELECT * FROM projects WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$project = $result->fetch_assoc();

if (!$project) {
    die("Проект не найден");
}

// Создаём CSRF-токен
if (($_SESSION['csrf_token'] ?? null) === null) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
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
        $errors[] = "Введите URL проекта";
    }

    if ($area_sqm !== '' && (!is_numeric($area_sqm) || (float)$area_sqm < 0)) {
        $errors[] = "Некорректная площадь";
    }

    if ($total_cost !== '' && (!is_numeric($total_cost) || (float)$total_cost < 0)) {
        $errors[] = "Некорректная стоимость";
    }

    // Проверяем уникальность URL
    $check = $conn->prepare(
        "SELECT id FROM projects WHERE slug = ? AND id != ?"
    );

    $check->bind_param("si", $slug, $id);
    $check->execute();

    if ($check->get_result()->fetch_assoc()) {
        $errors[] = "Такой URL уже используется другим проектом";
    }

    // Проверяем выбранный стиль
    if ($style_id !== null) {

        $check = $conn->prepare("SELECT id FROM styles WHERE id = ?");
        $check->bind_param("i", $style_id);
        $check->execute();

        if (!$check->get_result()->fetch_assoc()) {
            $errors[] = "Выбранный стиль не существует";
        }
    }

    if (empty($errors)) {

        $area_value = $area_sqm !== '' ? $area_sqm : null;
        $cost_value = $total_cost !== '' ? $total_cost : null;
        $date_value = $completed_at !== '' ? $completed_at : null;

        $sql = "UPDATE projects SET
                    title = ?,
                    slug = ?,
                    description = ?,
                    location = ?,
                    area_sqm = ?,
                    total_cost = ?,
                    style_id = ?,
                    completed_at = ?
                WHERE id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ssssssisi",
            $title,
            $slug,
            $description,
            $location,
            $area_value,
            $cost_value,
            $style_id,
            $date_value,
            $id
        );

        if ($stmt->execute()) {
            header("Location: edit.php?id=" . $id . "&updated=1");
            exit;
        }

        $errors[] = "Ошибка обновления проекта: " . $stmt->error;
    }

    // Сохраняем введённые значения при ошибках
    $project = array_merge($project, [
        'title' => $title,
        'slug' => $slug,
        'description' => $description,
        'location' => $location,
        'area_sqm' => $area_sqm,
        'total_cost' => $total_cost,
        'style_id' => $style_id,
        'completed_at' => $completed_at
    ]);
}

// Получаем список стилей
$styles = $conn->query(
    "SELECT id, name FROM styles ORDER BY name"
);

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Редактирование проекта</title>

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
                <i class="fa-solid fa-chart-line"></i>
                Главная
            </a>

            <a href="../requests/index.php">
                <i class="fa-solid fa-envelope"></i>
                Заявки
            </a>

            <a href="index.php" class="active">
                <i class="fa-solid fa-image"></i>
                Проекты
            </a>

            <a href="../services/index.php">
                <i class="fa-solid fa-seedling"></i>
                Услуги
            </a>

            <a href="../../index.php">
                <i class="fa-solid fa-globe"></i>
                На сайт
            </a>

        </nav>

        <a href="../logout.php" class="sidebar-logout">
            <i class="fa-solid fa-right-from-bracket"></i>
            Выйти
        </a>

    </aside>


    <main class="admin-main">

        <header class="admin-header">

            <div>
                <h1>Редактирование проекта</h1>
                <p>
                    Проект №<?= (int)$project['id'] ?>
                </p>
            </div>

            <a href="index.php" class="view-link">
                <i class="fa-solid fa-arrow-left"></i>
                Назад к проектам
            </a>

        </header>


        <?php if (($_GET['updated'] ?? null) === '1'): ?>

            <div class="success-message">
                <i class="fa-solid fa-circle-check"></i>
                Проект успешно обновлён
            </div>

        <?php endif; ?>


        <section class="project-form-card">

            <h2>Основная информация</h2>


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
                        value="<?= htmlspecialchars($project['title']) ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="slug">URL проекта *</label>

                    <input
                        type="text"
                        id="slug"
                        name="slug"
                        value="<?= htmlspecialchars($project['slug']) ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="description">Описание</label>

                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                    ><?= htmlspecialchars($project['description'] ?? '') ?></textarea>

                </div>


                <div class="form-group">

                    <label for="location">Местоположение</label>

                    <input
                        type="text"
                        id="location"
                        name="location"
                        value="<?= htmlspecialchars($project['location'] ?? '') ?>"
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
                            value="<?= htmlspecialchars((string)($project['area_sqm'] ?? '')) ?>"
                        >

                    </div>


                    <div class="form-group">

                        <label for="total_cost">Стоимость (₽)</label>

                        <input
                            type="number"
                            id="total_cost"
                            name="total_cost"
                            min="0"
                            step="0.01"
                            value="<?= htmlspecialchars((string)($project['total_cost'] ?? '')) ?>"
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
                                <?= (string)$project['style_id'] === (string)$style['id'] ? 'selected' : '' ?>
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
                        value="<?= htmlspecialchars($project['completed_at'] ?? '') ?>"
                    >

                </div>


                <button type="submit" class="save-button">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Сохранить изменения
                </button>

            </form>

        </section>

    </main>

</div>

</body>
</html>

