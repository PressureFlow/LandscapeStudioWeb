<?php
require_once "includes/auth.php";
require_once "../config/db.php";

// Количество заявок
$requests = $conn->query(
    "SELECT COUNT(*) AS total FROM requests"
)->fetch_assoc();

// Новые заявки
$new_requests = $conn->query(
    "SELECT COUNT(*) AS total
     FROM requests
     WHERE status = 'new'"
)->fetch_assoc();

// Количество проектов
$projects = $conn->query(
    "SELECT COUNT(*) AS total FROM projects"
)->fetch_assoc();

// Количество пользователей
$users = $conn->query(
    "SELECT COUNT(*) AS total FROM users"
)->fetch_assoc();

// Последние заявки
$sql = "SELECT
            r.id,
            r.name,
            r.phone,
            r.status,
            r.submitted_at,
            s.title AS service_title
        FROM requests r
        LEFT JOIN services s
            ON r.service_id = s.id
        ORDER BY r.submitted_at DESC
        LIMIT 5";

$latest_requests = $conn->query($sql);

if (!$latest_requests) {
    die("Ошибка загрузки заявок: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Панель управления</title>

    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

<div class="admin-layout">

    <aside class="sidebar">

        <div class="sidebar-logo">
            <i class="fa-solid fa-leaf"></i>
            <span>LandscapeStudio</span>
        </div>

        <nav class="sidebar-nav">

            <a href="index.php" class="active">
                <i class="fa-solid fa-house"></i>
                Главная
            </a>

            <a href="requests/index.php">
                <i class="fa-solid fa-clipboard-list"></i>
                Заявки
            </a>

            <a href="projects/index.php">
                <i class="fa-solid fa-images"></i>
                Проекты
            </a>

            <a href="services/index.php">
                <i class="fa-solid fa-briefcase"></i>
                Услуги
            </a>

        </nav>

        <div class="sidebar-bottom">
            <a href="../index.php">
                <i class="fa-solid fa-globe"></i>
                На сайт
            </a>

            <a href="logout.php">
                <i class="fa-solid fa-right-from-bracket"></i>
                Выйти
            </a>
        </div>

    </aside>


    <main class="admin-content">

        <header class="admin-header">

            <div>
                <h1>Панель управления</h1>
                <p>Добро пожаловать в административную систему</p>
            </div>

            <div class="admin-user">
                <i class="fa-solid fa-user-shield"></i>

                <?= htmlspecialchars($_SESSION['user_name']) ?>
            </div>

        </header>


        <section class="dashboard-stats">

            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fa-solid fa-clipboard-list"></i>
                </div>

                <div>
                    <p>Всего заявок</p>
                    <h2><?= (int)$requests['total'] ?></h2>
                </div>
            </div>


            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="fa-solid fa-bell"></i>
                </div>

                <div>
                    <p>Новые заявки</p>
                    <h2><?= (int)$new_requests['total'] ?></h2>
                </div>
            </div>


            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fa-solid fa-images"></i>
                </div>

                <div>
                    <p>Проекты</p>
                    <h2><?= (int)$projects['total'] ?></h2>
                </div>
            </div>


            <div class="stat-card">
                <div class="stat-icon purple">
                    <i class="fa-solid fa-users"></i>
                </div>

                <div>
                    <p>Пользователи</p>
                    <h2><?= (int)$users['total'] ?></h2>
                </div>
            </div>

        </section>


        <section class="recent-section">

            <div class="section-header">
                <h2>Последние заявки</h2>

                <a href="requests/index.php">
                    Все заявки
                </a>
            </div>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>Клиент</th>
                            <th>Телефон</th>
                            <th>Услуга</th>
                            <th>Статус</th>
                            <th>Дата</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if ($latest_requests->num_rows > 0): ?>

                            <?php while ($request = $latest_requests->fetch_assoc()): ?>

                                <tr>
                                    <td>
                                        <?= htmlspecialchars($request['name']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($request['phone']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($request['service_title'] ?? 'Не выбрана') ?>
                                    </td>

                                    <td>
                                        <?php
                                        $status_names = [
                                            'new' => 'Новая',
                                            'in_progress' => 'В работе',
                                            'done' => 'Завершена'
                                        ];
                                        ?>

                                        <span class="status-badge <?= htmlspecialchars($request['status']) ?>">
                                            <?= $status_names[$request['status']] ?? 'Неизвестно' ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($request['submitted_at']) ?>
                                    </td>
                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5">
                                    Заявок пока нет
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

</body>
</html>
