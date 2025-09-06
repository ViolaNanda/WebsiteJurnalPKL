<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Aplikasi Jurnal</title>
  <!-- Bootstrap CSS -->
  <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="../assets/css/jquery.dataTables.min.css">
  <link rel="stylesheet" type="text/css" href="../assets/css/dataTables.bootstrap5.min.css">
  <link rel="stylesheet" type="text/css" href="../assets/css/icon_all.min.css">
  <style>
        footer {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        background-color: #343a40;
        color: white;
        text-align: center;
        padding: 1rem 0;
        z-index: 1000;
        }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Jurnal</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php date_default_timezone_set('Asia/Jakarta');?>
        <?php if ($_SESSION['level'] === 'admin') : ?>
          <li class="nav-item"><a class="nav-link" href="../admin/dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="../admin/users.php">User</a></li>
          <li class="nav-item"><a class="nav-link" href="../admin/jurnal.php">Daftar Jurnal</a></li>
        <?php elseif ($_SESSION['level'] === 'anggota') : ?>
          <li class="nav-item"><a class="nav-link" href="../user/profil.php">Profil</a></li>
          <li class="nav-item"><a class="nav-link" href="../user/jurnal.php">Daftar Jurnal</a></li>
        <?php endif; ?>
      </ul>
      <span class="navbar-text text-white me-3">
        <?= $_SESSION['nama'] ?> (<?= $_SESSION['level'] ?>)
      </span>
      <a href="../auth/logout.php" class="btn btn-outline-light btn-sm"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
  </div>
</nav>