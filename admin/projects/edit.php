<?php

require_once "../includes/auth.php";
require_once "../../config/db.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id <= 0) {
    die("Некорректный ID проекта");
}
$extension;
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

if (($_SESSION['csrf_token'] ?? null) === null) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errors = [];

// Изменение статуса публикации
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['action'] ?? '') === 'toggle_publish'
) {
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        die("Ошибка проверки безопасности");
    }

    $publish = filter_input(INPUT_POST, 'is_published', FILTER_VALIDATE_INT);

    if (!in_array($publish, [0, 1], true)) {
        die("Некорректный статус публикации");
    }

    $stmt = $conn->prepare(
        "UPDATE projects SET is_published = ? WHERE id = ?"
    );

    $stmt->bind_param("ii", $publish, $id);

    if ($stmt->execute()) {
        header("Location: edit.php?id=" . $id . "&published=" . $publish);
        exit;
    }

    die("Ошибка изменения статуса публикации");
}

// Удаление фотографии
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['action'] ?? '') === 'delete_image'
) {
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        die("Ошибка проверки безопасности");
    }

    $image_id = filter_input(INPUT_POST, 'image_id', FILTER_VALIDATE_INT);

    if ($image_id === false || $image_id === null || $image_id <= 0) {
        die("Некорректный ID фотографии");
    }

    // Получаем фотографию только текущего проекта
    $stmt = $conn->prepare(
        "SELECT image_path
         FROM project_images
         WHERE id = ? AND project_id = ?"
    );

    $stmt->bind_param("ii", $image_id, $id);
    $stmt->execute();

    $image = $stmt->get_result()->fetch_assoc();

    if (!$image) {
        die("Фотография не найдена");
    }

    // Получаем имя файла
    $file_name = basename($image['image_path']);

    $file_path = __DIR__ . "/../../uploads/projects/" . $file_name;

    // Удаляем файл, если он существует
    if (is_file($file_path) && !unlink($file_path)) {
        die("Не удалось удалить файл фотографии");
    }

    // Удаляем запись из базы
    $stmt = $conn->prepare(
        "DELETE FROM project_images
         WHERE id = ? AND project_id = ?"
    );

    $stmt->bind_param("ii", $image_id, $id);
    $stmt->execute();

    header("Location: edit.php?id=" . $id . "&deleted=1");
    exit;
}

