<?php
include '../config/koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM pelanggan WHERE PelangganID = '$id'";
    $result = mysqli_query($koneksi, $query);
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        echo "<script>
                alert('Data pelanggan tidak ditemukan!');
                window.location.href='pelanggan.php';
              </script>";
        exit;
    }
} else {
    header("Location: pelanggan.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm col-md-6 mx-auto">
        <div class="card-header bg-primary text-white text-center">
            <h4>Edit Data Pelanggan</h4>
        </div>
        <div class="card-body">
            <form action="../proses/proses_edit_pelanggan.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="PelangganID" value="<?= $data['PelangganID']; ?>">

                <div class="mb-3">
                    <label class="form-label">Nama Pelanggan</label>
                    <input type="text" class="form-control" name="NamaPelanggan" 
                           value="<?= htmlspecialchars($data['NamaPelanggan']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea class="form-control" name="Alamat" required><?= htmlspecialchars($data['Alamat']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" class="form-control" name="NomorTelepon" 
                           value="<?= htmlspecialchars($data['NomorTelepon']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kelamin</label><br>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="jenis_kelamin" value="Laki-laki"
                            <?= ($data['JenisKelamin'] == 'Laki-laki') ? 'checked' : ''; ?>>
                        <label class="form-check-label">Laki-laki</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="jenis_kelamin" value="Perempuan"
                            <?= ($data['JenisKelamin'] == 'Perempuan') ? 'checked' : ''; ?>>
                        <label class="form-check-label">Perempuan</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto</label><br>
                    <?php if (!empty($data['Foto'])): ?>
                        <img src="../uploads/<?= htmlspecialchars($data['Foto']); ?>" alt="Foto Pelanggan" 
                             width="100" class="mb-2 rounded">
                    <?php else: ?>
                        <p class="text-muted">Belum ada foto</p>
                    <?php endif; ?>
                    <input type="file" class="form-control" name="Foto" accept="image/*">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="pelanggan.php" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
