<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../includes/db.php'; // правильный путь

try {

    $stmt = $pdo->prepare("
    SELECT e.*, a.name AS artist_name, a.photo AS artist_photo
    FROM events e
    LEFT JOIN artists a ON a.id = e.artist_id
    ORDER BY e.event_date DESC
");

    $stmt->execute();
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "events" => $events
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

} catch (PDOException $e) {

    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

}
?>