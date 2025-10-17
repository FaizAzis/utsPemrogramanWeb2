<?php include 'views/layout/header.php'; ?>

<div class="container mt-4">
  <h3>Daftar Mahasiswa</h3>
  <a href="index.php?page=mahasiswa-create" class="btn btn-primary mb-3">
    <i class="bi bi-plus-circle"></i> Tambah
  </a>
  
  <main>
    <div class="card p-3">
    <table class="table align-middle mb-0">
    <thead>
        <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Jurusan</th>
        <th>Umur</th>
        <th>Dibuat</th>
        <th class="text-center" style="width: 100px;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; while ($row = $data->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['jurusan_nama']) ?></td>
        <td><?= htmlspecialchars($row['umur']) ?></td>
        <td><?= $row['created_at'] ?></td>
        <td class="text-center">
            <a href="index.php?page=mahasiswa-edit&id=<?= $row['id'] ?>" 
            class="btn btn-sm btn-outline-primary rounded-circle me-1" 
            data-bs-toggle="tooltip" data-bs-title="Edit">
            <i class="bi bi-pencil"></i>
            </a>
            <a href="index.php?page=mahasiswa-delete&id=<?= $row['id'] ?>" 
            class="btn btn-sm btn-outline-danger rounded-circle"
            onclick="return confirm('Hapus data ini?')" 
            data-bs-toggle="tooltip" data-bs-title="Hapus">
            <i class="bi bi-trash"></i>
            </a>
        </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
    </table>
</div>
</div>
  </main>
  

<script>
  // Aktifkan tooltip
  document.addEventListener("DOMContentLoaded", () => {
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    [...tooltipTriggerList].map(el => new bootstrap.Tooltip(el));
  });
</script>

<?php include 'views/layout/footer.php'; ?>
