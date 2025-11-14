<?php

// Silakan lihat komentar di file data-list.php untuk penjelasan kode ini, karena struktur dan logikanya serupa.
include_once 'config/class-master.php';
        $master = new MasterData();
        if(isset($_GET['status'])){
        if($_GET['status'] == 'inputsuccess'){
        echo "<script>alert('Data destinasi berhasil ditambahkan.');</script>";
        } else if($_GET['status'] == 'editsuccess'){
        echo "<script>alert('Data destinasi berhasil diubah.');</script>";
        } else if($_GET['status'] == 'deletesuccess'){
            echo "<script>alert('Data destinasi berhasil dihapus.');</script>";
        } else if($_GET['status'] == 'deletefailed'){
        echo "<script>alert('Gagal menghapus data destinasi. Silakan coba lagi.');</script>";
        }
        }
            // Pastikan method getAllDestinasi() ada dan berfungsi di class MasterData
    $dataDestinasi = $master->getAllDestinasi();

?>
<!doctype html>
<html lang="en">
<head>
<?php include 'template/header.php'; ?>
        </head>

        <body class="layout-fixed fixed-header fixed-footer sidebar-expand-lg sidebar-open bg-body-tertiary">

        <div class="app-wrapper">

        <?php include 'template/navbar.php'; ?>

        <?php include 'template/sidebar.php'; ?>

        <main class="app-main">

                <div class="app-content-header">
                <div class="container-fluid">
                <div class="row">
                <div class="col-sm-6">
                <h3 class="mb-0">Data Destinasi</h3>
                    </div>
                    <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Master Destinasi</li>
                    </ol>
                </div>
                </div>
            </div>
            </div>

            <div class="app-content">
            <div class="container-fluid">
            <div class="row">
            <div class="col-12">
            <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Destinasi</h3>
                <div class="card-tools">
                <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse" title="Collapse">
                <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                </button>
            <button type="button" class="btn btn-tool" data-lte-toggle="card-remove" title="Remove">
            <i class="bi bi-x-lg"></i>
            </button>
            </div>
            </div>

            <div class="card-body p-0 table-responsive">
            <table class="table table-striped" role="table">
            <thead>
            <tr>
            <th>No</th>
            <th>Nama Destinasi</th>
            <th>Deskripsi Singkat</th>
            <th class="text-center">Aksi</th>
            </tr>
            </thead>
            <tbody>
            <?php
            if (count($dataDestinasi) == 0) {
                echo '<tr class="align-middle">
                        <td colspan="4" class="text-center">Tidak ada data destinasi.</td>
                        </tr>';
            } else {
                foreach ($dataDestinasi as $index => $destinasi) {
                    echo '<tr class="align-middle">
                            <td>' . ($index + 1) . '</td>
                            <td>' . $destinasi['nama_destinasi'] . '</td>
                            <td>' . $destinasi['deskripsi'] . '</td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-warning me-1" onclick="window.location.href=\'master-destinasi-edit.php?id=' . $destinasi['id_destinasi'] . '\'"><i class="bi bi-pencil-fill"></i> Edit</button>
                                <button type="button" class="btn btn-sm btn-danger" onclick="if(confirm(\'Yakin ingin menghapus destinasi ' . $destinasi['nama_destinasi'] . '?\')){window.location.href=\'proses/proses-destinasi.php?aksi=deletedestinasi&id=' . $destinasi['id_destinasi'] . '\'}"><i class="bi bi-trash-fill"></i> Hapus</button>
                            </td>
                                </tr>';
                                }
                            }
                            ?>
            </tbody>
            </table>
            </div>
            <div class="card-footer">
            <button type="button" class="btn btn-primary" onclick="window.location.href='master-destinasi-input.php'"><i class="bi bi-plus-lg"></i> Tambah Destinasi</button>
            </div>
            </div>
            </div>
            </div>
            </div>
            </div>

            </main>

            <?php include 'template/footer.php'; ?>

            </div>
            <?php include 'template/script.php'; ?>

            </body>
            </html>