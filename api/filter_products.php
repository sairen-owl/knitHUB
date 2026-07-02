<?php
// API фильтрации товаров
error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

// Подключение к БД
try {
    $pdo = new PDO("mysql:host=localhost;dbname=knithub_db;charset=utf8mb4", 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (\PDOException $e) {
    echo json_encode(['error' => 'DB Connection Error']);
    exit;
}

// Получение параметров фильтрации
$stock       = $_GET['stock'] ?? 'all';
$price       = $_GET['price'] ?? 'all';
$brand       = $_GET['brand'] ?? 'all';
$composition = $_GET['composition'] ?? 'all';
$length      = $_GET['length'] ?? 'all';

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];

// Фильтр: Наличие
if ($stock === 'in_stock') $sql .= " AND is_available = 1";
elseif ($stock === 'out_stock') $sql .= " AND is_available = 0";

// Фильтр: Цена
if ($price === 'low') $sql .= " AND price < 120";
elseif ($price === 'mid') $sql .= " AND price BETWEEN 120 AND 140";
elseif ($price === 'high') $sql .= " AND price > 140";

// Фильтр: Бренд
if ($brand !== 'all') {
    $sql .= " AND brand = :brand";
    $params[':brand'] = $brand;
}

// Фильтр: Состав
if ($composition !== 'all') {
    $sql .= " AND composition LIKE :composition";
    $compLower = mb_strtolower($composition);
    
    if (in_array($compLower, ['poly', 'микрополиэстер'])) {
        $params[':composition'] = '%микрополиэстер%';
    } elseif (in_array($compLower, ['wool', 'шерсть'])) {
        $params[':composition'] = '%шерсть%';
    } else {
        $params[':composition'] = '%' . $composition . '%';
    }
}

// Фильтр: Длина нити
if ($length !== 'all') {
    if ($length === 'short') $sql .= " AND length_meters <= 100";
    elseif ($length === 'long') $sql .= " AND length_meters > 100";
    else {
        $sql .= " AND length_meters = :length";
        $params[':length'] = (int)$length;
    }
}

$sql .= " ORDER BY id ASC";

// Выполнение запроса и вывод результата
try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (\PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>