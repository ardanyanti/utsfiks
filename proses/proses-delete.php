<?php

// Memasukkan file class-paket.php untuk mengakses class Paket
include_once '../config/class-paket.php';
// Membuat objek dari class Paket
$paket = new Paket();
// Mengambil id paket dari parameter GET
$id = $_GET['id'];
// Memanggil method deletePaket untuk menghapus data paket berdasarkan id
$delete = $paket->deletePaket($id);
// Mengecek apakah proses delete berhasil atau tidak - true/false
if($delete){
    // Jika berhasil, redirect ke halaman data-list.php dengan status deletesuccess
    header("Location: ../data-list.php?status=deletesuccess");
} else {
    // Jika gagal, redirect ke halaman data-list.php dengan status deletefailed
    header("Location: ../data-list.php?status=deletefailed");
}

?>
