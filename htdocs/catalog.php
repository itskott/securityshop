<?php
session_start();
require_once("config/db.php");

$products = [];

$result = $mysqli->query("SELECT * FROM products");

if($result){
while($row = $result->fetch_assoc()){
$products[] = $row;
}
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
<meta charset="UTF-8">
<title>Каталог товаров</title>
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

<span>Привет, <?php echo $_SESSION['username']; ?></span>
<a href="auth/logout.php">Выход</a>

<?php else: ?>

<a href="auth/login.php">Вход</a>
<a href="auth/register.php">Регистрация</a>

<?php endif; ?>

</nav>

</header>

<main>

<h2>Каталог товаров</h2>

<div class="products-container">

<?php foreach($products as $product): ?>

<div class="product-card">

<img src="images/<?php echo $product['image']; ?>" width="200">

<h3><?php echo $product['name']; ?></h3>

<p><?php echo $product['description']; ?></p>

<p><strong><?php echo $product['price']; ?> ₽</strong></p>

<a href="add_to_cart.php?id=<?php echo $product['id']; ?>">
<button>Добавить в корзину</button>
</a>

</div>

<?php endforeach; ?>

</div>

</main>

<footer>

<p>© <?php echo date("Y"); ?> Security Shop</p>

</footer>

</body>

</html>