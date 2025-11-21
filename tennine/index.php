<?php
session_start();

// определяем текущую страницу (?page=...)
$page = $_GET['page'] ?? 'home';
$pageFile = __DIR__ . "/pages/$page.php";

include __DIR__ . '/includes/header.php';
?>

<div id="content-area">
    <?php
    if (file_exists($pageFile)) {
        include $pageFile;
    } else {
        echo "<h2 style='text-align:center; padding:100px;'>Страница не найдена</h2>";
    }
    ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>