<?php
session_start();
require __DIR__ . '/config.php';


$errors = [];
$success = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm'] ?? '';


// Basic validation
if ($username === '' || $password === '' || $confirm === '') {
$errors[] = 'All fields are required.';
}
if (strlen($username) < 3 || strlen($username) > 50) {
$errors[] = 'Username must be between 3 and 50 characters.';
}
if ($password !== $confirm) {
$errors[] = 'Passwords do not match.';
}
if (strlen($password) < 6) {
$errors[] = 'Password must be at least 6 characters.';
}


if (!$errors) {
// Check if username exists
$stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
$stmt->execute([$username]);
if ($stmt->fetch()) {
$errors[] = 'Username is already taken.';
} else {
// Insert user with hashed password
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)');
$stmt->execute([$username, $hash]);
$success = 'Registration successful! You can now log in.';
}
}
}

?>
<!doctype html>
<html lang="en">
  <head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register</title>
  <style>
    body { font-family: system-ui, Arial, sans-serif; margin: 2rem; }
    form { max-width: 420px; padding: 1.5rem; border: 1px solid #ddd; border-radius: 8px; }
    label { display:block; margin-top: 1rem; }
    input { width:100%; padding:.6rem; margin-top:.3rem; }
    .btn { margin-top: 1rem; padding:.6rem 1rem; cursor:pointer; }
    .err { color: #b00020; }
    .ok { color: #1b5e20; }
    .nav { margin-top:1rem; }
  </style>
  </head>
  <body>
    <h1>Create an Account</h1>


    <?php if ($errors): ?>
    <div class="err">
    <ul>
    <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul>
    </div>
    <?php endif; ?>


    <?php if ($success): ?>
    <p class="ok">✅ <?= htmlspecialchars($success) ?></p>
    <?php endif; ?>


    <form method="post" autocomplete="off">
    <label>Username
    <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
    </label>
    <label>Password
    <input type="password" name="password" required>
    </label>
    <label>Confirm Password
    <input type="password" name="confirm" required>
    </label>
    <button class="btn" type="submit">Register</button>
    </form>


    <div class="nav">
    <a href="login.php">Already have an account? Log in</a>
    </div>
  </body>
</html>