<?php
class Jurusan {
    private $conn;
    private $table = "jurusan";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Ambil semua data jurusan (yang belum dihapus)
    public function getAll() {
        $query = "SELECT * FROM $this->table WHERE deleted_at IS NULL ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Tambah jurusan baru
    public function create($nama) {
        $query = "INSERT INTO $this->table (nama) VALUES (:nama)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nama', $nama);
        return $stmt->execute();
    }

    // Ambil satu jurusan berdasarkan ID
    public function getById($id) {
        $query = "SELECT * FROM $this->table WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update jurusan
    public function update($id, $nama) {
        $query = "UPDATE $this->table SET nama = :nama WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nama', $nama);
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
