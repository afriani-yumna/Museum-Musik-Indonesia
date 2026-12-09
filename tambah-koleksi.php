<?php
session_start();
require_once 'koneksi.php';

$tipe     = $_GET['tipe'] ?? 'koleksi';
$is_karya = ($tipe === 'karya');
$redirect = $is_karya ? 'karya-populer.php' : 'Koleksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: $redirect");
    exit;
}

$pesan_error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gambar = time() . "_" . basename($_FILES['gambar']['name'] ?? '');
    $tmp    = $_FILES['gambar']['tmp_name'] ?? '';
    $path   = "images/" . $gambar;

    if (!empty($_FILES['gambar']['name']) && move_uploaded_file($tmp, $path)) {
        if ($is_karya) {
            $badge       = mysqli_real_escape_string($koneksi, trim($_POST['badge']));
            $judul       = mysqli_real_escape_string($koneksi, trim($_POST['judul']));
            $artis       = mysqli_real_escape_string($koneksi, trim($_POST['artis']));
            $tahun       = mysqli_real_escape_string($koneksi, trim($_POST['tahun']));
            $genre       = mysqli_real_escape_string($koneksi, trim($_POST['genre']));
            $durasi      = mysqli_real_escape_string($koneksi, trim($_POST['durasi']));
            $deskripsi   = mysqli_real_escape_string($koneksi, trim($_POST['deskripsi']));
            $daftar_lagu = mysqli_real_escape_string($koneksi, trim($_POST['daftar_lagu']));

            $query = "INSERT INTO karya_populer (badge, judul, artis, tahun, genre, durasi, gambar, deskripsi, daftar_lagu) 
                      VALUES ('$badge', '$judul', '$artis', '$tahun', '$genre', '$durasi', '$gambar', '$deskripsi', '$daftar_lagu')";
        } else {
            $kode_koleksi = mysqli_real_escape_string($koneksi, trim($_POST['kode_koleksi']));
            $nama         = mysqli_real_escape_string($koneksi, trim($_POST['nama_koleksi']));
            $kategori     = mysqli_real_escape_string($koneksi, trim($_POST['kategori']));
            $tahun        = mysqli_real_escape_string($koneksi, trim($_POST['tahun_perolehan']));
            $deskripsi    = mysqli_real_escape_string($koneksi, trim($_POST['deskripsi']));

            $query = "INSERT INTO koleksi (kode_koleksi, nama_koleksi, kategori, deskripsi, gambar, tahun_perolehan) 
                      VALUES ('$kode_koleksi', '$nama', '$kategori', '$deskripsi', '$gambar', '$tahun')";
        }

        try {
            if (mysqli_query($koneksi, $query)) {
                header("Location: $redirect");
                exit;
            }
        } catch (mysqli_sql_exception $e) {
            $pesan_error = "Error database: " . $e->getMessage();
        }
    } else {
        $pesan_error = "Gagal mengupload gambar! Pastikan ada gambar yang dipilih.";
    }
}

include 'layout/header.php';
?>

<main style="padding: 40px 20px; max-width: 650px; margin: auto;">
    <h2 style="color: #850E35; text-align: center; margin-bottom: 24px;">
        <?= $is_karya ? 'Tambah Karya Populer Baru' : 'Tambah Koleksi Baru'; ?>
    </h2>
    
    <?php if ($pesan_error != ""): ?>
        <div style="background-color: #fdeaea; color: #b71c1c; border-left: 5px solid #d32f2f; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px;">
            <?= $pesan_error; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data" style="background: #FDF6E9; border: 1.5px solid #F3B6C0; padding: 28px; border-radius: 16px; box-shadow: 0 6px 18px rgba(133, 14, 53, 0.06);">
        
        <?php if ($is_karya): ?>
            <!-- FORM INPUT KARYA POPULER -->
            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Label Peringkat (Badge)</label>
                <input type="text" name="badge" required placeholder="Contoh: #4 Pilihan Kurator" style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Judul Album</label>
                <input type="text" name="judul" required style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Nama Artis / Band</label>
                <input type="text" name="artis" required style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Tahun Rilis</label>
                <input type="number" name="tahun" required placeholder="Contoh: 2008" style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Genre Musik</label>
                <input type="text" name="genre" required placeholder="Contoh: Garage Rock, Rock and Roll" style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Total Durasi</label>
                <input type="text" name="durasi" required placeholder="Contoh: 43:19" style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Deskripsi Album</label>
                <textarea name="deskripsi" required style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; height: 100px; box-sizing: border-box; font-family: inherit;"></textarea>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Daftar Lagu (Tulis 1 judul lagu per baris)</label>
                <textarea name="daftar_lagu" required placeholder="Racun Dunia&#10;Silat Lidah&#10;I Love U Bibeh" style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; height: 150px; box-sizing: border-box; font-family: inherit;"></textarea>
            </div>

        <?php else: ?>
            <!-- FORM INPUT KOLEKSI -->
            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Kode Registrasi (Contoh: MMI-AM-007)</label>
                <input type="text" name="kode_koleksi" required style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Nama Koleksi</label>
                <input type="text" name="nama_koleksi" required style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Kategori</label>
                <select name="kategori" required style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; background: white; box-sizing: border-box;">
                    <option value="Audio Fisik">Audio Fisik</option>
                    <option value="Alat Musik Tradisional">Alat Musik Tradisional</option>
                    <option value="Cetak & Memorabilia">Cetak & Memorabilia</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Tahun Rilis / Perolehan</label>
                <input type="number" name="tahun_perolehan" required placeholder="Contoh: 1995" style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Deskripsi</label>
                <textarea name="deskripsi" required style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; height: 100px; box-sizing: border-box; font-family: inherit;"></textarea>
            </div>
        <?php endif; ?>

        <div style="margin-bottom: 22px;">
            <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Upload Gambar</label>
            <input type="file" name="gambar" accept="image/*" required style="width: 100%; padding: 10px; border: 1.5px solid #dcd0d4; border-radius: 8px; background: white; box-sizing: border-box;">
        </div>

        <button type="submit" style="background-color: #2e7d32; color: white; padding: 12px 22px; border: none; border-radius: 8px; cursor: pointer; font-weight: 700; font-size: 15px;">
            <?= $is_karya ? 'Simpan Karya Populer' : 'Simpan Koleksi'; ?>
        </button>
        
        <a href="<?= $redirect; ?>" style="margin-left: 16px; color: #850E35; font-weight: 700; text-decoration: none; font-size: 15px;">Batal</a>
    </form>
</main>

<?php include 'layout/footer.php'; ?>
