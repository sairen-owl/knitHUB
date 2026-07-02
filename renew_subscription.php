<?php
# Продление абонемента
session_start();
header('Content-Type: application/json');
require_once 'auth_check.php';

$pdo = new PDO("mysql:host=localhost;dbname=knithub_db;charset=utf8mb4", 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

$input = json_decode(file_get_contents('php://input'), true);
$lessonsCount = (int)($input['lessons_count'] ?? 0);
$userId = $_SESSION['user_id'];

if ($lessonsCount <= 0) {
    echo json_encode(['success' => false, 'message' => 'Некорректное количество занятий']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM subscriptions WHERE user_id = ? LIMIT 1");
    $stmt->execute([$userId]);
    $sub = $stmt->fetch();

    if ($sub) {
        $newDate = date('Y-m-d', strtotime($sub['valid_until'] . ' +1 month'));
        $newLessons = $sub['lessons_left'] + $lessonsCount;
        $pdo->prepare("UPDATE subscriptions SET lessons_left = ?, valid_until = ? WHERE id = ?")
            ->execute([$newLessons, $newDate, $sub['id']]);
    } else {
        $validUntil = date('Y-m-d', strtotime('+1 month'));
        $pdo->prepare("INSERT INTO subscriptions (user_id, lessons_left, valid_until) VALUES (?, ?, ?)")
            ->execute([$userId, $lessonsCount, $validUntil]);
    }

    echo json_encode(['success' => true, 'message' => 'Абонемент продлен']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Ошибка БД: ' . $e->getMessage()]);
}
?>