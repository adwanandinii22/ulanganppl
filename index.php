<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard PPL</title>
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
  <h2 class="mb-4">Dashboard Penjualan</h2>

  <!-- ===================== TABEL BARANG ===================== -->
  <div class="card">
    <div class="card-header">Data Barang</div>
    <div class="card-body">
      <a href="barang/tambah_barang.php" class="btn btn-tosca btn-sm mb-2">+ Tambah Barang</a>
      <table class="table table-bordered table-striped">
        <tr class="table-success">
          <th>ID</th><th>Nama Barang</th><th>Harga</th><th>Stok</th><th>Aksi</th>
        </tr>
        <?php
        $q_barang = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY id_barang DESC");
        while($b = mysqli_fetch_array($q_barang)){
        ?>
        <tr>
          <td><?= $b['id_barang']; ?></td>
          <td><?= $b['nama_barang']; ?></td>
          <td><?= $b['harga']; ?></td>
          <td><?= $b['stok']; ?></td>
          <td>
            <a href="barang/edit_barang.php?id=<?= $b['id_barang']; ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="barang/hapus_barang.php?id=<?= $b['id_barang']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus barang ini?')">Hapus</a>
          </td>
        </tr>
        <?php } ?>
      </table>
    </div>
  </div>

  <!-- ===================== TABEL PEMBELI ===================== -->
  <div class="card">
    <div class="card-header">Data Pembeli</div>
    <div class="card-body">
      <a href="pembeli/tambah_pembeli.php" class="btn btn-tosca btn-sm mb-2">+ Tambah Pembeli</a>
      <table class="table table-bordered table-striped">
        <tr class="table-success">
          <th>ID</th><th>Nama Pembeli</th><th>No HP</th><th>Alamat</th><th>Aksi</th>
        </tr>
        <?php
        $q_pembeli = mysqli_query($koneksi, "SELECT * FROM pembeli ORDER BY id_pembeli DESC");
        while($p = mysqli_fetch_array($q_pembeli)){
        ?>
        <tr>
          <td><?= $p['id_pembeli']; ?></td>
          <td><?= $p['nama_pembeli']; ?></td>
          <td><?= $p['no_hp']; ?></td>
          <td><?= $p['alamat']; ?></td>
          <td>
            <a href="pembeli/edit_pembeli.php?id=<?= $p['id_pembeli']; ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="pembeli/hapus_pembeli.php?id=<?= $p['id_pembeli']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus pembeli ini?')">Hapus</a>
          </td>
        </tr>
        <?php } ?>
      </table>
    </div>
  </div>

  <!-- ===================== TABEL PEMBELIAN ===================== -->
  <div class="card">
    <div class="card-header">Data Pembelian</div>
    <div class="card-body">
      <a href="pembelian/tambah_pembelian.php" class="btn btn-tosca btn-sm mb-2">+ Tambah Pembelian</a>
      <table class="table table-bordered table-striped">
        <tr class="table-success">
          <th>ID</th><th>Pembeli</th><th>Barang</th><th>Jumlah</th><th>Total Harga</th><th>Tanggal</th><th>Aksi</th>
        </tr>
        <?php
        $q_pembelian = mysqli_query($koneksi, "SELECT pembelian.*, pembeli.nama_pembeli, barang.nama_barang 
                                              FROM pembelian
                                              JOIN pembeli ON pembelian.id_pembeli=pembeli.id_pembeli
                                              JOIN barang ON pembelian.id_barang=barang.id_barang
                                              ORDER BY pembelian.id_pembelian DESC");
        while($pb = mysqli_fetch_array($q_pembelian)){
        ?>
        <tr>
          <td><?= $pb['id_pembelian']; ?></td>
          <td><?= $pb['nama_pembeli']; ?></td>
          <td><?= $pb['nama_barang']; ?></td>
          <td><?= $pb['jumlah']; ?></td>
          <td><?= $pb['total_harga']; ?></td>
          <td><?= $pb['tgl_pembelian']; ?></td>
          <td>
            <a href="pembelian/edit_pembelian.php?id=<?= $pb['id_pembelian']; ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="pembelian/hapus_pembelian.php?id=<?= $pb['id_pembelian']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus pembelian ini?')">Hapus</a>
          </td>
        </tr>
        <?php } ?>
      </table>
    </div>
  </div>
</div>
</body>
</html>
