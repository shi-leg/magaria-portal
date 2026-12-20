<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>МАГАРИА</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <link rel="stylesheet" href="/magaria/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #8B0000;">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/magaria/index.php">
            <i class="bi bi-fire"></i> МАГАРИА
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="/magaria/index.php">Главная</a></li>
                <li class="nav-item"><a class="nav-link" href="/magaria/about.php">О компании</a></li>
                <li class="nav-item"><a class="nav-link" href="/magaria/sauces.php">Каталог соусов</a></li>
                <li class="nav-item"><a class="nav-link" href="/magaria/tasting.php">Дегустация</a></li>
                <li class="nav-item"><a class="nav-link" href="/magaria/news.php">Новости</a></li>
                <?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['employee', 'admin'])): ?>
                    <li class="nav-item"><a class="nav-link" href="/magaria/documents.php">Документы</a></li>
                <?php endif; ?>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="/magaria/admin.php">Админ-панель</a></li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/magaria/profile.php">
                            <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['username']) ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/magaria/logout.php">
                            <i class="bi bi-box-arrow-right"></i> Выход
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="/magaria/login.php">Вход</a></li>
                    <li class="nav-item"><a class="nav-link" href="/magaria/register.php">Регистрация</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">