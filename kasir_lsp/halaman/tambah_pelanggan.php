<?php
include '../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Pelanggan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="card shadow border-0 rounded-4 p-4">
    <h3 class="fw-bold text-center mb-4 text-primary">
      <i class="bi bi-person-plus"></i> Tambah Pelanggan
    </h3>

    <form action="../proses/proses_tambah_pelanggan.php" method="POST" enctype="multipart/form-data" onsubmit="return validasiFoto()">

      <div class="mb-3">
        <label class="form-label">Nama Pelanggan</label>
        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama pelanggan" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat pelanggan"></textarea>
      </div>

      
      <div class="mb-3">
        <label class="form-label">Nomor Telepon</label>
        <input type="text" name="telp" class="form-control" placeholder="Masukkan nomor telepon">
      </div>

      <div class="mb-3">
        <label class="form-label d-block">Jenis Kelamin</label>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="jenis_kelamin" id="laki" value="L" required>
          <label class="form-check-label" for="laki">Laki-laki</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="P">
          <label class="form-check-label" for="perempuan">Perempuan</label>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Foto</label>
        <input type="file" name="foto" class="form-control" id="foto">
        <div class="form-text">Opsional. Format: JPG, PNG, JPEG</div>
      </div>

      <div class="d-flex justify-content-between mt-4">
        <a href="pelanggan.php" class="btn btn-secondary">
          <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-save"></i> Simpan
        </button>
      </div>

    </form>
  </div>
</div>

<script>
function validasiFoto() {
  const foto = document.getElementById('foto').value;
  if (foto === '') {
    alert('File foto wajib diisi!');
    return false;
  }
  return true;
}
</script>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</body>
</html>
