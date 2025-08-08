<?php
include 'header.php';
if(!is_logged_in()){ header('Location: index.php'); exit; }
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT id,name,email,avatar FROM users WHERE id = ?');
$stmt->execute([$id]);
$user = $stmt->fetch();
if(!$user){ echo '<div class="alert alert-danger">User not found</div>'; include 'footer.php'; exit; }
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $errors = [];
    if(!$name) $errors[] = 'Name required';
    if(!$email) $errors[] = 'Valid email required';
    // check email uniqueness
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
    $stmt->execute([$email,$id]);
    if($stmt->fetch()) $errors[] = 'Email in use';
    $avatar = $user['avatar'];
    if(isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK){
        $f = $_FILES['avatar'];
        $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
        $fn = uniqid().'.'.$ext;
        move_uploaded_file($f['tmp_name'],'uploads/'.$fn);
        $avatar = $fn;
    }
    if(empty($errors)){
        $stmt = $pdo->prepare('UPDATE users SET name=?, email=?, avatar=? WHERE id=?');
        $stmt->execute([$name,$email,$avatar,$id]);
        echo '<div class="alert alert-success">User updated</div>';
        // refresh data
        $stmt = $pdo->prepare('SELECT id,name,email,avatar FROM users WHERE id = ?');
        $stmt->execute([$id]);
        $user = $stmt->fetch();
    } else {
        foreach($errors as $e) echo '<div class="alert alert-danger">'.htmlspecialchars($e).'</div>';
    }
}
?>
<h2>Edit User</h2>
<form method="post" enctype="multipart/form-data">
  <div class="mb-3"><label>Name</label><input name="name" class="form-control" value="<?=htmlspecialchars($user['name'])?>"></div>
  <div class="mb-3"><label>Email</label><input name="email" class="form-control" value="<?=htmlspecialchars($user['email'])?>" type="email"></div>
  <div class="mb-3"><label>Avatar</label><input name="avatar" class="form-control" type="file"></div>
  <button class="btn btn-primary">Save</button>
</form>
<?php include 'footer.php'; ?>