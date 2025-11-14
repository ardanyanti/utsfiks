<?php

include_once 'config/class-paket.php';
$paket = new Paket();
// Menampilkan alert berdasarkan status yang diterima melalui parameter GET
if(isset($_GET['status'])){
	// Mengecek nilai parameter GET 'status' dan menampilkan alert yang sesuai menggunakan JavaScript
	if($_GET['status'] == 'inputsuccess'){
		echo "<script>alert('Data Paket berhasil ditambahkan.');</script>";
	} else if($_GET['status'] == 'editsuccess'){
		echo "<script>alert('Data paket berhasil diubah.');</script>";
	} else if($_GET['status'] == 'deletesuccess'){
		echo "<script>alert('Data paketa berhasil dihapus.');</script>";
	} else if($_GET['status'] == 'deletefailed'){
		echo "<script>alert('Gagal menghapus data paket. Silakan coba lagi.');</script>";
	}
}
$dataPaket = $paket->getAllPaket();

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
								<h3 class="mb-0">Daftar Paket Tur</h3>
							</div>
							<div class="col-sm-6">
								<ol class="breadcrumb float-sm-end">
									<li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
									<li class="breadcrumb-item active" aria-current="page">Beranda</li>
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
                        <h3 class="card-title">Tabel Paket Tur</h3>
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
                                    <th>Nama Paket</th>
                                    <th>Destinasi</th>
                                    <th>Kategori</th>
                                    <th>Durasi</th>
                                    <th>Harga</th>
                                    <th>Kuota</th>
                                    <th>Jadwal</th>
                                    <th>Deskripsi</th> 
                                    <th>Fasilitas</th> 
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    // Asumsi variabel $dataPaket sudah dimuat, di-join, dan siap diulang (iterasi)
                                    
                                    if(count($dataPaket) == 0){
                                        // colspan diubah menjadi 12 (11 kolom data + 1 kolom Aksi)
                                        echo '<tr class="align-middle">
                                            <td colspan="12" class="text-center">Tidak ada data paket tur.</td>
                                        </tr>';
                                    } else {
                                        foreach ($dataPaket as $index => $paket){
                                            // Format Harga ke Rupiah
                                            $hargaFormatted = 'Rp ' . number_format($paket['harga'], 0, ',', '.');
                                            
                                            // Menampilkan badge Kuota
                                            $kuotaValue = $paket['kuota'];
                                            if($kuotaValue > 5) {
                                                $kuotaBadge = '<span class="badge bg-success">'.$kuotaValue.'</span>';
                                            } elseif($kuotaValue > 0) {
                                                $kuotaBadge = '<span class="badge bg-warning text-dark">'.$kuotaValue.'</span>';
                                            } else {
                                                $kuotaBadge = '<span class="badge bg-danger">Penuh</span>';
                                            }
                                            
                                            // Potong Deskripsi untuk tampilan ringkas
                                            $deskripsiRingkas = substr($paket['deskripsi'], 0, 40); // Dibatasi 40 karakter
                                            if (strlen($paket['deskripsi']) > 40) {
                                                $deskripsiRingkas .= '...';
                                            }

                                            // Potong Fasilitas untuk tampilan ringkas
                                            $fasilitasRingkas = substr($paket['fasilitas'], 0, 40); // Dibatasi 40 karakter
                                            if (strlen($paket['fasilitas']) > 40) {
                                                $fasilitasRingkas .= '...';
                                            }


                                            echo '<tr class="align-middle">
                                                <td>'.($index + 1).'</td>
                                                <td>'.$paket['nama_paket'].'</td>
                                                <td>'.$paket['nama_destinasi'].'</td>
                                                <td>'.$paket['nama_kategori'].'</td>
                                                <td>'.$paket['durasi'].'</td>
                                                <td>'.$hargaFormatted.'</td>
                                                <td class="text-center">'.$kuotaBadge.'</td>
                                                <td>'.$paket['jadwal'].'</td>
                                                <td>'.$deskripsiRingkas.'</td> 
                                                <td>'.$fasilitasRingkas.'</td> 
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-sm btn-warning me-1" onclick="window.location.href=\'data-edit.php?id='.$paket['id_paket'].'\'"><i class="bi bi-pencil-fill"></i> Edit</button>
                                                    <button type="button" class="btn btn-sm btn-danger" onclick="if(confirm(\'Yakin ingin menghapus paket tur '.$paket['nama_paket'].'?\')){window.location.href=\'proses/proses-delete.php?id='.$paket['id_paket'].'\'}"><i class="bi bi-trash-fill"></i> Hapus</button>
                                                </td>
                                            </tr>';
                                        }
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer">
                        <button type="button" class="btn btn-primary" onclick="window.location.href='data-input-paket.php'"><i class="bi bi-plus-lg"></i> Tambah Paket Tur</button>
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