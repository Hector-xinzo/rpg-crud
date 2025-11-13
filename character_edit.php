<?php
require 'config.php';

$id = $_GET['id'] ?? 0;
$series_id = $_GET['series_id'] ?? 0;

// Fetch character to edit
$stmt = $pdo->prepare("SELECT * FROM characters WHERE id=?");
$stmt->execute([$id]);
$character = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$character) {
    die("Character not found.");
}

// Update logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $created_by = $_POST['created_by'];
    $password = $_POST['password'];

    // Keep old image path by default
    $image_path = $character['image_path'];

    if (!empty($_FILES['image']['name'])) {
        $fileName = basename($_FILES['image']['name']);
        $target = "uploads/" . $fileName;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $image_path = $target;
    }

    // If password field not empty, re-encrypt
    $password_hash = $character['password_hash'];
    if (!empty($password)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
    }

    $stmt = $pdo->prepare("UPDATE characters 
        SET name=?, role=?, image_path=?, created_by=?, password_hash=?
        WHERE id=?");
    $stmt->execute([$name, $role, $image_path, $created_by, $password_hash, $id]);

    header("Location: characters.php?series_id=$series_id");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Character</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
  <h2>Edit Character</h2>
  <form method="post" enctype="multipart/form-data">
    <div class="form-group">
      <label>Name:</label>
      <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($character['name']) ?>" required>
    </div>

    <div class="form-group">
      <label>Role:</label>
      <input type="text" name="role" class="form-control" value="<?= htmlspecialchars($character['role']) ?>">
    </div>

    <div class="form-group">
      <label>Created By:</label>
      <input type="text" name="created_by" class="form-control" value="<?= htmlspecialchars($character['created_by']) ?>">
    </div>

    <div class="form-group">
      <label>Change Password (optional):</label>
      <input type="password" name="password" class="form-control">
    </div>

    <div class="form-group">
      <label>Character Image:</label><br>
      <?php if ($character['image_path']): ?>
        <img src="<?= htmlspecialchars($character['image_path']) ?>" width="80"><br>
      <?php endif; ?>
      <input type="file" name="image" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="characters.php?series_id=<?= $series_id ?>" class="btn btn-secondary">Cancel</a>
  </form>
</div>
</body>
</html>