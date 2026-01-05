<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(array('success' => false, 'message' => 'Необходима авторизация'));
    exit;
}

$user_id = $_SESSION['user_id'];
$input = json_decode(file_get_contents('php://input'), true);
$action = isset($input['action']) ? $input['action'] : '';
$product_id = isset($input['product_id']) ? (int)$input['product_id'] : 0;

if ($product_id <= 0) {
    echo json_encode(array('success' => false, 'message' => 'Неверный ID товара'));
    exit;
}

$conn = getDBConnection();

if ($action === 'add') {
    $stmt = $conn->prepare("SELECT id FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $stmt->close();
        $conn->close();
        echo json_encode(array('success' => false, 'message' => 'Товар не найден'));
        exit;
    }
    $stmt->close();
    
    $stmt = $conn->prepare("INSERT INTO shopping_lists (user_id, product_id, quantity) 
                            VALUES (?, ?, 1) 
                            ON DUPLICATE KEY UPDATE quantity = quantity + 1");
    $stmt->bind_param("ii", $user_id, $product_id);
    
    if ($stmt->execute()) {
        echo json_encode(array('success' => true, 'message' => 'Товар добавлен'));
    } else {
        echo json_encode(array('success' => false, 'message' => 'Ошибка при добавлении'));
    }
    $stmt->close();
} elseif ($action === 'remove') {
    $stmt = $conn->prepare("DELETE FROM shopping_lists WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $user_id, $product_id);
    
    if ($stmt->execute()) {
        echo json_encode(array('success' => true, 'message' => 'Товар удален'));
    } else {
        echo json_encode(array('success' => false, 'message' => 'Ошибка при удалении'));
    }
    $stmt->close();
} else {
    echo json_encode(array('success' => false, 'message' => 'Неизвестное действие'));
}

$conn->close();
?>

