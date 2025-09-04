<?php include "../koneksi.php"; ?>
<?php
$id_pembelian = $_GET['id'];
$hapus = mysqli_query($koneksi, "DELETE FROM pembelian WHERE id_pembelian='$id_pembelian'");

if($hapus){
    echo "<script>alert('Data pembelian berhasil dihapus!'); window.location='../index.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data pembelian!'); window.location='../index.php';</script>";
}
?>
