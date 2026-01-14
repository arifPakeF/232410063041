<?php
include '../config/koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $querySelect = "SELECT Foto FROM pelanggan WHERE PelangganID = '$id'";
    $result = mysqli_query($koneksi, $querySelect);
    $data = mysqli_fetch_assoc($result);

    if (!empty($data['Foto'])) {
        $pathFoto = realpath(__DIR__ . '/../uploads/' . $data['Foto']);
        if ($pathFoto && file_exists($pathFoto)) {
            unlink($pathFoto);
        }
    }

    $queryDelete = "DELETE FROM pelanggan WHERE PelangganID = '$id'";
    if (mysqli_query($koneksi, $queryDelete)) {
        echo "<script>
                alert('Data pelanggan berhasil dihapus!');
                window.location='../halaman/pelanggan.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data: " . mysqli_error($koneksi) . "');
                window.location='../halaman/pelanggan.php';
              </script>";
    }

} else {
    header('Location: ../halaman/pelanggan.php');
    exit;
}
?>
