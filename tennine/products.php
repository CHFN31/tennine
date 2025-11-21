<?php
require 'includes/db.php';

$products = $pdo->query("SELECT * FROM products")->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $p):
    $outOfStock = $p['stock'] <= 0;

    // Поле image может содержать несколько путей через запятую
    $imagesRaw = trim($p['image'] ?? '');
    $images = [];
    if ($imagesRaw !== '') {
        $parts = array_filter(array_map('trim', explode(',', $imagesRaw)));
        $images = array_values($parts);
    }

    $mainImg = count($images) ? $images[0] : 'img/bg-img/default-product.jpg';
    $dataImages = htmlspecialchars(implode(',', $images), ENT_QUOTES, 'UTF-8');

    $name = htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8');
    $price = htmlspecialchars($p['price'], ENT_QUOTES, 'UTF-8');
    $desc = htmlspecialchars($p['description'] ?? '', ENT_QUOTES, 'UTF-8');
    $stock = (int) $p['stock'];

    // Для конкретных товаров (балаклава/кепка) выключаем размерную сетку
    $noSizeGuideNames = [
        'Балаклава "TeNNine"',
        'Кепка "TeNNine"',
        'Балаклава', // на всякий случай — возможные варианты имён
        'Кепка'
    ];
    $dataSizeGuide = in_array($p['name'], $noSizeGuideNames, true) ? 'false' : 'true';
    ?>
    <div class="col-12 col-sm-6 col-md-4 col-lg-2">
        <div class="single-album-area wow fadeInUp product-item <?= $outOfStock ? 'out-of-stock' : '' ?>"
            data-product-id="<?= (int) $p['id'] ?>" data-name="<?= $name ?>" data-price="<?= $price ?>"
            data-stock="<?= $stock ?>" data-desc="<?= $desc ?>"
            data-image="<?= htmlspecialchars($mainImg, ENT_QUOTES, 'UTF-8') ?>" data-images="<?= $dataImages ?>"
            data-size-guide="<?= $dataSizeGuide ?>" data-wow-delay="100ms">

            <div class="album-thumb">
                <img src="<?= htmlspecialchars($mainImg, ENT_QUOTES, 'UTF-8') ?>" alt="<?= $name ?>">
                <div class="album-price">
                    <p><?= $price ?> р.</p>
                </div>
                <?php if ($outOfStock): ?>
                    <div class="stock-badge">Нет в наличии</div>
                <?php endif; ?>
            </div>
            <div class="album-info">
                <h5><?= $name ?></h5>
                <p><?= $outOfStock ? 'Нет в наличии' : 'TeNNine' ?></p>
            </div>
        </div>
    </div>
<?php endforeach; ?>