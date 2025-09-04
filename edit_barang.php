<?php include "../koneksi.php"; ?>
<?php
$id_barang = $_GET['id'];
$q = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$id_barang'");
$data = mysqli_fetch_array($q);

if(isset($_POST['update'])){
    $nama_barang = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $update = mysqli_query($koneksi, "UPDATE barang SET nama_barang='$nama_barang', harga='$harga', stok='$stok' WHERE id_barang='$id_barang'");
    if($update){
        echo "<script>alert('Data barang berhasil diupdate!'); window.location='../index.php';</script>";
    } else {
        echo "<script>alert('Gagal update data barang!'); window.location='../index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Barang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#DFF6F0; font-family: Arial, sans-serif; }
    .card { border-radius:15px; box-shadow:0 4px 8px rgba(0,0,0,0.1); margin-bottom:30px; }
    .card-header { background:#7BD3C6; color:white; font-weight:bold; border-radius:15px 15px 0 0; }
    .btn-tosca { background:#3BB39F; color:white; border:none; }
    .btn-tosca:hover { background:#2a8f7d; color:white; }
  </style>
</head>
<body>
<div class="container mt-4">
  <div class="card">
    <div class="card-header">Edit Barang</div>
    <div class="card-body">
      <form method="post">
        <div class="mb-3">
          <label>Nama Barang</label>
          <input type="text" name="nama_barang" class="form-control" value="<?= $data['nama_barang']; ?>" required>
        </div>
        <div class="mb-3">
          <label>Harga</label>
          <input type="number" name="harga" class="form-control" value="<?= $data['harga']; ?>" required>
        </div>
        <div class="mb-3">
          <label>Stok</label>
          <input type="number" name="stok" class="form-control" value="<?= $data['stok']; ?>" required>
        </div>
        <button type="submit" name="update" class="btn btn-tosca">Update</button>
        <a href="../index.php" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>
</body>
</html>
