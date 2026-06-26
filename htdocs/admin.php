<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once("config/db.php");
session_start();
require_once("config/db.php");

if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
die("Доступ запрещён");
}

/* УДАЛЕНИЕ */

if(isset($_GET['delete'])){
$id=intval($_GET['delete']);
$mysqli->query("DELETE FROM products WHERE id=$id");
header("Location: admin.php");
exit;
}

/* ДОБАВЛЕНИЕ */

if(isset($_POST['add'])){

$name=$_POST['name'];
$description=$_POST['description'];
$price=$_POST['price'];

$image="";

if(!empty($_FILES['image']['name'])){

$image=time()."_".$_FILES['image']['name'];

move_uploaded_file(
$_FILES['image']['tmp_name'],
"images/".$image
);

}

$stmt=$mysqli->prepare("INSERT INTO products (name,description,price,image) VALUES (?,?,?,?)");
$stmt->bind_param("ssds",$name,$description,$price,$image);
$stmt->execute();

header("Location: admin.php");
exit;

}

/* РЕДАКТИРОВАНИЕ */

if(isset($_POST['update'])){

$id=$_POST['id'];
$name=$_POST['name'];
$description=$_POST['description'];
$price=$_POST['price'];

$stmt=$mysqli->prepare("UPDATE products SET name=?,description=?,price=? WHERE id=?");
$stmt->bind_param("ssdi",$name,$description,$price,$id);
$stmt->execute();

header("Location: admin.php");
exit;

}

/* ПОЛУЧИТЬ ТОВАР ДЛЯ РЕДАКТИРОВАНИЯ */

$edit=null;

if(isset($_GET['edit'])){
$id=intval($_GET['edit']);
$res=$mysqli->query("SELECT * FROM products WHERE id=$id");
$edit=$res->fetch_assoc();
}

/* СПИСОК ТОВАРОВ */

$result=$mysqli->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="ru">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Админ панель</title>

<link rel="stylesheet" href="styles.css">

</head>

<body>

<header>

<h1>Админ панель</h1>

<nav>

<a href="index.php">Главная</a>
<a href="catalog.php">Каталог</a>
<a href="cart.php">Корзина</a>

</nav>

</header>

<main>

<div class="cart-container">

<h2><?php echo $edit ? "Редактировать товар" : "Добавить товар"; ?></h2>

<form method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?php echo $edit['id'] ?? ''; ?>">

<input 
type="text" 
name="name" 
placeholder="Название товара"
value="<?php echo $edit['name'] ?? ''; ?>"
required>

<input 
type="text" 
name="description" 
placeholder="Описание"
value="<?php echo $edit['description'] ?? ''; ?>"
required>

<input 
type="number" 
name="price" 
placeholder="Цена"
value="<?php echo $edit['price'] ?? ''; ?>"
required>

<input type="file" name="image">

<?php if($edit): ?>

<button class="update-btn" name="update">
Сохранить изменения
</button>

<?php else: ?>

<button class="update-btn" name="add">
Добавить товар
</button>

<?php endif; ?>

</form>

</div>

<div class="cart-container">

<h2>Список товаров</h2>

<table class="cart-table">

<tr>

<th>ID</th>
<th>Название</th>
<th>Цена</th>
<th>Действия</th>

</tr>

<?php while($row=$result->fetch_assoc()): ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['price']; ?> ₽</td>

<td>

<a 
href="admin.php?edit=<?php echo $row['id']; ?>"
class="cart-btn">

Редактировать

</a>

<a 
href="admin.php?delete=<?php echo $row['id']; ?>"
class="remove-btn">

Удалить

</a>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</main>

<footer>

<p>Админ панель магазина</p>

</footer>

</body>
</html>
```
