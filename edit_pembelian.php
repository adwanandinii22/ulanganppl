<?php include "../koneksi.php"; ?>
<?php
$id_pembelian = $_GET['id'];
$q = mysqli_query($koneksi, "SELECT * FROM pembelian WHERE id_pembelian='$id_pembelian'");
$data = mysqli_fetch_array($q);

if(isset($_POST['update'])){
    $id_pembeli = $_POST['id_pembeli'];
    $id_barang = $_POST['id_barang'];
    $jumlah = $_POST['jumlah'];

    // ambil harga barang
    $barang = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$id_barang'");
    $data_barang = mysqli_fetch_array($barang);
    $total_harga = $jumlah * $data_barang['harga'];

    $update = mysqli_query($koneksi, "UPDATE pembelian SET id_pembeli='$id_pembeli', id_barang='$id_barang', jumlah='$jumlah', total_harga='$total_harga' WHERE id_pembelian='$id_pembelian'");
    if($update){
        echo "<script>alert('Data pembelian berhasil diupdate!'); window.location='../index.php';</script>";
    } else {
        echo "<script>alert('Gagal update data pembelian!'); window.location='../index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Pembelian</title>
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
    <div class="card-header">Edit Pembelian</div>
    <div class="card-body">
      <form method="post">
        <div class="mb-3">
          <label>Pembeli</label>
          <select name="id_pembeli" class="form-control" required>
            <?php
            $q_pembeli = mysqli_query($koneksi, "SELECT * FROM pembeli");
            while($p = mysqli_fetch_array($q_pembeli)){
              $selected = ($p['id_pembeli'] == $data['id_pembeli']) ? "selected" : "";
              echo "<option value='$p[id_pembeli]' $selected>$p[nama_pembeli]</option>";
            }
            ?>
          </select>
        </div>
        <div class="mb-3">
          <label>Barang</label>
          <select name="id_barang" class="form-control" required>
            <?php
            $q_barang = mysqli_query($koneksi, "SELECT * FROM barang");
            while($b = mysqli_fetch_array($q_barang)){
              $selected = ($b['id_barang'] == $data['id_barang']) ? "selected" : "";
              echo "<option value='$b[id_barang]' $selected>$b[nama_barang]</option>";
            }
            ?>
          </select>
        </div>
        <div class="mb-3">
          <label>Jumlah</label>
          <input type="number" name="jumlah" class="form-control" value="<?= $data['jumlah']; ?>" required>
        </div>
        <button type="submit" name="update" class="btn btn-tosca">Update</button>
        <a href="../index.php" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>
</body>
</html>
