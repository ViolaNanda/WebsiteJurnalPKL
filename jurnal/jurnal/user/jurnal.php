<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['level'] != 'anggota') {
    header("Location: ../auth/login.php");
    exit;
}

include '../includes/koneksi.php';
include '../includes/navbar.php';

// Fungsi upload file
function upload_file($fileInputName) {
    $uploadDir = '../uploads/jurnal/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    if (isset($_FILES[$fileInputName]) && $_FILES[$fileInputName]['error'] == 0) {
        $fileName = basename($_FILES[$fileInputName]['name']);
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];

        if (in_array($fileExt, $allowedExts)) {
            $newFileName = uniqid() . '.' . $fileExt;
            $targetPath = $uploadDir . $newFileName;

            if (move_uploaded_file($_FILES[$fileInputName]['tmp_name'], $targetPath)) {
                return $newFileName;
            }
        }
    }
    return null;
}


// Tambah jurnal
if (isset($_POST['tambah'])) {
    $id_user = $_SESSION['user_id'];
    $tanggal = $_POST['tanggal'];
    $kelas = $_POST['kelas'];
    $pembimbing = $_POST['pembimbing'];
    $tempat_pkl = $_POST['tempat_pkl'];
    $isi = $_POST['isi'];
    $file = upload_file('dokumentasi');
    $sql = "INSERT INTO jurnal (id_user, tanggal, kelas, pembimbing, tempat_pkl, isi, status, dokumentasi) 
            VALUES ('$id_user', '$tanggal', '$kelas', '$pembimbing', '$tempat_pkl', '$isi', 'pengajuan', '$file')";
    $query = mysqli_query($koneksi, $sql);

    $_SESSION['status'] = $query ? 'success' : 'error';
    $_SESSION['message'] = $query ? 'Data berhasil ditambahkan.' : 'Gagal menambahkan data.';
    session_write_close();
    header("Location: jurnal.php");
    exit;
}

// Edit jurnal
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $id_user = $_SESSION['user_id'];
    $kelas = $_SESSION['kelas'];
    $pembimbing = $_SESSION['pembimbing'];
    $tanggal = $_POST['tanggal'];
    $tempat_pkl = $_POST['tempat_pkl'];
    $deskripsi = $_POST['deskripsi'];
    $file = upload_file('dokumentasi');

    $updateFile = $file ? ", dokumentasi='$file'" : '';
    $sql = "UPDATE jurnal SET id_user='$id_user', tanggal='$tanggal', kelas='$kelas', pembimbing='$pembimbing', tempat_pkl='$tempat_pkl', isi='$deskripsi' $updateFile WHERE id='$id'";
    $query = mysqli_query($koneksi, $sql);

    $_SESSION['status'] = $query ? 'success' : 'error';
    $_SESSION['message'] = $query ? 'Data berhasil diubah.' : 'Gagal ubah data.';
    session_write_close();
    header("Location: jurnal.php");
    exit;
}

// Ambil data jurnal
$user_id = $_SESSION['user_id'];
$sql = "SELECT jurnal.*, u.nama FROM jurnal JOIN users u ON u.id = jurnal.id_user WHERE jurnal.id_user=$user_id ORDER BY jurnal.id DESC";
$result = mysqli_query($koneksi, $sql);
?>

