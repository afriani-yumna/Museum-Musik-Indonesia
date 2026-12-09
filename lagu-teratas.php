<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'koneksi.php';
include 'layout/header.php';

// Ambil ID album dari parameter URL ?id=...
$id = intval($_GET['id'] ?? 0);

// Jika ada ID spesifik, ambil data album tersebut; jika tidak, ambil urutan pertama
$query = $id > 0 
    ? "SELECT * FROM karya_populer WHERE id = $id LIMIT 1" 
    : "SELECT * FROM karya_populer ORDER BY id ASC LIMIT 1";

$res = mysqli_query($koneksi, $query);
$row = mysqli_fetch_assoc($res);

$data = [
    'judul'     => $row['judul'] ?? 'Data Album Tidak Ditemukan',
    'alt'       => 'Album ' . ($row['judul'] ?? ''),
    'gambar'    => 'images/' . ($row['gambar'] ?? 'MMI.jpg'),
    'tahun'     => $row['tahun'] ?? '-',
    'genre'     => $row['genre'] ?? '-',
    'durasi'    => $row['durasi'] ?? '-',
    'deskripsi' => nl2br(htmlspecialchars($row['deskripsi'] ?? '')),
    'lagu'      => array_filter(array_map('trim', explode("\n", $row['daftar_lagu'] ?? '')))
];
?>

<style>
    #lagu-teratas {
        max-width: 1120px;
        margin: 15px auto 55px auto;
        padding: 15px 24px;
    }

    .back-bar {
        margin-bottom: 18px;
    }

    .btn-back-album {
        display: inline-block;
        color: #850E35;
        text-decoration: none;
        font-weight: 700;
        font-size: 14px;
        background-color: #FDF6E9;
        padding: 9px 18px;
        border-radius: 10px;
        border: 1.5px solid #F3B6C0;
        transition: background-color 0.2s ease, transform 0.2s ease;
    }

    .btn-back-album:hover {
        background-color: #f9ebed;
        transform: translateX(-2px);
    }

    #lagu-teratas > h2 {
        color: #850E35;
        font-size: 32px;
        font-weight: 800;
        text-align: center;
        margin-bottom: 28px;
    }

    /* Tata letak 2 kolom utama: Kiri (Sampul & Daftar Lagu), Kanan (Info & Deskripsi) */
    #lagu-teratas .collection-grid {
        display: grid;
        grid-template-columns: 1fr 1.85fr;
        gap: 26px;
        align-items: start;
    }

    @media (max-width: 850px) {
        #lagu-teratas .collection-grid {
            grid-template-columns: 1fr;
        }
    }

    .collection-lagu {
        background-color: #FDF6E9;
        border: 1.5px solid #F3B6C0;
        border-radius: 18px;
        padding: 26px 22px;
        box-shadow: 0 6px 18px rgba(133, 14, 53, 0.06);
    }

    .collection-lagu img {
        width: 100%;
        max-width: 210px;
        height: auto;
        border-radius: 12px;
        border: 2px solid #F3B6C0;
        display: block;
        margin: 0 auto 20px auto;
        box-shadow: 0 6px 14px rgba(133, 14, 53, 0.14);
    }

    .collection-daftar-lagu h3 {
        font-size: 20px;
        font-weight: 800;
        color: #850E35;
        margin-bottom: 6px;
        text-align: center;
    }

    .collection-daftar-lagu p {
        font-weight: 700;
        font-size: 14px;
        color: #EE6983;
        margin-bottom: 14px;
        text-align: center;
    }

    .collection-daftar-lagu ul {
        counter-reset: song-counter;
        padding-left: 0;
        list-style: none;
        background-color: #ffffff;
        border: 1px solid #f0d4d8;
        border-radius: 12px;
        overflow: hidden;
    }

    .collection-daftar-lagu ul li {
        font-size: 14px;
        padding: 10px 14px;
        border-bottom: 1px solid #f5e6e8;
        color: #333333;
        display: flex;
        align-items: center;
    }

    .collection-daftar-lagu ul li:last-child {
        border-bottom: none;
    }

    .collection-daftar-lagu ul li:hover {
        background-color: #fdf6e9;
    }

    .collection-daftar-lagu ul li::before {
        counter-increment: song-counter;
        content: counter(song-counter) ".";
        font-weight: 800;
        color: #850E35;
        margin-right: 10px;
        min-width: 22px;
    }

    .album-info-detail {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .album-info-detail > h3 {
        font-size: 20px;
        font-weight: 800;
        color: #850E35;
        margin: 0;
    }

    /* 3 Kotak Info Sejajar Menyamping */
    #lagu-teratas .info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }

    @media (max-width: 600px) {
        #lagu-teratas .info-grid {
            grid-template-columns: 1fr;
        }
    }

    #lagu-teratas .info-box {
        background-color: #FDF6E9;
        border: 1.5px solid #F3B6C0;
        border-radius: 14px;
        padding: 18px 16px;
        text-align: center;
        box-shadow: 0 4px 12px rgba(133, 14, 53, 0.05);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    #lagu-teratas .info-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 18px rgba(133, 14, 53, 0.1);
    }

    #lagu-teratas .info-box h4 {
        font-size: 12.5px;
        font-weight: 800;
        text-transform: uppercase;
        color: #EE6983;
        margin-bottom: 6px;
        letter-spacing: 0.6px;
    }

    #lagu-teratas .info-box p {
        color: #850E35;
        font-size: 15.5px;
        font-weight: 700;
        margin: 0;
    }

    .album-description {
        background-color: #FDF6E9;
        border: 1.5px solid #F3B6C0;
        border-radius: 16px;
        padding: 26px 24px;
        box-shadow: 0 6px 16px rgba(133, 14, 53, 0.05);
    }

    .album-description h3 {
        color: #850E35;
        font-size: 19px;
        font-weight: 800;
        margin: 0 0 12px 0;
        border-bottom: 1px solid #f5dce0;
        padding-bottom: 10px;
    }

    .album-description p {
        color: #333333;
        font-size: 15px;
        text-align: justify;
        line-height: 1.75;
        margin: 0;
    }
