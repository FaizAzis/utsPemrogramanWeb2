<?php
include_once 'config/database.php';
include_once 'models/jurusan.php';

class JurusanController {
    private $model;

    public function __construct($conn) {
        $this->model = new Jurusan($conn);
    }

    public function index() {
        $data = $this->model->getAll();
        include 'views/jurusan/index.php';
    }

    public function create() {
        if (isset($_POST['submit'])) {
            $nama = $_POST['nama'];
            $this->model->create($nama);
            header("Location: index.php?page=jurusan");
            exit;
        }
        include 'views/jurusan/form.php';
    }

    public function edit($id) {
        $jurusan = $this->model->getById($id);
        if (isset($_POST['submit'])) {
            $nama = $_POST['nama'];
            $this->model->update($id, $nama);
            header("Location: index.php?page=jurusan");
            exit;
        }
        include 'views/jurusan/form.php';
    }

    public function delete($id) {
        $this->model->delete($id);
        header("Location: index.php?page=jurusan");
        exit;
    }
}
?>
