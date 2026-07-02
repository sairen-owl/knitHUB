<?php
# Обработчик формы контактов
$host = 'localhost';
$db   = 'knithub_db';
$user = 'root';
$pass = ''; 
$charset = 'utf8mb4';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=$charset", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (\PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Неверный метод запроса");
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($name) || empty($email)) {
    die("Имя и Email обязательны!");
}

$stmt = $pdo->prepare("INSERT INTO contacts (client_name, client_email, message, status) VALUES (:name, :email, :msg, 'new')");
$stmt->execute([':name' => $name, ':email' => $email, ':msg' => $message]);

echo json_encode(['success' => true, 'message' => 'Сообщение отправлено!']);
?>