<?php
session_start();

if(!isset($_SESSION['cart'])){
$_SESSION['cart'] = [];
}

$cart = &$_SESSION['cart'];

/* УДАЛЕНИЕ ТОВАРА */

if(isset($_GET['remove'])){
$id = $_GET['remove'];
unset($cart[$id]);
header("Location: cart.php");
exit;
}

/* ИЗМЕНЕНИЕ КОЛИЧЕСТВА */

if(isset($_POST['update'])){

foreach($_POST['qty'] as $id=>$qty){

$qty = intval($qty);

if($qty <= 0){
unset($cart[$id]);
}else{
$cart[$id]['quantity'] = $qty;
}

}

header("Location: cart.php");
exit;
}

/* ПОДСЧЕТ ТОВАРОВ В КОРЗИНЕ */

$count = 0;
foreach($cart as $item){
$count += $item['quantity'];
}

$total = 0;
?>

<!DOCTYPE html>
<html lang="ru">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Корзина</title>
<link rel="stylesheet" href="styles.css">
</head>

<body>

<header>

<h1>Security Shop</h1>

<nav>

<a href="index.php">Главная</a>
<a href="catalog.php">Каталог</a>

<a href="cart.php">
Корзина (<?php echo $count; ?>)
</a>

</nav>

</header>

<main>

<div class="cart-container">

<h2>Ваша корзина</h2>

<?php if(empty($cart)): ?>

<p class="cart-empty">Корзина пуста</p>

<a class="cart-btn" href="catalog.php">
Перейти в каталог
</a>

<?php else: ?>

<form method="POST">

<table class="cart-table">

<tr>
<th>Товар</th>
<th>Цена</th>
<th>Количество</th>
<th>Сумма</th>
<th></th>
</tr>

<?php foreach($cart as $id=>$item): ?>

<tr>

<td><?php echo htmlspecialchars($item['name']); ?></td>

<td><?php echo $item['price']; ?> ₽</td>

<td>

<input 
type="number"
name="qty[<?php echo $id; ?>]"
value="<?php echo $item['quantity']; ?>"
min="1"
class="qty-input">

</td>

<td>

<?php
$sum = $item['price'] * $item['quantity'];
$total += $sum;
echo $sum . " ₽";
?>

</td>

<td>

<a 
href="cart.php?remove=<?php echo $id; ?>" 
class="remove-btn">

Удалить

</a>

</td>

</tr>

<?php endforeach; ?>

</table>

<div class="cart-total">

Итого: <?php echo $total; ?> ₽

</div>

<div class="cart-buttons">

<button 
type="submit" 
name="update"
class="update-btn">

Обновить корзину

</button>

<a 
href="catalog.php"
class="cart-btn">

Продолжить покупки

</a>

</div>

</form>

<?php endif; ?>

</div>

</main>

<footer>

<p>© <?php echo date("Y"); ?> Security Shop</p>

</footer>

</body>

</html>
```
