<?php
require 'includes/db.php';
require 'includes/header.php';

$sauces = $pdo->query("SELECT * FROM sauces WHERE is_active = 1 ORDER BY heat_level")->fetchAll();
?>

<h2 class="mb-4">Каталог соусов</h2>

<div class="row">
    <?php foreach ($sauces as $s): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 p-3">
                <h5><?= htmlspecialchars($s['name']) ?></h5>
                <p class="text-muted small"><?= htmlspecialchars($s['description']) ?></p>
                <div class="mb-2">
                    <span class="badge bg-danger">Острота: <?= $s['heat_level'] ?>/10</span>
                </div>
                <div class="mt-auto fw-bold fs-5"><?= number_format($s['price'], 2, ',', ' ') ?> ₽</div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require 'includes/footer.php'; ?>