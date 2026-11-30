<?php

require_once "../includes/auth.php";
require_once "../../config/database.php";

// Проверяем ID заявки
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id <= 0) {
    die("Заявка не найдена");
}

// Создаём CSRF-токен
if (($_SESSION['csrf_token'] ?? null) === null) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Обработка изменения заявки
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        die("Ошибка проверки безопасности");
    }

    $status = $_POST['status'] ?? '';
    $admin_comment = trim($_POST['admin_comment'] ?? '');

    $allowed_statuses = ['new', 'in_progress', 'done'];

    if (!in_array($status, $allowed_statuses, true)) {
        die("Некорректный статус");
    }

    $sql = "UPDATE requests
            SET status = ?, admin_comment = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $status, $admin_comment, $id);

    if ($stmt->execute()) {
        header("Location: view.php?id=" . $id . "&updated=1");
        exit;
    }

    die("Ошибка обновления заявки");
}

// Получаем информацию о заявке
$sql = "SELECT
            r.*,
            s.title AS service_title
        FROM requests r
        LEFT JOIN services s ON r.service_id = s.id
        WHERE r.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$request = $result->fetch_assoc();

if (!$request) {
    die("Заявка не найдена");
}

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Просмотр заявки</title>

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

            <a href="index.php" class="active">
                <i class="fa-solid fa-envelope"></i>
                Заявки
            </a>

            <a href="../projects/index.php">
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
                <h1>Заявка №<?= (int)$request['id'] ?></h1>
                <p>Просмотр и управление заявкой клиента</p>
            </div>

            <a href="index.php" class="view-link">
                <i class="fa-solid fa-arrow-left"></i>
                Назад к заявкам
            </a>
        </header>


        <?php if (($_GET['updated'] ?? null) === '1'): ?>

            <div class="success-message">
                <i class="fa-solid fa-circle-check"></i>
                Изменения успешно сохранены
            </div>

        <?php endif; ?>


        <div class="request-details">

            <section class="detail-card">

                <h2>Информация о клиенте</h2>

                <div class="detail-row">
                    <span>Имя:</span>
                    <strong>
                        <?= htmlspecialchars($request['name']) ?>
                    </strong>
                </div>

                <div class="detail-row">
                    <span>Телефон:</span>
                    <strong>
                        <?= htmlspecialchars($request['phone']) ?>
                    </strong>
                </div>

                <div class="detail-row">
                    <span>Email:</span>
                    <strong>
                        <?= htmlspecialchars($request['email']) ?>
                    </strong>
                </div>

                <div class="detail-row">
                    <span>Услуга:</span>
                    <strong>
                        <?= htmlspecialchars($request['service_title'] ?? 'Не выбрана') ?>
                    </strong>
                </div>

                <div class="detail-row">
                    <span>Дата отправки:</span>
                    <strong>
                        <?= htmlspecialchars($request['submitted_at']) ?>
                    </strong>
                </div>

                <div class="detail-comment">
                    <span>Комментарий клиента:</span>

                    <p>
                        <?= nl2br(htmlspecialchars($request['comment'] ?? 'Комментарий отсутствует')) ?>
                    </p>
                </div>

            </section>


            <section class="detail-card">

                <h2>Управление заявкой</h2>

                <form method="POST">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
                    >

                    <label for="status">Статус заявки</label>

                    <select name="status" id="status">

                        <option value="new"
                            <?= $request['status'] === 'new' ? 'selected' : '' ?>>
                            Новая
                        </option>

                        <option value="in_progress"
                            <?= $request['status'] === 'in_progress' ? 'selected' : '' ?>>
                            В работе
                        </option>

                        <option value="done"
                            <?= $request['status'] === 'done' ? 'selected' : '' ?>>
                            Завершена
                        </option>

                    </select>


                    <label for="admin_comment">
                        Комментарий администратора
                    </label>

                    <textarea
                        name="admin_comment"
                        id="admin_comment"
                        rows="5"
                        placeholder="Добавьте заметку по заявке..."
                    ><?= htmlspecialchars($request['admin_comment'] ?? '') ?></textarea>


                    <button type="submit" class="save-button">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Сохранить изменения
                    </button>

                </form>

            </section>

        </div>

    </main>

</div>

</body>
</html>
