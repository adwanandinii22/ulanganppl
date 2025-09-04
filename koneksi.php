<?php
$server = "localhost";
$user = "root";
$password = "";
$database = "ppl";

$koneksi = mysqli_connect($server,$user,$password,$database);

if($koneksi) {
    echo "berhasil";
}else {
    echo "gagal";
}
?>