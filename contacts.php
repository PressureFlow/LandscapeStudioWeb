<?php require_once "config/db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/contacts.css">
</head>
<body>
    <?php require_once PROJECT_ROOT . '/header.php'; ?>
    <main>
        <section class="contacts-section">
            <div class="container">
                <div class="contacts-heading">
                    <h1>Наши контакты</h1>
                    <p>
                        Мы всегда готовы обсудить ваши идеи и помочь создать красивый ландшафт.
                    </p>
                </div>

                <div class="contacts-grid">
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fa-solid fa-phone"></i>
                        </div>

                        <h3>Телефон</h3>
                        <p>Свяжитись с нами для консультации</p>
                        <a href="tel:+79962906177">
                            +7 (996) 920-61-77
                        </a>
                    </div>

                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </div>

                        <h3>Электронная почта</h3>

                        <p>Напишите нам по любым вопросам</p>
                        <a href="mailto:landscape@mail.ru">landscape@mail.ru</a>
                    </div>

                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>

                        <h3>Наш адрес</h3>
                        <p>Мы находимся по адресу:</p>
                        <span>
                            г. Котлас, ул. Ландшафтного дизайна, 22
                        </span>
                    </div>
                </div>

                

                    <div class="contacts-action">
                        <h2>Есть идея для вашего участка?</h2>

                        <p>Оставьте заявку, и мы обсудим ваш будущий проект.</p>

                        <a href="requests/request.php" class="btn">Оставить заявку</a>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php require_once PROJECT_ROOT . '/footer.php'; ?>
</body>
</html>