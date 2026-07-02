<?php
# API авторизации и регистрации
ini_set('display_errors', 0);
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

function sendResponse($success, $message, $data = null) {
    echo json_encode(['success' => $success, 'message' => $message, 'data' => $data]);
    exit;
}

try {
    $pdo = new PDO("mysql:host=localhost;dbname=knithub_db;charset=utf8mb4", 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    sendResponse(false, 'Ошибка подключения к базе данных.');
}

$input = file_get_contents('php://input');
$data = json_decode($input, true);
if (!$data) sendResponse(false, 'Некорректные данные запроса.');

$action = $data['action'] ?? '';

# Регистрация
if ($action === 'register') {
    $phone = trim($data['phone'] ?? '');
    $email = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';
    $password_confirm = $data['password_confirm'] ?? '';

    if (!$phone || !$email || !$password) sendResponse(false, 'Заполните все обязательные поля');
    if ($password !== $password_confirm) sendResponse(false, 'Пароли не совпадают');
    if (strlen($password) < 6) sendResponse(false, 'Пароль минимум 6 символов');

    try {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email OR phone = :phone");
        $stmt->execute([':email' => $email, ':phone' => $phone]);
        if ($stmt->fetch()) sendResponse(false, 'Email или телефон уже заняты');

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (phone, email, password) VALUES (:phone, :email, :pass)");
        $stmt->execute([':phone' => $phone, ':email' => $email, ':pass' => $hash]);
        sendResponse(true, 'Регистрация успешна!');
    } catch (PDOException $e) {
        error_log("Registration Error: " . $e->getMessage());
        sendResponse(false, 'Ошибка БД при регистрации.');
    }
} 
# Авторизация
elseif ($action === 'login') {
    $login = trim($data['login'] ?? '');
    $password = $data['password'] ?? '';

    if (!$login || !$password) sendResponse(false, 'Введите логин и пароль');

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :login OR phone = :login LIMIT 1");
        $stmt->execute([':login' => $login]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            sendResponse(true, 'Вход выполнен', ['email' => $user['email'], 'phone' => $user['phone']]);
        } else {
            sendResponse(false, 'Неверный логин или пароль');
        }
    } catch (PDOException $e) {
        error_log("Login Error: " . $e->getMessage());
        sendResponse(false, 'Ошибка авторизации.');
    }
} else {
    sendResponse(false, 'Неизвестное действие');
}
?>