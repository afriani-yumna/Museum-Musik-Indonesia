<?php
session_start();
require_once 'koneksi.php';

$tipe     = $_GET['tipe'] ?? 'koleksi';
$redirect = ($tipe === 'karya') ? 'karya-populer.php' : 'Koleksi.php';
$tabel    = ($tipe === 'karya') ? 'karya_populer' : 'koleksi';

if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin' && isset($_GET['id'])) {
    $id_item = intval($_GET['id']);
    
    // Cari gambar berdasarkan ID angka
    $get_gambar = mysqli_query($koneksi, "SELECT gambar FROM $tabel WHERE id = $id_item");
    
    if ($get_gambar && mysqli_num_rows($get_gambar) > 0) {
        $row = mysqli_fetch_assoc($get_gambar);
        
        // Jangan hapus gambar default MMI.jpg jika dipakai bersama
        if (!empty($row['gambar']) && $row['gambar'] !== 'MMI.jpg' && file_exists("images/" . $row['gambar'])) {
            unlink("images/" . $row['gambar']);
        }

        // Hapus data dari tabel terkait
        mysqli_query($koneksi, "DELETE FROM $tabel WHERE id = $id_item");
    }
}

header("Location: $redirect");
exit;
?>