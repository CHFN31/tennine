<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/db.php';
header('Content-Type: text/html; charset=utf-8');

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    echo "<div class='lyrics-modal show'><div class='lyrics-body'>Некорректный трек</div></div>";
    exit;
}

$stmt = $pdo->prepare("SELECT title, artist, lyrics FROM tracks WHERE id = ?");
$stmt->execute([$id]);
$track = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$track) {
    echo "<div class='lyrics-modal show'><div class='lyrics-body'>Трек не найден</div></div>";
    exit;
}

$lyrics = trim($track['lyrics'] ?? '');
if ($lyrics === '') {
    $lyrics = "Текст пока не добавлен 😔";
} else {
    $lyrics = htmlspecialchars($lyrics, ENT_QUOTES, 'UTF-8');

    // Заголовки секций [Куплет:], [Припев:]
    $lyrics = preg_replace_callback('/\[(.*?)\]/u', function($m) {
        return "<div class='lyrics-section'>[" . $m[1] . "]</div>";
    }, $lyrics);

    // Перенос после заглавных букв
    $lyrics = preg_replace('/([а-яёa-z0-9,])\s+(?=[А-ЯA-ZЁ])/u', "$1<br>", $lyrics);

    // Перенос по точкам и восклицательным/вопросительным знакам
    $lyrics = preg_replace('/([.!?])\s*/u', "$1<br>", $lyrics);

    // Поддержка явных переводов из БД
    $lyrics = nl2br($lyrics);
}

echo "
<div class='lyrics-overlay'>
  <div class='lyrics-modal show'>
    <button class='lyrics-close'>&times;</button>
    <h2>{$track['title']}</h2>
    <p>{$track['artist']}</p>
    <div class='lyrics-body'>{$lyrics}</div>
  </div>
</div>
";
?>