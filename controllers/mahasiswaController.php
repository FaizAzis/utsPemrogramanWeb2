<?php
include_once 'config/database.php';
include_once 'models/mahasiswa.php';

class MahasiswaController {
    private $model;

    public function __construct($conn) {
        $this->model = new Mahasiswa($conn);
    }

    public function index() {
        $data = $this->model->getAll();
        include 'views/mahasiswa/index.php';
    }

    public function create() {
        $jurusanList = $this->model->getJurusan();

        if (isset($_POST['submit'])) {
            $nama = $_POST['nama'];
            $jurusan_id = $_POST['jurusan_id'];
            $umur = $_POST['umur'];
            $this->model->create($nama, $jurusan_id, $umur);
            header("Location: index.php?page=mahasiswa");
            exit;
        }

        include 'views/mahasiswa/form.php';
    }

    public function edit($id) {
        $jurusanList = $this->model->getJurusan();
        $mahasiswa = $this->model->getById($id);

        if (isset($_POST['submit'])) {
            $nama = $_POST['nama'];
            $jurusan_id = $_POST['jurusan_id'];
            $umur = $_POST['umur'];
            $this->model->update($id, $nama, $jurusan_id, $umur);
            header("Location: index.php?page=mahasiswa");
            exit;
        }

        include 'views/mahasiswa/form.php';
    }

    public function delete($id) {
        $this->model->delete($id);
        header("Location: index.php?page=mahasiswa");
        exit;
    }
}
?>
