<?php 

// Silakan lihat komentar di file data-edit.php untuk penjelasan kode ini, karena struktur dan logikanya serupa.
include_once 'config/class-master.php';
$master = new MasterData();
$dataDestinasi = $master->getUpdateDestinasi($_GET['id']);
if(isset($_GET['status'])){
    if($_GET['status'] == 'failed'){
        echo "<script>alert('Gagal mengubah data Destinasi. Silakan coba lagi.');</script>";
    }
}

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
                <h3 class="mb-0">Edit Destinasi Utama</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Destinasi</li>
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
                        <h3 class="card-title">Formulir Edit Destinasi</h3>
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
                    
                    <form action="proses/proses-destinasi.php?aksi=updateDestinasi" method="POST" enctype="multipart/form-data">
                        <div class="card-body">
                            
                       <input type="hidden" name="id_destinasi" value="<?php echo $dataDestinasi['id_destinasi']; ?>">
                            
                            <div class="mb-3">
                            <label for="nama_destinasi" class="form-label">Nama Destinasi</label>
                         <input type="text" class="form-control" id="nama_destinasi" name="nama_destinasi" placeholder="Masukkan Nama Destinasi, contoh: Pulau Dewata Bali" 
                             value="<?php echo $dataDestinasi['nama_destinasi']; ?>" required> 
                        </div>
                                                   
                    <div class="mb-3">
                     <label for="deskripsi" class="form-label">Deskripsi</label>
                     <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" placeholder="Masukkan deskripsi singkat tentang destinasi"><?php echo $dataDestinasi['deskripsi']; ?></textarea>
                    </div>
                            
                        <div class="card-footer">
                            <button type="button" class="btn btn-danger me-2 float-start" onclick="window.location.href='master-destinasi-list.php'">Batal</button>
                            <button type="submit" class="btn btn-warning float-end">Update Destinasi</button>
                        </div>
                    </form>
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