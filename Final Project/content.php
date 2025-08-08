<?php
include 'header.php';
// create content if posted and logged in
if(is_logged_in() && $_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = trim($_POST['title']);
    $body = trim($_POST['body']);
    if($title && $body){
        $stmt = $pdo->prepare('INSERT INTO content (title,body,created_by) VALUES (?,?,?)');
        $stmt->execute([$title,$body,$_SESSION['user_id']]);
        echo '<div class="alert alert-success">Content added</div>';
    } else {
        echo '<div class="alert alert-danger">Title and body required</div>';
    }
}
// handle delete
if(is_logged_in() && isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare('DELETE FROM content WHERE id = ?');
    $stmt->execute([$id]);
    echo '<div class="alert alert-success">Content deleted</div>';
}
$stmt = $pdo->query('SELECT c.*, u.name as author FROM content c LEFT JOIN users u ON c.created_by = u.id ORDER BY c.id DESC');
$items = $stmt->fetchAll();
?>
<h2>Site Content</h2>
<?php if(is_logged_in()): ?>
<form method="post" class="mb-4">
  <div class="mb-3"><input name="title" class="form-control" placeholder="Title" required></div>
  <div class="mb-3"><textarea name="body" class="form-control" rows="4" placeholder="Body" required></textarea></div>
  <button class="btn btn-primary">Create Content</button>
</form>
<?php endif; ?>
<?php foreach($items as $it): ?>
  <div class="card mb-3">
    <div class="card-body">
      <h5 class="card-title"><?=htmlspecialchars($it['title'])?></h5>
      <h6 class="card-subtitle mb-2 text-muted">By <?=htmlspecialchars($it['author'] ?? 'Unknown')?></h6>
      <p class="card-text"><?=nl2br(htmlspecialchars($it['body']))?></p>
      <?php if(is_logged_in()): ?>
        <a class="btn btn-sm btn-primary" href="edit_content.php?id=<?=$it['id']?>">Edit</a>
        <a class="btn btn-sm btn-danger" href="content.php?delete=<?=$it['id']?>" onclick="return confirm('Delete content?')">Delete</a>
      <?php endif; ?>
    </div>
  </div>
<?php endforeach; ?>
<?php include 'footer.php'; ?>