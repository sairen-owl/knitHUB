<?php
# Личный кабинет пользователя
require_once 'auth_check.php';

try {
    $pdo = new PDO("mysql:host=localhost;dbname=knithub_db;charset=utf8mb4", 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (\PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}

$userId = $_SESSION['user_id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $userId]);
$userData = $stmt->fetch();

if (!$userData) { session_destroy(); header("Location: index.php"); exit(); }
$avatarSrc = !empty($userData['avatar']) ? htmlspecialchars($userData['avatar']) : 'img/avatar-default.png';

# Обработка загрузки аватара
$uploadMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatarInput'])) {
    $file = $_FILES['avatarInput'];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $uploadMessage = "❌ Ошибка загрузки файла (код: {$file['error']})";
    } else {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        if (!in_array($file['type'], $allowedTypes)) {
            $uploadMessage = "❌ Недопустимый формат. Только JPG, PNG, WEBP.";
        } else {
            $uploadDir = __DIR__ . '/img/avatars/';
            if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
                $uploadMessage = "❌ Не удалось создать папку img/avatars/.";
            }
            
            if (empty($uploadMessage)) {
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $newFileName = 'user_' . $_SESSION['user_id'] . '_' . time() . '.' . $ext;
                $destination = $uploadDir . $newFileName;
                
                if (move_uploaded_file($file['tmp_name'], $destination)) {
                    try {
                        $relativePath = 'img/avatars/' . $newFileName;
                        $pdo->prepare("UPDATE users SET avatar = :avatar WHERE id = :id")
                            ->execute([':avatar' => $relativePath, ':id' => $_SESSION['user_id']]);
                        $uploadMessage = "✅ Фото успешно сохранено!";
                        $avatarSrc = $relativePath;
                    } catch (PDOException $e) { $uploadMessage = "Ошибка БД: " . $e->getMessage(); }
                } else { $uploadMessage = "❌ Ошибка перемещения файла."; }
            }
        }
    }
}

# Загрузка заказов и мастер-классов
$allOrders = [];
$userSubscription = null;
$userBookings = [];
$ruMonths = ['January'=>'января','February'=>'февраля','March'=>'марта','April'=>'апреля','May'=>'мая','June'=>'июня','July'=>'июля','August'=>'августа','September'=>'сентября','October'=>'октября','November'=>'ноября','December'=>'декабря'];

