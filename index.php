<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>knitHUB - Студия вязания</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/auth.css">
    <link rel="stylesheet" href="css/home.css">
</head>
<body>

<?php include 'header.php'; ?>

<!-- Hero-секция -->
<section class="hero">
    <div class="container hero__container">
        <h1 class="hero__title">СТУДИЯ ВЯЗАНИЯ<br>knitHUB</h1>
    </div>
</section>

<!-- О студии -->
<section id="about" class="about">
    <div class="container about__container">
        <div class="about__images">
            <img src="img/about-1.png" alt="Пряжа сердце">
            <img src="img/about-2.png" alt="Пряжа сердце">
            <img src="img/about-3.png" alt="Пряжа сердце">
        </div>
        <div class="about__content">
            <p>Добро пожаловать в knitHUB — пространство, где традиционное ремесло встречается с современным подходом. Мы проводим очные и онлайн-мастер-классы для подростков от 12 лет и взрослых, помогая освоить вязание с нуля или выйти на профессиональный уровень. У нас вы найдёте всё необходимое: курсы для начинающих и опытных мастеров, каталог качественной пряжи для любых изделий, а также возможность заказать уникальную вещь на заказ.</p>
            <p>В дружественной атмосфере студии вы не только развиваете навыки, но и становитесь частью творческого комьюнити.</p>
            <p>Начните создавать уникальные вещи уже сегодня!</p>
        </div>
    </div>
</section>

<!-- Наши работы -->
<section class="works">
    <div class="container">
        <div class="works__grid">
            <h2 class="section-title works__title">НАШИ РАБОТЫ</h2>
            <div class="works__item"><img src="img/work-1.png" alt="Кардиган"></div>
            <div class="works__item"><img src="img/work-2.png" alt="Лягушка"></div>
            <div class="works__item"><img src="img/work-3.png" alt="Змея"></div>
            <div class="works__item"><img src="img/work-4.png" alt="Шапка"></div>
            <div class="works__item"><img src="img/work-5.png" alt="Тоторо"></div>
            <div class="works__item"><img src="img/work-6.png" alt="Свитер"></div>
            <div class="works__item"><img src="img/work-7.png" alt="Кошелек"></div>
            <div class="works__item"><img src="img/work-8.png" alt="Кардиган"></div>
            <a href="services.html" class="works__link">Оформить заказ &gt;&gt;</a>
        </div>
    </div>
</section>

<!-- Работы учеников -->
<section class="students-works">
    <div class="container">
        <h2 class="section-title section-title--light students-works__title">РАБОТЫ НАШИХ УЧЕНИКОВ</h2>
        
        <div class="carousel">
            <button class="carousel__btn carousel__btn--prev" id="prevBtn">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
            
            <div class="carousel__viewport">
                <div class="carousel__track" id="carouselTrack">
                    <div class="carousel__item"><img src="img/student-1.png" alt="Работа ученика"></div>
                    <div class="carousel__item"><img src="img/student-2.png" alt="Работа ученика"></div>
                    <div class="carousel__item"><img src="img/student-3.png" alt="Работа ученика"></div>
                    <div class="carousel__item"><img src="img/student-4.png" alt="Работа ученика"></div>
                    <div class="carousel__item"><img src="img/student-5.png" alt="Работа ученика"></div>
                    <div class="carousel__item"><img src="img/student-6.png" alt="Работа ученика"></div>
                    <div class="carousel__item"><img src="img/student-7.png" alt="Работа ученика"></div>
                    <div class="carousel__item"><img src="img/student-8.png" alt="Работа ученика"></div>
                    <div class="carousel__item"><img src="img/student-9.png" alt="Работа ученика"></div>
                    <div class="carousel__item"><img src="img/student-10.png" alt="Работа ученика"></div>
                </div>
            </div>

            <button class="carousel__btn carousel__btn--next" id="nextBtn">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9 18L15 12L9 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        
        <div class="students-works__footer">
            <p>Хочешь также? Тогда ждем на наших<br>мастер-классах!</p>
            <a href="/masterclasses" class="students-works__link">Записаться на мастер-класс &gt;&gt;</a>
        </div>
    </div>
</section>

<!-- Преподаватели -->
<section id="teachers" class="teachers">
    <div class="teachers__wrapper">
        <h2 class="section-title section-title--light teachers__title">НАШИ ПРЕПОДАВАТЕЛИ</h2>
        
        <div class="teachers__grid">
            <div class="teachers__item t-item-1">
                <img src="img/teacher-alina.png" alt="Алина">
                <div class="teachers__info"><p>Алина</p><p>Стаж 3 года</p></div>
            </div>
            <div class="teachers__item t-item-2">
                <div class="teachers__info"><p>Ксения</p><p>Стаж 4 года</p></div>
                <img src="img/teacher-ksenia.png" alt="Ксения">
            </div>
            <div class="teachers__item t-item-3">
                <img src="img/teacher-alexandra.png" alt="Александра">
                <div class="teachers__info"><p>Александра</p><p>Стаж 2 года</p></div>
            </div>
            <div class="teachers__item t-item-4">
                <div class="teachers__info"><p>Виктория</p><p>Стаж 5 лет</p></div>
                <img src="img/teacher-victoria.png" alt="Виктория">
            </div>
            <div class="teachers__item t-item-5">
                <img src="img/teacher-olga.png" alt="Ольга">
                <div class="teachers__info"><p>Ольга</p><p>Стаж 6 лет</p></div>
            </div>
        </div>
    </div>
</section>

<!-- Генератор палитры -->
<section id="palette-generator" class="palette-generator">
    <div class="container">
        <h2 class="palette-generator__title">
            ЗАКОНЧИЛИСЬ ИДЕИ?<br>
            <span class="palette-generator__subtitle">ПОДБЕРЕМ ИДЕАЛЬНУЮ ЦВЕТОВУЮ<br>ПАЛИТРУ ДЛЯ ВАШЕГО ИЗДЕЛИЯ!</span>
        </h2>
        <div class="palette-generator__form">
            <input type="text" id="themeInput" class="palette-generator__input" placeholder="Введите тему...">
            <button id="generateBtn" class="palette-generator__btn">сгенерировать</button>
        </div>
        <div class="palette-generator__result" id="paletteResult">
            <div class="palette-color" style="background-color: #f7c8a6;"><span class="color-code">#f7c8a6</span></div>
            <div class="palette-color" style="background-color: #f9a94e;"><span class="color-code">#f9a94e</span></div>
            <div class="palette-color" style="background-color: #f27426;"><span class="color-code">#f27426</span></div>
            <div class="palette-color" style="background-color: #d1473d;"><span class="color-code">#d1473d</span></div>
            <div class="palette-color" style="background-color: #6b4b8b;"><span class="color-code">#6b4b8b</span></div>
        </div>
    </div>
</section>

<script src="js/home.js"></script>
<?php include 'footer.php'; ?>

</body>
</html>