<?php
require_once '../includes/db.php';
session_start();

if (!isset($_SESSION['user'])) {
    die(json_encode(['status' => 'error', 'message' => 'Вы не авторизованы']));
}

$username = trim($_POST['username']);
if ($username === '' || preg_match('/[А-Яа-яЁё]/u', $username)) {
    die(json_encode(['status' => 'error', 'message' => 'Никнейм не должен содержать русские буквы']));
}

$user_id = $_SESSION['user']['id'];
$stmt = $pdo->prepare("UPDATE users SET username = ? WHERE id = ?");
$stmt->execute([$username, $user_id]);

$_SESSION['user']['username'] = $username;

echo json_encode(['status' => 'success', 'message' => 'Никнейм успешно обновлён!']);