</style>

<main>
    <section id="lagu-teratas">
        <div class="back-bar">
            <a href="karya-populer.php" class="btn-back-album">← Kembali ke Karya Populer</a>
        </div>

        <h2>Detail Album & Lagu Teratas</h2>
        
        <div class="collection-grid">
            <!-- Kolom Kiri: Sampul Album & Daftar Lagu -->
            <div class="collection-lagu">
                <img src="<?= htmlspecialchars($data['gambar']); ?>" alt="<?= htmlspecialchars($data['alt']); ?>">
                <div class="collection-daftar-lagu">
                    <h3><?= htmlspecialchars($data['judul']); ?></h3>
                    <p>Daftar Lagu</p>
                    <ul>
                        <?php foreach ($data['lagu'] as $lagu): ?>
                            <li><?= htmlspecialchars($lagu); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <div class="album-info-detail">
                <h3>Informasi Album</h3>
                <div class="info-grid">
                    <div class="info-box">
                        <h4>Tahun Rilis</h4>
                        <p id="albumYear"><?= htmlspecialchars($data['tahun']); ?></p>
                    </div>
                    <div class="info-box">
                        <h4>Genre</h4>
                        <p id="albumGenre"><?= htmlspecialchars($data['genre']); ?></p>
                    </div>
                    <div class="info-box">
                        <h4>Durasi</h4>
                        <p id="albumDuration"><?= htmlspecialchars($data['durasi']); ?></p>
                    </div>
                </div>

                <div class="album-description">
                    <h3>Deskripsi Album</h3>
                    <p><?= $data['deskripsi']; ?></p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'layout/footer.php'; ?>