<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KnitHUB - Онлайн мастер-классы</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat+Alternates:wght@800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/auth.css">
    <link rel="stylesheet" href="css/masterclasses.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<?php include 'header.php'; ?>

<!-- Hero-секция -->
<section class="mc-hero">
    <div class="container">
        <h1 class="mc-hero__title">ОНЛАЙН<br>МАСТЕР-КЛАССЫ</h1>
    </div>
</section>

<!-- Основной контент -->
<main class="container mc-main">
    <!-- Фильтр по сложности -->
    <div class="filter-section">
        <div class="custom-select-trigger" id="filterTrigger">
            уровень сложности <i class="fa-solid fa-chevron-down"></i>
        </div>
        <div class="filter-options" id="filterOptions">
            <div class="filter-option active" data-value="all">Все уровни</div>
            <div class="filter-option" data-value="легкая">Легкая</div>
            <div class="filter-option" data-value="средняя">Средняя</div>
            <div class="filter-option" data-value="сложная">Сложная</div>
        </div>
    </div>

    <!-- Сетка карточек -->
    <div class="grid-container" id="cardsContainer"></div>

    <!-- Пагинация -->
    <div class="pagination" id="pagination">
        <button class="page-btn" id="prevPage"><i class="fa-solid fa-chevron-left"></i></button>
        <div class="page-dot active" data-page="1"></div>
        <div class="page-dot" data-page="2"></div>
        <div class="page-dot" data-page="3"></div>
        <div class="page-dot" data-page="4"></div>
        <button class="page-btn" id="nextPage"><i class="fa-solid fa-chevron-right"></i></button>
    </div>
</main>

<?php include 'footer.php'; ?>

<script src="js/online-masterclasses.js"></script>
<script src="js/auth.js"></script>

</body>
</html>