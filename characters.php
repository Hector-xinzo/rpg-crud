<?php
require 'config.php';
$series_id = $_GET['series_id'] ?? 0;
$series = $pdo->prepare("SELECT * FROM series WHERE id=?");
$series->execute([$series_id]);
$seriesData = $series->fetch();

if (!$seriesData) die("Series not found");

$stmt = $pdo->prepare("SELECT * FROM characters WHERE series_id=?");
$stmt->execute([$series_id]);
$characters = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Characters - <?= htmlspecialchars($seriesData['name']) ?></title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
  <h2>Characters from <?= htmlspecialchars($seriesData['name']) ?></h2>
  <a href="character_create.php?series_id=<?= $series_id ?>" class="btn btn-success mb-3">Add Character</a>
  <a href="index.php" class="btn btn-secondary mb-3">← Back</a>

  <table class="table table-bordered">
    <thead>
      <tr><th>ID</th><th>Name</th><th>Role</th><th>Image</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php foreach ($characters as $ch): ?>
      <tr>
        <td><?= $ch['id'] ?></td>
        <td><?= htmlspecialchars($ch['name']) ?></td>
        <td><?= htmlspecialchars($ch['role']) ?></td>
        <td>
          <?php if ($ch['image_path']): ?>
            <img src="<?= htmlspecialchars($ch['image_path']) ?>" width="80">
          <?php endif; ?>
        </td>
        <td>
          <a href="character_edit.php?id=<?= $ch['id'] ?>&series_id=<?= $series_id ?>" class="btn btn-warning btn-sm">✏ Edit</a>
          <a href="character_delete.php?id=<?= $ch['id'] ?>&series_id=<?= $series_id ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this character?')">🗑 Delete</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>