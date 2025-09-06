<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['level'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

include '../includes/koneksi.php';
include '../includes/navbar.php';

$total = $koneksi->query("SELECT COUNT(*) FROM jurnal")->fetch_row()[0];
$total_pengajuan = $koneksi->query("SELECT COUNT(*) FROM jurnal WHERE status = 'pengajuan'")->fetch_row()[0];
$total_setuju = $koneksi->query("SELECT COUNT(*) FROM jurnal WHERE status = 'setuju'")->fetch_row()[0];
?>

<div class="container mt-4">
    <h3>Selamat Datang, <?= htmlspecialchars($_SESSION['nama']) ?>!</h3>
    <div class="row mt-4">
        <!-- Total Jurnal -->
        <div class="col-md-4 mb-3">
            <a href="jurnal.php" class="text-decoration-none">
                <div class="card bg-info text-white text-center h-100">
                    <div class="card-body d-flex flex-column justify-content-center align-items-center">
                        <h5>Total Jurnal</h5>
                        <h2><?= $total ?></h2>
                    </div>
                </div>
            </a>
        </div>
        <!-- Total Pengajuan -->
        <div class="col-md-4 mb-3">
            <a href="jurnal.php?status=pengajuan" class="text-decoration-none">
                <div class="card bg-success text-white text-center h-100">
                    <div class="card-body d-flex flex-column justify-content-center align-items-center">
                        <h5>Total Pengajuan Jurnal</h5>
                        <h2><?= $total_pengajuan ?></h2>
                    </div>
                </div>
            </a>
        </div>
        <!-- Total Disetujui -->
        <div class="col-md-4 mb-3">
            <a href="jurnal.php?status=setuju" class="text-decoration-none">
                <div class="card bg-danger text-white text-center h-100">
                    <div class="card-body d-flex flex-column justify-content-center align-items-center">
                        <h5>Total Jurnal Disetujui</h5>
                        <h2><?= $total_setuju ?></h2>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>