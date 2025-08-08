<?php
require_once 'db.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id, password FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if($user && password_verify($password, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
    } else {
        // store a temporary error to show after redirect
        $_SESSION['login_error'] = 'Invalid credentials';
    }
}
header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
exit;