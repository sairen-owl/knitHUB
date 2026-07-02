<?php
# Страница отзывов
try {
    $pdo = new PDO("mysql:host=localhost;dbname=knithub_db;charset=utf8mb4", 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (\PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}

$reviews = $pdo->query("SELECT * FROM reviews ORDER BY created_at DESC")->fetchAll();

function getStars($rating) {
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        $html .= $i <= $rating 
            ? '<i class="fa-solid fa-star" style="color: #4A4E69;"></i>' 
            : '<i class="fa-regular fa-star" style="color: #D1CFCB;"></i>';
    }
    return $html;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Отзывы - knitHUB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/reviews.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="reviews-page">
    <div class="container">
        <h1 class="page-main-title">ОТЗЫВЫ УЧЕНИКОВ И ЗАКАЗЧИКОВ</h1>
        
        <div class="reviews-content-wrapper">
            <!-- Фильтр по оценке -->
            <div class="reviews-filter">
                <div class="filter-dropdown">
                    <button class="filter-btn" id="filterBtn">оценка <i class="fa-solid fa-chevron-down"></i></button>
                    <div class="filter-menu" id="filterMenu">
                        <div class="filter-item" data-rating="all">Все оценки</div>
                        <div class="filter-item" data-rating="5">⭐⭐⭐⭐⭐ (5)</div>
                        <div class="filter-item" data-rating="4">⭐⭐⭐⭐ (4)</div>
                        <div class="filter-item" data-rating="3">⭐⭐⭐ (3)</div>
                        <div class="filter-item" data-rating="2">⭐⭐ (2)</div>
                        <div class="filter-item" data-rating="1">⭐ (1)</div>
                    </div>
                </div>
            </div>

            <!-- Список отзывов -->
            <div class="reviews-list" id="reviewsList">
                <?php if (!empty($reviews)): ?>
                    <?php foreach ($reviews as $review): ?>
                    <div class="review-card" data-rating="<?= (int)$review['rating'] ?>">
                        <div class="review-header">
                            <div class="review-author">
                                <div class="author-avatar"><span><?= mb_substr($review['user_name'], 0, 1) ?></span></div>
                                <div class="author-info">
                                    <h3 class="author-name"><?= htmlspecialchars($review['user_name']) ?></h3>
                                    <div class="review-stars"><?= getStars($review['rating']) ?></div>
                                </div>
                            </div>
                            <div class="review-date"><?= date('d.m.Y', strtotime($review['created_at'])) ?></div>
                        </div>
                        <div class="review-body"><p><?= nl2br(htmlspecialchars($review['text'])) ?></p></div>
                        <?php if (!empty($review['image_url'])): ?>
                            <div class="review-image"><img src="<?= htmlspecialchars($review['image_url']) ?>" alt="Работа ученика"></div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align: center; color: #999;">Отзывов пока нет.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>

<script>
// Фильтрация отзывов по рейтингу
document.addEventListener('DOMContentLoaded', function() {
    const filterBtn = document.getElementById('filterBtn');
    const filterMenu = document.getElementById('filterMenu');
    const cards = document.querySelectorAll('.review-card');

    if (filterBtn && filterMenu) {
        filterBtn.addEventListener('click', e => { e.stopPropagation(); filterMenu.classList.toggle('active'); });
        document.addEventListener('click', () => filterMenu.classList.remove('active'));
    }

    document.querySelectorAll('.filter-item').forEach(item => {
        item.addEventListener('click', function() {
            const rating = this.getAttribute('data-rating');
            if (filterBtn) filterBtn.innerHTML = this.textContent + ' <i class="fa-solid fa-chevron-down"></i>';
            
            cards.forEach(card => {
                const show = rating === 'all' || card.getAttribute('data-rating') === rating;
                card.style.display = show ? '' : 'none';
                card.classList.toggle('hidden', !show);
            });
            filterMenu.classList.remove('active');
        });
    });
});
</script>

</body>
</html>