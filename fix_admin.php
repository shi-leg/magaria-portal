<?php
require 'includes/db.php';

// Генерируем новый хэш для пароля 123456
$hash = password_hash('123456', PASSWORD_DEFAULT);

// Обновляем пароль админа
$stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE email = 'admin@magaria.ru'");
$stmt->execute([$hash]);

echo "Пароль админа обновлён!
";
echo "Хэш: " . $hash . "
";
echo "Теперь войди: admin@magaria.ru / 123456";