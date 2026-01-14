<?php
include '../config/koneksi.php';
$total_produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM produk"))['jml'] ?? 0;
$total_pelanggan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM pelanggan"))['jml'] ?? 0;
$total_transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM penjualan"))['jml'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Kasir</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      background: #f8f9fc;
      font-family: 'Poppins', sans-serif;
    }

    nav.navbar {
      background: linear-gradient(135deg, #4e73df, #1cc88a);
    }

    nav .navbar-brand {
      color: white !important;
      font-weight: 600;
      font-size: 1.2rem;
    }

    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card h5 {
      font-weight: 500;
    }

    .card h2 {
      font-size: 2.5rem;
      font-weight: 700;
    }

    .logout-btn {
      background: #e74a3b;
      border: none;
      color: white;
      border-radius: 8px;
      padding: 8px 16px;
      font-weight: 500;
      transition: 0.3s;
    }

    .logout-btn:hover {
      background: #c0392b;
    }
  </style>
</head>
<body>


<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">
      <i class="fas fa-cash-register me-2"></i> Dashboard Kasir
    </a>
    <div class="ms-auto">
      <a href="../fungsi/logout.php" class="logout-btn">Logout</a>
    </div>
  </div>
</nav>


<div class="container mt-5">
  <h3 class="text-center mb-4 fw-semibold">Selamat Datang di Dashboard</h3>

  <div class="row g-4 justify-content-center">
    <div class="col-md-3 col-sm-6">
      <div class="card text-center p-4 bg-primary text-white">
        <i class="fas fa-box fa-2x mb-2"></i>
        <h5>Total Produk</h5>
        <h2><?= $total_produk; ?></h2>
      </div>
    </div>

    <div class="col-md-3 col-sm-6">
      <div class="card text-center p-4 bg-success text-white">
        <i class="fas fa-users fa-2x mb-2"></i>
        <h5>Total Pelanggan</h5>
        <h2><?= $total_pelanggan; ?></h2>
        <a href="../halaman/pelanggan.php" class="btn btn-light btn-sm mt-3">
          <i class="fas fa-arrow-right"></i> Lihat Data
        </a>
      </div>
    </div>

    <div class="col-md-3 col-sm-6">
      <div class="card text-center p-4 bg-warning text-white">
        <i class="fas fa-receipt fa-2x mb-2"></i>
        <h5>Total Transaksi</h5>
        <h2><?= $total_transaksi; ?></h2>
      </div>
    </div>
  </div>
</div>
</body>
</html>
