<?php 
require_once "config/db.php";

$sql = "SELECT p.id, p.title, p.slug, p.description, p.area_sqm, s.name as style_name, pi.image_path from projects p
left join styles s on p.style_id = s.id 
left join project_images pi on p.id = pi.project_id and pi.image_type = 'after'
where p.is_published = 1
order by p.created_at DESC";

$result = $conn->query($sql); ?>

<section class="section section-light" id="portfolio">
        <div class="container">
            <h2 class="section-title">Наши проекты</h2>
            <p class="portfolio-description">
                Посмотрите примеры наших работ и вдохновитесь идеями для благоустройства вашего участка
            </p>
            <div class="portfolio-grid">
                <?php while($project = $result->fetch_assoc()): ?>
                <article class="portfolio-card">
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