<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты - knitHUB</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat+Alternates:wght@800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/auth.css">
    <link rel="stylesheet" href="css/contacts.css">
</head>
<body>

<?php include 'header.php'; ?>

<main>
    <!-- Hero-секция контактов -->
    <section class="contacts-hero">
        <div class="container">
            <h1 class="contacts-hero__title">контакты</h1>
        </div>
    </section>

    <!-- Информация и форма -->
    <section class="contacts-section">
        <div class="container contacts-container">
            
            <!-- Левая колонка -->
            <div class="contacts-left">
                <h2 class="contacts-headline">мы всегда открыты<br>для ваших вопросов<br>и предложений</h2>
                
                <div class="contacts-info-block">
                    <div class="contacts-info-row">
                        <div class="contacts-block">
                            <h3 class="contacts-block-title">контакты</h3>
                            <p class="contacts-text">+7 (929) 999-99-99</p>
                            <p class="contacts-text">knithub@gmail.com</p>
                        </div>
                        <div class="contacts-block">
                            <h3 class="contacts-block-title">социальные сети</h3>
                            <div class="social-icons-row">
                                <a href="#"><img src="/img/Bvk.png" alt="VK" class="social-icon-img icon-vk"></a>
                                <a href="#"><img src="/img/Btelegram.png" alt="TG" class="social-icon-img icon-tg"></a>
                                <a href="#"><img src="/img/Binstagram.png" alt="IG" class="social-icon-img icon-ig"></a>
                                <a href="#"><img src="/img/Byoutube.png" alt="YT" class="social-icon-img icon-yt"></a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="contacts-block address-block">
                        <h3 class="contacts-block-title">адрес</h3>
                        <p class="contacts-text">г. Москва, пр-кт Вернадского, 15</p>
                    </div>
                </div>
            </div>

            <!-- Правая колонка (форма) -->
            <div class="contacts-right">
                <div class="contacts-form-wrapper">
                    <h3 class="form-title">свяжитесь<br>с нами</h3>
                    <form class="contact-form" action="submit_contact.php" method="POST" id="contactForm">
                        <input type="text" name="name" class="form-input" placeholder="Имя" required>
                        <input type="email" name="email" class="form-input" placeholder="Эл. почта" required>
                        <textarea name="message" class="form-textarea" placeholder="Текст" required></textarea>
                        <button type="submit" class="form-btn">отправить</button>
                    </form>
                </div>
            </div>

        </div>
    </section>

    <!-- Карта -->
    <section class="map-section">
        <div class="container">
            <div class="map-frame">
                <iframe src="https://yandex.ru/map-widget/v1/?ll=37.530843%2C55.669642&z=16&pt=37.530843,55.669642,pm2rdm" width="100%" height="400" frameborder="0" allowfullscreen="true"></iframe>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>

<script src="js/main.js"></script>
<script src="js/auth.js"></script>
<script>
// Обработка формы обратной связи
document.getElementById('contactForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const btn = this.querySelector('.form-btn');
    const originalText = btn.textContent;
    
    btn.textContent = 'Отправка...';
    btn.disabled = true;

    try {
        const response = await fetch('submit_contact.php', { method: 'POST', body: formData });
        if (!response.ok) throw new Error('Ошибка сервера');
        
        const result = await response.json();
        if (result.success) {
            alert('Спасибо! Мы свяжемся с вами.');
            this.reset();
        } else {
            alert('Ошибка: ' + result.message);
        }
    } catch (err) {
        alert('Произошла ошибка сети. Попробуйте позже.');
        console.error(err);
    } finally {
        btn.textContent = originalText;
        btn.disabled = false;
    }
});
</script>

</body>
</html>