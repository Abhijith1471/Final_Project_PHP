<?php
include 'header.php';
if(!is_logged_in()){ header('Location: index.php'); exit; }
// handle delete
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
    $stmt->execute([$id]);
    echo '<div class="alert alert-success">User deleted</div>';
}
$stmt = $pdo->query('SELECT id,name,email,avatar FROM users ORDER BY id DESC');
$users = $stmt->fetchAll();
?>
<h2>All Registered Users</h2>
<table class="table">
  <thead><tr><th>Avatar</th><th>Name</th><th>Email</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach($users as $u): ?>
    <tr>
      <td><?php if($u['avatar']): ?><img src="uploads/<?=htmlspecialchars($u['avatar'])?>" width="60"><?php endif; ?></td>
      <td><?=htmlspecialchars($u['name'])?></td>
      <td><?=htmlspecialchars($u['email'])?></td>
      <td>
        <a class="btn btn-sm btn-primary" href="edit_user.php?id=<?=$u['id']?>">Edit</a>
        <a class="btn btn-sm btn-danger" href="users.php?delete=<?=$u['id']?>" onclick="return confirm('Delete user?')">Delete</a>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php include 'footer.php'; ?>