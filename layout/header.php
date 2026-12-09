<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$page = basename($_SERVER['PHP_SELF']);
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Museum Musik Indonesia (MMI)</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">MUSEUM MUSIK INDONESIA (MMI)</div>
            <ul>
                <li><a href="index.php" class="<?php echo ($page == 'index.php') ? 'active' : ''; ?>">Beranda</a></li>
                <li><a href="kunjungan.php" class="<?php echo ($page == 'kunjungan.php') ? 'active' : ''; ?>">Kunjungan</a></li>
                <li><a href="karya-populer.php" class="<?php echo ($page == 'karya-populer.php' || $page == 'lagu-teratas.php') ? 'active' : ''; ?>">Karya Populer</a></li>
                <li><a href="Koleksi.php" class="<?php echo (strtolower($page) == 'koleksi.php') ? 'active' : ''; ?>">Koleksi</a></li>
                <li><a href="reservasi.php" class="<?php echo ($page == 'reservasi.php') ? 'active' : ''; ?>">Tiket</a></li>

                <?php if (isset($_SESSION['login']) && $_SESSION['login'] === true): ?>
                    <li class="user-profile">
                        <span class="user-name"><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        <a href="logout.php" class="btn-logout" title="Keluar"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </li>
                <?php else: ?>
                    <li>
                        <a href="login.php" class="btn-nav-login <?php echo ($page == 'login.php') ? 'active' : ''; ?>">Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>