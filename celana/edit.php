<?php
include '../config/database.php';
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM celana WHERE id_celana=?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_celana'];
    $ukuran = $_POST['ukuran'];
    $warna = $_POST['warna'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];
    $update = $pdo->prepare("UPDATE celana SET nama_celana=?, ukuran=?, warna=?, stok=?, harga=? WHERE id_celana=?");
    $update->execute([$nama, $ukuran, $warna, $stok, $harga, $id]);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Edit Celana</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body><div class="container py-4">
<h2>Edit Celana</h2>
<form method="POST">
<div class="mb-3"><label>Nama Celana</label><input type="text" name="nama_celana" value="<?= $data['nama_celana'] ?>" class="form-control"></div>
<div class="mb-3"><label>Ukuran</label>
<select name="ukuran" class="form-select">
<?php foreach(['28', '30', '32', '34', '36'] as $u): ?>
<option value="<?= $u ?>" <?= $data['ukuran']==$u?'selected':'' ?>><?= $u ?></option>
<?php endforeach; ?>
</select></div>
<div class="mb-3"><label>Warna</label><input type="text" name="warna" value="<?= $data['warna'] ?>" class="form-control"></div>
<div class="mb-3"><label>Stok</label><input type="number" name="stok" value="<?= $data['stok'] ?>" class="form-control"></div>
<div class="mb-3"><label>Harga</label><input type="number" step="0.01" name="harga" value="<?= $data['harga'] ?>" class="form-control"></div>
<button type="submit" class="btn btn-success">Update</button>
<a href="index.php" class="btn btn-secondary">Batal</a>
</form></div></body></html>