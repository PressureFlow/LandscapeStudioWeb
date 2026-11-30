
<?php
require_once "config/db.php";

if (!is_numeric($_GET['id'] ?? null)) {
    die("Проект не найден!");
}

$id = (int)$_GET['id'];

$sql = "SELECT
            p.id,
            p.title,
            p.slug,
            p.description,
            p.area_sqm,
            s.name AS style_name,
            pi.image_path
        FROM projects p
        LEFT JOIN styles s ON p.style_id = s.id
        LEFT JOIN project_images pi
            ON p.id = pi.project_id
            AND pi.image_type = 'after'
        WHERE p.is_published = 1 AND p.id = ?
        ORDER BY p.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$project = $result->fetch_assoc();

if (!$project) {
    die("Проект не найден!");
}

// Получаем фотографии проекта для галереи
$gallery_sql = "SELECT image_path
                FROM project_images
                WHERE project_id = ?
                AND image_type = 'gallery'
                ORDER BY sort_order ASC";

$gallery_stmt = $conn->prepare($gallery_sql);
$gallery_stmt->bind_param("i", $id);
$gallery_stmt->execute();

$gallery_result = $gallery_stmt->get_result();
?>


<!DOCTYPE html>
<html lang="ru">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($project['title']) ?> | Ландшафтная студия</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/portfolio.css">
    <link rel="stylesheet" href="assets/css/project.css">
    <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
>
</head>
<body>
    <?php require_once PROJECT_ROOT . '/header.php'; ?>

    
<main class="project-page">

    <div class="container">

        <a href="portfolio.php" class="project-back">
            <i class="fa-solid fa-arrow-left"></i>
            Вернуться к проектам
        </a>

        <div class="project-heading">
            <h1 class="project-title">
                <?= htmlspecialchars($project['title']) ?>
            </h1>

            <p class="project-description">
                <?= htmlspecialchars($project['description']) ?>
            </p>
        </div>

        <?php if (!empty($project['image_path'])): ?>
            <div class="project-main-image">
                <img
                    src="/<?= htmlspecialchars($project['image_path']) ?>"
                    alt="<?= htmlspecialchars($project['title']) ?>"
                >
            </div>
        <?php endif; ?>

        <section class="project-info">

            <div class="project-info-item">
                <i class="fa-solid fa-ruler-combined"></i>
                <span>Площадь участка</span>
                <strong>
                    <?= (int)$project['area_sqm'] ?> м²
                </strong>
            </div>

            <div class="project-info-item">
                <i class="fa-solid fa-leaf"></i>
                <span>Стиль ландшафта</span>
                <strong>
                    <?= htmlspecialchars($project['style_name'] ?? 'Не указан') ?>
                </strong>
            </div>

            <div class="project-info-item">
                <i class="fa-solid fa-images"></i>
                <span>Тип проекта</span>
                <strong>Ландшафтный дизайн</strong>
            </div>

        </section>

        <?php if ($gallery_result->num_rows > 0): ?>

            <section class="project-gallery">

                <h2>Фотографии проекта</h2>

                <div class="project-gallery-grid">

                    <?php while ($image = $gallery_result->fetch_assoc()): ?>

                        <div class="project-gallery-item">
                            <img
                                src="/<?= htmlspecialchars($image['image_path']) ?>"
                                alt="Фотография проекта"
                            >
                        </div>

                    <?php endwhile; ?>

                </div>

            </section>

        <?php endif; ?>

        <section class="project-contact">

            <div>
                <h2>Хотите такой же проект?</h2>
                <p>
                    Оставьте заявку, и мы обсудим ваш будущий участок.
                </p>
            </div>

            <a href="requests/request.php" class="btn btn-big">
                Оставить заявку
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </section>

    </div>

</main>

    <?php require_once PROJECT_ROOT . '/footer.php'; ?>
</body>
</html>