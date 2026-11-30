<?php
require_once "config/db.php";

//это для преоктов на index типо неполных карточек
$projects_sql = "SELECT p.id, p.title, p.slug, p.description, p.area_sqm, s.name as style_name, pi.image_path from projects p
left join styles s on p.style_id = s.id 
left join project_images pi on p.id = pi.project_id and pi.image_type = 'after'
where p.is_published = 1
order by p.created_at DESC limit 3";

$projects_result = $conn->query($projects_sql); 

$services_sql = "SELECT id, title, description, icon_class from services where is_active = 1 order by id ASC limit 3";

$services_result = $conn->query($services_sql); 

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="">
    <?php include 'header.php'; ?>

    <section class="section">
        <div class="container">
            <h2 class="section-title">Наши услуги</h2>
            <div class="cards"> 
                <?php while($service = $services_result->fetch_assoc()): ?>
                <article class="card">
                    <h3><?= htmlspecialchars($service['title']) ?></h3>
                    <p><?= htmlspecialchars($service['description']) ?></p>
                    <a href="services/service.php?id=<?= (int)$service['id'] ?>" class="link">Подробнее -></a>
                </article>
                <?php endwhile; ?>
            </div>
            <div class="services-more">
                <a href="services.php"></a>
            </div>
        </div>
    </section>

    <section class="section section-light" id="portfolio">
        <div class="container">
            <h2 class="section-title">Наши проекты</h2>
            <p class="portfolio-description">
                Посмотрите примеры наших работ и вдохновитесь идеями для благоустройства вашего участка
            </p>
            <div class="portfolio-grid">
                <?php while($project = $projects_result->fetch_assoc()): ?>
                    
                <article class="portfolio-card" id="portfolio-card" data-url="project.php?id=<?= (int)$project['id'] ?>">
                    <div class="portfolio-image">
                        <img src="<?= htmlspecialchars($project['image_path'] ?? '') ?>" alt="<?= htmlspecialchars($project['title']) ?>">
                    </div>

                    <div class="portfolio-content">
                        <span class="portfolio-style">
                            <?= htmlspecialchars($project['style_name'] ?? 'Стиль не указан') ?>
                        </span>
                        <h3><?= htmlspecialchars($project['title']) ?></h3>

                        <p>
                            <?= htmlspecialchars($project['description'] ?? '') ?>
                        </p>

                        <div class="portfolio-info">
                            <span>Площадь: <?= (int)$project['area_sqm'] ?>m2</span>
                        </div>
                    </div>
                </article>
                <?php endwhile;?>
            </div>
        </div>
    </section>

    

    <?php include 'footer.php'; ?>




    <script src="js/script.js" define></script>

</body>

</html>