// фотки
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['action'] ?? '') === 'upload_images'
) {
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        die("Ошибка проверки безопасности");
    }

    $image_type = $_POST['image_type'] ?? 'gallery';

    $allowed_types = ['before', 'after', 'gallery'];

    if (!in_array($image_type, $allowed_types, true)) {
        die("Некорректная категория фотографии");
    }

    if (
        !isset($_FILES['images']) ||
        !is_array($_FILES['images']['name']) ||
        count($_FILES['images']['name']) === 0
    ) {
        $errors[] = "Выберите фотографии";
    } else {

        $upload_dir = __DIR__ . "/../../uploads/projects/";

        if (!is_dir($upload_dir) || !is_writable($upload_dir)) {
            $errors[] = "Папка для загрузки фотографий недоступна";
        } else {

            $allowed_mimes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            $stmt_image = $conn->prepare(
                "INSERT INTO project_images
                (project_id, image_path, image_type)
                VALUES (?, ?, ?)"
            );

            $uploaded_count = 0;

            foreach ($_FILES['images']['name'] as $key => $original_name) {

                if ($_FILES['images']['error'][$key] !== UPLOAD_ERR_OK) {
                    $errors[] = "Ошибка загрузки файла: " . htmlspecialchars($original_name);
                    continue;
                }

                $tmp_name = $_FILES['images']['tmp_name'][$key];
                $file_size = $_FILES['images']['size'][$key];

                if ($file_size > 5 * 1024 * 1024) {
                    $errors[] = "Файл {$original_name} превышает 5 МБ";
                    continue;
                }

                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $tmp_name);
                finfo_close($finfo);

                if (
                    !array_key_exists($mime, $allowed_mimes) ||
                    getimagesize($tmp_name) === false
                ) {
                    $errors[] = "Недопустимый формат файла: " . htmlspecialchars($original_name);
                    continue;
                }

                $extension = $allowed_mimes[$mime];

                $file_name = bin2hex(random_bytes(16)) . "." . $extension;

                $destination = $upload_dir . $file_name;

                if (!move_uploaded_file($tmp_name, $destination)) {
                    $errors[] = "Не удалось сохранить файл";
                    continue;
                }

                $image_path = "uploads/projects/" . $file_name;

                $stmt_image->bind_param(
                    "iss",
                    $id,
                    $image_path,
                    $image_type
                );

                if ($stmt_image->execute()) {
                    $uploaded_count++;
                } else {
                    unlink($destination);
                    $errors[] = "Ошибка сохранения фотографии в базе данных";
                }
            }

            if ($uploaded_count > 0 && empty($errors)) {
                header("Location: edit.php?id=" . $id . "&uploaded=1");
                exit;
            }
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_project') {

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

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
                    <h1>Редактирование проекта</h1>
                    <p>
                        Проект №
                        <?= (int)$project['id'] ?>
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

            <?php if (($_GET['published'] ?? null) === '1'): ?>

            <div class="success-message">
                Проект опубликован на сайте
            </div>

            <?php elseif (($_GET['published'] ?? null) === '0'): ?>

            <div class="success-message">
                Проект снят с публикации
            </div>

            <?php endif; ?>


            <section class="project-form-card">

                <h2>Основная информация</h2>

                <div class="publication-box">

                    <div>
                        <h3>Статус публикации</h3>

                        <?php if ((int)$project['is_published'] === 1): ?>

                        <span class="status-badge status-done">
                            Опубликован
                        </span>

                        <?php else: ?>

                        <span class="status-badge status-new">
                            Черновик
                        </span>

                        <?php endif; ?>
                    </div>

                    <form method="POST">

                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                        <input type="hidden" name="action" value="toggle_publish">

                        <?php if ((int)$project['is_published'] === 1): ?>

                        <input type="hidden" name="is_published" value="0">

                        <button type="submit" class="unpublish-button">
                            Снять с публикации
                        </button>

                        <?php else: ?>

                        <input type="hidden" name="is_published" value="1">

                        <button type="submit" class="publish-button">
                            <i class="fa-solid fa-globe"></i>
                            Опубликовать проект
                        </button>

                        <?php endif; ?>

                    </form>

                </div>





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

                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">


                    <div class="form-group">

                        <label for="title">Название проекта *</label>

                        <input type="text" id="title" name="title" value="<?= htmlspecialchars($project['title']) ?>"
                            required>

                    </div>


                    <div class="form-group">

                        <label for="slug">URL проекта *</label>

                        <input type="text" id="slug" name="slug" value="<?= htmlspecialchars($project['slug']) ?>"
                            required>

                    </div>


                    <div class="form-group">

                        <label for="description">Описание</label>

                        <textarea id="description" name="description"
                            rows="5"><?= htmlspecialchars($project['description'] ?? '') ?></textarea>

                    </div>


                    <div class="form-group">

                        <label for="location">Местоположение</label>

                        <input type="text" id="location" name="location"
                            value="<?= htmlspecialchars($project['location'] ?? '') ?>">

                    </div>


                    <div class="form-row">

                        <div class="form-group">

                            <label for="area_sqm">Площадь (м²)</label>

                            <input type="number" id="area_sqm" name="area_sqm" min="0" step="0.01"
                                value="<?= htmlspecialchars((string)($project['area_sqm'] ?? '')) ?>">

                        </div>


                        <div class="form-group">

                            <label for="total_cost">Стоимость (₽)</label>

                            <input type="number" id="total_cost" name="total_cost" min="0" step="0.01"
                                value="<?= htmlspecialchars((string)($project['total_cost'] ?? '')) ?>">

                        </div>

                    </div>


                    <div class="form-group">

                        <label for="style_id">Стиль ландшафта</label>

                        <select id="style_id" name="style_id">

                            <option value="">Без стиля</option>

                            <?php while ($style = $styles->fetch_assoc()): ?>

                            <option value="<?= (int)$style['id'] ?>"
                                <?=(string)$project['style_id']===(string)$style['id'] ? 'selected' : '' ?>
                                >
                                <?= htmlspecialchars($style['name']) ?>
                            </option>

                            <?php endwhile; ?>

                        </select>

                    </div>


                    <div class="form-group">

                        <label for="completed_at">Дата завершения</label>

                        <input type="date" id="completed_at" name="completed_at"
                            value="<?= htmlspecialchars($project['completed_at'] ?? '') ?>">

                    </div>


                    <button type="submit" class="save-button">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Сохранить изменения
                    </button>

                </form>

            </section>

            <section class="project-form-card image-upload-section">

                <h2>Фотографии проекта</h2>

                <?php if (($_GET['uploaded'] ?? null) === '1'): ?>

                <div class="success-message">
                    <i class="fa-solid fa-circle-check"></i>
                    Фотографии успешно загружены
                </div>

                <?php endif; ?>

                <?php if (($_GET['deleted'] ?? null) === '1'): ?>

                <div class="success-message">
                    <i class="fa-solid fa-circle-check"></i>
                    Фотографии успешна удалена
                </div>

                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">

                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                    <input type="hidden" name="action" value="upload_images">

                    <div class="form-group">

                        <label for="image_type">Категория фотографий</label>

                        <select name="image_type" id="image_type">

                            <option value="before">До начала работ</option>
                            <option value="after">После завершения работ</option>
                            <option value="gallery">Галерея проекта</option>

                        </select>

                    </div>

                    <div class="form-group">

                        <label for="images">Выберите фотографии</label>

                        <input type="file" name="images[]" id="images" accept=".jpg,.jpeg,.png,.webp" multiple required>

                        <small>
                            Можно выбрать несколько фотографий. Максимальный размер одной фотографии 5 МБ.
                        </small>

                    </div>

                    <button type="submit" class="save-button">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        Загрузить фотографии
                    </button>

                </form>

            </section>

            <?php

$image_sql = "SELECT id, image_path, image_type
              FROM project_images
              WHERE project_id = ?
              ORDER BY sort_order ASC, id DESC";

$image_stmt = $conn->prepare($image_sql);
$image_stmt->bind_param("i", $id);
$image_stmt->execute();

$images = $image_stmt->get_result();

?>

            <section class="project-form-card">

                <h2>Загруженные фотографии</h2>

                <div class="project-images-grid">

                    <?php while ($image = $images->fetch_assoc()): ?>

                    <div class="project-image-item">

                        <img src="../../<?= htmlspecialchars($image['image_path']) ?>" alt="Фотография проекта">

                        <div class="project-image-info">

                            <span>
                                <?php
        $types = [
            'before' => 'До работ',
            'after' => 'После работ',
            'gallery' => 'Галерея'
        ];

        echo $types[$image['image_type']] ?? 'Галерея';
        ?>
                            </span>

                            <form method="POST" onsubmit="return confirm('Удалить эту фотографию?');">

                                <input type="hidden" name="csrf_token"
                                    value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                                <input type="hidden" name="action" value="delete_image">

                                <input type="hidden" name="image_id" value="<?= (int)$image['id'] ?>">

                                <button type="submit" class="delete-image-button">
                                    <i class="fa-solid fa-trash"></i>
                                    Удалить
                                </button>

                            </form>

                        </div>

                    </div>

                    <?php endwhile; ?>

                </div>

            </section>

        </main>

    </div>

</body>

</html>