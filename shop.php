<?php
session_start();

# Подключение к БД и загрузка товаров
try {
    $pdo = new PDO("mysql:host=localhost;dbname=knithub_db;charset=utf8mb4", 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (\PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}

$sql = "SELECT * FROM products ORDER BY id ASC";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll();

# Пагинация
$items_per_page = 8;
$total_items = count($products);
$total_pages = ceil($total_items / $items_per_page);
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($current_page < 1) $current_page = 1;
if ($current_page > $total_pages) $current_page = $total_pages;

$offset = ($current_page - 1) * $items_per_page;
$page_products = array_slice($products, $offset, $items_per_page);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог пряжи - knitHUB</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat+Alternates:wght@800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/auth.css">
    <link rel="stylesheet" href="css/shop.css">
</head>
<body>

<?php include 'header.php'; ?>

<main>
    <!-- Hero-секция магазина -->
    <section class="shop-hero">
        <div class="container">
            <h1 class="shop-hero__title">каталог пряжи<br>для вязания</h1>
        </div>
    </section>

    <!-- Фильтры -->
    <section class="shop-controls">
        <div class="container shop-controls__container">
            <div class="filters-wrapper" id="filters-container">
                <div class="filter-dropdown">
                    <button class="filter-btn" data-filter="stock">наличие 
                        <svg class="filter-arrow-icon" width="12" height="8" viewBox="0 0 12 8" fill="none"><path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="1.5"/></svg>
                    </button>
                    <div class="filter-menu">
                        <label><input type="radio" name="stock" value="all" checked> Все</label>
                        <label><input type="radio" name="stock" value="in_stock"> В наличии</label>
                        <label><input type="radio" name="stock" value="out_stock"> Нет в наличии</label>
                    </div>
                </div>
                <div class="filter-dropdown">
                    <button class="filter-btn" data-filter="price">цена 
                        <svg class="filter-arrow-icon" width="12" height="8" viewBox="0 0 12 8" fill="none"><path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="1.5"/></svg>
                    </button>
                    <div class="filter-menu">
                        <label><input type="radio" name="price" value="all" checked> Любая</label>
                        <label><input type="radio" name="price" value="low"> До 120 ₽</label>
                        <label><input type="radio" name="price" value="mid"> 120 - 140 ₽</label>
                        <label><input type="radio" name="price" value="high"> От 140 ₽</label>
                    </div>
                </div>
                <div class="filter-dropdown">
                    <button class="filter-btn" data-filter="brand">бренд 
                        <svg class="filter-arrow-icon" width="12" height="8" viewBox="0 0 12 8" fill="none"><path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="1.5"/></svg>
                    </button>
                    <div class="filter-menu">
                        <label><input type="radio" name="brand" value="all" checked> Все</label>
                        <label><input type="radio" name="brand" value="Alize"> Alize</label>
                        <label><input type="radio" name="brand" value="Rozetti"> Rozetti</label>
                    </div>
                </div>
                <div class="filter-dropdown">
                    <button class="filter-btn" data-filter="composition">состав 
                        <svg class="filter-arrow-icon" width="12" height="8" viewBox="0 0 12 8" fill="none"><path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="1.5"/></svg>
                    </button>
                    <div class="filter-menu">
                        <label><input type="radio" name="composition" value="all" checked> Любой</label>
                        <label><input type="radio" name="composition" value="poly"> Микрополиэстер</label>
                        <label><input type="radio" name="composition" value="wool"> Шерсть</label>
                    </div>
                </div>
                <div class="filter-dropdown">
                    <button class="filter-btn" data-filter="length">длина 
                        <svg class="filter-arrow-icon" width="12" height="8" viewBox="0 0 12 8" fill="none"><path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="1.5"/></svg>
                    </button>
                    <div class="filter-menu">
                        <label><input type="radio" name="length" value="all" checked> Любая</label>
                        <label><input type="radio" name="length" value="short"> До 100 м</label>
                        <label><input type="radio" name="length" value="long"> Более 100 м</label>
                    </div>
                </div>
            </div>
            <button class="reset-filters-btn" id="reset-btn">сбросить фильтры</button>
        </div>
    </section>

    <!-- Сетка товаров -->
    <section class="shop-products">
        <div class="container">
            <div class="products-grid">
                <?php foreach ($page_products as $product): ?>
                <div class="product-card">
                    <div class="product-card__image" style="background-image: url('<?= htmlspecialchars($product['image_url']) ?>');"></div>
                    <div class="product-card__content">
                        <div class="text-group">
                            <p class="product-card__price"><?= number_format($product['price'], 0, '.', ' ') ?> ₽/шт.</p>
                            <h3 class="product-card__name"><?= htmlspecialchars($product['name']) ?></h3>
                            <p class="product-card__desc">(<?= htmlspecialchars($product['composition']) ?>)</p>
                        </div>
                        <?php if ($product['is_available']): ?>
                            <button class="product-card__btn add-to-cart-btn" data-id="<?= $product['id'] ?>">в корзину <img src="img/cart-icon-small.png" alt="" class="btn-icon"></button>
                        <?php else: ?>
                            <button class="product-card__btn product-card__btn--disabled" disabled>нет в наличии</button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Пагинация -->
            <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php if ($current_page > 1): ?>
                    <a href="?page=<?= $current_page - 1 ?>" class="pagination__arrow pagination__arrow--prev">
                        <svg width="12" height="20" viewBox="0 0 12 20" fill="none"><path d="M10 2L2 10L10 18" stroke="#4A4E69" stroke-width="2"/></svg>
                    </a>
                <?php endif; ?>
                <div class="pagination__dots">
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?= $i ?>" class="pagination__dot <?= $i === $current_page ? 'pagination__dot--active' : '' ?>"></a>
                    <?php endfor; ?>
                </div>
                <?php if ($current_page < $total_pages): ?>
                    <a href="?page=<?= $current_page + 1 ?>" class="pagination__arrow pagination__arrow--next">
                        <svg width="12" height="20" viewBox="0 0 12 20" fill="none"><path d="M2 2L10 10L2 18" stroke="#4A4E69" stroke-width="2"/></svg>
                    </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<!-- Фиксированная корзина -->
<a href="cart.php" class="fixed-cart-link">
    <div class="fixed-cart">
        <img src="img/cart-icon-large.png" alt="Корзина" class="fixed-cart__icon">
        <span class="fixed-cart__count" id="cartCountBadge">0</span>
    </div>
</a>

<?php include 'footer.php'; ?>

<script src="js/shop.js"></script>
<script src="js/auth.js"></script>
<script>
// Инициализация счетчика корзины
document.addEventListener('DOMContentLoaded', () => {
    const cart = JSON.parse(localStorage.getItem('knithub_cart')) || [];
    const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
    const badge = document.getElementById('cartCountBadge');
    if (badge) {
        badge.textContent = totalQty;
        badge.style.display = totalQty > 0 ? 'flex' : 'none';
    }
});
</script>

</body>
</html>