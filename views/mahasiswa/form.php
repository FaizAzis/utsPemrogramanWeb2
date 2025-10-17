<?php include 'views/layout/header.php'; ?>

<main>
<div class="container mt-4">
  <h3><?= isset($mahasiswa) ? 'Edit Mahasiswa' : 'Tambah Mahasiswa' ?></h3>

  <form method="POST">
    <div class="form-group mb-3">
      <label>Nama Mahasiswa</label>
      <input type="text" name="nama" class="form-control"
             value="<?= isset($mahasiswa) ? htmlspecialchars($mahasiswa['nama']) : '' ?>" required>
    </div>

    <div class="form-group mb-3">
      <label>Jurusan</label>
      <select name="jurusan_id" class="form-control" required>
        <option value="">-- Pilih Jurusan --</option>
        <?php while ($j = $jurusanList->fetch(PDO::FETCH_ASSOC)): ?>
          <option value="<?= $j['id'] ?>"
            <?= isset($mahasiswa) && $mahasiswa['jurusan_id'] == $j['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($j['nama']) ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="form-group mb-3">
      <label>Umur</label>
      <input type="number" name="umur" class="form-control"
             value="<?= isset($mahasiswa) ? htmlspecialchars($mahasiswa['umur']) : '' ?>" required>
    </div>

    <button type="submit" name="submit" class="btn btn-success">
      <?= isset($mahasiswa) ? 'Update' : 'Simpan' ?>
    </button>
    <a href="index.php?page=mahasiswa" class="btn btn-secondary">Kembali</a>
  </form>
</div>
</main>


<?php include 'views/layout/footer.php'; ?>
