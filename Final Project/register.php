<?php
include 'header.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'];
    // basic validation
    $errors = [];
    if(!$name) $errors[] = 'Name required';
    if(!$email) $errors[] = 'Valid email required';
    if(strlen($password) < 6) $errors[] = 'Password must be at least 6 chars';
    // check existing email
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if($stmt->fetch()) $errors[] = 'Email already registered';
    // handle avatar upload
    $avatar = null;
    if(isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK){
        $f = $_FILES['avatar'];
        $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg','jpeg','png','gif'];
        if(!in_array(strtolower($ext), $allowed)) $errors[] = 'Invalid image type';
        else{
            $fn = uniqid() . '.' . $ext;
            move_uploaded_file($f['tmp_name'], 'uploads/'.$fn);
            $avatar = $fn;
        }
    }
    if(empty($errors)){
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (name,email,password,avatar) VALUES (?,?,?,?)');
        $stmt->execute([$name,$email,$hash,$avatar]);
        echo '<div class="alert alert-success">Registered. You can login in the header.</div>';
    } else {
        foreach($errors as $e) echo '<div class="alert alert-danger">'.htmlspecialchars($e).'</div>';
    }
}
?>
<h2>Register</h2>
<form method="post" enctype="multipart/form-data">
  <div class="mb-3"><label>Name</label><input name="name" class="form-control" required></div>
  <div class="mb-3"><label>Email</label><input name="email" class="form-control" type="email" required></div>
  <div class="mb-3"><label>Password</label><input name="password" class="form-control" type="password" required></div>
  <div class="mb-3"><label>Avatar (optional)</label><input name="avatar" class="form-control" type="file" accept="image/*"></div>
  <button class="btn btn-primary" type="submit">Register</button>
</form>
<?php include 'footer.php'; ?>