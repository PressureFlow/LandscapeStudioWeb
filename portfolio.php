<?php
require_once "config/db.php";

$sql = "SELECT p.id, p.title, p.slug, p.description, p.area_sqm, s.name as style_name, pi.image_path from projects p
left join styles s on p.style_id = s.id 
left join project_images pi on p.id = pi.project_id and pi.image_type = 'after'
where p.is_published = 1
order by p.created_at DESC";

$result = $conn->query($sql); 

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/portfolio.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <section class="section section-light" id="portfolio">
        <div class="container">
            <h2 class="section-title">Наши проекты</h2>
            <div class="portfolio-grid">
                <?php while($project = $result->fetch_assoc()): ?>
                <article class="portfolio-card">
                    <div class="portfolio-image">
                        <img src="<?= htmlspecialchars($project['image_path'] ?? '') ?>" alt="<?= htmlspecialchars($project['title']) ?>">
                    </div>

                    <div class="portfolio-info">
                        
                        <h3><?= htmlspecialchars($project['title']) ?></h3>

                        <p>
                            <?= htmlspecialchars($project['description'] ?? '') ?>
                        </p>
                        <p>
                            <?= htmlspecialchars($project['style_name'] ?? 'Стиль не указан') ?>
                        </p>

                        <p>
                            <span>Площадь: <?= (int)$project['area_sqm'] ?>m2</span>
                        </p>

                        <a href="project.php?id=<?= (int)$project['id'] ?>" class="btn">Подробнее</a>
                    </div>
                </article>
                <?php endwhile;?>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>
</body>
</html>

