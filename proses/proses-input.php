<?php

// Memasukkan file class-paket.php untuk mengakses class Paket
include '../config/class-paket.php';
// Membuat objek dari class Paket
$paket = new Paket();
// Mengambil data paket dari form input menggunakan metode POST dan menyimpannya dalam array
// Field Paket Tur (sesuai urutan dan nama field di method inputPaket pada class Paket):
    $dataPaket = [
        'nama_paket'     => $_POST['nama_paket'] ?? '', 
        'deskripsi'      => $_POST['deskripsi'] ?? '',
        'id_destinasi'   => $_POST['id_destinasi'] ?? 0, 
        'durasi'         => $_POST['durasi'] ?? '',
        'harga'          => $_POST['harga'] ?? 0,
        'fasilitas'      => $_POST['fasilitas'] ?? '',
        'jadwal'         => $_POST['jadwal'] ?? '',
        'id_kategori'    => $_POST['id_kategori'] ?? 0,
        'kuota'          => $_POST['kuota'] ?? 0
    ];
// Memanggil method inputPaket untuk memasukkan data paket dengan parameter array $dataPaket
$input = $paket->inputPaket($dataPaket);
// Mengecek apakah proses input berhasil atau tidak - true/false
if($input){
    // Jika berhasil, redirect ke halaman data-list.php dengan status inputsuccess
    header("Location: ../data-list.php?status=inputsuccess");
} else {
    // Jika gagal, redirect ke halaman data-input.php dengan status failed
    header("Location: ../data-input-paket.php?status=failed");
}

?>