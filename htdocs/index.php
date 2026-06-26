<?php
session_start();
?>

<!DOCTYPE html>
<html lang="ru">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Security Shop</title>
<link rel="stylesheet" href="styles.css">
</head>

<body>

<header>

<h1>Security Shop</h1>

<nav>

<a href="index.php">Главная</a>
<a href="catalog.php">Каталог</a>
<a href="cart.php">Корзина</a>
<a href="contacts.php">Контакты</a>

<?php if(isset($_SESSION['username'])): ?>

<span>Привет, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
<a href="auth/logout.php">Выход</a>

<?php else: ?>

<a href="auth/login.php">Вход</a>
<a href="auth/register.php">Регистрация</a>

<?php endif; ?>

</nav>

</header>

<main>

<section class="hero">

<h2>Добро пожаловать в Security Shop</h2>

<p>
Современные системы безопасности для дома и бизнеса.
Камеры видеонаблюдения, сигнализации и датчики движения.
</p>

<a href="catalog.php" class="catalog-btn">
Перейти в каталог
</a>

</section>

</main>

<footer>

<p>© <?php echo date("Y"); ?> Security Shop</p>

</footer>

</body>

</html>
```
