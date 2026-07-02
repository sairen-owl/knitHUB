<?php
session_start();

# Подключение к БД и загрузка товаров корзины
try {
    $pdo = new PDO("mysql:host=localhost;dbname=knithub_db;charset=utf8mb4", 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (\PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}

$cartIds = isset($_COOKIE['knithub_cart_ids']) ? json_decode($_COOKIE['knithub_cart_ids'], true) ?: [] : [];
$cartItems = [];
$totalPrice = 0;
$totalQty = 0;

if (!empty($cartIds)) {
    $uniqueIds = array_unique(array_column($cartIds, 'id'));
    if (!empty($uniqueIds)) {
        $placeholders = str_repeat('?,', count($uniqueIds) - 1) . '?';
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
        $stmt->execute($uniqueIds);
        
        foreach ($stmt->fetchAll() as $product) {
            foreach ($cartIds as $item) {
                if ($item['id'] == $product['id']) {
                    $product['qty'] = $item['qty'];
                    $product['subtotal'] = $product['price'] * $item['qty'];
                    $cartItems[] = $product;
                    $totalPrice += $product['subtotal'];
                    $totalQty += $item['qty'];
                    break;
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Корзина - knitHUB</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat+Alternates:wght@800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/cart.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="cart-page">
    <div class="container cart-container">
        <div class="cart-header">
            <h1 class="page-title">КОРЗИНА</h1>
            <div class="cart-info">
                <span class="items-count">Товаров: <span id="headerCount"><?= $totalQty ?></span></span>
                <button class="btn-clear-cart" onclick="clearCart()">очистить корзину</button>
            </div>
        </div>

        <?php if (empty($cartItems)): ?>
            <div class="empty-cart-msg">
                <p>Ваша корзина пуста</p>
                <a href="shop.php" class="btn-go-shop">Перейти в каталог</a>
            </div>
        <?php else: ?>
        <div class="cart-content">
            <!-- Список товаров -->
            <div class="cart-items-list" id="cartItemsList">
                <?php foreach ($cartItems as $item): ?>
                <div class="cart-item" data-id="<?= $item['id'] ?>" data-price="<?= $item['price'] ?>">
                    <div class="item-image"><img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['name']) ?>"></div>
                    <div class="item-details">
                        <h3 class="item-name"><?= htmlspecialchars($item['name']) ?></h3>
                        <p class="item-desc">(<?= htmlspecialchars($item['composition']) ?>)</p>
                    </div>
                    <div class="item-controls">
                        <div class="quantity-selector">
                            <button class="qty-btn minus" onclick="changeQty(<?= $item['id'] ?>, -1)">−</button>
                            <input type="text" value="<?= $item['qty'] ?>" readonly class="item-qty-input" id="qty-<?= $item['id'] ?>">
                            <button class="qty-btn plus" onclick="changeQty(<?= $item['id'] ?>, 1)">+</button>
                        </div>
                    </div>
                    <div class="item-price item-subtotal" id="subtotal-<?= $item['id'] ?>"><?= number_format($item['subtotal'], 0, '.', ' ') ?> ₽</div>
                    <button class="btn-remove-item" onclick="removeItem(<?= $item['id'] ?>)">×</button>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Итоги и оформление -->
            <div class="cart-summary-wrapper">
                <div class="cart-summary-card">
                    <div class="summary-row"><span>Товаров: <span id="summaryCount"><?= $totalQty ?></span></span><span class="summary-value" id="summaryGoodsPrice"><?= number_format($totalPrice, 0, '.', ' ') ?>₽</span></div>
                    <div class="summary-row"><span>Доставка</span><span class="summary-value">0₽</span></div>
                    <div class="summary-divider"></div>
                    <div class="summary-row total"><span>К ОПЛАТЕ</span><span class="summary-value" id="summaryTotal"><?= number_format($totalPrice, 0, '.', ' ') ?> ₽</span></div>
                    
                    <div class="checkout-section">
                        <p class="delivery-link" onclick="openAddressModal()">Выбрать адрес доставки</p>
                        <button class="btn-checkout-big" onclick="submitOrder()">ЗАКАЗАТЬ</button>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</main>

<!-- Модальное окно адреса -->
<div id="addressModal" class="modal-overlay">
    <div class="modal-box address-modal-box">
        <button class="btn-close-modal" onclick="closeAddressModal()">×</button>
        <h2 class="modal-title-dark">АДРЕС ДОСТАВКИ</h2>
        <form class="address-form" id="addressForm">
            <div class="form-row">
                <div class="input-group-large"><label>Город</label><input type="text" id="addrCity" value="Москва" placeholder="Город" required></div>
                <div class="input-group-small"><label>Подъезд</label><input type="text" id="addrEntrance" value="" placeholder="0"></div>
                <div class="input-group-small"><label>Домофон</label><input type="text" id="addrIntercom" value="" placeholder="0"></div>
            </div>
            <div class="form-row">
                <div class="input-group-large"><label>Улица, номер дома</label><input type="text" id="addrStreet" value="" placeholder="Улица, дом" required></div>
                <div class="input-group-small"><label>Этаж</label><input type="text" id="addrFloor" value="" placeholder="0"></div>
                <div class="input-group-small"><label>Квартира</label><input type="text" id="addrApartment" value="" placeholder="0"></div>
            </div>
            <div class="modal-buttons"><button type="button" class="btn-save-address-only" onclick="saveAddressFromModal()">СОХРАНИТЬ</button></div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>

<script>
// Логика корзины и оформления заказа
function changeQty(id, change) {
    let cart = JSON.parse(localStorage.getItem('knithub_cart')) || [];
    const itemIndex = cart.findIndex(item => item.id == id);
    if (itemIndex !== -1) {
        cart[itemIndex].qty += change;
        if (cart[itemIndex].qty <= 0) { removeItem(id); return; }
        localStorage.setItem('knithub_cart', JSON.stringify(cart));
        syncCartToCookie(); updateInterface(id, cart[itemIndex].qty); recalculateTotals();
    }
}

function removeItem(id) {
    if(!confirm('Удалить этот товар из корзины?')) return;
    let cart = JSON.parse(localStorage.getItem('knithub_cart')) || [];
    cart = cart.filter(item => item.id != id);
    localStorage.setItem('knithub_cart', JSON.stringify(cart));
    syncCartToCookie();
    const itemEl = document.querySelector(`.cart-item[data-id="${id}"]`);
    if (itemEl) itemEl.remove();
    recalculateTotals();
    if (cart.length === 0) location.reload();
}

function clearCart() {
    if(!confirm('Вы уверены, что хотите очистить всю корзину?')) return;
    localStorage.removeItem('knithub_cart');
    syncCartToCookie();
    location.reload();
}

function updateInterface(id, newQty) {
    const input = document.getElementById(`qty-${id}`);
    if (input) input.value = newQty;
    const itemEl = document.querySelector(`.cart-item[data-id="${id}"]`);
    const subtotalEl = document.getElementById(`subtotal-${id}`);
    if (itemEl && subtotalEl) subtotalEl.textContent = (parseFloat(itemEl.getAttribute('data-price')) * newQty).toLocaleString('ru-RU') + ' ₽';
}

function recalculateTotals() {
    let cart = JSON.parse(localStorage.getItem('knithub_cart')) || [];
    let totalQty = 0, totalPrice = 0;
    cart.forEach(item => {
        totalQty += item.qty;
        const itemEl = document.querySelector(`.cart-item[data-id="${item.id}"]`);
        if (itemEl) totalPrice += parseFloat(itemEl.getAttribute('data-price')) * item.qty;
    });
    ['summaryCount', 'headerCount'].forEach(id => document.getElementById(id).textContent = totalQty);
    ['summaryGoodsPrice', 'summaryTotal'].forEach(id => document.getElementById(id).textContent = totalPrice.toLocaleString('ru-RU') + (id === 'summaryGoodsPrice' ? '₽' : ' ₽'));
    const badge = document.getElementById('cartCountBadge');
    if (badge) { badge.textContent = totalQty; badge.style.display = totalQty > 0 ? 'flex' : 'none'; }
}

function syncCartToCookie() {
    let cart = JSON.parse(localStorage.getItem('knithub_cart')) || [];
    document.cookie = "knithub_cart_ids=" + JSON.stringify(cart) + ";max-age=" + (30*24*60*60) + ";path=/";
}

function openAddressModal() { loadSavedAddress(); document.getElementById('addressModal').style.display = 'flex'; }
function closeAddressModal() { document.getElementById('addressModal').style.display = 'none'; }

function saveAddressFromModal() {
    const data = {
        city: document.getElementById('addrCity').value, street: document.getElementById('addrStreet').value,
        entrance: document.getElementById('addrEntrance').value, floor: document.getElementById('addrFloor').value,
        apartment: document.getElementById('addrApartment').value, intercom: document.getElementById('addrIntercom').value
    };
    if (!data.city || !data.street) { alert('Пожалуйста, заполните Город и Улицу'); return; }
    localStorage.setItem('knithub_delivery_address', JSON.stringify(data));
    alert('Адрес успешно сохранен!'); closeAddressModal();
}

function submitOrder() {
    const savedAddress = localStorage.getItem('knithub_delivery_address');
    if (!savedAddress) { openAddressModal(); return; }
    const cart = JSON.parse(localStorage.getItem('knithub_cart')) || [];
    if (cart.length === 0) { alert('Корзина пуста!'); return; }
    
    fetch('create_order.php', {
        method: 'POST', headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ cart: cart, address: JSON.parse(savedAddress) })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            alert('Заказ #' + data.order_id + ' успешно оформлен!');
            localStorage.removeItem('knithub_cart');
            document.cookie = "knithub_cart_ids=;max-age=-1;path=/";
            window.location.href = 'shop.php';
        } else alert('Ошибка: ' + data.message);
    })
    .catch(() => alert('Произошла ошибка при оформлении заказа'));
}

function loadSavedAddress() {
    const saved = localStorage.getItem('knithub_delivery_address');
    if (saved) {
        const data = JSON.parse(saved);
        ['city','street','entrance','floor','apartment','intercom'].forEach(k => {
            const el = document.getElementById('addr' + k.charAt(0).toUpperCase() + k.slice(1));
            if (el) el.value = data[k] || '';
        });
    }
}

document.addEventListener('DOMContentLoaded', loadSavedAddress);
window.onclick = function(e) { if (e.target == document.getElementById('addressModal')) closeAddressModal(); };
</script>

</body>
</html>