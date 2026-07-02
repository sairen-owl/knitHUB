<?php
# Обработчик записи на МК
session_start();
header('Content-Type: application/json');
require_once 'auth_check.php';

$pdo = new PDO("mysql:host=localhost;dbname=knithub_db;charset=utf8mb4", 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

$input = json_decode(file_get_contents('php://input'), true);
$classId = (int)($input['class_id'] ?? 0);
$userId = $_SESSION['user_id'];

try {
    $pdo->beginTransaction();

    # Проверка абонемента
    $stmtSub = $pdo->prepare("SELECT * FROM subscriptions WHERE user_id = ? AND valid_until >= CURDATE() AND lessons_left > 0 LIMIT 1 FOR UPDATE");
    $stmtSub->execute([$userId]);
    $sub = $stmtSub->fetch();
    if (!$sub) throw new Exception("Нет активного абонемента или закончились занятия");

    # Проверка дубликата
    $stmtCheck = $pdo->prepare("SELECT id FROM class_bookings WHERE user_id = ? AND class_id = ?");
    $stmtCheck->execute([$userId, $classId]);
    if ($stmtCheck->fetch()) throw new Exception("Вы уже записаны на этот мастер-класс");

    # Проверка мест
    $stmtSeats = $pdo->prepare("SELECT max_seats - COUNT(b.id) as free FROM masterclasses m LEFT JOIN class_bookings b ON m.id = b.class_id WHERE m.id = ? GROUP BY m.id");
    $stmtSeats->execute([$classId]);
    $seatsData = $stmtSeats->fetch();
    if (!$seatsData || $seatsData['free'] <= 0) throw new Exception("Нет свободных мест");

    # Создание записи и списание занятия
    $pdo->prepare("INSERT INTO class_bookings (user_id, class_id) VALUES (?, ?)")->execute([$userId, $classId]);
    $pdo->prepare("UPDATE subscriptions SET lessons_left = lessons_left - 1 WHERE id = ?")->execute([$sub['id']]);

    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'Запись подтверждена']);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>