<?php
include '../config/database.php';
$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM baju WHERE id_baju=?");
$stmt->execute([$id]);
header("Location: index.php");
?>