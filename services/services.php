<?php
require_once "../config/db.php";
$sql = "SELECT id, title, description, icon_class from services where is_active = 1 order by id ASC"; 

$services_result = $conn->query($sql); 

if(!$services_result){
    die("Ошибка загрузки услуг: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/services.css">
</head>
<body>
    <?php include '../header.php'; ?>
<main>
<section class="section section-light">
        <div class="container">
            <h2 class="section-title">Наши услуги</h2>
            <p class="services-description">Мы предлагаем комплексные решения для создания красивых и функциональных ландшафтов.</p>
            <div class="services-grid"> 
                <?php while($service = $services_result->fetch_assoc()): ?>
                <article class="service-card">
                    <div class="service-detail-icon">
                        <i class="<?= htmlspecialchars($service['icon_class']) ?>"></i>
                    </div>
                    <h2><?= htmlspecialchars($service['title']) ?></h2>
                    <p><?= htmlspecialchars($service['description']) ?></p>
                    <a href="service.php?id=<?= (int)$service['id'] ?>" class="link">Подробнее -></a>
                </article>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
</main>
    

    <?php include '../footer.php'; ?>
</body>
</html>