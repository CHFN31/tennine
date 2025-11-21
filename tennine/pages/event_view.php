<?php
require_once __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/header.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
$stmt->execute([$id]);
$event = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$event) {
    echo "<h2 style='padding:80px;text-align:center;'>Событие не найдено</h2>";
    include __DIR__ . '/../includes/footer.php';
    exit;
}

// SEO META
echo "<meta property='og:title' content='{$event['title']}'>";
echo "<meta property='og:image' content='{$event['image']}'>";
echo "<meta property='og:description' content='{$event['description']}'>";
?>

<section class="breadcumb-area bg-img bg-overlay" style="background-image: url(<?= $event['image'] ?>);">
    <div class="bradcumbContent">
        <p>Событие</p>
        <h2><?= htmlspecialchars($event['title']) ?></h2>
    </div>
</section>

<section class="album-details-area section-padding-100">
    <div class="container">

        <div class="row">

            <div class="col-md-5">
                <img src="<?= $event['image'] ?>" style="width:100%;border-radius:8px;">
            </div>

            <div class="col-md-7">
                <h2><?= htmlspecialchars($event['title']) ?></h2>

                <p><strong>Дата:</strong> <?= $event['event_date'] ?></p>
                <p><strong>Место:</strong> <?= $event['city'] ?> — <?= $event['place'] ?></p>
                <p><strong>Тип:</strong> <?= $event['type'] ?></p>
                <p><strong>Статус:</strong> <?= $event['status'] ?></p>

                <p style="margin-top:20px;"><?= nl2br(htmlspecialchars($event['description'])) ?></p>

                <?php if ($event['ticket_link']): ?>
                    <a href="<?= $event['ticket_link'] ?>" class="btn oneMusic-btn mt-20">Перейти к билетам</a>
                <?php endif; ?>

            </div>

        </div>

    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>