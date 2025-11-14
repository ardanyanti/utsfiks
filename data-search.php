<?php

include_once 'config/class-paket.php';
$paket = new Paket();
$kataKunci = '';
$cariPaket = [];
// Mengecek apakah parameter GET 'search' ada
if(isset($_GET['search'])){
	// Mengambil kata kunci pencarian dari parameter GET 'search'
	$kataKunci = $_GET['search'];
	// Memanggil method searchMahasiswa untuk mencari data mahasiswa berdasarkan kata kunci dan menyimpan hasil dalam variabel $cariMahasiswa
	$cariPaket = $paket->searchPaket($kataKunci);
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

				<?php

if (isset($_GET['search'])) {
    $kataKunci = htmlspecialchars(trim($_GET['search']));
    // Panggil fungsi pencarian dari class Paket
    // $cariPaket = $paketData->searchPaket($kataKunci); 


}
?>

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Cari Paket Tur</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Cari Paket Tur</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Pencarian Paket Tur</h3>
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
                    <div class="card-body">
                        <form action="data-search.php" method="GET">
                            <div class="mb-3">
                                <label for="search" class="form-label">Masukkan Nama Paket, Destinasi, atau Kategori</label>
                                <input type="text" class="form-control" id="search" name="search" placeholder="Cari berdasarkan Nama Paket, Destinasi, atau Kategori" value="<?php echo $kataKunci; ?>" required>
                            </div>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-search-heart-fill"></i> Cari</button>
                        </form>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Hasil Pencarian</h3>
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
                        <?php
                        // Cek apakah form pencarian sudah disubmit
                        if(isset($_GET['search'])){
                            // Cek apakah ada data paket yang ditemukan
                            if(count($cariPaket) > 0){
                                echo '<table class="table table-striped" role="table">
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
                                    <tbody>';
                                    
                                    foreach ($cariPaket as $index => $paket){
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
                                        $deskripsiRingkas = substr($paket['deskripsi'], 0, 40); 
                                        if (strlen($paket['deskripsi']) > 40) {
                                            $deskripsiRingkas .= '...';
                                        }

                                        // Potong Fasilitas untuk tampilan ringkas
                                        $fasilitasRingkas = substr($paket['fasilitas'], 0, 40);
                                        if (strlen($paket['fasilitas']) > 40) {
                                            $fasilitasRingkas .= '...';
                                        }

                                        // Menampilkan baris data paket dalam tabel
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
                                    
                                echo '</tbody>
                                </table>';
                            } else {
                                // Menampilkan pesan jika tidak ada data paket yang ditemukan
                                echo '<div class="alert alert-warning" role="alert">
                                        <i class="bi bi-exclamation-triangle-fill"></i> Tidak ditemukan data paket tur yang sesuai dengan kata kunci "<strong>'.htmlspecialchars($kataKunci).'</strong>".
                                    </div>';
                            }
                        } else {
                            // Menampilkan pesan jika form pencarian belum disubmit
                            echo '<div class="alert alert-info" role="alert">
                                    <i class="bi bi-info-circle-fill"></i> Silakan masukkan kata kunci pencarian di atas untuk mencari data paket tur.
                                </div>';
                        }
                        ?>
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