<?php include "../koneksi.php"; ?>
<?php
$id_pembeli = $_GET['id'];
$hapus = mysqli_query($koneksi, "DELETE FROM pembeli WHERE id_pembeli='$id_pembeli'");

if($hapus){
    echo "<script>alert('Data pembeli berhasil dihapus!'); window.location='../index.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data pembeli!'); window.location='../index.php';</script>";
}
?>
