<?php include "../koneksi.php"; ?>
<?php
if(isset($_POST['simpan'])){
    $id_pembeli = $_POST['id_pembeli'];
    $id_barang = $_POST['id_barang'];
    $jumlah = $_POST['jumlah'];

    // ambil harga barang
    $barang = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$id_barang'");
    $data_barang = mysqli_fetch_array($barang);
    $total_harga = $jumlah * $data_barang['harga'];

    // simpan pembelian
    $query = mysqli_query($koneksi, "INSERT INTO pembelian (id_pembeli, id_barang, jumlah, total_harga, tgl_pembelian) 
                                    VALUES ('$id_pembeli','$id_barang','$jumlah','$total_harga',NOW())");
    if($query){
        echo "<script>alert('Pembelian berhasil ditambahkan!'); window.location='../index.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan pembelian!'); window.location='../index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Tambah Pembelian</title>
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
    <div class="card-header">Tambah Pembelian</div>
    <div class="card-body">
      <form method="post">
        <div class="mb-3">
          <label>Pembeli</label>
          <select name="id_pembeli" class="form-control" required>
            <option value="">-- Pilih Pembeli --</option>
            <?php
            $q_pembeli = mysqli_query($koneksi, "SELECT * FROM pembeli");
            while($p = mysqli_fetch_array($q_pembeli)){
              echo "<option value='$p[id_pembeli]'>$p[nama_pembeli]</option>";
            }
            ?>
          </select>
        </div>
        <div class="mb-3">
          <label>Barang</label>
          <select name="id_barang" class="form-control" required>
            <option value="">-- Pilih Barang --</option>
            <?php
            $q_barang = mysqli_query($koneksi, "SELECT * FROM barang");
            while($b = mysqli_fetch_array($q_barang)){
              echo "<option value='$b[id_barang]'>$b[nama_barang] (Stok: $b[stok])</option>";
            }
            ?>
          </select>
        </div>
        <div class="mb-3">
          <label>Jumlah</label>
          <input type="number" name="jumlah" class="form-control" required>
        </div>
        <button type="submit" name="simpan" class="btn btn-tosca">Simpan</button>
        <a href="../index.php" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>
</body>
</html>
