<?php
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id             = $_POST['PelangganID'] ?? '';
    $nama           = $_POST['NamaPelanggan'] ?? '';
    $alamat         = $_POST['Alamat'] ?? '';
    $telp           = $_POST['NomorTelepon'] ?? '';
    $jenis_kelamin  = $_POST['jenis_kelamin'] ?? ''; 
    $foto_baru      = $_FILES['Foto']['name'] ?? '';

    $query_old  = "SELECT Foto FROM pelanggan WHERE PelangganID = '$id'";
    $result_old = mysqli_query($koneksi, $query_old);
    $data_old   = mysqli_fetch_assoc($result_old);
    $foto_lama  = $data_old['Foto'] ?? '';

    if (!empty($foto_baru)) {
        $tmp = $_FILES['Foto']['tmp_name'];
        $namaFileBaru = time() . '_' . basename($foto_baru);
        $uploadPath = "../uploads/" . $namaFileBaru;

        if (!is_dir("../uploads")) {
            mkdir("../uploads", 0777, true);
        }

        if (!empty($foto_lama) && file_exists("../uploads/" . $foto_lama)) {
            unlink("../uploads/" . $foto_lama);
        }

        move_uploaded_file($tmp, $uploadPath);

        $query = "UPDATE pelanggan SET 
                    NamaPelanggan = '$nama',
                    Alamat = '$alamat',
                    NomorTelepon = '$telp',
                    JenisKelamin = '$jenis_kelamin',
                    Foto = '$namaFileBaru'
                  WHERE PelangganID = '$id'";
    } else {
        $query = "UPDATE pelanggan SET 
                    NamaPelanggan = '$nama',
                    Alamat = '$alamat',
                    NomorTelepon = '$telp',
                    JenisKelamin = '$jenis_kelamin'
                  WHERE PelangganID = '$id'";
    }

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('✅ Data pelanggan berhasil diperbarui!');
                window.location.href='../halaman/pelanggan.php';
              </script>";
    } else {
        echo "<script>
                alert('❌ Gagal memperbarui data: " . mysqli_error($koneksi) . "');
                window.history.back();
              </script>";
    }
} else {
    header("Location: ../halaman/pelanggan.php");
    exit;
}
?>
