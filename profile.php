<?php
require 'includes/db.php';
require 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$success = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $position = trim($_POST['position'] ?? '');

    // Валидация
    if ($fullName === '') {
        $errors[] = 'Введите ФИО';
    }
    // Телефон: разрешаем цифры, пробелы, +, -, (, )
    if ($phone !== '' && !preg_match('/^[\d\s\+\-\(\)]{5,20}$/', $phone)) {
        $errors[] = 'Некорректный формат телефона. Пример: +7 (900) 123-45-67';
    }
    if (strlen($position) > 100) {
        $errors[] = 'Должность слишком длинная';
    }

    if (!$errors) {
        $stmt = $pdo->prepare("UPDATE profiles SET full_name=?, phone=?, position=? WHERE user_id=?");
        $stmt->execute([$fullName, $phone, $position, $userId]);
        $success = 'Профиль обновлён';
    }
}

$stmt = $pdo->prepare("SELECT * FROM profiles WHERE user_id=?");
$stmt->execute([$userId]);
$profile = $stmt->fetch();

// записи на дегустацию
$stmt = $pdo->prepare("SELECT b.*, s.slot_date, s.slot_time FROM tasting_bookings b JOIN tasting_slots s ON b.slot_id=s.id WHERE b.user_id=? ORDER BY s.slot_date DESC");
$stmt->execute([$userId]);
$bookings = $stmt->fetchAll();
?>

<h2 class="mb-4">Личный кабинет</h2>

<?php if ($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>
<?php if ($errors): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-6">
        <div class="card p-4">
            <h4>Мои данные</h4>
            <form method="post">
                <div class="mb-2">
                    <label class="form-label">ФИО</label>
                    <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($profile['full_name'] ?? '') ?>" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Телефон</label>
                    <input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($profile['phone'] ?? '') ?>" placeholder="+7 (900) 123-45-67">
                </div>
                <div class="mb-2">
                    <label class="form-label">Должность</label>
                    <input type="text" name="position" class="form-control" value="<?= htmlspecialchars($profile['position'] ?? '') ?>">
                </div>
                <button class="btn btn-magaria">Сохранить</button>
            </form>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-4">
            <h4>Мои записи на дегустацию</h4>
            <?php if ($bookings): ?>
                <ul class="list-group">
                    <?php foreach ($bookings as $b): ?>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><?= $b['slot_date'] ?> в <?= substr($b['slot_time'], 0, 5) ?></span>
                            <span class="badge bg-secondary"><?= htmlspecialchars($b['status']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="text-muted">У вас пока нет записей.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>