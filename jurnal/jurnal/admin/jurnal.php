<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['level'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

include '../includes/koneksi.php';
include '../includes/navbar.php';

$uploadDir = '../uploads/jurnal/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Tambah jurnal
if (isset($_POST['tambah'])) {
    $id_user = $_POST['id_user'];
    $tanggal = $_POST['tanggal'];
    $kelas = $_POST['kelas'];
    $pembimbing = $_POST['pembimbing'];
    $tempat_pkl = $_POST['tempat_pkl'];
    $isi = $_POST['isi'];
    $filename = '';

    if (isset($_FILES['dokumentasi']) && $_FILES['dokumentasi']['error'] == 0) {
        $filename = time() . '_' . basename($_FILES['dokumentasi']['name']);
        move_uploaded_file($_FILES['dokumentasi']['tmp_name'], $uploadDir . $filename);
    }

    $sql = "INSERT INTO jurnal (id_user, tanggal, kelas, pembimbing, tempat_pkl, isi, status, dokumentasi) 
            VALUES ('$id_user', '$tanggal', '$kelas', '$pembimbing', '$tempat_pkl', '$isi', 'pengajuan', '$filename')";
    $query = mysqli_query($koneksi, $sql);

    $_SESSION['status'] = $query ? 'success' : 'error';
    $_SESSION['message'] = $query ? 'Data berhasil ditambahkan.' : 'Gagal menambahkan data.';
    session_write_close();
    header("Location: jurnal.php");
    exit;
}

if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $id_user = $_POST['id_user'];
    $tanggal = $_POST['tanggal'];
    $kelas = $_POST['kelas'];
    $pembimbing = $_POST['pembimbing'];
    $tempat_pkl = $_POST['tempat_pkl'];
    $isi = $_POST['deskripsi'];
    $status = $_POST['status'];
    $filename = $_POST['dokumentasi_lama'];

    if (isset($_FILES['dokumentasi']) && $_FILES['dokumentasi']['error'] == 0) {
        $filename = time() . '_' . basename($_FILES['dokumentasi']['name']);
        move_uploaded_file($_FILES['dokumentasi']['tmp_name'], $uploadDir . $filename);
    }

    $koneksi->query("UPDATE jurnal SET id_user='$id_user', tanggal='$tanggal', kelas='$kelas', pembimbing='$pembimbing', tempat_pkl='$tempat_pkl', isi='$isi', status='$status', dokumentasi='$filename' WHERE id='$id'");

    $_SESSION['status'] = 'success';
    $_SESSION['message'] = 'Data berhasil diubah.';
    session_write_close();
    header("Location: jurnal.php");
    exit;
}

// Hapus jurnal
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $sql = "DELETE FROM jurnal WHERE id = $id";
    $query = mysqli_query($koneksi, $sql);

    $_SESSION['status'] = $query ? 'success' : 'error';
    $_SESSION['message'] = $query ? 'Data berhasil dihapus.' : 'Gagal menghapus data.';
    session_write_close();
    header("Location: jurnal.php");
    exit;
}

// Setujui jurnal
if (isset($_GET['setujui'])) {
    $id = $_GET['setujui'];
    $waktu_setuju = date('Y-m-d H:i:s');
    $sql = "UPDATE jurnal SET status='setuju', waktu_setuju='$waktu_setuju' WHERE id = $id";
    $query = mysqli_query($koneksi, $sql);

    $_SESSION['status'] = $query ? 'success' : 'error';
    $_SESSION['message'] = $query ? 'Data berhasil disetujui.' : 'Gagal menyetujui jurnal.';
    session_write_close();
    header("Location: jurnal.php");
    exit;
}

// Ambil data jurnal
$status_filter = '';
if (isset($_GET['status']) && in_array($_GET['status'], ['pengajuan', 'setuju'])) {
    $filter_status = $_GET['status'];
    $status_filter = "WHERE jurnal.status = '$filter_status'";
}

$sql = "SELECT jurnal.*, u.nama FROM jurnal 
        JOIN users u ON u.id = jurnal.id_user 
        $status_filter 
        ORDER BY jurnal.id DESC";
$result = mysqli_query($koneksi, $sql);
?>

<div class="container mt-4">
    <?php if (isset($_SESSION['status'])): ?>
        <div class="alert <?= $_SESSION['status'] === 'success' ? 'alert-success' : 'alert-danger' ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['status'], $_SESSION['message']); ?>
    <?php endif; ?>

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
                                <a href="<?= $uploadDir . $row['dokumentasi'] ?>" target="_blank" class="btn btn-sm btn-outline-info">Lihat</a>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $row['status'] == 'pengajuan' ? "<span class='badge bg-secondary'>Pengajuan</span>" : "<span class='badge bg-info'>Disetujui</span>" ?></td>
                        <td><?= date('d-m-Y H:i', strtotime($row['waktu_input'])) ?></td>
                        <td>
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id'] ?>">Edit</button>
                            <a href="jurnal.php?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin hapus?')" class="btn btn-danger btn-sm">Hapus</a>
                            <?php if ($row['status'] == 'pengajuan'): ?>
                                <a href="jurnal.php?setujui=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin setuju jurnal ini?')" class="btn btn-info btn-sm">Setujui</a>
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
$result->data_seek(0);
while ($row = $result->fetch_assoc()):
?>
<!-- Modal Edit -->
<div class="modal fade" id="modalEdit<?= $row['id'] ?>" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header"><h5>Edit Jurnal</h5></div>
            <div class="modal-body">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <input type="hidden" name="dokumentasi_lama" value="<?= $row['dokumentasi'] ?>">

                <div class="mb-2">
                    <label>User</label>
                    <select name="id_user" class="form-control" required>
                        <option value="">-- Pilih User --</option>
                        <?php
                        $anggota = $koneksi->query("SELECT id, nama FROM users WHERE level='anggota' ORDER BY nama ASC");
                        while ($a = $anggota->fetch_assoc()) {
                            $selected = ($a['id'] == $row['id_user']) ? 'selected' : '';
                            echo "<option value='{$a['id']}' $selected>{$a['nama']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label>Tanggal</label>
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
                    <label>Dokumentasi</label>
                    <input type="file" name="dokumentasi" class="form-control">
                    <?php if ($row['dokumentasi']): ?>
                        <a href="<?= $uploadDir . $row['dokumentasi'] ?>" target="_blank">Lihat File Lama</a>
                    <?php endif; ?>
                </div>
                <div class="mb-2">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="pengajuan" <?= $row['status'] == 'pengajuan' ? 'selected' : '' ?>>Pengajuan</option>
                        <option value="setuju" <?= $row['status'] == 'setuju' ? 'selected' : '' ?>>Setuju</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="edit" class="btn btn-success">Simpan</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            </div>
        </form>
    </div>
</div>
<?php endwhile; ?>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Jurnal</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <label>User</label>
            <select name="id_user" class="form-control" required>
                <option value="">-- Pilih User --</option>
                <?php
                $anggota = $koneksi->query("SELECT id, nama FROM users WHERE level='anggota' ORDER BY nama ASC");
                while ($row = $anggota->fetch_assoc()) {
                    echo "<option value='{$row['id']}'>{$row['nama']}</option>";
                }
                ?>
            </select>
        </div>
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
          <label>Dokumentasi</label>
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
