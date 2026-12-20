<?php
require 'includes/db.php';
require 'includes/header.php';

// Доступ только для авторизованных
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$success = '';
$error = '';

// Обработка записи
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['slot_id'])) {
    $slotId = (int)$_POST['slot_id'];

    // Проверка, что слот существует и есть места
    $stmt = $pdo->prepare("SELECT * FROM tasting_slots WHERE id=? AND slot_date >= CURDATE() AND current_people < max_people");
    $stmt->execute([$slotId]);
    $slot = $stmt->fetch();

    if (!$slot) {
        $error = 'Этот слот недоступен или уже заполнен';
    } else {
        // Проверка, что пользователь ещё не записан на этот слот
        $stmt = $pdo->prepare("SELECT id FROM tasting_bookings WHERE user_id=? AND slot_id=? AND status != 'cancelled'");
        $stmt->execute([$userId, $slotId]);
        if ($stmt->fetch()) {
            $error = 'Вы уже записаны на это время';
        } else {
            // Запись
            $pdo->beginTransaction();
            try {
                $pdo->prepare("INSERT INTO tasting_bookings (user_id, slot_id, status) VALUES (?, ?, 'confirmed')")
                    ->execute([$userId, $slotId]);
                $pdo->prepare("UPDATE tasting_slots SET current_people = current_people + 1 WHERE id=?")
                    ->execute([$slotId]);
                $pdo->commit();
                $success = 'Вы успешно записаны на дегустацию!';
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = 'Ошибка при записи. Попробуйте позже.';
            }
        }
    }
}

// Получаем доступные слоты
$slots = $pdo->query("SELECT * FROM tasting_slots WHERE slot_date >= CURDATE() ORDER BY slot_date, slot_time")->fetchAll();
?>

<h2 class="mb-3">Запись на дегустацию соусов</h2>
<p class="text-muted mb-4">Выберите удобную дату и время. Количество мест ограничено — до 5 человек на слот.</p>

<?php if ($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="row">
    <?php foreach ($slots as $s): 
        $free = $s['max_people'] - $s['current_people'];
        $isFull = $free <= 0;
    ?>
        <div class="col-md-4 mb-3">
            <div class="card p-3 h-100 <?= $isFull ? 'opacity-50' : '' ?>">
                <h5 class="mb-2">
                    <i class="bi bi-calendar-event"></i>
                    <?= date('d.m.Y', strtotime($s['slot_date'])) ?>
                </h5>
                <p class="mb-1"><i class="bi bi-clock"></i> <?= substr($s['slot_time'], 0, 5) ?></p>
                <p class="mb-2 small">
                    Свободно мест: <strong><?= $free ?></strong> из <?= $s['max_people'] ?>
                </p>

                <?php if ($isFull): ?>
                    <button class="btn btn-secondary btn-sm" disabled>Мест нет</button>
                <?php else: ?>
                    <form method="post" class="mt-auto">
                        <input type="hidden" name="slot_id" value="<?= $s['id'] ?>">
                        <button type="submit" class="btn btn-magaria btn-sm w-100">Записаться</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require 'includes/footer.php'; ?>