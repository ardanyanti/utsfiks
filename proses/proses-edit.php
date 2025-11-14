<?php

// Memasukkan file class-paket.php untuk mengakses class Paket
include_once '../config/class-paket.php';
// Membuat objek dari class Mahasiswa
$paket = new Paket();
// Mengambil data paket dari form edit menggunakan metode POST dan menyimpannya dalam array
$dataPaket = [
        'nama_paket'     => $_POST['nama_paket'],
        'deskripsi'      => $_POST['deskripsi'],
        'id_destinasi'   => $_POST['id_destinasi'],
        'durasi'         => $_POST['durasi'],
        'harga'          => $_POST['harga'],
        'fasilitas'      => $_POST['fasilitas'],
        'jadwal'         => $_POST['jadwal'],
        'id_kategori'    => $_POST['id_kategori'],
        'kuota'          => $_POST['kuota']
    ];
// Memanggil method editPaket untuk mengupdate data Paketdengan parameter array $dataPaket
$edit = $paket->editPaket($dataPaket);
// Mengecek apakah proses edit berhasil atau tidak - true/false
if($edit){
    // Jika berhasil, redirect ke halaman data-list.php dengan status editsuccess
    header("Location: ../data-list.php?status=editsuccess");
} else {
    // Jika gagal, redirect ke halaman data-edit.php dengan status failed dan membawa id paket
    header("Location: ../data-edit.php?id=".$dataPaket['id']."&status=failed");
}

?>