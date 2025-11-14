<?php 

include_once 'config/class-master.php';
$master = new MasterData();
// Mengambil daftar destinasi dan kategori tur
$destinasiList = $master->getAllDestinasi();
// Mengambil daftar kategori
$kategoriList = $master->getKategori();
// Menampilkan alert berdasarkan status yang diterima melalui parameter GET
if(isset($_GET['status'])){
    // Mengecek nilai parameter GET 'status' dan menampilkan alert yang sesuai menggunakan JavaScript
    if($_GET['status'] == 'failed'){
        echo "<script>alert('Gagal menambahkan data kategori. Silakan coba lagi.');</script>";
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
								<h3 class="mb-0">Input Paket Tur</h3>
							</div>
							<div class="col-sm-6">
								<ol class="breadcrumb float-sm-end">
									<li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
									<li class="breadcrumb-item active" aria-current="page">Input Data</li>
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
                        <h3 class="card-title">Formulir Paket Tur</h3>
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
                     <form action="proses/proses-input.php" method="POST">
                        <div class="card-body">
                            
                            <div class="mb-3">
                                <label for="nama_paket" class="form-label">Nama Paket Tur</label>
                                <input type="text" class="form-control" id="nama_paket" name="nama_paket" placeholder="Masukkan Nama Paket Tur" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="id_kategori" class="form-label">Kategori Tur</label>
                                <select class="form-select" id="id_kategori" name="id_kategori" required>
                                    <option value="" selected disabled>Pilih Kategori Tur</option>
                                    <?php 
                                    // Menggunakan $kategoriList yang diasumsikan berisi data dari tb_kategori_tur
                                    // ID: id_kategori_tur, Nama: nama_kategori
                                    foreach ($kategoriList as $kategori){
                                        echo '<option value="'.$kategori['id'].'">'.$kategori['nama'].'</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="id_destinasi" class="form-label">Destinasi Utama</label>
                                <select class="form-select" id="id_destinasi" name="id_destinasi" required>
                                    <option value="" selected disabled>Pilih Destinasi Utama</option>
                                    <?php
                                    // Menggunakan $destinasiList yang diasumsikan berisi data dari tb_destinasi
                                    // ID: id_destinasi, Nama: nama_destinasi
                                    foreach ($destinasiList as $destinasi){
                                        echo '<option value="'.$destinasi['id_destinasi'].'">'.$destinasi['nama_destinasi'].'</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="durasi" class="form-label">Durasi</label>
                                    <input type="text" class="form-control" id="durasi" name="durasi" placeholder="Contoh: 3 Hari 2 Malam" required>
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label for="harga" class="form-label">Harga (Rp)</label>
                                    <input type="number" class="form-control" id="harga" name="harga" placeholder="Contoh: 1500000" min="0" required>
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label for="kuota" class="form-label">Kuota</label>
                                    <input type="number" class="form-control" id="kuota" name="kuota" placeholder="Jumlah Kuota Maksimal" min="1" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="jadwal" class="form-label">Tanggal Keberangkatan</label>
                                <input type="date" class="form-control" id="jadwal" name="jadwal" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="fasilitas" class="form-label">Fasilitas</label>
                                <textarea class="form-control" id="fasilitas" name="fasilitas" rows="3" placeholder="Masukkan daftar fasilitas (pisahkan dengan koma atau baris baru)"></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi Paket Tur</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5" placeholder="Masukkan deskripsi rinci paket tur dan itinerary" required></textarea>
                            </div>

                            </div>
                        <div class="card-footer">
                            <button type="button" class="btn btn-danger me-2 float-start" onclick="window.location.href='data-list.php'">Batal</button>
                            <button type="reset" class="btn btn-secondary me-2 float-start">Reset</button>
                            <button type="submit" class="btn btn-primary float-end">Submit</button>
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