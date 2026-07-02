<?php
# Смена пароля пользователя
session_start();
require_once 'auth_check.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Неверный метод запроса']);
    exit;
}

$newPassword = $_POST['new_password'] ?? '';
if (empty($newPassword)) {
    echo json_encode(['success' => false, 'message' => 'Пароль не может быть пустым']);
    exit;
}

try {
    $pdo = new PDO("mysql:host=localhost;dbname=knithub_db;charset=utf8mb4", 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password = :pass WHERE id = :id");
    $stmt->execute([':pass' => $hashedPassword, ':id' => $_SESSION['user_id']]);
    
    echo json_encode(['success' => true, 'message' => 'Пароль успешно изменен!']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Ошибка базы данных']);
}
?>