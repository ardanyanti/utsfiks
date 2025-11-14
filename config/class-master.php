<?php

// Memasukkan file konfigurasi database
include_once 'db-config.php';

class MasterData extends Database {



    // Method untuk mendapatkan daftar Paket Destinasi

    public function getAllDestinasi(){
        $query = "SELECT id_destinasi, nama_destinasi,deskripsi FROM tb_destinasi ORDER BY nama_destinasi ASC";
        $result = $this->conn->query($query);
        $destinasi = [];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                // Mengembalikan seluruh field yang diambil
                $destinasi[] = $row; 
            }
        }
        return $destinasi;
    }

    //  Method untuk mendapatkan daftar Kategori  
    public function getKategori(){
        $query = "SELECT id_kategori, nama_kategori FROM tb_kategori ORDER BY nama_kategori ASC";
        $result = $this->conn->query($query);
        $kategori = [];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $kategori[] = [
                    'id' => $row['id_kategori'], 
                    'nama' => $row['nama_kategori']
                ];
            }
        }
        return $kategori;
    }


    //  Method untuk input data Destinasi 
    public function inputDestinasi($data){
        // Mengambil semua field dari array data
        $namaDestinasi = $data['nama_destinasi'];
        $deskripsi = $data['deskripsi'];
        
        // id_destinasi dihilangkan karena diasumsikan AUTO_INCREMENT
        $query = "INSERT INTO tb_destinasi (nama_destinasi, deskripsi) VALUES (?, ?)";
        $stmt = $this->conn->prepare($query);
        
        if(!$stmt){
            return false;
        }
        
        $stmt->bind_param("ss", $namaDestinasi, $deskripsi);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Method untuk mendapatkan data Destinasi lengkap berdasarkan ID (untuk Edit)
    public function getUpdateDestinasi($id){
        // Mengambil SEMUA field yang diperlukan untuk formulir edit
        $query = "SELECT id_destinasi, nama_destinasi, deskripsi FROM tb_destinasi WHERE id_destinasi = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $destinasi = null;
        if($result->num_rows > 0){
            $destinasi = $result->fetch_assoc(); 
        }
        $stmt->close();
        return $destinasi;
    }

    //  Method untuk mengedit (update) data Destinasi 
    public function updateDestinasi($data){
        // Mengambil semua field dari array data
        $idDestinasi = $data['id_destinasi'];
        $namaDestinasi = $data['nama_destinasi'];
        $deskripsi = $data['deskripsi'];
        
        // Query UPDATE: Mengupdate semua field
        $query = "UPDATE tb_destinasi SET nama_destinasi = ?, deskripsi = ? WHERE id_destinasi = ?";
        $stmt = $this->conn->prepare($query);
        
        if(!$stmt){
            return false;
        }
        
        $stmt->bind_param("ssi", $namaDestinasi, $deskripsi, $idDestinasi);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    //  Method untuk menghapus data Destinasi 
    public function deleteDestinasi($id){
        $query = "DELETE FROM tb_destinasi WHERE id_destinasi = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

        // Method untuk input data Kategori
        public function inputKategori($data){
            $namaKategori = $data['nama'];
            $query = "INSERT INTO tb_kategori(nama_kategori) VALUES (?)";
            $stmt = $this->conn->prepare($query);
            if(!$stmt){
                return false;
            }
            $stmt->bind_param("s", $namaKategori);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        // Method untuk mendapatkan data Kategori berdasarkan id
        public function getUpdateKategori($id){
            $query = "SELECT * FROM tb_kategori WHERE id_kategori = ?";
            $stmt = $this->conn->prepare($query);
            if(!$stmt){
                return false;
            }
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $kategori = null;
            if($result->num_rows > 0){
                $row = $result->fetch_assoc();
                $kategori = [
                    'id' => $row['id_kategori'],
                    'nama' => $row['nama_kategori']
                ];
            }
            $stmt->close();
            return $kategori;
        }

        // Method untuk mengedit data Kategori
        public function updatekategori($data){
            $idKategori = $data['id'];
            $namaKategori = $data['nama'];
            $query = "UPDATE tb_Kategori SET nama_kategori = ? WHERE id_kategori = ?";
            $stmt = $this->conn->prepare($query);
            if(!$stmt){
                return false;
            }
            $stmt->bind_param("si", $namaKategori, $idKategori);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        // Method untuk menghapus data Kategori
        public function deleteKategori($id){
            $query = "DELETE FROM tb_kategori WHERE id_kategori = ?";
            $stmt = $this->conn->prepare($query);
            if(!$stmt){
                return false;
            }
            $stmt->bind_param("i", $id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

    }

?>