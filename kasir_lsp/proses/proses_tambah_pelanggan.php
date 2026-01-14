<?php
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama           = $_POST['nama'];
    $alamat         = $_POST['alamat'];
    $telp           = $_POST['telp'];
    $jenis_kelamin  = $_POST['jenis_kelamin'];
    
    
    $foto           = $_FILES['foto']['name'] ?? '';
    $tmp            = $_FILES['foto']['tmp_name'] ?? '';
    $namaFileBaru   = '';

    if (!empty($foto)) {
        $namaFileBaru = time() . '_' . basename($foto);
        $uploadPath = "../uploads/" . $namaFileBaru;
        if (!is_dir("../uploads")) {
            mkdir("../uploads", 0777, true);
        }
        if (!move_uploaded_file($tmp, $uploadPath)) {
            echo "<script>alert('Gagal mengupload foto!'); window.history.back();</script>";
            exit;
        }
    }
    $query = "INSERT INTO pelanggan (NamaPelanggan, Alamat, NomorTelepon, JenisKelamin, Foto)
              VALUES ('$nama', '$alamat', '$telp', '$jenis_kelamin', '$namaFileBaru')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Data pelanggan berhasil ditambahkan!');
                window.location.href='../halaman/pelanggan.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menyimpan data: " . mysqli_error($koneksi) . "');
                window.history.back();
              </script>";
    }
}
?>
