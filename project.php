<?php 
require_once "config/db.php";

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    die("Проект не найден!");
}

$id = (int)$_GET['id'];


$sql = "SELECT p.id, p.title, p.slug, p.description, p.area_sqm, s.name as style_name, pi.image_path from projects p
left join styles s on p.style_id = s.id 
left join project_images pi on p.id = pi.project_id and pi.image_type = 'after'
where p.is_published = 1 && p.id = ?
order by p.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$project = $result->fetch_assoc();

if(!$project){
    die("Услуга не найдена!");
}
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

    <main>
        <section class="section secton-detail">
            <div class="container">
                <a href="portfolio.php" class="link">Вернуться к проектам</a>

                <div class="service-detail-content">
                    <div class="service-detail-icon">
                        <i class="<?= htmlspecialchars($project['icon_class']) ?>"></i>
                    </div>

                    <div class="portfolio-image">
                        <img src="<?= htmlspecialchars($project['image_path'] ?? '') ?>" alt="<?= htmlspecialchars($project['title']) ?>">
                    </div>

                    <h1><?= htmlspecialchars($project['title']) ?></h1>
                    <p class="service-short">
                        <?= htmlspecialchars($project['description']) ?>
                    </p>
                    
                    <p>
                            <?= htmlspecialchars($project['style_name'] ?? 'Стиль не указан') ?>
                        </p>

                        <p>
                            <span>Площадь: <?= (int)$project['area_sqm'] ?>m2</span>
                        </p>

                    <a href="index.php#contacts" class="btn btn-big">
                        Оставить заявку
                    </a>
                </div>
            </div>
        </section>

        
    </main>
    <?php include 'footer.php'; ?>
</body>
</html>