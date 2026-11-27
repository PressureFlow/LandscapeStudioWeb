<section class="section section-light">
        <div class="container">
            <h2 class="section-title">Оставьте заявку</h2>
            <form action="submit_request.php" method="POST" class="form">
                <div class="form-group">
                    <label for="name">Ваше имя</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="phone">Ваш телефон</label>
                    <input type="tel" id="phone" name="phone" required>
                </div>
                <div class="form-group">
                    <label for="comment">Комментарий</label>
                    <textarea name="comment" id="comment" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-full">Отправить заявку</button>
            </form>
        </div>
    </section>