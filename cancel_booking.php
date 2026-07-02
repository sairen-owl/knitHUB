<?php
# Отмена записи на МК
session_start();
header('Content-Type: application/json');
require_once 'auth_check.php';

$pdo = new PDO("mysql:host=localhost;dbname=knithub_db;charset=utf8mb4", 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

$input = json_decode(file_get_contents('php://input'), true);
$bookingId = (int)($input['booking_id'] ?? 0);
$userId = $_SESSION['user_id'];

try {
    $pdo->beginTransaction();

    # Проверка прав на отмену
    $stmt = $pdo->prepare("SELECT class_id FROM class_bookings WHERE id = ? AND user_id = ?");
    $stmt->execute([$bookingId, $userId]);
    if (!$stmt->fetch()) throw new Exception("Запись не найдена или у вас нет прав на её отмену");

    # Удаление записи и возврат занятия
    $pdo->prepare("DELETE FROM class_bookings WHERE id = ?")->execute([$bookingId]);
    $pdo->prepare("UPDATE subscriptions SET lessons_left = lessons_left + 1 WHERE user_id = ? AND valid_until >= CURDATE()")->execute([$userId]);

    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'Запись успешно отменена']);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>