<?php
session_start();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Контакты | Security Shop</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header>
    <div class="header-container">
        <h1>Security Shop</h1>
        <nav>
            <a href="index.php">Главная</a>
            <a href="catalog.php">Каталог</a>
            <a href="contacts.php">Контакты</a>
            <?php if(isset($_SESSION['username'])): ?>
                <span>Привет, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                <a href="auth/logout.php">Выход</a>
            <?php else: ?>
                <a href="auth/login.php">Вход</a>
                <a href="auth/register.php">Регистрация</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main>
    <h2>Наши контакты</h2>
    <div class="contact-info">
        <p><strong>Email:</strong> info@securityshop.com</p>
        <p><strong>Телефон:</strong> +373 77849748</p>
        <p><strong>Адрес:</strong> г. Бендеры, ул. Безопасности, 1</p>
        <p>Мы всегда рады вашим вопросам и предложениям!Ваш личный департамент безопасности.</q>
<footer>
    <p>&copy; <?php echo date("Y"); ?> Security Shop</p>
</footer>
</body>
</html>
