<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Услуги - knitHUB</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat+Alternates:wght@400;700;800&family=Century+Gothic&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/auth.css">
    <link rel="stylesheet" href="css/services.css">
</head>
<body>

<?php include 'header.php'; ?>

<main>
    <!-- Hero-секция услуг -->
    <section class="services-hero">
        <div class="container services-hero__content">
            <h1 class="services-hero__title">услуги по вязанию</h1>
            <p class="services-hero__subtitle">knitHUB предоставляет услуги по вязанию уникальных изделий под заказ</p>
        </div>
    </section>

    <!-- Прайс-лист -->
    <section id="price" class="price-list">
        <div class="container">
            <h2 class="section-title section-title--center section-title--dark price-list__title">прайс-лист</h2>

            <div class="price-category">
                <div class="price-category__header">
                    <h3 class="price-category__name">головные уборы</h3>
                    <span class="price-category__dots"></span>
                    <span class="price-category__price">От 2500 р.</span>
                </div>
                <div class="price-category__grid">
                    <div class="price-card"><img src="/img/p1.png" alt="Головной убор"></div>
                    <div class="price-card"><img src="/img/p2.png" alt="Головной убор"></div>
                    <div class="price-card"><img src="/img/p3.png" alt="Головной убор"></div>
                </div>
            </div>

            <div class="price-category">
                <div class="price-category__header">
                    <h3 class="price-category__name">свитера и кардиганы</h3>
                    <span class="price-category__dots"></span>
                    <span class="price-category__price">От 6000 р.</span>
                </div>
                <div class="price-category__grid">
                    <div class="price-card"><img src="/img/p4.png" alt="Свитер"></div>
                    <div class="price-card"><img src="/img/p5.png" alt="Свитер"></div>
                    <div class="price-card"><img src="/img/p6.png" alt="Свитер"></div>
                </div>
            </div>

            <div class="price-category">
                <div class="price-category__header">
                    <h3 class="price-category__name">сумки</h3>
                    <span class="price-category__dots"></span>
                    <span class="price-category__price">От 3500 р.</span>
                </div>
                <div class="price-category__grid">
                    <div class="price-card"><img src="/img/p7.png" alt="Сумка"></div>
                    <div class="price-card"><img src="/img/p8.png" alt="Сумка"></div>
                    <div class="price-card"><img src="/img/p9.png" alt="Сумка"></div>
                </div>
            </div>

            <div class="price-category">
                <div class="price-category__header">
                    <h3 class="price-category__name">мягкие игрушки</h3>
                    <span class="price-category__dots"></span>
                    <span class="price-category__price">От 3000 р.</span>
                </div>
                <div class="price-category__grid">
                    <div class="price-card"><img src="/img/p10.png" alt="Игрушка"></div>
                    <div class="price-card"><img src="/img/p11.png" alt="Игрушка"></div>
                    <div class="price-card"><img src="/img/p12.png" alt="Игрушка"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Как мы работаем -->
    <section class="workflow">
        <div class="container workflow__container">
            <div class="workflow__step">
                <img src="img/icon-doc.png" alt="Обсуждение" class="workflow__icon">
                <p class="workflow__text">обсуждение<br>тз</p>
            </div>
            <img src="img/arrow-right.png" alt="" class="workflow__arrow">
            <div class="workflow__step">
                <img src="img/icon-calc.png" alt="Расчет" class="workflow__icon">
                <p class="workflow__text">расчет стоимости<br>и сроков</p>
            </div>
            <img src="img/arrow-right.png" alt="" class="workflow__arrow">
            <div class="workflow__step">
                <img src="img/icon-yarn.png" alt="Вязание" class="workflow__icon">
                <p class="workflow__text">вязание и<br>примерки</p>
            </div>
            <img src="img/arrow-right.png" alt="" class="workflow__arrow">
            <div class="workflow__step">
                <img src="img/icon-box.png" alt="Доставка" class="workflow__icon">
                <p class="workflow__text">доставка готового<br>изделия</p>
            </div>
        </div>
    </section>

    <!-- Форма заказа -->
    <section id="order" class="order-section">
        <div class="container order-section__container">
            <div class="order-section__left">
                <h2 class="order-section__title">оставьте заявку<br>на заказ</h2>
                <div class="order-section__illustration"><img src="img/order-girl.png" alt="Девушка вяжет"></div>
            </div>

            <div class="order-form-wrapper">
                <form class="order-form" action="submit_order.php" method="POST" enctype="multipart/form-data" id="orderForm">
                    <input type="text" name="name" class="order-form__input" placeholder="Введите имя..." required>
                    <input type="tel" name="phone" class="order-form__input" placeholder="Введите номер телефона..." required>
                    <textarea name="message" class="order-form__textarea" placeholder="Опишите изделие..."></textarea>
                    
                    <div class="order-form__file-upload">
                        <label for="file-upload" class="order-form__file-label">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"></path></svg>
                            Прикрепите референсы
                        </label>
                        <input type="file" id="file-upload" name="file" class="order-form__file-input">
                    </div>

                    <button type="submit" class="btn order-form__btn">отправить</button>
                </form>
            </div>
        </div>
    </section>
</main>

<script>
// Отправка формы заказа без перезагрузки
document.getElementById('orderForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const btn = this.querySelector('.order-form__btn');
    const originalText = btn.textContent;
    
    btn.textContent = 'Отправка...'; btn.disabled = true;

    try {
        const response = await fetch('submit_order.php', { method: 'POST', body: formData });
        const result = await response.json();
        
        if (result.success) {
            alert('Спасибо! Ваша заявка принята. Мы свяжемся с вами.');
            this.reset();
        } else {
            alert('Ошибка: ' + (result.message || 'Не удалось отправить'));
        }
    } catch (err) {
        alert('Произошла ошибка сети. Попробуйте позже.');
        console.error(err);
    } finally {
        btn.textContent = originalText; btn.disabled = false;
    }
});
</script>

<?php include 'footer.php'; ?>

</body>
</html>