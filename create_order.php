<?php
# Оформление заказа из магазина
session_start();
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

$input = json_decode(file_get_contents('php://input'), true);
if (!$input || empty($input['cart']) || empty($input['address'])) {
    echo json_encode(['success' => false, 'message' => 'Некорректные данные']);
    exit;
}

$userId = $_SESSION['user_id'] ?? 1;

try {
    $pdo->beginTransaction();

    # Генерация уникального номера заказа
    do {
        $orderNumber = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $checkStmt = $pdo->prepare("SELECT id FROM shop_orders WHERE order_number = ?");
        $checkStmt->execute([$orderNumber]);
    } while ($checkStmt->fetch());

    # Расчет суммы и проверка товаров
    $totalPrice = 0;
    $orderItemsData = [];
    foreach ($input['cart'] as $item) {
        $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ? AND is_available = 1");
        $stmt->execute([$item['id']]);
        $product = $stmt->fetch();
        if (!$product) throw new Exception("Товар ID {$item['id']} недоступен");
        
        $itemTotal = $product['price'] * $item['qty'];
        $totalPrice += $itemTotal;
        $orderItemsData[] = ['product_id' => $item['id'], 'quantity' => $item['qty'], 'price_at_moment' => $product['price']];
    }

    # Создание заказа
    $addressJson = json_encode($input['address'], JSON_UNESCAPED_UNICODE);
    $stmt = $pdo->prepare("INSERT INTO shop_orders (user_id, order_number, total_price, status, address_json, created_at) VALUES (?, ?, ?, 'new', ?, NOW())");
    $stmt->execute([$userId, $orderNumber, $totalPrice, $addressJson]);
    $orderId = $pdo->lastInsertId();

    # Добавление позиций заказа
    $stmtItem = $pdo->prepare("INSERT INTO shop_order_items (order_id, product_id, quantity, price_at_moment) VALUES (?, ?, ?, ?)");
    foreach ($orderItemsData as $itemData) {
        $stmtItem->execute([$orderId, $itemData['product_id'], $itemData['quantity'], $itemData['price_at_moment']]);
    }

    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'Заказ #' . $orderNumber . ' успешно оформлен!', 'order_id' => $orderId, 'order_number' => $orderNumber]);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Ошибка оформления: ' . $e->getMessage()]);
}
?>