<?php
include '../config/database.php';
$stmt = $pdo->query("SELECT * FROM baju ORDER BY id_baju DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Baju</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
<h2 class="mb-4">Daftar Baju</h2>
<a href="tambah.php" class="btn btn-primary mb-3">+ Tambah</a>
<a href="../index.php" class="btn btn-secondary mb-3 float-end">⬅ Kembali</a>
<table class="table table-bordered table-striped align-middle">
<thead class="table-primary text-center">
<tr>
<th>ID</th><th>Nama</th><th>Ukuran</th><th>Warna</th><th>Stok</th><th>Harga</th><th>Aksi</th>
</tr>
</thead>
<tbody>
<?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
<tr>
<td><?= $row['id_baju'] ?></td>
<td><?= htmlspecialchars($row['nama_baju']) ?></td>
<td><?= $row['ukuran'] ?></td>
<td><?= htmlspecialchars($row['warna']) ?></td>
<td><?= $row['stok'] ?></td>
<td>Rp <?= number_format($row['harga'], 2, ',', '.') ?></td>
<td class="text-center">
<a href="edit.php?id=<?= $row['id_baju'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="hapus.php?id=<?= $row['id_baju'] ?>" onclick="return confirm('Yakin hapus data ini?')" class="btn btn-danger btn-sm">Hapus</a>
</td>
</tr>
<?php endwhile; ?>
</tbody></table></div></body></html>