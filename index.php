<?php
require 'config.php';
$stmt = $pdo->query("SELECT * FROM series ORDER BY id");
$series = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Series List</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
  <h1>Series</h1>
  <a href="series_create.php" class="btn btn-success mb-3">Add Series</a>
  <table class="table table-bordered">
    <thead>
      <tr><th>ID</th><th>Name</th><th>Description</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php foreach ($series as $row): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['description']) ?></td>
        <td>
          <a href="characters.php?series_id=<?= $row['id'] ?>" class="btn btn-info btn-sm">
            👁 View Characters
          </a>
          <a href="series_edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">✏ Edit</a>
          <a href="series_delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this series?')">🗑 Delete</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>