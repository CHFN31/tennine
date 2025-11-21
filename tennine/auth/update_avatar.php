<?php
require_once '../includes/db.php';
session_start();

if (!isset($_SESSION['user'])) {
    die(json_encode(['status' => 'error', 'message' => 'Необходима авторизация']));
}

$user_id = $_SESSION['user']['id'];

if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
    die(json_encode(['status' => 'error', 'message' => 'Ошибка загрузки файла']));
}

$uploadDir = '../uploads/avatars/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
$filename = 'user_' . $user_id . '_' . time() . '.' . $ext;
$uploadPath = $uploadDir . $filename;

if (move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadPath)) {
    $relativePath = '/uploads/avatars/' . $filename;

    // Обновляем в базе
    $stmt = $pdo->prepare("UPDATE users SET avatar = ? WHERE id = ?");
    $stmt->execute([$relativePath, $user_id]);

    $_SESSION['user']['avatar'] = $relativePath;

    echo json_encode(['status' => 'success', 'message' => 'Фото обновлено!', 'avatar' => $relativePath]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Не удалось сохранить файл']);
}