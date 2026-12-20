<?php
require 'includes/db.php';
require 'includes/header.php';
?>

<div class="hero mb-4">
    <h1 class="display-5 fw-bold">МАГАРИА</h1>
    <p class="lead">Соусы ручной работы для настоящих гурманов</p>
    <a href="/magaria/sauces.php" class="btn btn-light btn-lg mt-2">Смотреть каталог соусов</a>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card p-4 text-center h-100">
            <i class="bi bi-fire display-4 text-danger"></i>
            <h4 class="mt-2">12 видов соусов</h4>
            <p class="text-muted">От классического томатного до острого халапеньо</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4 text-center h-100">
            <i class="bi bi-cup-hot display-4 text-danger"></i>
            <h4 class="mt-2">Дегустации</h4>
            <p class="text-muted">Запишитесь на бесплатную дегустацию продукции</p>
            <a href="/magaria/tasting.php" class="btn btn-magaria">Записаться</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4 text-center h-100">
            <i class="bi bi-award display-4 text-danger"></i>
            <h4 class="mt-2">Сертифицировано</h4>
            <p class="text-muted">ISO 22000 и ХАССП — безопасность подтверждена</p>
        </div>
    </div>
</div>

<h3 class="mb-3">Последние новости</h3>
<?php
$news = $pdo->query("SELECT * FROM news ORDER BY published_at DESC LIMIT 3")->fetchAll();
foreach ($news as $n): ?>
    <div class="card mb-2 p-3">
        <h5><?= htmlspecialchars($n['title']) ?></h5>
        <p class="mb-1"><?= htmlspecialchars(mb_substr($n['content'], 0, 150)) ?>...</p>
        <small class="text-muted"><?= $n['published_at'] ?></small>
    </div>
<?php endforeach; ?>

<?php require 'includes/footer.php'; ?>