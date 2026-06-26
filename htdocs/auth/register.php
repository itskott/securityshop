<?php
session_start();
require_once(__DIR__ . "/../config/db.php");

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$username = trim($_POST['username']);
$password = trim($_POST['password']);
$role = 'user';

if (empty($username) || empty($password)) {
$errors[] = "Введите логин и пароль!";
}
else {

$stmt = $mysqli->prepare("SELECT id FROM users WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {

$errors[] = "Пользователь уже существует!";

} else {

$hashed = password_hash($password, PASSWORD_DEFAULT);

$stmt2 = $mysqli->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
$stmt2->bind_param("sss", $username, $hashed, $role);

if ($stmt2->execute()) {

$_SESSION['username'] = $username;
$_SESSION['role'] = $role;

header("Location: ../index.php");
exit;

} else {

$errors[] = "Ошибка регистрации";

}

}

}

}

?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Регистрация</title>
<link rel="stylesheet" href="../styles.css">
</head>

<body>

<div class="auth-container">

<h2>Регистрация</h2>

<?php
if(!empty($errors)){
foreach($errors as $err){
echo "<p class='error'>$err</p>";
}
}
?>

<form method="POST">

<input type="text" name="username" placeholder="Логин" required>

<input type="password" name="password" placeholder="Пароль" required>

<button type="submit">Зарегистрироваться</button>

</form>

<p>Уже есть аккаунт? <a href="login.php">Войти</a></p>

</div>

</body>
</html>