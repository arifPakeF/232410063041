<?php
include '../config/koneksi.php';

$query = "SELECT * FROM pelanggan";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Pelanggan</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Pelanggan</h3>
    <a href="tambah_pelanggan.php" class="btn btn-success">+ Tambah Pelanggan</a>
  </div>

  <table class="table table-bordered table-striped align-middle">
    <thead class="table-dark text-center">
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>No Telp</th>
        <th>Foto</th>
        <th>Jenis Kelamin</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if (mysqli_num_rows($result) > 0):
          $no = 1;
          while ($row = mysqli_fetch_assoc($result)):
      ?>
      <tr>
        <td class="text-center"><?= $no++; ?></td>
        <td><?= htmlspecialchars($row['NamaPelanggan']); ?></td>
        <td><?= htmlspecialchars($row['Alamat']); ?></td>
        <td><?= htmlspecialchars($row['NomorTelepon']); ?></td>
        <td class="text-center">
          <?php if (!empty($row['Foto'])): ?>
            <img src="../uploads/<?= htmlspecialchars($row['Foto']); ?>" width="60" height="60" style="object-fit:cover; border-radius:8px;">
          <?php else: ?>
            <span class="text-muted">Tidak ada</span>
          <?php endif; ?>
        </td>
        <td class="text-center">
          <?= ($row['JenisKelamin'] == 'L') ? 'Laki-laki' : 'Perempuan'; ?>
        </td>
        <td class="text-center">
          <a href="edit_pelanggan.php?id=<?= $row['PelangganID']; ?>" class="btn btn-sm btn-warning">Edit</a>
          <a href="../proses/proses_hapus_pelanggan.php?id=<?= $row['PelangganID']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
        </td>
      </tr>
      <?php
          endwhile;
      else:
      ?>
      <tr>
        <td colspan="7" class="text-center text-muted">Belum ada data pelanggan</td>
      </tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div class="mt-3">
    <a href="dashboard.php" class="btn btn-secondary">Kembali ke Dashboard</a>
  </div>
</div>

</body>
</html>
