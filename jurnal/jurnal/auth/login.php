<?php
session_start();
include '../includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
    // Verifikasi password menggunakan password_verify()
        if (password_verify($password, $user['password'])) {
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user'] = $user['username'];
            $_SESSION['level'] = $user['level'];
            $_SESSION['nama'] = $user['nama'];

            if ($_SESSION['level'] == 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
            // echo var_dump($_SESSION['level'],'9');die;
            header("Location: ../user/jurnal.php");
            }
            exit();
        } else {
            $error = "Username atau password salah!";
        }
    } else {
        $error = "user not found!";
        header("Location: login.php?error=user_not_found");
        exit();
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Jurnal <?php echo $_SESSION['level'];?></title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header text-center">Login</div>
                <div class="card-body">
                    <?php if (isset($error)) echo '<div class="alert alert-danger">' . $error . '</div>'; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
