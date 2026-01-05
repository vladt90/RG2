<?php
require_once __DIR__ . '/../config/database.php';
$isLoggedIn = isset($_SESSION['user_id']);
$username = isset($_SESSION['username']) ? $_SESSION['username'] : '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Магазин Электроники</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="navbar">
                <div class="logo">
                    <a href="index.php">🛍️ TechStore</a>
                </div>
                <ul class="nav-menu">
                    <li><a href="index.php">Главная</a></li>
                    <li><a href="shop.php">Магазин</a></li>
                    <li><a href="contacts.php">Контакты</a></li>
                    <?php if ($isLoggedIn): ?>
                        <li><a href="shopping_list.php">Список покупок</a></li>
                    <?php endif; ?>
                </ul>
                <div class="auth-section">
                    <?php if ($isLoggedIn): ?>
                        <span class="username">Привет, <?php echo htmlspecialchars($username); ?>!</span>
                        <a href="logout.php" class="btn-logout">Выйти</a>
                    <?php else: ?>
                        <a href="login.php" class="btn-login">Войти</a>
                        <a href="register.php" class="btn-register">Регистрация</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>
    <main class="main-content">

