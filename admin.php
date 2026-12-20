<?php
require 'includes/db.php';
require 'includes/header.php';


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo '<div class="alert alert-danger">Доступ запрещён. Только для администратора.</div>';
    require 'includes/footer.php';
    exit;
}

$msg = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_sauce'])) {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $heat = (int)$_POST['heat_level'];
    $price = (float)$_POST['price'];
    $pdo->prepare("INSERT INTO sauces (name, description, heat_level, price, is_active) VALUES (?,?,?,?,1)")
        ->execute([$name, $desc, $heat, $price]);
    $msg = 'Соус добавлен';
}


if (isset($_GET['delete_sauce'])) {
    $pdo->prepare("DELETE FROM sauces WHERE id=?")->execute([(int)$_GET['delete_sauce']]);
    $msg = 'Соус удалён';
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_slot'])) {
    $date = $_POST['slot_date'];
    $time = $_POST['slot_time'];
    $max = (int)$_POST['max_people'];
    $pdo->prepare("INSERT INTO tasting_slots (slot_date, slot_time, max_people) VALUES (?,?,?)")
        ->execute([$date, $time, $max]);
    $msg = 'Слот добавлен';
}


if (isset($_GET['delete_slot'])) {
    $pdo->prepare("DELETE FROM tasting_slots WHERE id=?")->execute([(int)$_GET['delete_slot']]);
    $msg = 'Слот удалён';
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_news'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $pdo->prepare("INSERT INTO news (title, content, author_id) VALUES (?,?,?)")
        ->execute([$title, $content, $_SESSION['user_id']]);
    $msg = 'Новость добавлена';
}


if (isset($_GET['delete_news'])) {
    $pdo->prepare("DELETE FROM news WHERE id=?")->execute([(int)$_GET['delete_news']]);
    $msg = 'Новость удалена';
}

$sauces = $pdo->query("SELECT * FROM sauces ORDER BY id")->fetchAll();
$slots = $pdo->query("SELECT * FROM tasting_slots ORDER BY slot_date")->fetchAll();
$news = $pdo->query("SELECT * FROM news ORDER BY published_at DESC")->fetchAll();
?>

<h2 class="mb-3">Админ-панель</h2>

<?php if ($msg): ?>
    <div class="alert alert-success"><?= $msg ?></div>
<?php endif; ?>

<ul class="nav nav-tabs mb-4" id="adminTabs" role="tablist">
    <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#tab-sauces">Соусы</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-slots">Слоты дегустации</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-news">Новости</a></li>
</ul>

<div class="tab-content">

    
    <div class="tab-pane fade show active" id="tab-sauces">
        <div class="card p-3 mb-3">
            <h5>Добавить соус</h5>
            <form method="post" class="row g-2">
                <input type="hidden" name="add_sauce" value="1">
                <div class="col-md-3"><input name="name" class="form-control" placeholder="Название" required></div>
                <div class="col-md-4"><input name="description" class="form-control" placeholder="Описание"></div>
                <div class="col-md-2"><input name="heat_level" type="number" min="1" max="10" class="form-control" placeholder="Острота 1-10"></div>
                <div class="col-md-2"><input name="price" type="number" step="0.01" class="form-control" placeholder="Цена"></div>
                <div class="col-md-1"><button class="btn btn-magaria w-100">+</button></div>
            </form>
        </div>
        <table class="table table-striped">
            <thead><tr><th>ID</th><th>Название</th><th>Острота</th><th>Цена</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($sauces as $s): ?>
                <tr>
                    <td><?= $s['id'] ?></td>
                    <td><?= htmlspecialchars($s['name']) ?></td>
                    <td><?= $s['heat_level'] ?></td>
                    <td><?= $s['price'] ?> ₽</td>
                    <td><a href="?delete_sauce=<?= $s['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Удалить?')">Удалить</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    
    <div class="tab-pane fade" id="tab-slots">
        <div class="card p-3 mb-3">
            <h5>Добавить слот</h5>
            <form method="post" class="row g-2">
                <input type="hidden" name="add_slot" value="1">
                <div class="col-md-3"><input type="date" name="slot_date" class="form-control" required></div>
                <div class="col-md-3"><input type="time" name="slot_time" class="form-control" required></div>
                <div class="col-md-2"><input type="number" name="max_people" class="form-control" value="5" min="1"></div>
                <div class="col-md-2"><button class="btn btn-magaria">Добавить</button></div>
            </form>
        </div>
        <table class="table table-striped">
            <thead><tr><th>ID</th><th>Дата</th><th>Время</th><th>Занято/Макс</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($slots as $s): ?>
                <tr>
                    <td><?= $s['id'] ?></td>
                    <td><?= $s['slot_date'] ?></td>
                    <td><?= substr($s['slot_time'],0,5) ?></td>
                    <td><?= $s['current_people'] ?>/<?= $s['max_people'] ?></td>
                    <td><a href="?delete_slot=<?= $s['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Удалить?')">Удалить</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    
    <div class="tab-pane fade" id="tab-news">
        <div class="card p-3 mb-3">
            <h5>Добавить новость</h5>
            <form method="post">
                <input type="hidden" name="add_news" value="1">
                <input name="title" class="form-control mb-2" placeholder="Заголовок" required>
                <textarea name="content" class="form-control mb-2" rows="3" placeholder="Текст новости"></textarea>
                <button class="btn btn-magaria">Опубликовать</button>
            </form>
        </div>
        <table class="table table-striped">
            <thead><tr><th>ID</th><th>Заголовок</th><th>Дата</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($news as $n): ?>
                <tr>
                    <td><?= $n['id'] ?></td>
                    <td><?= htmlspecialchars($n['title']) ?></td>
                    <td><?= $n['published_at'] ?></td>
                    <td><a href="?delete_news=<?= $n['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Удалить?')">Удалить</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<?php require 'includes/footer.php'; ?>