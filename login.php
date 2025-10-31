<?php
session_start();
require __DIR__ . '/config.php';


$errors = [];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';


if ($username === '' || $password === '') {
$errors[] = 'Username and password are required.';
} else {
$stmt = $pdo->prepare('SELECT id, username, password_hash FROM users WHERE username = ? LIMIT 1');
$stmt->execute([$username]);
$user = $stmt->fetch();


if (!$user || !password_verify($password, $user['password_hash'])) {
$errors[] = 'Invalid username or password.';
} else {
// Auth OK -> set session
$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];
// Optional: regenerate session ID to prevent fixation
session_regenerate_id(true);
header('Location: welcome.php');
exit;
}
}
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login</title>
<style>
body { font-family: system-ui, Arial, sans-serif; margin: 2rem; }
form { max-width: 420px; padding: 1.5rem; border: 1px solid #ddd; border-radius: 8px; }
label { display:block; margin-top: 1rem; }
input { width:100%; padding:.6rem; margin-top:.3rem; }
.btn { margin-top: 1rem; padding:.6rem 1rem; cursor:pointer; }
.err { color: #b00020; }
.nav { margin-top:1rem; }
</style>
</head>
<body>
<h1>Login</h1>


<?php if ($errors): ?>
<div class="err">
<ul>
<?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
</ul>
</div>
<?php endif; ?>


<form method="post" autocomplete="off">
<label>Username
<input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
</label>
<label>Password
<input type="password" name="password" required>
</label>
<button class="btn" type="submit">Login</button>
</form>


<div class="nav">
<a href="register.php">Create a new account</a>
</div>
</body>
</html>