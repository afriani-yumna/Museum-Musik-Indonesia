<?php
session_start();
require_once 'koneksi.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID Koleksi tidak ditemukan!'); window.location.href='Koleksi.php';</script>";
    exit;
}

$id_item = mysqli_real_escape_string($koneksi, $_GET['id']);

$query = "SELECT * FROM koleksi WHERE id = '$id_item'";
$result = mysqli_query($koneksi, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    echo "<script>alert('Data Koleksi tidak ditemukan!'); window.location.href='Koleksi.php';</script>";
    exit;
}

$data = mysqli_fetch_assoc($result);

$nama = htmlspecialchars($data['nama_koleksi'] ?? 'Tanpa Nama');
$desc = nl2br(htmlspecialchars($data['deskripsi'] ?? 'Tanpa Deskripsi')); 
$gbr = htmlspecialchars($data['gambar'] ?? '');
$kode_arsip = htmlspecialchars($data['kode_koleksi'] ?: 'Belum Ada Kode');
$kategori = htmlspecialchars($data['kategori'] ?: 'Umum');
$tahun = htmlspecialchars($data['tahun_perolehan'] ?: '-');

include 'layout/header.php';
?>

<style>
    body {
        background-color: #fbf9f6 !important;
    }
    #detail-koleksi {
        max-width: 1100px;
        margin: 35px auto 65px auto;
        padding: 0 24px;
    }
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #800020;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        background-color: #fdf6e9;
        border: 1.5px solid #f3b6c0;
        padding: 9px 18px;
        border-radius: 10px;
        margin-bottom: 24px;
        transition: background-color 0.2s, transform 0.2s;
    }
    .btn-back:hover {
        background-color: #fae8ea;
        transform: translateX(-2px);
    }
    .detail-card {
        display: grid;
        grid-template-columns: 400px 1fr;
        gap: 34px;
        background-color: #fdf6e9;
        border: 1.5px solid #f3b6c0;
        border-radius: 20px;
        padding: 34px;
        box-shadow: 0 10px 28px rgba(128, 0, 32, 0.06);
        align-items: stretch;
    }
    @media (max-width: 860px) {
        .detail-card {
            grid-template-columns: 1fr;
            padding: 24px;
        }
    }
    .detail-media {
        background-color: #ffffff;
        border: 1.5px solid #f3b6c0;
        border-radius: 16px;
        padding: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
    }
    .detail-media img {
        width: 100%;
        max-height: 380px;
        object-fit: cover;
        border-radius: 12px;
        display: block;
    }
    .no-image-box {
        width: 100%;
        height: 320px;
        background: #fdf2f4;
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #b56576;
        gap: 8px;
    }
    .detail-info {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .category-badge {
        display: inline-block;
        width: fit-content;
        background-color: #800020;
        color: #ffffff;
        font-size: 12.5px;
        font-weight: 700;
        padding: 5px 14px;
        border-radius: 99px;
        letter-spacing: 0.4px;
        margin-bottom: 14px;
    }
    .detail-info h2 {
        color: #800020;
        font-size: 30px;
        font-weight: 800;
        margin: 0 0 16px 0;
        line-height: 1.25;
        text-align: left;
    }
    .detail-info h2::after {
        display: none !important;
    }
    .detail-desc {
        color: #4a2c32;
        font-size: 15.5px;
        line-height: 1.75;
        margin: 0 0 26px 0;
        text-align: justify;
    }
    .spec-box {
        background-color: #ffffff;
        border: 1.5px solid #f3b6c0;
        border-radius: 16px;
        padding: 20px 22px;
        margin-top: auto;
    }
    .spec-box h3 {
        color: #800020;
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 16px 0;
        display: flex;
        align-items: center;
        gap: 8px;
        border-bottom: 1px solid #f7dce0;
        padding-bottom: 10px;
    }
    .spec-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }
    @media (max-width: 600px) {
        .spec-grid {
            grid-template-columns: 1fr;
        }
    }
    .spec-item {
        background-color: #fdf6e9;
        border: 1px solid #f3b6c0;
        border-radius: 12px;
        padding: 14px 12px;
        text-align: center;
    }
    .spec-item .spec-icon {
        color: #e06377;
        font-size: 18px;
        margin-bottom: 6px;
    }
    .spec-item .spec-label {
        display: block;
        color: #9e4758;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        margin-bottom: 4px;
    }
    .spec-item .spec-value {
        display: block;
        color: #2b181c;
        font-size: 14.5px;
        font-weight: 700;
        word-break: break-word;
    }
</style>

<main>
    <section id="detail-koleksi">
        <a href="Koleksi.php" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali ke Koleksi</a>
        
        <div class="detail-card">
            <div class="detail-media">
                <?php if(!empty($gbr)): ?>
                    <img src="images/<?= $gbr; ?>" alt="<?= $nama; ?>">
                <?php else: ?>
                    <div class="no-image-box">
                        <i class="fas fa-compact-disc fa-2x"></i>
                        <span>Gambar tidak tersedia</span>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="detail-info">
                <div>
                    <span class="category-badge"><i class="fas fa-tag"></i> Kategori: <?= $kategori; ?></span>
                    <h2><?= $nama; ?></h2>
                    <p class="detail-desc"><?= $desc; ?></p>
                </div>

                <div class="spec-box">
                    <h3><i class="fas fa-info-circle"></i> Identitas & Spesifikasi Koleksi</h3>
                    <div class="spec-grid">
                        <div class="spec-item">
                            <div class="spec-icon"><i class="fas fa-barcode"></i></div>
                            <span class="spec-label">Kode Registrasi</span>
                            <span class="spec-value"><?= $kode_arsip; ?></span>
                        </div>
                        <div class="spec-item">
                            <div class="spec-icon"><i class="fas fa-calendar-alt"></i></div>
                            <span class="spec-label">Tahun Rilis</span>
                            <span class="spec-value"><?= $tahun; ?></span>
                        </div>
                        <div class="spec-item">
                            <div class="spec-icon"><i class="fas fa-shield-alt"></i></div>
                            <span class="spec-label">Kondisi Fisik</span>
                            <span class="spec-value">Terawat</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'layout/footer.php'; ?>