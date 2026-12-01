<?php

require_once "../includes/auth.php";
require_once "../../config/db.php";

$sql = "SELECT
            p.id,
            p.title,
            p.location,
            p.area_sqm,
            p.is_published,
            p.created_at,
            s.name AS style_name
        FROM projects p
        LEFT JOIN styles s ON p.style_id = s.id
        ORDER BY p.created_at DESC";

$projects = $conn->query($sql);

if (!$projects) {
    die("Ошибка загрузки проектов: " . $conn->error);
}

?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Управление проектами</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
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
                    <h1>Проекты</h1>
                    <p>Управление портфолио студии</p>
                </div>

                <a href="add.php" class="add-button">
                    <i class="fa-solid fa-plus"></i>
                    Добавить проект
                </a>

            </header>


            <section class="admin-table-section">

                <div class="table-header">
                    <h2>Все проекты</h2>
                    <span>Всего:
                        <?= $projects->num_rows ?>
                    </span>
                </div>

                <div class="table-responsive">

                    <table class="admin-table">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Название</th>
                                <th>Местоположение</th>
                                <th>Стиль</th>
                                <th>Площадь</th>
                                <th>Статус</th>
                                <th>Действия</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php while ($project = $projects->fetch_assoc()): ?>

                            <tr>

                                <td>
                                    <?= (int)$project['id'] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($project['title']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($project['location'] ?? '') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($project['style_name'] ?? 'Не указан') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($project['area_sqm'] ?? '0') ?> м²
                                </td>

                                <td>
                                    <?php if ((int)$project['is_published'] === 1): ?>

                                    <span class="status-badge status-done">
                                        Опубликован
                                    </span>

                                    <?php else: ?>

                                    <span class="status-badge status-new">
                                        Черновик
                                    </span>

                                    <?php endif; ?>
                                </td>

                                <td>
                                    <a href="edit.php?id=<?= (int)$project['id'] ?>" class="view-link">
                                        Редактировать
                                    </a>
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