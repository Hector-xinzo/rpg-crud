<?php
require 'config.php';

$id = $_GET['id'] ?? 0;
$series_id = $_GET['series_id'] ?? 0;

$stmt = $pdo->prepare("DELETE FROM characters WHERE id=?");
$stmt->execute([$id]);

header("Location: characters.php?series_id=$series_id");
exit;
?>