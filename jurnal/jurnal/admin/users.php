<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['level'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

include '../includes/koneksi.php';
include '../includes/navbar.php';

// Proses tambah user
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $level = $_POST['level'];

    if ($koneksi->query("INSERT INTO users (nama, username, password, level) VALUES ('$nama', '$username', '$password', '$level')")) {
        $_SESSION['status'] = 'success';
        $_SESSION['message'] = 'Data pengguna berhasil ditambahkan.';
    } else {
        $_SESSION['status'] = 'error';
        $_SESSION['message'] = 'Terjadi kesalahan saat menambahkan data pengguna';// . $koneksi->error;
    }
    session_write_close();
    header("Location: users.php");
}

// Proses edit user
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $level = $_POST['level'];

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $koneksi->query("UPDATE users SET nama='$nama', username='$username', password='$password', level='$level' WHERE id='$id'");
        $_SESSION['status'] = 'success';
        $_SESSION['message'] = 'Data pengguna berhasil diubah.';
    } else {
        $koneksi->query("UPDATE users SET nama='$nama', username='$username', level='$level' WHERE id='$id'");
        $_SESSION['status'] = 'success';
        $_SESSION['message'] = 'Data pengguna berhasil diubah.';
    }
    session_write_close();
    header("Location: users.php");
}

// Proses hapus user
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    if($koneksi->query("DELETE FROM users WHERE id='$id'")){
        $_SESSION['status'] = 'success';
        $_SESSION['message'] = 'Data pengguna berhasil dihapus.';    
    } else {
        $_SESSION['status'] = 'error';
        $_SESSION['message'] = 'Terjadi kesalahan saat hapus data pengguna';
    }
    session_write_close();
    header("Location: users.php");
}

$users = $koneksi->query("SELECT * FROM users ORDER BY id DESC");

?>

<div class="container mt-4">
    <h4></h4>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah User</button>
    <?php 
    
    if (isset($_SESSION['status'])) {
        $alertId = 'alert-' . uniqid();
        $alertClass = '';
        if ($_SESSION['status'] === 'success') {
            $alertClass = 'alert-success';
        } elseif ($_SESSION['status'] === 'error') {
            $alertClass = 'alert-danger';
        }
    
        echo '<div id="pesan-alert" class="alert ' . $alertClass . ' alert-dismissible fade show" role="alert">';
        echo htmlspecialchars($_SESSION['message']);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
        echo '</div>';

        unset($_SESSION['status']);
        unset($_SESSION['message']);
    }
    ?>
<div class="card">
    <div class="card-body">
    <h4 class="card-title">Manajemen User</h4>
    <table class="table table-bordered table-striped" id="myTable">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Level</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; while ($row = $users->fetch_assoc()) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['username'] ?></td>
                    <td><?= ucfirst($row['level']) ?></td>
                    <td>
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id'] ?>">Edit</button>
                        <a href="users.php?hapus=<?= $row['id'] ?>" onclick="return confirm('Hapus user ini?')" class="btn btn-sm btn-danger">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    </div>
</div>
    <?php
    // Reset pointer result set jika diperlukan agar bisa diulang
    if (isset($users) && is_object($users) && $users->num_rows > 0) {
        $users->data_seek(0);
    }
    while ($row = $users->fetch_assoc()) { ?>
        <div class="modal fade" id="modalEdit<?= $row['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <form method="POST" class="modal-content" autocomplete="off">
                    <div class="modal-header"><h5>Edit User</h5></div>
                    <div class="modal-body">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <div class="mb-2">
                            <label>Nama</label>
                            <input type="text" name="nama" value="<?= $row['nama'] ?>" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label>Username</label>
                            <input type="text" name="username" value="<?= $row['username'] ?>" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label>Password (kosongkan jika tidak diubah)</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="mb-2">
                            <label>Level</label>
                            <select name="level" class="form-control" required>
                                <option value="admin" <?= $row['level'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                                <option value="anggota" <?= $row['level'] == 'anggota' ? 'selected' : '' ?>>Anggota</option>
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
    <?php } ?>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content" autocomplete="off">
            <div class="modal-header"><h5>Tambah User</h5></div>
            <div class="modal-body">
                <div class="mb-2">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Level</label>
                    <select name="level" class="form-control" required>
                        <option value="admin">Admin</option>
                        <option value="anggota">Anggota</option>
                    </select>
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