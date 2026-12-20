<?php
require 'includes/db.php';
require 'includes/header.php';

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['employee', 'admin'])) {
    echo '<div class="alert alert-danger">Доступ только для сотрудников и администраторов.</div>';
    require 'includes/footer.php';
    exit;
}

$docs = $pdo->query("SELECT d.*, u.username FROM documents d LEFT JOIN users u ON d.uploaded_by=u.id ORDER BY d.uploaded_at DESC")->fetchAll();
?>

<h2 class="mb-4">Справочник документов</h2>

<table class="table table-striped">
    <thead><tr><th>Название</th><th>Категория</th><th>Загрузил</th><th>Дата</th></tr></thead>
    <tbody>
    <?php foreach ($docs as $d): ?>
        <tr>
            <td><?= htmlspecialchars($d['title']) ?></td>
            <td><span class="badge bg-secondary"><?= htmlspecialchars($d['category']) ?></span></td>
            <td><?= htmlspecialchars($d['username'] ?? '—') ?></td>
            <td><?= $d['uploaded_at'] ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require 'includes/footer.php'; ?>