<?php
session_start();
if (!isset($_SESSION['user_id'])) {
header('Location: login.php');
exit;
}
$username = $_SESSION['username'] ?? 'User';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Welcome</title>
<style>
body { font-family: system-ui, Arial, sans-serif; margin: 2rem; }
a { display:inline-block; margin-top:1rem; }
</style>
</head>
<body>
<h1>Welcome, <?= htmlspecialchars($username) ?>! 🎉</h1>
<p>You are now logged in.</p>
<a href="logout.php">Log out</a>
</body>
</html>