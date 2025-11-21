<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
header('Content-Type: application/json; charset=utf-8');

$track_id = intval($_GET['track_id'] ?? 0);

if ($track_id <= 0 || !isset($_SESSION['user'])) {
    echo json_encode(['isFavorite' => false]);
    exit;
}

$user_id = intval($_SESSION['user']['id'] ?? 0);

$stmt = $pdo->prepare("SELECT 1 FROM favorites WHERE user_id = ? AND track_id = ? LIMIT 1");
$stmt->execute([$user_id, $track_id]);
$isFavorite = (bool) $stmt->fetchColumn();

echo json_encode(['isFavorite' => $isFavorite]);