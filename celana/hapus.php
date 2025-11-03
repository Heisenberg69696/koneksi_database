<?php
include '../config/database.php';
$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM celana WHERE id_celana=?");
$stmt->execute([$id]);
header("Location: index.php");
?>