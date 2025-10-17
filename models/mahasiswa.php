<?php
class Mahasiswa {
    private $conn;
    private $table = "mahasiswa";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Ambil semua data mahasiswa beserta nama jurusan
    public function getAll() {
        $query = "SELECT m.*, j.nama AS jurusan_nama 
                  FROM $this->table m 
                  JOIN jurusan j ON m.jurusan_id = j.id 
                  WHERE m.deleted_at IS NULL 
                  ORDER BY m.id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Ambil semua jurusan (untuk dropdown)
    public function getJurusan() {
        $query = "SELECT * FROM jurusan WHERE deleted_at IS NULL";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Tambah mahasiswa
    public function create($nama, $jurusan_id, $umur) {
        $query = "INSERT INTO $this->table (nama, jurusan_id, umur) 
                  VALUES (:nama, :jurusan_id, :umur)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nama', $nama);
        $stmt->bindParam(':jurusan_id', $jurusan_id);
        $stmt->bindParam(':umur', $umur);
        return $stmt->execute();
    }

    // Ambil mahasiswa berdasarkan ID
    public function getById($id) {
        $query = "SELECT * FROM $this->table WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update data mahasiswa
    public function update($id, $nama, $jurusan_id, $umur) {
        $query = "UPDATE $this->table 
                  SET nama = :nama, jurusan_id = :jurusan_id, umur = :umur 
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nama', $nama);
        $stmt->bindParam(':jurusan_id', $jurusan_id);
        $stmt->bindParam(':umur', $umur);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    // Soft delete
    public function delete($id) {
        $query = "UPDATE $this->table SET deleted_at = NOW() WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>
