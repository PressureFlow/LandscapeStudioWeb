<?php
require_once "config/db.php";

//это для преоктов на index типо неполных карточек
$projects_sql = "SELECT p.id, p.title, p.slug, p.description, p.area_sqm, s.name as style_name, pi.image_path from projects p
left join styles s on p.style_id = s.id 
left join project_images pi on p.id = pi.project_id and pi.image_type = 'after'
where p.is_published = 1
order by p.created_at DESC";

$projects_result = $conn->query($projects_sql); 

$services_sql = "SELECT id, title, description, icon_class from services where is_active = 1 order by id ASC";

$services_result = $conn->query($services_sql); 

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="">
    <header class="header">
        <div class="container header-inner">
            <a href="index.php" class="logo">Сады</a>
            <button class="burger" id="burger" aria_label="Меню">
                <span></span><span></span><span></span>
            </button>
            <nav class="nav" id="nav">
                <a href="index.php">Главная</a>
                <a href="portfolio.php">Портфолио</a>
                <a href="services.php">Услуги</a>
                <a href="contacts.php">Контакты</a>
                <a href="admin/login.php" class="btn-outline">Админ-панель</a>
            </nav>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <h2 class="section-title">Наши услуги</h2>
            <div class="cards"> 
                <?php while($service = $services_result->fetch_assoc()): ?>
                <article class="card">
                    <h3><?= htmlspecialchars($service['title']) ?></h3>
                    <p><?= htmlspecialchars($service['description']) ?></p>
                    <a href="services.php?id<?= (int)$service['id'] ?>" class="link">Подробнее -></a>
                </article>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <?php include 'portfolio.php'; ?>

    <?php include 'request.php'; ?>

    <footer class="footer">
        <p>&copy; 2026 Студия "Сады". Все права защищены.</p>
    </footer>




    <script src="js/script.js"></script>

</body>

</html>