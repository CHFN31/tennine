<?php
// actions/get_album.php
require_once __DIR__ . '/../includes/db.php';
header('Content-Type: application/json; charset=utf-8');

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if (!$id) {
    echo json_encode(['status' => 'error', 'message' => 'Неверный ID']);
    exit;
}

try {
    // альбом
    $stmt = $pdo->prepare("SELECT id, title, artist, cover_path, description, release_date, category FROM albums WHERE id = ?");
    $stmt->execute([$id]);
    $album = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$album) {
        echo json_encode(['status' => 'error', 'message' => 'Альбом не найден']);
        exit;
    }

    // треки альбома
    $stmt = $pdo->prepare("SELECT id, title, artist, duration, file_path, cover_path FROM tracks WHERE album_id = ? ORDER BY id ASC");
    $stmt->execute([$id]);
    $tracks = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // поправим пути — убедимся, что передаём абсолютные пути, чтобы в модалке работало
    $album['cover'] = '/' . ltrim($album['cover_path'] ?? 'img/bg-img/a1.jpg', '/');
    foreach ($tracks as &$t) {
        $t['file_path'] = '/' . ltrim($t['file_path'] ?? '', '/');
        $t['cover_path'] = '/' . ltrim($t['cover_path'] ?? ($album['cover_path'] ?? 'img/bg-img/a1.jpg'), '/');
    }
    unset($t);

    echo json_encode(['status' => 'ok', 'album' => $album, 'tracks' => $tracks], JSON_UNESCAPED_UNICODE);
    exit;

} catch (Exception $e) {
    error_log($e->getMessage());
    echo json_encode(['status' => 'error', 'message' => 'Внутренняя ошибка сервера']);
    exit;
}