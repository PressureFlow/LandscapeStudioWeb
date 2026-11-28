<?php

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
                <div class="card">
                    <h3><?= htmlspecialchars($project['title']) ?></h3>
                    <p><?= htmlspecialchars($project['description']) ?></p>
                    <a href="#" class="link">Подробнее</a>
                </div>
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