<?php

// Memasukkan file class-master.php
include '../config/class-master.php'; 

$master = new MasterData();

// Pastikan skrip hanya dijalankan jika ada aksi yang diminta
$aksi = $_GET['aksi'] ?? '';

if ($aksi == 'inputdestinasi') { 

         $dataDestinasi = [
         'nama_destinasi' => $_POST['nama_destinasi'] ?? '',
         'deskripsi' => $_POST['deskripsi'] ?? ''
     ];

    
    $input = $master->inputDestinasi($dataDestinasi);
    if($input){
        header("Location: ../master-destinasi-list.php?status=inputsuccess");
    } else {
        header("Location: ../master-destinasi-input.php?status=failed");
    }

} elseif ($aksi == 'updateDestinasi') {
    
    $dataDestinasi = [
        'id_destinasi'   => $_POST['id_destinasi'], 
        'nama_destinasi' => $_POST['nama_destinasi'] ?? '',
        'deskripsi'      => $_POST['deskripsi'] ?? ''
    ];
    
    $update = $master->updateDestinasi($dataDestinasi);
    if($update){
        // REDIRECT KE DESTINASI
        header("Location: ../master-destinasi-list.php?status=editsuccess");
    } else {
        // REDIRECT KE DESTINASI
        header("Location: ../master-destinasi-edit.php?id=" . $dataDestinasi['id_destinasi'] . "&status=failed");
    }
    
} elseif ($aksi == 'deletedestinasi') {
    $id = $_GET['id'];
    $delete = $master->deleteDestinasi($id);
    if($delete){
        // REDIRECT KE DESTINASI
        header("Location: ../master-destinasi-list.php?status=deletesuccess");
    } else {
        // REDIRECT KE DESTINASI
        header("Location: ../master-destinasi-list.php?status=deletefailed");
    }
} else {
    // Jika diakses tanpa aksi yang valid
    header("Location: ../index.php");
}

?>