try {
    # Индивидуальные заказы
    $stmtCustom = $pdo->prepare("SELECT id, order_number, description, status, created_at FROM orders WHERE client_phone = ? ORDER BY created_at DESC");
    $stmtCustom->execute([$userData['phone']]);
    foreach ($stmtCustom->fetchAll() as $order) {
        $displayNum = (!empty($order['order_number']) && $order['order_number'] != '000000') ? $order['order_number'] : str_pad($order['id'], 6, '0', STR_PAD_LEFT);
        $allOrders[] = ['id'=>$order['id'],'type'=>'custom','title'=>'Заказ '.$displayNum,'desc'=>'Вязка на заказ','price'=>null,'status_raw'=>$order['status'],'date'=>date('d.m.Y',strtotime($order['created_at'])),'timestamp'=>strtotime($order['created_at'])];
    }

    # Заказы магазина
    $stmtShop = $pdo->prepare("SELECT id, order_number, total_price, status, created_at FROM shop_orders WHERE user_id = ? ORDER BY created_at DESC");
    $stmtShop->execute([$userId]);
    foreach ($stmtShop->fetchAll() as $order) {
        $displayNum = (!empty($order['order_number']) && $order['order_number'] != '000000') ? $order['order_number'] : str_pad($order['id'], 6, '0', STR_PAD_LEFT);
        $allOrders[] = ['id'=>$order['id'],'type'=>'shop','title'=>'Заказ '.$displayNum,'desc'=>'Доставка пряжи','price'=>number_format($order['total_price'],0,'.',' ') . ' ₽','status_raw'=>$order['status'],'date'=>date('d.m.Y',strtotime($order['created_at'])),'timestamp'=>strtotime($order['created_at'])];
    }
    
    # Сортировка
    usort($allOrders, function($a, $b) {
        return $b['timestamp'] - $a['timestamp'];
    });

    # Абонемент и записи на МК
    $stmtSub = $pdo->prepare("SELECT * FROM subscriptions WHERE user_id = ? AND valid_until >= CURDATE() LIMIT 1");
    $stmtSub->execute([$userId]);
    $userSubscription = $stmtSub->fetch();

    $stmtBookings = $pdo->prepare("SELECT b.id as booking_id, m.title, m.date, m.time FROM class_bookings b JOIN masterclasses m ON b.class_id = m.id WHERE b.user_id = ? AND m.date >= CURDATE() ORDER BY m.date ASC, m.time ASC");
    $stmtBookings->execute([$userId]);
    foreach ($stmtBookings->fetchAll() as $booking) {
        $engMonth = date('F', strtotime($booking['date']));
        $userBookings[] = ['id'=>$booking['booking_id'],'title'=>$booking['title'],'ru_date'=>date('d',strtotime($booking['date'])).' '.($ruMonths[$engMonth]??'месяца'),'time'=>date('H:i',strtotime($booking['time']))];
    }
} catch (PDOException $e) { error_log("Ошибка загрузки данных профиля: " . $e->getMessage()); }
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет - knitHUB</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat+Alternates:wght@800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/profile.css">
    <link rel="stylesheet" href="css/masterclasses.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="profile-page">
    <div class="container profile-container">
        <?php if ($uploadMessage): ?>
            <div style="padding: 10px; margin-bottom: 20px; background: #fff; border-radius: 10px; text-align: center;"><?= $uploadMessage ?></div>
        <?php endif; ?>

        <!-- Верхняя панель -->
        <div class="profile-header-row">
            <div class="admin-control-group">
                <img src="img/gear-icon.png" alt="Настройки" class="admin-gear-icon" onclick="openModal('settingsModal')" style="cursor: pointer;">
                <?php if (isset($userData['role']) && $userData['role'] === 'admin'): ?>
                    <a href="admin_panel.php" class="btn-admin-panel">Панель администратора</a>
                <?php endif; ?>
            </div>
            <h1 class="page-title">МОЙ АККАУНТ</h1>
        </div>

        <!-- Данные профиля -->
        <section class="account-details-section">
            <form method="POST" enctype="multipart/form-data" style="display: contents;">
                <div class="avatar-wrapper" onclick="document.getElementById('avatarInput').click()">
                    <div class="avatar-placeholder">
                        <img src="<?= $avatarSrc ?>" alt="Аватар" id="profileAvatarImg">
                        <input type="file" id="avatarInput" name="avatarInput" accept="image/*" style="display: none;" onchange="this.form.submit()">
                        <div class="avatar-overlay"><span>Изменить фото профиля</span></div>
                    </div>
                </div>
            </form>

            <div class="inputs-grid">
                <div class="input-group"><label>ИМЯ</label><input type="text" value="<?= htmlspecialchars($userData['first_name'] ?? '') ?>" readonly></div>
                <div class="input-group"><label>ТЕЛЕФОН</label><input type="text" value="<?= htmlspecialchars($userData['phone'] ?? '') ?>" readonly></div>
                <div class="input-group"><label>ФАМИЛИЯ</label><input type="text" value="<?= htmlspecialchars($userData['last_name'] ?? '') ?>" readonly></div>
                <div class="input-group"><label>ЭЛ. ПОЧТА</label><input type="email" value="<?= htmlspecialchars($userData['email'] ?? '') ?>" readonly></div>
                <div class="input-group"><label>ОТЧЕСТВО</label><input type="text" value="<?= htmlspecialchars($userData['middle_name'] ?? '') ?>" readonly></div>
                <div class="date-display"><span>Зарегистрирован: <?= isset($userData['created_at']) ? date('d.m.Y', strtotime($userData['created_at'])) : '01.01.2024' ?></span></div>
            </div>
        </section>

        <!-- Мои заказы -->
        <section class="my-orders-section">
            <h2 class="section-title">МОИ ЗАКАЗЫ</h2>
            <?php if (empty($allOrders)): ?>
                <div class="no-orders-msg">Нет активных заказов</div>
            <?php else: ?>
                <div class="orders-slider">
                    <?php foreach ($allOrders as $order): 
                        $statusClass = 'status-new'; $statusText = 'ОФОРМЛЕНО';
                        if ($order['type'] === 'shop') {
                            switch($order['status_raw']) {
                                case 'processing': $statusClass='status-process'; $statusText='В ПРОЦЕССЕ'; break;
                                case 'shipping': $statusClass='status-shipping'; $statusText='В ДОСТАВКЕ'; break;
                                case 'delivered': $statusClass='status-done'; $statusText='ДОСТАВЛЕНО'; break;
                            }
                        } else {
                            $s = strtolower($order['status_raw']);
                            if (in_array($s, ['done','completed','готово'])) { $statusClass='status-done'; $statusText='ГОТОВО'; }
                            elseif (in_array($s, ['process','working','в работе'])) { $statusClass='status-process'; $statusText='В РАБОТЕ'; }
                        }
                    ?>
                    <div class="order-card">
                        <div class="card-header">
                            <span class="order-type"><?= $order['type'] === 'shop' ? 'МАГАЗИН' : 'ИНДИВИДУАЛЬНЫЙ' ?></span>
                            <span class="order-date"><?= $order['date'] ?></span>
                        </div>
                        <div class="card-body">
                            <h3><?= htmlspecialchars($order['title']) ?></h3>
                            <p class="order-desc"><?= htmlspecialchars($order['desc']) ?></p>
                        </div>
                        <div class="card-footer">
                            <span class="status-badge <?= $statusClass ?>"><?= $statusText ?></span>
                            <?php if ($order['price']): ?><div class="footer-price"><?= $order['price'] ?></div><?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- Мои мастер-классы -->
        <section class="my-masterclasses-section">
            <h2 class="section-title">МОИ МАСТЕР-КЛАССЫ</h2>
            <div class="subscription-block">
                <div class="sub-info">
                    <?php if ($userSubscription): ?>
                        <span class="sub-label">АБОНЕМЕНТ:</span>
                        <span class="sub-count">осталось <?= $userSubscription['lessons_left'] ?> <?= ($userSubscription['lessons_left']==1)?'занятие':(($userSubscription['lessons_left']>=2&&$userSubscription['lessons_left']<=4)?'занятия':'занятий') ?></span>
                    <?php else: ?>
                        <span class="sub-empty">Активный абонемент отсутствует</span>
                    <?php endif; ?>
                </div>
                <button class="btn-renew-sub" onclick="openModal('renewSubModal')">ПРОДЛИТЬ</button>
            </div>

            <?php if (empty($userBookings)): ?>
                <p class="no-bookings-msg">Вы пока не записаны на ближайшие мастер-классы</p>
            <?php else: ?>
                <div class="bookings-list">
                    <?php foreach ($userBookings as $booking): ?>
                    <div class="booking-item">
                        <div class="booking-date"><div class="booking-day"><?= $booking['ru_date'] ?></div><div class="booking-time"><?= $booking['time'] ?></div></div>
                        <div class="booking-info">
                            <h3 class="booking-title"><?= htmlspecialchars($booking['title']) ?></h3>
                            <button class="btn-cancel-booking" onclick="cancelBooking(<?= $booking['id'] ?>)">отменить запись</button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- Избранное -->
        <section class="my-favorites-section">
            <h2 class="section-title">ИЗБРАННОЕ</h2>
            <div class="favorites-slider" id="favoritesGrid">
                <p class="favorites-empty-msg">Вы пока ничего не добавили в избранное</p>
            </div>
        </section>

        <!-- Форма отзыва -->
        <section class="my-review-section">
            <h2 class="review-title">ОСТАВИТЬ ОТЗЫВ</h2>
            <form id="reviewForm" enctype="multipart/form-data" class="review-form">
                <div class="review-rating-wrapper">
                    <label class="review-rating-label">Оценка:</label>
                    <div class="star-rating">
                        <span class="star" data-value="1">☆</span><span class="star" data-value="2">☆</span><span class="star" data-value="3">☆</span><span class="star" data-value="4">☆</span><span class="star" data-value="5">☆</span>
                    </div>
                    <input type="hidden" id="reviewRating" name="rating" required>
                </div>
                <textarea id="reviewText" name="text" class="review-textarea" placeholder="Введите текст отзыва..." required></textarea>
                <div class="review-file-group">
                    <label class="review-file-label">Прикрепить фото (необязательно):</label>
                    <label for="reviewFileInput" class="custom-file-btn"><i class="fa-solid fa-paperclip"></i><span id="fileNameText">Файл не выбран</span></label>
                    <input type="file" id="reviewFileInput" name="review_image" accept="image/*" style="display: none;">
                </div>
                <button type="submit" class="review-submit-btn">отправить</button>
            </form>
        </section>
    </div>
