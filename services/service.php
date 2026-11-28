<?php 
require_once "../config/db.php";

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    die("Услуга не найдена!");
}

$id = (int)$_GET['id'];

$sql = "SELECT * from services where id = ? and is_active = 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$service = $result->fetch_assoc();

if(!$service){
    die("Услуга не найдена!");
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
        <section class="section secton-detail">
            <div class="container">
                <a href="../index.php#services" class="link">Вернуться к услугам</a>

                <div class="service-detail-content">
                    <div class="service-detail-icon">
                        <i class="<?= htmlspecialchars($service['icon_class']) ?>"></i>
                    </div>

                    <h1><?= htmlspecialchars($service['title']) ?></h1>
                    <p class="service-short">
                        <?= htmlspecialchars($service['description']) ?>
                    </p>
                    <div class="service-full">
                        <?= nl2br(htmlspecialchars($service['full_description'])) ?>
                    </div>

                    <a href="index.php#contacts" class="btn btn-big">
                        Оставить заявку
                    </a>
                </div>
            </div>
        </section>

        
    </main>
    <?php include '../footer.php'; ?>
</body>
</html>