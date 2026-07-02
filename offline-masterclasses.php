<?php
# Очные мастер-классы
session_start();
require_once 'auth_check.php';

$pdo = new PDO("mysql:host=localhost;dbname=knithub_db;charset=utf8mb4", 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);

$userId = $_SESSION['user_id'];

# Проверка абонемента
$stmtSub = $pdo->prepare("SELECT * FROM subscriptions WHERE user_id = ? AND valid_until >= CURDATE() AND lessons_left > 0 LIMIT 1");
$stmtSub->execute([$userId]);
$subscription = $stmtSub->fetch();
$hasActiveSub = !empty($subscription);

# Загрузка расписания
$stmtClasses = $pdo->query("
    SELECT m.*, COUNT(b.id) as booked_count, (m.max_seats - COUNT(b.id)) as free_seats
    FROM masterclasses m
    LEFT JOIN class_bookings b ON m.id = b.class_id
    GROUP BY m.id
    ORDER BY m.date ASC, m.time ASC
");
$classes = $stmtClasses->fetchAll();

# Группировка по датам
$groupedClasses = [];
$monthNames = [1=>'ЯНВАРЯ',2=>'ФЕВРАЛЯ',3=>'МАРТА',4=>'АПРЕЛЯ',5=>'МАЯ',6=>'ИЮНЯ',7=>'ИЮЛЯ',8=>'АВГУСТА',9=>'СЕНТЯБРЯ',10=>'ОКТЯБРЯ',11=>'НОЯБРЯ',12=>'ДЕКАБРЯ'];

foreach ($classes as $class) {
    $dayNum = date('d', strtotime($class['date']));
    $monthNum = (int)date('n', strtotime($class['date']));
    $dateKey = $dayNum . ' ' . $monthNames[$monthNum];
    if (!isset($groupedClasses[$dateKey])) $groupedClasses[$dateKey] = [];
    $groupedClasses[$dateKey][] = $class;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KnitHUB - Очные мастер-классы</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat+Alternates:wght@800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/auth.css">
    <link rel="stylesheet" href="css/offline-masterclasses.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<?php include 'header.php'; ?>

<!-- Hero-секция -->
<section class="mc-hero offline-hero">
    <div class="container">
        <h1 class="mc-hero__title">ОЧНЫЕ<br>МАСТЕР-КЛАССЫ</h1>
    </div>
</section>

<main class="container schedule-main">
    <?php if (!$hasActiveSub): ?>
        <div style="background:#fff; padding:20px; border-radius:20px; text-align:center; margin-bottom:30px;">
            <h3 style="font-family:'Montserrat Alternates'; font-weight:800; color:#22223B;">У вас нет активного абонемента</h3>
            <p style="color:#666; margin:10px 0;">Для записи необходимо приобрести или продлить абонемент в личном кабинете.</p>
            <a href="profile.php" style="color:#4A4E69; font-weight:bold;">Перейти в личный кабинет →</a>
        </div>
    <?php endif; ?>

    <?php foreach ($groupedClasses as $dateStr => $dayClasses): ?>
        <div class="schedule-date"><?= $dateStr ?></div>
        <div class="date-divider"></div>
        
        <?php foreach ($dayClasses as $mc): 
            $isFull = $mc['free_seats'] <= 0;
            $canBook = $hasActiveSub && !$isFull;
        ?>
        <div class="event-row">
            <div class="event-left">
                <div class="event-time"><?= date('H:i', strtotime($mc['time'])) ?></div>
                <h3 class="event-title"><?= str_replace('. ', '.<br>', htmlspecialchars($mc['title'])) ?></h3>
            </div>
            <div class="event-right">
                <div class="event-status"><?= $isFull ? 'Мест нет' : 'Осталось мест: ' . $mc['free_seats'] ?></div>
                <button class="btn-signup <?= !$canBook ? 'disabled' : '' ?>" onclick="<?= $canBook ? "bookClass({$mc['id']})" : '' ?>">записаться</button>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endforeach; ?>

    <?php if (empty($groupedClasses)): ?>
        <p style="text-align:center; color:#999; padding:60px 0; font-size:20px;">Ближайших мастер-классов пока нет</p>
    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>

<script>
// Запись на очный МК
async function bookClass(classId) {
    console.log('Попытка записи на МК ID:', classId);
    
    if (!confirm('Подтвердить запись? Будет списано 1 занятие из абонемента.')) return;
    
    try {
        // Жесткий абсолютный путь, чтобы исключить путаницу с cancel_booking.php
        const res = await fetch('api_book_mc.php', {
            method: 'POST', 
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ class_id: parseInt(classId) })
        });
        
        const data = await res.json();
        console.log('Ответ сервера:', data);
        
        if (data.success) { 
            alert('✅ Вы успешно записаны!'); 
            location.reload(); 
        } else { 
            alert('❌ Ошибка: ' + data.message); 
        }
    } catch (e) { 
        alert('Ошибка соединения: ' + e); 
    }
}
</script>

</body>
</html>