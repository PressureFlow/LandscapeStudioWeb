<?php
require_once "../config/db.php";

$sql = "SELECT id, title from services where is_active = 1 order by title";

$result = $conn->query($sql);

if(!$result){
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
    <link rel="stylesheet" href="../assets/css/request.css">
</head>
<body>
    <?php include '../header.php'; ?>
<section class="request-section">
        <div class="container">
            <?php if(null !== ($_GET['success'] ?? null) && ($_GET['success'] === '1')): ?>
                <div class="success-container">
                    <div class="success-icon">
                        <i class="fa-solid fa-check"></i>
                    </div>

                    <h2>Заявка отправлена!</h2>
                    <p>Спасибо за обращение!
                    Мы получили вашу заявку и скоро свяжемся с вами.
                </p>

                    <a href="../index.php" class="btn">Вернуться на главную</a>
                </div>
                <?php endif; ?>

        

        <?php if(($_GET['success'] ?? null) !== '1'): ?>
            <div class="request-heading">
            <h1>Оставьте заявку</h1>
            <p>
                Расскажите нам о своем участке. Мы свяжемся с вами и обсудим детали проекта.
            </p>
        </div>
            
            <form action="submit_request.php" method="POST" class="request-form" id="requestForm">
                <div class="form-group">
                    <label>Ваше имя</label>
                    <input type="text" name="name" required maxlenght="100" placeholder="Введите имя">
                </div>
                <div class="form-group">
                    <label>Ваш телефон</label>
                    <input type="tel" name="phone" required maxlenght="150" placeholder="+7 (___) ___-__-__">
                </div>
                <div class="form-group">
                    <label>Ваш email</label>
                    <input type="email" name="email" required maxlenght="150" placeholder="example@mail.ru">
                </div>
                <div class="form-group">
                    <label>Интересующая услуга</label>
                    
                    <select name="service_id">
                        <option value="">Выберите услугу</option>
                        <?php while($service = $result->fetch_assoc()): ?>
                            <option value="<?= (int)$service['id'] ?>">
                                <?= htmlspecialchars($service['title']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Комментарий</label>
                    <textarea name="comment" rows="5" placeholder="Опишите, что хотите реализовать..."></textarea>
                </div>

                <button type="submit" class="btn">Отправить заявку</button>
            </form>

            <?php endif; ?>
        </div>
    </section>
    <script src="../js/script.js" define></script>
</body>
</html>
