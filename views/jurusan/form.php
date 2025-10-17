<?php include 'views/layout/header.php'; ?>

<div class="container mt-4">
  <h3><?= isset($jurusan) ? 'Edit Jurusan' : 'Tambah Jurusan' ?></h3>

  <form method="POST">
    <div class="form-group mb-3">
      <label>Nama Jurusan</label>
      <input type="text" name="nama" class="form-control" 
             value="<?= isset($jurusan) ? htmlspecialchars($jurusan['nama']) : '' ?>" required>
    </div>

    <button type="submit" name="submit" class="btn btn-success">
      <?= isset($jurusan) ? 'Update' : 'Simpan' ?>
    </button>
    <a href="index.php?page=jurusan" class="btn btn-secondary">Kembali</a>
  </form>
</div>

<?php include 'views/layout/footer.php'; ?>
