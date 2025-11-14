<?php 

include_once 'config/class-master.php';
include_once 'config/class-paket.php';
$master = new MasterData();
$paket = new Paket();
// Mengambil daftar destinasi, kategori, dan status paket
$destinasiList = $master->getAllDestinasi();
// Mengambil daftar kategori
$kategoriList = $master->getKategori();
// Mengambil data paket yang akan diedit berdasarkan id dari parameter GET
$dataPaket = $paket->getUpdatePaket($_GET['id']);
if(isset($_GET['status'])){
    if($_GET['status'] == 'failed'){
        echo "<script>alert('Gagal mengubah data paket. Silakan coba lagi.');</script>";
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
                <h3 class="mb-0">Edit Paket Tur</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Data</li>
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
                        <h3 class="card-title">Formulir Edit Paket Tur</h3>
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
                    <form action="proses/proses-edit.php" method="POST" enctype="multipart/form-data">
                        <div class="card-body">
                            <input type="hidden" name="id_paket" value="<?php echo $dataPaket['id_paket']; ?>">
                            
                            <div class="mb-3">
                                <label for="nama_paket" class="form-label">Nama Paket Tur</label>
                                <input type="text" class="form-control" id="nama_paket" name="nama_paket" placeholder="Masukkan Nama Paket Tur" value="<?php echo $dataPaket['nama_paket']; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="id_kategori" class="form-label">Kategori Tur</label>
                                <select class="form-select" id="id_kategori" name="id_kategori" required>
                                    <option value="" disabled>Pilih Kategori Tur</option>
                                    <?php 
                                    // Iterasi daftar kategori dan menandai yang sesuai
                                    foreach ($kategoriList as $kategori){
                                        $selectedKategori = ($dataPaket['id_kategori'] == $kategori['id']) ? 'selected' : '';
                                        echo '<option value="'.$kategori['id'].'" '.$selectedKategori.'>'.$kategori['nama'].'</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="id_destinasi" class="form-label">Destinasi Utama</label>
                                <select class="form-select" id="id_destinasi" name="id_destinasi" required>
                                    <option value="" disabled>Pilih Destinasi Utama</option>
                                    <?php
                                    // Iterasi daftar destinasi dan menandai yang sesuai
                                    foreach ($destinasiList as $destinasi){
                                        $selectedDestinasi = ($dataPaket['id_destinasi'] == $destinasi['id_destinasi']) ? 'selected' : '';
                                        echo '<option value="'.$destinasi['id_destinasi'].'" '.$selectedDestinasi.'>'.$destinasi['nama_destinasi'].'</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="durasi" class="form-label">Durasi</label>
                                    <input type="text" class="form-control" id="durasi" name="durasi" placeholder="Contoh: 3 Hari 2 Malam" value="<?php echo $dataPaket['durasi']; ?>" required>
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label for="harga" class="form-label">Harga (Rp)</label>
                                    <input type="number" class="form-control" id="harga" name="harga" placeholder="Contoh: 1500000" min="0" value="<?php echo $dataPaket['harga']; ?>" required>
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label for="kuota" class="form-label">Kuota</label>
                                    <input type="number" class="form-control" id="kuota" name="kuota" placeholder="Jumlah Kuota Maksimal" min="1" value="<?php echo $dataPaket['kuota']; ?>" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="jadwal" class="form-label">Tanggal Keberangkatan</label>
                                <input type="date" class="form-control" id="jadwal" name="jadwal" value="<?php echo $dataPaket['jadwal']; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="fasilitas" class="form-label">Fasilitas</label>
                                <textarea class="form-control" id="fasilitas" name="fasilitas" rows="3" placeholder="Masukkan daftar fasilitas"><?php echo $dataPaket['fasilitas']; ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi Paket Tur</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5" placeholder="Masukkan deskripsi rinci paket tur dan itinerary" required><?php echo $dataPaket['deskripsi']; ?></textarea>
                            </div>
                            
                            
                        </div>
                        <div class="card-footer">
                            <button type="button" class="btn btn-danger me-2 float-start" onclick="window.location.href='data-list.php'">Batal</button>
                            <button type="submit" class="btn btn-warning float-end">Update Data</button>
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