<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Вы не авторизованы']);
    exit;
}

try {
    $pdo = new PDO("mysql:host=localhost;dbname=knithub_db;charset=utf8mb4", 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $userId = $_SESSION['user_id'];
    $rating = intval($_POST['rating'] ?? 0);
    $text = trim($_POST['text'] ?? '');
    
    // Обработка фото (если есть)
    $imageUrl = null;
    if (isset($_FILES['review_image']) && $_FILES['review_image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/img/reviews/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        
        $ext = pathinfo($_FILES['review_image']['name'], PATHINFO_EXTENSION);
        $newName = 'review_' . $userId . '_' . time() . '.' . $ext;
        
        if (move_uploaded_file($_FILES['review_image']['tmp_name'], $uploadDir . $newName)) {
            $imageUrl = 'img/reviews/' . $newName;
        }
    }

    // Получаем имя пользователя
    $stmt = $pdo->prepare("SELECT first_name FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    $userName = $user['first_name'] ?? 'Гость';

    // Сохраняем в БД
    $stmt = $pdo->prepare("INSERT INTO reviews (user_id, user_name, rating, text, image_url, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$userId, $userName, $rating, $text, $imageUrl]);

    echo json_encode(['success' => true, 'message' => 'Отзыв успешно отправлен!']);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Ошибка БД: ' . $e->getMessage()]);
}
?>