</main>

<!-- Модальные окна -->
<div id="settingsModal" class="modal-overlay">
    <div class="modal-box settings-box">
        <div class="modal-header">
            <button class="btn-back" onclick="closeModal('settingsModal')"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>Вернуться</button>
            <h2 class="modal-title">НАСТРОЙКИ</h2>
        </div>
        <div class="settings-menu">
            <button class="menu-item" onclick="openModal('passwordModal')"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/></svg>Сменить пароль</button>
            <a href="logout.php" class="menu-item"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>Выйти из аккаунта</a>
        </div>
    </div>
</div>

<div id="passwordModal" class="modal-overlay">
    <div class="modal-box password-box">
        <form action="change_password.php" method="POST">
            <label class="pass-label">Введите новый пароль</label>
            <input type="password" name="new_password" class="pass-input" placeholder="" required>
            <div class="pass-buttons">
                <button type="button" class="btn-pass btn-cancel" onclick="closeModal('passwordModal')">ОТМЕНИТЬ</button>
                <button type="submit" class="btn-pass btn-save">СОХРАНИТЬ</button>
            </div>
        </form>
    </div>
</div>

<div id="renewSubModal" class="modal-overlay">
    <div class="modal-box renew-sub-box">
        <button class="modal-close-btn" onclick="closeModal('renewSubModal')">✕</button>
        <h2 class="renew-sub-title">Продление<br>абонемента</h2>
        <form id="renewForm" onsubmit="renewSubscription(event)" class="renew-sub-form">
            <label class="renew-sub-label">Количество занятий:</label>
            <select name="lessons_count" id="lessonsCount" class="renew-sub-select">
                <option value="4">4 занятия — 2 000 ₽</option>
                <option value="8">8 занятий — 3 500 ₽</option>
                <option value="12">12 занятий — 5 000 ₽</option>
            </select>
            <button type="submit" class="renew-sub-btn">продлить</button>
        </form>
    </div>
</div>

<script src="js/profile.js"></script>
<?php include 'footer.php'; ?>

</body>
</html>