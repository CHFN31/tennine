<?php
// buy.php
ob_start();
session_start();
require 'includes/db.php';

header('Content-Type: application/json; charset=utf-8');

// Гарантируем чистый JSON — ничего лишнего не выведется
ini_set('display_errors', 0);
ini_set('html_errors', 0);
error_reporting(0);

while (ob_get_level())
    ob_end_clean(); // очищаем ВСЁ, даже мусор от сессии

$response = ['status' => 'error', 'message' => 'Неизвестная ошибка.'];

try {
    // Проверяем авторизацию
    if (!isset($_SESSION['user']) || empty($_SESSION['user']['email'])) {
        throw new Exception('Чтобы купить товар, авторизуйтесь.');
    }

    $user_email = $_SESSION['user']['email'];

    // Проверяем корректность входных данных
    if (empty($_POST['product_id']) || !is_numeric($_POST['product_id'])) {
        throw new Exception('Некорректный запрос.');
    }

    $product_id = (int) $_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? max(1, (int) $_POST['quantity']) : 1;

    // Проверяем наличие товара
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        throw new Exception('Товар не найден.');
    }

    if ($product['stock'] <= 0) {
        throw new Exception('❌ Товар закончился.');
    }

    if ($product['stock'] < $quantity) {
        throw new Exception('❌ Недостаточно товара на складе.');
    }

    // Начинаем транзакцию
    $pdo->beginTransaction();

    $newStock = $product['stock'] - $quantity;

    // Обновляем количество
    $update = $pdo->prepare("UPDATE products SET stock = ? WHERE id = ?");
    $update->execute([$newStock, $product_id]);

    // Создаём заказ
    $insert = $pdo->prepare("INSERT INTO orders (product_id, quantity, user_email, order_date)
                             VALUES (?, ?, ?, NOW())");
    $insert->execute([$product_id, $quantity, $user_email]);

    $pdo->commit();

    $response = [
        'status' => 'success',
        'message' => 'Покупка успешно оформлена!',
        'new_stock' => $newStock
    ];
} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $response = [
        'status' => 'error',
        'message' => $e->getMessage()
    ];
}

// Полностью очищаем буфер вывода (если вдруг что-то было выведено)
ob_clean();

// Возвращаем ЧИСТЫЙ JSON
echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

header_remove('Set-Cookie');
header_remove('X-Powered-By');
ob_clean();

exit;