<div class="container mt-4">
    <?php if (isset($_SESSION['status'])): ?>
        <?php $alertClass = $_SESSION['status'] === 'success' ? 'alert-success' : 'alert-danger'; ?>
        <div class="alert <?= $alertClass ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['status'], $_SESSION['message']); ?>
    <?php endif; ?>

    <h2>Selamat Datang, <?= $_SESSION['nama']; ?></h2>
    <h3>Ayo Isi Jurnalmu Hari Ini!</h3>

    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah Data Jurnal</button>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Data Jurnal</h4>
            <table class="table table-bordered" id="myTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama User</th>
                        <th>Kelas</th>
                        <th>Pembimbing</th>
                        <th>Tanggal Jurnal</th>
                        <th>Tempat PKL</th>
                        <th>Deskripsi</th>
                        <th>Dokumentasi</th>
                        <th>Status</th>
                        <th>Waktu Pengajuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['nama'] ?></td>
                        <td><?= $row['kelas'] ?></td>
                        <td><?= $row['pembimbing'] ?></td>
                        <td><?= $row['tanggal'] ?></td>
                        <td><?= $row['tempat_pkl'] ?></td>
                        <td><?= $row['isi'] ?></td>
                        <td>
                            <?php if (!empty($row['dokumentasi'])): ?>
                            <a href="../uploads/jurnal/<?= $row['dokumentasi'] ?>" target="_blank" class="btn btn-sm btn-outline-info">Lihat</a>
                            <?php else: ?>
                            <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $row['status'] == 'pengajuan' ? "<span class='badge bg-secondary'>Pengajuan</span>" : "<span class='badge bg-info'>Disetujui</span>" ?></td>
                        <td><?= date('d-m-Y H:i', strtotime($row['waktu_input'])) ?></td>
                        <td>
                            <?php if ($row['status'] == 'pengajuan'): ?>
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id'] ?>" title="Edit">Edit</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
// Reset pointer
if (isset($result) && is_object($result) && $result->num_rows > 0) {
    $result->data_seek(0);
}
while ($row = $result->fetch_assoc()) { ?>
    <div class="modal fade" id="modalEdit<?= $row['id'] ?>" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" enctype="multipart/form-data" class="modal-content" autocomplete="off">
                <div class="modal-header">
                    <h5>Edit Jurnal</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <div class="mb-2">
                        <label>Tanggal jurnal</label>
                        <input type="date" name="tanggal" value="<?= $row['tanggal'] ?>" class="form-control" required>
                    </div>
                    <div class="mb-2">
                    <label>Kelas</label>
                    <select name="kelas" class="form-control" required>
                        <option value="">-- Pilih Kelas --</option>
                        <option value="XII PPLG A" <?= $row['kelas'] == 'XII PPLG A' ? 'selected' : '' ?>>XII PPLG A</option>
                        <option value="XII PPLG B" <?= $row['kelas'] == 'XII PPLG B' ? 'selected' : '' ?>>XII PPLG B</option>
                        <option value="XII PPLG C" <?= $row['kelas'] == 'XII PPLG C' ? 'selected' : '' ?>>XII PPLG C</option>
                    </select>
                </div>

                <div class="mb-2">
                    <label>Pembimbing</label>
                    <select name="pembimbing" class="form-control" required>
                        <option value="">-- Pilih Pembimbing --</option>
                        <option value="Dwi Esti Wardani" <?= $row['pembimbing'] == 'Dwi Esti Wardani' ? 'selected' : '' ?>>Dwi Esti Wardani</option>
                        <option value="Kurniasari" <?= $row['pembimbing'] == 'Kurniasari' ? 'selected' : '' ?>>Kurniasari</option>
                        <option value="Hilma Gustami" <?= $row['pembimbing'] == 'Hilma Gustami' ? 'selected' : '' ?>>Hilma Gustami</option>
                        <option value="Agus Maryanto" <?= $row['pembimbing'] == 'Agus Maryanto' ? 'selected' : '' ?>>Agus Maryanto</option>
                    </select>
                </div>
                    <div class="mb-2">
                        <label>Tempat PKL</label>
                        <input type="text" name="tempat_pkl" value="<?= $row['tempat_pkl'] ?>" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label>Deskripsi</label>
                        <input type="text" name="deskripsi" value="<?= $row['isi'] ?>" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label>Upload Dokumentasi</label>
                        <input type="file" name="dokumentasi" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="edit" class="btn btn-success">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
<?php } ?>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" enctype="multipart/form-data" class="modal-content" autocomplete="off">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Jurnal</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label>Tanggal</label>
          <input type="date" name="tanggal" class="form-control" required>
        </div>
        <div class="mb-2">
            <label>Kelas</label>
            <select name="kelas" class="form-control" required>
            <option value="">-- Pilih Kelas --</option>
            <option value="XII PPLG A">XII PPLG A</option>
            <option value="XII PPLG B">XII PPLG B</option>
            <option value="XII PPLG C">XII PPLG C</option>
            </select>
        </div>
        <div class="mb-2">
            <label>Pembimbing</label>
            <select name="pembimbing" class="form-control" required>
            <option value="">-- Pilih Pembimbing --</option>
            <option value="Dwi Esti Wardani">Dwi Esti Wardani</option>
            <option value="Kurniasari">Kurniasari</option>
            <option value="Hilma Gustami">Hilma Gustami</option>
            <option value="Agus Maryanto">Agus Maryanto</option>
            </select>
        </div>
        <div class="mb-3">
          <label>Tempat PKL</label>
          <input type="text" name="tempat_pkl" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Deskripsi</label>
          <input type="text" name="isi" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Upload Dokumentasi</label>
          <input type="file" name="dokumentasi" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>

<?php include '../includes/footer.php'; ?>