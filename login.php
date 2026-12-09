<?php
session_start();
require_once 'koneksi.php';

if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: index.php");
    exit;
}

$error_message = "";
$success_message = "";

if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] === 'belum_login') {
        $error_message = "Silakan login terlebih dahulu untuk pesan tiket!";
    } elseif ($_GET['pesan'] === 'registrasi_berhasil') {
        $success_message = "Akun berhasil dibuat! Silakan login.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($koneksi, trim($_POST['username'] ?? ''));
    $password = trim($_POST['password'] ?? '');

    // Cek User di Database
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($koneksi, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user_data = mysqli_fetch_assoc($result);

        // Verifikasi password (bisa plaintext atau password_verify jika di-hash)
        if ($password === $user_data['password'] || password_verify($password, $user_data['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['user_id'] = $user_data['id'];
            $_SESSION['username'] = $user_data['username'];
            
            // TAMBAHAN: Simpan role ke dalam Session untuk mendeteksi Admin
            $_SESSION['role'] = $user_data['role'] ?? 'user'; 

            // Jika yang login adalah admin, arahkan ke halaman Koleksi. Jika bukan, ke reservasi.
            if ($_SESSION['role'] === 'admin') {
                header("Location: Koleksi.php");
                exit;
            } else {
                $redirect = $_GET['redirect'] ?? 'reservasi.php';
                header("Location: " . $redirect);
                exit;
            }
        } else {
            $error_message = "Username atau password salah!";
        }
    } else {
        $error_message = "Username atau password salah!";
    }
}

include 'layout/header.php';
?>

<main class="login-body">
    <div class="login-container">
        <div class="login-header">
            <h2>Login MMI</h2>
            <p> Username Anda</p>
        </div>

        <?php if (!empty($error_message)): ?>
            <div class="alert-danger" style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 15px; border-radius: 5px;">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success_message)): ?>
            <div class="alert-success" style="background-color: #d4edda; color: #155724; padding: 10px; margin-bottom: 15px; border-radius: 5px;">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Contoh: Afriani Yumna" required autocomplete="off">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn-login" style="background-color: #850e35; color: white; padding: 10px; border: none; width: 100%; border-radius: 5px; cursor: pointer; font-weight: bold;">Masuk</button>
        </form>

        <div class="login-footer" style="text-align: center; margin-top: 15px;">
            Belum punya akun? <a href="pendaftaran.php">Daftar sekarang</a>
        </div>
    </div>
</main>

<?php include 'layout/footer.php'; ?>