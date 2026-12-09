<?php
session_start();
require_once 'koneksi.php';

if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: index.php");
    exit;
}

$error_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($koneksi, trim($_POST['username'] ?? ''));
    $password = trim($_POST['password'] ?? '');
    $konfirmasi_password = trim($_POST['konfirmasi_password'] ?? '');

    if (empty($username) || empty($password)) {
        $error_message = "Semua bidang wajib diisi!";
    } elseif ($password !== $konfirmasi_password) {
        $error_message = "Konfirmasi password tidak cocok!";
    } else {
        // Cek apakah username sudah dipakai di database
        $check_query = "SELECT id FROM users WHERE username = '$username'";
        $check_result = mysqli_query($koneksi, $check_query);

        if (mysqli_num_rows($check_result) > 0) {
            $error_message = "NIM / Username sudah terdaftar!";
        } else {
            // Hash password demi keamanan (Opsional tapi sangat disarankan)
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert ke tabel users
            $insert_query = "INSERT INTO users (username, password) VALUES ('$username', '$hashed_password')";

            if (mysqli_query($koneksi, $insert_query)) {
                header("Location: login.php?pesan=registrasi_berhasil");
                exit;
            } else {
                $error_message = "Gagal mendaftarkan akun: " . mysqli_error($koneksi);
            }
        }
    }
}

include 'layout/header.php';
?>

<main class="login-body">
    <div class="login-container">
        <div class="login-header">
            <h2>Daftar Akun MMI</h2>
            <p>Buat akun baru Anda</p>
        </div>

        <?php if (!empty($error_message)): ?>
            <div class="alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label for="username"> Username *</label>
                <input type="text" id="username" name="username" placeholder="Masukkan Username Anda" required autocomplete="off">
            </div>

            <div class="form-group">
                <label for="password">Password *</label>
                <input type="password" id="password" name="password" placeholder="Buat password" required>
            </div>

            <div class="form-group">
                <label for="konfirmasi_password">Ulangi Password *</label>
                <input type="password" id="konfirmasi_password" name="konfirmasi_password" placeholder="Ketik ulang password" required>
            </div>

            <button type="submit" class="btn-login">Daftar</button>
        </form>

        <div class="login-footer">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </div>
    </div>
</main>

<?php include 'layout/footer.php'; ?>