<?php

require_once "../includes/auth.php";
require_once "../../config/db.php";
if (($_SESSION['csrf_token'] ?? null) === null) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$sql = "SELECT
            id,
            title,
            description,
            icon_class,
            is_active,
            created_at
        FROM services
        ORDER BY created_at DESC";

$services = $conn->query($sql);

if (!$services) {
    die("Ошибка загрузки услуг: " . $conn->error);
}

?>


<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Управление услугами</title>

    <link rel="stylesheet" href="../assets/css/dashboard.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
            <?php if (($_GET['deleted'] ?? null) === '1'): ?>

            <div class="success-message">
                Услуга успешно удалена!
            </div>

            <?php endif; ?>

            <header class="admin-header">

                <div>
                    <h1>Услуги</h1>
                    <p>Управление услугами ландшафтной студии</p>
                </div>

                <a href="add.php" class="add-button">
                    <i class="fa-solid fa-plus"></i>
                    Добавить услугу
                </a>

            </header>


            <section class="admin-table-section">

                <div class="table-header">
                    <h2>Все услуги</h2>

                    <span>
                        Всего:
                        <?= $services->num_rows ?>
                    </span>
                </div>

                <div class="table-responsive">

                    <table class="admin-table">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Иконка</th>
                                <th>Название</th>
                                <th>Описание</th>
                                <th>Статус</th>
                                <th>Действия</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php while ($service = $services->fetch_assoc()): ?>

                            <tr>

                                <td>
                                    <?= (int)$service['id'] ?>
                                </td>

                                <td>
                                    <i class="<?= htmlspecialchars($service['icon_class'] ?? '') ?>"></i>
                                </td>

                                <td>
                                    <?= htmlspecialchars($service['title']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($service['description']) ?>
                                </td>

                                <td>

                                    <?php if ((int)$service['is_active'] === 1): ?>

                                    <span class="status-badge status-done">
                                        Активна
                                    </span>

                                    <?php else: ?>

                                    <span class="status-badge status-new">
                                        Скрыта
                                    </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <a href="edit.php?id=<?= (int)$service['id'] ?>" class="view-link">
                                        Редактировать
                                    </a>

                                    <form action="delete.php" method="POST"
                                        onsubmit="return confirm('Вы действительно хотите удалить эту услугу?');">

                                        <input type="hidden" name="csrf_token"
                                            value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                                        <input type="hidden" name="id" value="<?= (int)$service['id'] ?>">

                                        <button type="submit" class="delete-button">
                                            Удалить
                                        </button>

                                    </form>

                                </td>

                            </tr>

                            <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            </section>

        </main>

    </div>

</body>

</html>