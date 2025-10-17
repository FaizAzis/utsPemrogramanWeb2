<?php
include 'config/database.php';
include 'controllers/jurusanController.php';
include 'controllers/mahasiswaController.php';

$page = $_GET['page'] ?? 'dashboard';

$jurusanCtrl = new JurusanController($conn);
$mahasiswaCtrl = new MahasiswaController($conn);

switch ($page) {
    case 'jurusan':
        $jurusanCtrl->index();
        break;
    case 'jurusan-create':
        $jurusanCtrl->create();
        break;
    case 'jurusan-edit':
        $jurusanCtrl->edit($_GET['id']);
        break;
    case 'jurusan-delete':
        $jurusanCtrl->delete($_GET['id']);
        break;

    case 'mahasiswa':
        $mahasiswaCtrl->index();
        break;
    case 'mahasiswa-create':
        $mahasiswaCtrl->create();
        break;
    case 'mahasiswa-edit':
        $mahasiswaCtrl->edit($_GET['id']);
        break;
    case 'mahasiswa-delete':
        $mahasiswaCtrl->delete($_GET['id']);
        break;

    default:
        include 'views/dashboard.php';
        break;
}
?>
