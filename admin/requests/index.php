<?php
require_once "../includes/auth.php";
require_once "../../config/database.php";

// Получаем фильтр статуса
$status = $_GET['status'] ?? '';

// Формируем запрос
$sql = "SELECT
            r.id,
            r.name,
            r.phone,
            r.email,
            r.status,
            r.submitted_at,
            s.title AS service_title
        FROM requests r
        LEFT JOIN services s
            ON r.service_id = s.id";

if (in_array($status, ['new', 'in_progress', 'done'], true)) {
    $sql .= " WHERE r.status = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $status);
    $stmt->execute();
    $requests = $stmt->get_result();
} else {
    $sql .= " ORDER BY r.submitted_at DESC";
    $requests = $conn->query($sql);
}

if (!$requests) {
    die("Ошибка загрузки заявок: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Заявки</title>

    <link rel="stylesheet" href="../assets/css/dashboard.css">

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

            <a href="../index.php">
                <i class="fa-solid fa-house"></i>
                Главная
            </a>

            <a href="index.php" class="active">
                <i class="fa-solid fa-clipboard-list"></i>
                Заявки
            </a>

            <a href="../projects/index.php">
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

            <a href="../logout.php">
                <i class="fa-solid fa-right-from-bracket"></i>
                Выйти
            </a>

        </div>

    </aside>


    <main class="admin-content">

        <header class="admin-header">

            <div>
                <h1>Заявки клиентов</h1>
                <p>Управление обращениями клиентов</p>
            </div>

        </header>


        <section class="recent-section">

            <div class="section-header">
                <h2>Все заявки</h2>

                <span>
                    Всего: <?= $requests->num_rows ?>
                </span>
            </div>


            <div class="request-filters">

                <a href="index.php"
                   class="<?= $status === '' ? 'active' : '' ?>">
                    Все
                </a>

                <a href="index.php?status=new"
                   class="<?= $status === 'new' ? 'active' : '' ?>">
                    Новые
                </a>

                <a href="index.php?status=in_progress"
                   class="<?= $status === 'in_progress' ? 'active' : '' ?>">
                    В работе
                </a>

                <a href="index.php?status=done"
                   class="<?= $status === 'done' ? 'active' : '' ?>">
                    Завершённые
                </a>

            </div>


            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>№</th>
                            <th>Клиент</th>
                            <th>Телефон</th>
                            <th>Email</th>
                            <th>Услуга</th>
                            <th>Статус</th>
                            <th>Дата</th>
                            <th>Действие</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if ($requests->num_rows > 0): ?>

                            <?php while ($request = $requests->fetch_assoc()): ?>

                                <?php
                                $status_names = [
                                    'new' => 'Новая',
                                    'in_progress' => 'В работе',
                                    'done' => 'Завершена'
                                ];
                                ?>

                                <tr>

                                    <td>
                                        <?= (int)$request['id'] ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($request['name']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($request['phone']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($request['email'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($request['service_title'] ?? 'Не выбрана') ?>
                                    </td>

                                    <td>
                                        <span class="status-badge <?= htmlspecialchars($request['status']) ?>">
                                            <?= $status_names[$request['status']] ?? 'Неизвестно' ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($request['submitted_at']) ?>
                                    </td>

                                    <td>
                                        <a class="view-link"
                                           href="view.php?id=<?= (int)$request['id'] ?>">
                                            Открыть
                                        </a>
                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="8">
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
