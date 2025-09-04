<?php include "../koneksi.php"; ?>
<?php
$id_pembeli = $_GET['id'];
$q = mysqli_query($koneksi, "SELECT * FROM pembeli WHERE id_pembeli='$id_pembeli'");
$data = mysqli_fetch_array($q);

if(isset($_POST['update'])){
    $nama_pembeli = $_POST['nama_pembeli'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];

    $update = mysqli_query($koneksi, "UPDATE pembeli SET nama_pembeli='$nama_pembeli', no_hp='$no_hp', alamat='$alamat' WHERE id_pembeli='$id_pembeli'");
    if($update){
        echo "<script>alert('Data pembeli berhasil diupdate!'); window.location='../index.php';</script>";
    } else {
        echo "<script>alert('Gagal update data pembeli!'); window.location='../index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Pembeli</title>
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
    <div class="card-header">Edit Pembeli</div>
    <div class="card-body">
      <form method="post">
        <div class="mb-3">
          <label>Nama Pembeli</label>
          <input type="text" name="nama_pembeli" class="form-control" value="<?= $data['nama_pembeli']; ?>" required>
        </div>
        <div class="mb-3">
          <label>No HP</label>
          <input type="text" name="no_hp" class="form-control" value="<?= $data['no_hp']; ?>" required>
        </div>
        <div class="mb-3">
          <label>Alamat</label>
          <textarea name="alamat" class="form-control" required><?= $data['alamat']; ?></textarea>
        </div>
        <button type="submit" name="update" class="btn btn-tosca">Update</button>
        <a href="../index.php" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>
</body>
</html>
