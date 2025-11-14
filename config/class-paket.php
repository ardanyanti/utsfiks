<?php 

// Memasukkan file konfigurasi database
include_once 'db-config.php';

// Asumsi class Database sudah didefinisikan sebelumnya dan menyediakan $this->conn
class Paket extends Database {

    public function inputPaket($data){
        // Mengambil data dari parameter $data sesuai dengan kolom tb_paket
        $nama_paket     = $data['nama_paket'];
        $deskripsi      = $data['deskripsi'];
        $id_destinasi   = $data['id_destinasi']; // ID dari tabel tb_destinasi
        $durasi         = $data['durasi'];
        $harga          = $data['harga'];
        $fasilitas      = $data['fasilitas'];
        $jadwal         = $data['jadwal'];
        $id_kategori    = $data['id_kategori']; // ID dari tabel tb_kategori_tur
        $kuota          = $data['kuota'];


        // Menyiapkan query SQL untuk insert data menggunakan prepared statement
        // Kolom di tb_paket: nama_paket, deskripsi, id_destinasi, durasi, harga, fasilitas, jadwal, id_kategori, kuota
        $query = "INSERT INTO tb_paket (nama_paket, deskripsi, id_destinasi, durasi, harga, fasilitas, jadwal, id_kategori, kuota) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        
        if(!$stmt){
            return false;
        }  
        $stmt->bind_param("ssissssii", $nama_paket, $deskripsi, $id_destinasi, $durasi, $harga, $fasilitas, $jadwal, $id_kategori, $kuota);
        $result = $stmt->execute();
        $stmt->close();
        
        return $result;
    }

   public function getAllPaket(){
    // Menyiapkan query SQL untuk mengambil data paket tur beserta nama kategori dan destinasi
    $query = "SELECT 
                p.id_paket, p.nama_paket, p.deskripsi, p.durasi, p.harga, p.fasilitas, p.jadwal, p.kuota,
                d.nama_destinasi, 
                k.nama_kategori
            FROM tb_paket p
            JOIN tb_destinasi d ON p.id_destinasi = d.id_destinasi
            JOIN tb_kategori k ON p.id_kategori = k.id_kategori"; // <-- Ditutup disini

    $result = $this->conn->query($query);
    $paket = [];
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $paket[] = [
                'id_paket'       => $row['id_paket'],
                'nama_paket'     => $row['nama_paket'],
                'deskripsi'      => $row['deskripsi'],
                'nama_destinasi' => $row['nama_destinasi'], // Hasil JOIN
                'nama_kategori'  => $row['nama_kategori'],  // Hasil JOIN
                'durasi'         => $row['durasi'],
                'harga'          => $row['harga'],
                'fasilitas'      => $row['fasilitas'],
                'jadwal'         => $row['jadwal'],
                'kuota'          => $row['kuota']
            ];
        }
    }

    return $paket;
}


    public function getUpdatePaket($id){
        // Mengambil SEMUA data paket, termasuk foreign key (ID), untuk diisi di form edit
        $query = "SELECT * FROM tb_paket WHERE id_paket = ?";
        $stmt = $this->conn->prepare($query);
        
        if(!$stmt){
            return false;
        }
        
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = false;
        
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            // Mengembalikan semua field mentah, termasuk ID destinasi dan kategori
            $data = [
                'id_paket'       => $row['id_paket'],
                'nama_paket'     => $row['nama_paket'],
                'deskripsi'      => $row['deskripsi'],
                'id_destinasi'   => $row['id_destinasi'],
                'durasi'         => $row['durasi'],
                'harga'          => $row['harga'],
                'fasilitas'      => $row['fasilitas'],
                'jadwal'         => $row['jadwal'],
                'id_kategori'    => $row['id_kategori'],
                'kuota'          => $row['kuota']
            ];
        }
        $stmt->close();
        
        return $data;
    }

    public function editPaket($data){
        // Mengambil data dari parameter $data
        $id             = $data['id_paket'];
        $nama_paket     = $data['nama_paket'];
        $deskripsi      = $data['deskripsi'];
        $id_destinasi   = $data['id_destinasi'];
        $durasi         = $data['durasi'];
        $harga          = $data['harga'];
        $fasilitas      = $data['fasilitas'];
        $jadwal         = $data['jadwal'];
        $id_kategori    = $data['id_kategori'];
        $kuota          = $data['kuota'];

        
        // Menyiapkan query SQL untuk update data menggunakan prepared statement
        $query = "UPDATE tb_paket SET 
                    nama_paket = ?, deskripsi = ?, id_destinasi = ?, durasi = ?, harga = ?, 
                    fasilitas = ?, jadwal = ?, id_kategori = ?, kuota = ?
                  WHERE id_paket = ?";
        $stmt = $this->conn->prepare($query);
        
        if(!$stmt){
            return false;
        }
        
        // Memasukkan parameter ke statement. 
        $stmt->bind_param("ssisssiiii", $nama_paket, $deskripsi, $id_destinasi, $durasi, $harga, $fasilitas, $jadwal, $id_kategori, $kuota,  $id);
        $result = $stmt->execute();
        $stmt->close();
        
        return $result;
    }

    public function deletePaket($id){
        // Menyiapkan query SQL untuk delete data menggunakan prepared statement
        $query = "DELETE FROM tb_paket WHERE id_paket = ?";
        $stmt = $this->conn->prepare($query);
        
        if(!$stmt){
            return false;
        }
        
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        
        return $result;
    }


    public function searchPaket($kataKunci){
        $likeQuery = "%".$kataKunci."%";
        
        // Menyiapkan query SQL untuk pencarian data paket (berdasarkan nama paket/destinasi)
        // Perlu JOIN lagi untuk menampilkan nama destinasi dan kategori
        $query = "SELECT p.id_paket, p.nama_paket, p.deskripsi, p.durasi, p.harga, p.fasilitas, p.jadwal, p.kuota,
                    d.nama_destinasi,k.nama_kategori
                    FROM tb_paket p
                    JOIN tb_destinasi d ON p.id_destinasi = d.id_destinasi
                    JOIN tb_kategori k ON p.id_kategori = k.id_kategori
                    WHERE p.nama_paket LIKE ? OR d.nama_destinasi LIKE ? OR k.nama_kategori LIKE ?";
                     // Mencari berdasarkan 3 field

        $stmt = $this->conn->prepare($query);
        
        if(!$stmt){
            return [];
        }
        
        // Memasukkan parameter ke statement (3 kali untuk 3 LIKE)
        $stmt->bind_param("sss", $likeQuery, $likeQuery, $likeQuery);
        $stmt->execute();
        $result = $stmt->get_result();
        $paket = [];
        
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()) {
                $paket[] = [
                    'id_paket'       => $row['id_paket'],
                    'nama_paket'     => $row['nama_paket'],
                    'deskripsi'      => $row['deskripsi'],
                    'nama_destinasi' => $row['nama_destinasi'],
                    'nama_kategori'  => $row['nama_kategori'],
                    'durasi'         => $row['durasi'],
                    'harga'          => $row['harga'],
                    'fasilitas'      => $row['fasilitas'],
                    'jadwal'         => $row['jadwal'],
                    'kuota'          => $row['kuota']
                ];
            }
        }
        $stmt->close();
        
        return $paket;
    }
}
?>