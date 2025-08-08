<?php
require_once 'db.php';
function is_logged_in(){ return !empty($_SESSION['user_id']); }
$current_user = null;
if(is_logged_in()){
    $stmt = $pdo->prepare('SELECT id, name, email, avatar FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $current_user = $stmt->fetch();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PHP CRUD Project</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">MySite</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="content.php">Content</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <?php if(is_logged_in()): ?>
        <li class="nav-item"><a class="nav-link" href="users.php">Users</a></li>
        <?php endif; ?>
      </ul>
      <div class="d-flex">
        <?php if(is_logged_in()): ?>
          <div class="me-2 text-white">Hi, <?=htmlspecialchars($current_user['name'])?></div>
          <a class="btn btn-outline-light" href="logout.php">Logout</a>
        <?php else: ?>
          <form class="d-flex" method="post" action="login.php">
            <input name="email" class="form-control me-2" placeholder="Email" required>
            <input name="password" type="password" class="form-control me-2" placeholder="Password" required>
            <button class="btn btn-success" type="submit">Login</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<main class="container mt-4">