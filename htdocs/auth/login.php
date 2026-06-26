<?php
session_start();
require_once '../config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$login = trim($_POST['login']);
$password = trim($_POST['password']);

$stmt = $mysqli->prepare("SELECT id, username, password, role FROM users WHERE username=? LIMIT 1");
$stmt->bind_param("s", $login);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {

$_SESSION['username'] = $user['username'];
$_SESSION['role'] = $user['role'];

header("Location: ../index.php");
exit;

} else {

$error = "Неверный логин или пароль";

}

}

?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Вход</title>
<link rel="stylesheet" href="../styles.css">
</head>

<body>

<div class="auth-container">

<h2>Вход</h2>

<?php if ($error): ?>
<p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>

<form method="POST">

<input type="text" name="login" placeholder="Логин" required>

<input type="password" name="password" placeholder="Пароль" required>

<button type="submit">Войти</button>

</form>

<p><a href="../index.php">← На главную</a></p>

</div>

</body>
</html>