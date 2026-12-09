<?php 
session_start();
require_once 'koneksi.php';

$is_admin = false;
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        $is_admin = true;
    }
}

// Logika Pencarian (Search Bar) - Hasil selalu ditampilkan di grid Koleksi.php
$keyword = "";
if (isset($_GET['cari']) && !empty(trim($_GET['cari']))) {
    $keyword = mysqli_real_escape_string($koneksi, trim($_GET['cari']));
    $query = "SELECT * FROM koleksi 
              WHERE nama_koleksi LIKE '%$keyword%' 
                 OR kategori LIKE '%$keyword%' 
                 OR kode_koleksi LIKE '%$keyword%' 
                 OR deskripsi LIKE '%$keyword%' 
              ORDER BY id DESC";
    $result = mysqli_query($koneksi, $query);
} else {
    $query = "SELECT * FROM koleksi ORDER BY id DESC";
    $result = mysqli_query($koneksi, $query);
}

include 'layout/header.php'; 
?>

<main>
    <section id="koleksi">
        <!-- Kotak Pencarian -->
        <form class="search-form" action="Koleksi.php" method="get" role="search">
            <div class="search-box">
                <input
                    type="search"
                    name="cari"
                    class="search-input"
                    value="<?= htmlspecialchars($keyword); ?>"
                    placeholder="Cari lagu, album, dan koleksi..."
                    aria-label="Cari lagu, album, dan koleksi"
                >
                <button type="submit" class="btn-search">Cari</button>
            </div>
        </form>

        <h2>Koleksi Museum</h2>
        <p>Jelajahi berbagai arsip koleksi bersejarah Museum Musik Indonesia.</p>

        <!-- Informasi Hasil Pencarian & Reset -->
        <?php if (!empty($keyword) && $result): ?>
            <p class="search-status">
                Menampilkan hasil pencarian untuk: <strong>"<?= htmlspecialchars($keyword); ?>"</strong> 
                (Ditemukan <?= mysqli_num_rows($result); ?> koleksi) — 
                <a href="Koleksi.php">Tampilkan Semua</a>
            </p>
        <?php endif; ?>

        <!-- Tombol Tambah Koleksi (Khusus Admin) -->
        <?php if ($is_admin): ?>
            <div class="admin-toolbar">
                <a href="tambah-koleksi.php" class="btn-add-koleksi">+ Tambah Koleksi Baru</a>
            </div>
        <?php endif; ?>

        <?php if (!$result): ?>
            <div class="alert-db-error">
                <strong>Error Database:</strong> <?= mysqli_error($koneksi); ?>
            </div>
        <?php endif; ?>

        <!-- Grid Kartu Koleksi -->
        <div class="collection-grid">
            <?php 
            if ($result && mysqli_num_rows($result) > 0): 
                while ($row = mysqli_fetch_assoc($result)): 
                    $id_item = $row['id']; 
                    $nama = $row['nama_koleksi'] ?? 'Tanpa Nama';
                    $desc = $row['deskripsi'] ?? 'Tanpa Deskripsi';
                    $gbr  = $row['gambar'] ?? '';
            ?>
                <div class="collection-item">
                    <div class="collection-image">
                        <img src="images/<?= htmlspecialchars($gbr); ?>" alt="<?= htmlspecialchars($nama); ?>">
                    </div>
                    <h3><?= htmlspecialchars($nama); ?></h3>
                    <p><?= htmlspecialchars($desc); ?></p>
                    
                    <?php if ($is_admin): ?>
                        <div class="admin-actions">
                            <a href="edit_koleksi.php?id=<?= $id_item; ?>" class="btn-edit">Edit</a>
                            <a href="hapus-koleksi.php?id=<?= $id_item; ?>" onclick="return confirm('Yakin ingin menghapus <?= htmlspecialchars($nama); ?>?');" class="btn-delete">Hapus</a>
                        </div>
                    <?php else: ?>
                        <a href="detail_koleksi.php?id=<?= $id_item; ?>" class="btn-detail">Lihat Detail</a>
                    <?php endif; ?>
                </div>
            <?php 
                endwhile; 
            else: 
            ?>
                <p class="empty-state">
                    <?= !empty($keyword) ? 'Tidak ada koleksi yang cocok dengan kata kunci "' . htmlspecialchars($keyword) . '".' : 'Belum ada data koleksi.'; ?>
                </p>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include 'layout/footer.php'; ?>