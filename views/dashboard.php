<?php include 'views/layout/header.php'; ?>
<?php
$jurusanCount = $conn->query("SELECT COUNT(*) FROM jurusan WHERE deleted_at IS NULL")->fetchColumn();
$mahasiswaCount = $conn->query("SELECT COUNT(*) FROM mahasiswa WHERE deleted_at IS NULL")->fetchColumn();
?>

<main>
    <div class="container py-5">
  <div class="text-center mb-5">
    <h2 class="fw-semibold mb-2">Dashboard Aplikasi</h2>
    <p class="text-muted">Kelola data Mahasiswa & Jurusan dengan mudah</p>
  </div>

  <div class="row justify-content-center g-4">
    <div class="col-md-4 col-sm-6">
      <div class="card text-center">
        <div class="card-body py-4">
          <div class="display-6 fw-bold text-primary"><?= $jurusanCount ?></div>
          <p class="mb-2 text-secondary">Total Jurusan</p>
          <a href="index.php?page=jurusan" class="btn btn-primary btn-sm">Lihat Detail</a>
        </div>
      </div>
    </div>

    <div class="col-md-4 col-sm-6">
      <div class="card text-center">
        <div class="card-body py-4">
          <div class="display-6 fw-bold text-success"><?= $mahasiswaCount ?></div>
          <p class="mb-2 text-secondary">Total Mahasiswa</p>
          <a href="index.php?page=mahasiswa" class="btn btn-success btn-sm">Lihat Detail</a>
        </div>
      </div>
    </div>
  </div>
</div>
</main>


<?php include 'views/layout/footer.php'; ?>
