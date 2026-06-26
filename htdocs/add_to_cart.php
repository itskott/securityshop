<?php
session_start();
require_once("config/db.php");

$id = intval($_GET['id']);

$result = $mysqli->query("SELECT * FROM products WHERE id=$id");
$product = $result->fetch_assoc();

if(!$product){
    die("Товар не найден");
}

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

if(isset($_SESSION['cart'][$id])){

    $_SESSION['cart'][$id]['quantity']++;

}else{

    $_SESSION['cart'][$id] = [
        "name" => $product['name'],
        "price" => $product['price'],
        "quantity" => 1
    ];

}

header("Location: cart.php");
exit;