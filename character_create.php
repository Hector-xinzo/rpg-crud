<?php
require 'config.php';
$series_id = $_GET['series_id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $created_by = $_POST['created_by'];
    $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $image_path = null;
    if (!empty($_FILES['image']['name'])) {
        $target = 'uploads/' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $image_path = $target;
    }

    $stmt = $pdo->prepare("INSERT INTO characters (series_id, name, role, image_path, created_by, password_hash)
                           VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$series_id, $name, $role, $image_path, $created_by, $password_hash]);
    header("Location: characters.php?series_id=$series_id");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Character</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
  <h2>Add Character</h2>
  <form method="post" enctype="multipart/form-data">
    <div class="form-group">
      <label>Name:</label>
      <input name="name" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Role:</label>
      <input name="role" class="form-control">
    </div>
    <div class="form-group">
      <label>Created by:</label>
      <input name="created_by" class="form-control">
    </div>
    <div class="form-group">
      <label>Password (encrypted):</label>
      <input name="password" type="password" class="form-control">
    </div>
    <div class="form-group">
      <label>Image:</label>
      <input type="file" name="image" class="form-control">
    </div>
    <button type="submit" class="btn btn-primary">Save</button>
  </form>
</div>
</body>
</html>