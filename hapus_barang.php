<?php include "../koneksi.php"; ?>
<?php
$id_barang = $_GET['id'];
$hapus = mysqli_query($koneksi, "DELETE FROM barang WHERE id_barang='$id_barang'");

if($hapus){
    echo "<script>alert('Data barang berhasil dihapus!'); window.location='../index.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data barang!'); window.location='../index.php';</script>";
}
?>
