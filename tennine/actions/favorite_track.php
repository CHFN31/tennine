<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/../includes/db.php'; // ✅ исправленный путь

header('Content-Type: application/json; charset=utf-8');

// Проверка авторизации
if (!isset($_SESSION['user'])) {
    echo json_encode([
        'status' => 'error',
        'message' => '⚠ Войдите в аккаунт, чтобы добавить в избранное'
    ]);
    exit;
}

$user_id = intval($_SESSION['user']['id'] ?? 0);
$track_id = intval($_POST['track_id'] ?? 0);

if ($track_id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Некорректный трек']);
    exit;
}

try {
    // Проверяем наличие
    $stmt = $pdo->prepare("SELECT id FROM favorites WHERE user_id = ? AND track_id = ?");
    $stmt->execute([$user_id, $track_id]);
    $exists = $stmt->fetch();

    if ($exists) {
        $pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND track_id = ?")->execute([$user_id, $track_id]);
        echo json_encode(['status' => 'removed', 'message' => 'Трек удалён из избранного 💔']);
    } else {
        $stmt = $pdo->prepare("INSERT INTO favorites (user_id, track_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $track_id]);
        echo json_encode(['status' => 'added', 'message' => 'Трек добавлен в избранное 💖']);
    }
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Ошибка: ' . $e->getMessage()
    ]);
}