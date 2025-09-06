<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['level'] != 'anggota') {
    header("Location: ../auth/login.php");
    exit;
}

include '../includes/koneksi.php';
include '../includes/navbar.php';

$id = $_SESSION['user_id'];
$query = $koneksi->query("SELECT * FROM users WHERE id = $id");
$user = $query->fetch_assoc();

// Proses simpan/edit
if (isset($_POST['simpan'])) {
    $username = $_POST['username'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $password = $_POST['password'];

    // Jika password tidak kosong, update password
    if (!empty($password)) {
        $passHash = password_hash($password, PASSWORD_DEFAULT);
        $koneksi->query("UPDATE users SET tgl_lahir='$tgl_lahir', password='$passHash' WHERE id=$id");
    } else {
        // Jika password kosong, tidak diubah
        $koneksi->query("UPDATE users SET tgl_lahir='$tgl_lahir' WHERE id=$id");
    }

    echo "<script>alert('Profil berhasil diperbarui');location='profil.php';</script>";
}
?>

<div class="container mt-4">
  <h3>Profil Saya</h3>
  <form method="POST">
    <div class="mb-3">
      <label>Nama Lengkap</label>
      <input type="text" name="nama" value="<?= $user['nama'] ?>" class="form-control" disabled>
    </div>
    <div class="mb-3">
      <label>Username</label>
      <input type="text" name="username" value="<?= $user['username'] ?>" class="form-control" disabled>
    </div>
    <div class="mb-3">
      <label>Tanggal Lahir</label>
      <input type="date" name="tgl_lahir" value="<?= $user['tgl_lahir'] ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Password (Kosongkan jika tidak ingin diubah)</label>
      <input type="password" name="password" class="form-control">
    </div>
    <button type="submit" name="simpan" class="btn btn-primary">Simpan Perubahan</button>
  </form>
</div>
