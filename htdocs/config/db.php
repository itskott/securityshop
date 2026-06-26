<?php
$host = "sql105.infinityfree.com";
$user = "if0_41075739";
$pass = "LFYctfsoq3Q2XJ";
$db   = "if0_41075739_securityshop_db";

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_error) {
    die("Ошибка подключения к БД: " . $mysqli->connect_error);
}

$mysqli->set_charset("utf8mb4");
?>