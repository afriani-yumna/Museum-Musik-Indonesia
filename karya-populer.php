<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'koneksi.php';

$is_admin = (isset($_SESSION['login']) && $_SESSION['login'] === true && isset($_SESSION['role']) && $_SESSION['role'] === 'admin');

$query = "SELECT * FROM karya_populer ORDER BY id ASC";
$result = mysqli_query($koneksi, $query);

include 'layout/header.php';
?>

<style>
    .modern-section {
        max-width: 1150px;
        margin: 40px auto 60px auto;
        padding: 0 24px;
    }
    .section-header {
        text-align: center;
        margin-bottom: 35px;
    }
    .section-header h2 {
        color: #800020;
        font-size: 34px;
        font-weight: 800;
        margin-bottom: 12px;
    }
    .section-header h2::after {
        display: none !important;
    }
    .section-header .accent-line {
        width: 70px;
        height: 4px;
        background: linear-gradient(90deg, #800020, #e06377);
        margin: 0 auto 16px auto;
        border-radius: 99px;
    }
    .section-header p {
        color: #666;
        font-size: 16px;
        max-width: 600px;
        margin: 0 auto;
    }
    .admin-toolbar {
        text-align: right;
        margin-bottom: 22px;
    }
    .btn-add-karya {
        display: inline-block;
        background-color: #2e7d32;
        color: #ffffff;
        padding: 10px 18px;
        text-decoration: none;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
    }
    .album-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 28px;
        align-items: stretch;
    }
    .album-card {
        background: #ffffff;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(128, 0, 32, 0.06);
        border: 1px solid #f0e4e6;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        display: flex;
        flex-direction: column;
    }
    .album-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 35px rgba(128, 0, 32, 0.14);
    }
    .card-cover-wrap {
        position: relative;
        background: linear-gradient(135deg, #fff5f6 0%, #fbe8eb 100%);
        padding: 46px 20px 24px 20px;
        text-align: center;
    }
    .card-cover-wrap img {
        width: 185px;
        height: 185px;
        object-fit: cover;
        border-radius: 14px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.16);
        display: inline-block;
    }
    .rank-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        background: #800020;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 99px;
        box-shadow: 0 4px 10px rgba(128, 0, 32, 0.25);
    }
    .card-body {
        padding: 22px 24px 26px 24px;
        text-align: center;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .album-title {
        color: #1f1f1f;
        font-size: 20px;
        font-weight: 700;
        margin: 0 0 6px 0;
    }
    .artist-name {
        color: #800020;
        font-weight: 600;
        font-size: 15px;
        margin: 0 0 14px 0;
    }
    .meta-tags {
        display: flex;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }
    .meta-tag {
        background: #fdf2f4;
        color: #800020;
        font-size: 12px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 6px;
    }
    .btn-modern {
        display: block;
        width: 100%;
        box-sizing: border-box;
        background: linear-gradient(135deg, #800020 0%, #a81c3e 100%);
        color: #ffffff !important;
        text-decoration: none;
        padding: 12px 20px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        transition: opacity 0.2s ease;
    }
    .btn-modern:hover {
        opacity: 0.9;
    }
    .admin-actions {
        display: flex;
        gap: 10px;
        margin-top: 10px;
    }
    .btn-edit, .btn-delete {
        flex: 1;
        padding: 9px 12px;
        text-decoration: none;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        text-align: center;
    }
    .btn-edit {
        background-color: #ffc107;
        color: #222222;
    }
    .btn-delete {
        background-color: #d32f2f;
        color: #ffffff;
    }
</style>

<main>
    <section class="modern-section">
        <div class="section-header">
            <h2>Karya Populer</h2>
            <div class="accent-line"></div>
            <p>Eksplorasi album ikonik dan band legendaris yang menjadi arsip emas di Museum Musik Indonesia.</p>
        </div>

        <!-- Tombol Tambah menyatu ke tambah_koleksi.php -->
        <?php if ($is_admin): ?>
            <div class="admin-toolbar">
                <a href="tambah_koleksi.php?tipe=karya" class="btn-add-karya">+ Tambah Karya Populer</a>
            </div>
        <?php endif; ?>

        <div class="album-grid">
            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): 
                    $list_lagu = array_filter(array_map('trim', explode("\n", $row['daftar_lagu'])));
                    $jumlah_lagu = count($list_lagu);
                ?>
                    <div class="album-card">
                        <div class="card-cover-wrap">
                            <span class="rank-badge"><?= htmlspecialchars($row['badge'] ?? 'Karya Pilihan'); ?></span>
                            <img src="images/<?= htmlspecialchars($row['gambar']); ?>" alt="<?= htmlspecialchars($row['artis'] . ' - ' . $row['judul']); ?>">
                        </div>
                        <div class="card-body">
                            <div>
                                <h3 class="album-title"><?= htmlspecialchars($row['judul']); ?></h3>
                                <p class="artist-name"><?= htmlspecialchars($row['artis']); ?> • <?= htmlspecialchars($row['tahun']); ?></p>
                                <div class="meta-tags">
                                    <span class="meta-tag"><?= htmlspecialchars($row['genre']); ?></span>
                                    <span class="meta-tag"><?= $jumlah_lagu; ?> Lagu</span>
                                    <span class="meta-tag"><?= htmlspecialchars($row['durasi']); ?></span>
                                </div>
                            </div>

                            <div>
                                <a href="lagu-teratas.php?id=<?= $row['id']; ?>" class="btn-modern">Lihat Album →</a>
                                
                                <!-- Tombol Edit & Hapus menyatu ke edit_koleksi.php dan hapus_koleksi.php -->
                                <?php if ($is_admin): ?>
                                    <div class="admin-actions">
                                        <a href="edit_koleksi.php?tipe=karya&id=<?= $row['id']; ?>" class="btn-edit">Edit</a>
                                        <a href="hapus_koleksi.php?tipe=karya&id=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus album <?= htmlspecialchars($row['judul']); ?>?');" class="btn-delete">Hapus</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="grid-column: 1 / -1; text-align: center; color: #666;">Belum ada data karya populer.</p>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include 'layout/footer.php'; ?>