<?php
require 'includes/db.php';
require 'includes/header.php';

$news = $pdo->query("SELECT n.*, u.username FROM news n LEFT JOIN users u ON n.author_id=u.id ORDER BY published_at DESC")->fetchAll();
?>

<h2 class="mb-4">Новости компании</h2>

<?php foreach ($news as $n): ?>
    <div class="card p-3 mb-3">
        <h4><?= htmlspecialchars($n['title']) ?></h4>
        <p><?= nl2br(htmlspecialchars($n['content'])) ?></p>
        <small class="text-muted">
            Автор: <?= htmlspecialchars($n['username'] ?? 'МАГАРИА') ?> | 
            <?= $n['published_at'] ?>
        </small>
    </div>
<?php endforeach; ?>

<?php require 'includes/footer.php'; ?>