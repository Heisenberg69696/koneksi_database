<?php
include '../config/database.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_baju'];
    $ukuran = $_POST['ukuran'];
    $warna = $_POST['warna'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];
    $stmt = $pdo->prepare("INSERT INTO baju (nama_baju, ukuran, warna, stok, harga) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nama, $ukuran, $warna, $stok, $harga]);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><title>Tambah Baju</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body><div class="container py-4">
<h2>Tambah Baju</h2>
<form method="POST">
<div class="mb-3"><label>Nama Baju</label><input type="text" name="nama_baju" class="form-control" required></div>
<div class="mb-3"><label>Ukuran</label><select name="ukuran" class="form-select"><option value="S">S</option><option value="M">M</option><option value="L">L</option><option value="XL">XL</option></select></div>
<div class="mb-3"><label>Warna</label><input type="text" name="warna" class="form-control"></div>
<div class="mb-3"><label>Stok</label><input type="number" name="stok" class="form-control" required></div>
<div class="mb-3"><label>Harga</label><input type="number" step="0.01" name="harga" class="form-control" required></div>
<button type="submit" class="btn btn-success">Simpan</button>
<a href="index.php" class="btn btn-secondary">Batal</a></form></div></body></html>