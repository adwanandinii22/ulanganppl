<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#DFF6F0; font-family: Arial, sans-serif; }
    .card { border-radius:15px; box-shadow:0 4px 10px rgba(0,0,0,0.1); margin-bottom:20px; }
    .card-header { background:#7BD3C6; color:white; font-weight:bold; border-radius:15px 15px 0 0; }
    .btn-tosca { background:#3BB39F; color:white; border:none; }
    .btn-tosca:hover { background:#2a8f7d; color:white; }
  </style>
</head>
<body>
<div class="container mt-4">
  <h2 class="mb-4">📦 Data Barang</h2>
  <a href="tambah_barang.php" class="btn btn-tosca mb-3">+ Tambah Barang</a>
  <table class="table table-bordered table-striped">
    <thead class="table-success">
      <tr>
        <th>ID</th>
        <th>Nama Barang</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
        <?php
        $data = mysqli_query($koneksi, "SELECT * FROM barang");
        while($d = mysqli_fetch_array($data)) {
        ?>
            <tr>
                <td><?= $d['id_barang']; ?></td>
                <td><?= $d['nama_barang']; ?></td>
                <td>Rp <?= number_format($d['harga'],0,',','.'); ?></td>
                <td><?= $d['stok']; ?></td>
                <td>
                    <a href="edit_barang.php?id=<?= $d['id_barang']; ?>" class="btn btn-sm btn-warning">Edit</a>
          <a href="hapus_barang.php?id=<?= $d['id_barang']; ?>" onclick="return confirm('Hapus data?')" class="btn btn-sm btn-danger">Hapus</a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
    </table>
</div>
</body>
</html>