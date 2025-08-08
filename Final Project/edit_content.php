<?php
include 'header.php';
if(!is_logged_in()){ header('Location: index.php'); exit; }
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM content WHERE id = ?');
$stmt->execute([$id]);
$item = $stmt->fetch();
if(!$item){ echo '<div class="alert alert-danger">Content not found</div>'; include 'footer.php'; exit; }
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = trim($_POST['title']);
    $body = trim($_POST['body']);
    if($title && $body){
        $stmt = $pdo->prepare('UPDATE content SET title=?, body=? WHERE id=?');
        $stmt->execute([$title,$body,$id]);
        echo '<div class="alert alert-success">Content updated</div>';
        $stmt = $pdo->prepare('SELECT * FROM content WHERE id = ?');
        $stmt->execute([$id]);
        $item = $stmt->fetch();
    } else {
        echo '<div class="alert alert-danger">Title and body required</div>';
    }
}
?>
<h2>Edit Content</h2>
<form method="post">
  <div class="mb-3"><input name="title" class="form-control" value="<?=htmlspecialchars($item['title'])?>" required></div>
  <div class="mb-3"><textarea name="body" class="form-control" rows="6" required><?=htmlspecialchars($item['body'])?></textarea></div>
  <button class="btn btn-primary">Save</button>
</form>
<?php include 'footer.php'; ?>