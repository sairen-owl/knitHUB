<?php
# Обработчик индивидуального заказа
header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=localhost;dbname=knithub_db;charset=utf8mb4", 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (\PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Ошибка подключения к БД']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Неверный метод']);
    exit;
}

$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$desc = trim($_POST['message'] ?? '');

if (empty($name) || empty($phone)) {
    echo json_encode(['success' => false, 'message' => 'Имя и телефон обязательны']);
    exit;
}

try {
    # Генерация уникального номера заказа
    do {
        $orderNumber = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $checkShop = $pdo->prepare("SELECT id FROM shop_orders WHERE order_number = ?");
        $checkShop->execute([$orderNumber]);
        $checkCustom = $pdo->prepare("SELECT id FROM orders WHERE order_number = ?");
        $checkCustom->execute([$orderNumber]);
    } while ($checkShop->fetch() || $checkCustom->fetch());

    # Загрузка файла референса
    $fileName = null;
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        
        $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
        $fileName = uniqid('ref_', true) . '.' . $ext;
        if (!move_uploaded_file($_FILES['file']['tmp_name'], $uploadDir . $fileName)) $fileName = null;
    }

    # Сохранение заказа в БД
    $stmt = $pdo->prepare("INSERT INTO orders (client_name, client_phone, description, reference_file, order_number, status, created_at) VALUES (:name, :phone, :desc, :file, :number, 'new', NOW())");
    $stmt->execute([':name' => $name, ':phone' => $phone, ':desc' => $desc, ':file' => $fileName, ':number' => $orderNumber]);

    echo json_encode(['success' => true, 'message' => 'Заявка #' . $orderNumber . ' успешно отправлена!']);
} catch (\PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Ошибка БД: ' . $e->getMessage()]);
}
?>