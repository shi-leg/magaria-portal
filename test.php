<?php
require 'includes/db.php';

echo "<h1>Подключение к БД работает!</h1>";

// Проверим, что данные на месте
$stmt = $pdo->query("SELECT COUNT(*) as cnt FROM users");
$users = $stmt->fetch();
echo "<p>Пользователей в БД: " . $users['cnt'] . "</p>";

$stmt = $pdo->query("SELECT COUNT(*) as cnt FROM sauces");
$sauces = $stmt->fetch();
echo "<p>Соусов в БД: " . $sauces['cnt'] . "</p>";