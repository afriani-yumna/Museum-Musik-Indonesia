<?php
session_start();
require_once 'koneksi.php';

$tipe     = $_GET['tipe'] ?? 'koleksi';
$is_karya = ($tipe === 'karya');
$redirect = $is_karya ? 'karya-populer.php' : 'Koleksi.php';
$tabel    = $is_karya ? 'karya_populer' : 'koleksi';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: $redirect");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: $redirect");
    exit;
}

$id_item = intval($_GET['id']);

$query_get = "SELECT * FROM $tabel WHERE id = $id_item";
$result    = mysqli_query($koneksi, $query_get);
$data      = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan di database!'); window.location.href='$redirect';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gambar_sql = "";

    if (!empty($_FILES['gambar']['name'])) {
        $gambar = time() . "_" . basename($_FILES['gambar']['name']);
        $tmp    = $_FILES['gambar']['tmp_name'];
        $path   = "images/" . $gambar;

        if (move_uploaded_file($tmp, $path)) {
            if (!empty($data['gambar']) && $data['gambar'] !== 'MMI.jpg' && file_exists("images/" . $data['gambar'])) {
                unlink("images/" . $data['gambar']);
            }
            $gambar_sql = ", gambar='$gambar'";
        }
    }

    if ($is_karya) {
        $badge       = mysqli_real_escape_string($koneksi, trim($_POST['badge']));
        $judul       = mysqli_real_escape_string($koneksi, trim($_POST['judul']));
        $artis       = mysqli_real_escape_string($koneksi, trim($_POST['artis']));
        $tahun       = mysqli_real_escape_string($koneksi, trim($_POST['tahun']));
        $genre       = mysqli_real_escape_string($koneksi, trim($_POST['genre']));
        $durasi      = mysqli_real_escape_string($koneksi, trim($_POST['durasi']));
        $deskripsi   = mysqli_real_escape_string($koneksi, trim($_POST['deskripsi']));
        $daftar_lagu = mysqli_real_escape_string($koneksi, trim($_POST['daftar_lagu']));

        $query = "UPDATE karya_populer SET 
                  badge='$badge', judul='$judul', artis='$artis', tahun='$tahun', 
                  genre='$genre', durasi='$durasi', deskripsi='$deskripsi', daftar_lagu='$daftar_lagu'
                  $gambar_sql 
                  WHERE id=$id_item";
    } else {
        $kode_koleksi = mysqli_real_escape_string($koneksi, trim($_POST['kode_koleksi']));
        $nama         = mysqli_real_escape_string($koneksi, trim($_POST['nama_koleksi']));
        $kategori     = mysqli_real_escape_string($koneksi, trim($_POST['kategori']));
        $tahun        = mysqli_real_escape_string($koneksi, trim($_POST['tahun_perolehan']));
        $deskripsi    = mysqli_real_escape_string($koneksi, trim($_POST['deskripsi']));

        $query = "UPDATE koleksi SET 
                  kode_koleksi='$kode_koleksi', nama_koleksi='$nama', kategori='$kategori', 
                  tahun_perolehan='$tahun', deskripsi='$deskripsi'
                  $gambar_sql 
                  WHERE id=$id_item";
    }

    mysqli_query($koneksi, $query);
    header("Location: $redirect");
    exit;
}

include 'layout/header.php';
?>

<main style="padding: 40px 20px; max-width: 650px; margin: auto;">
    <h2 style="color: #850E35; text-align: center; margin-bottom: 24px;">
        <?= $is_karya ? 'Edit Data Karya Populer' : 'Edit Data Koleksi'; ?>
    </h2>

    <form action="" method="POST" enctype="multipart/form-data" style="background: #FDF6E9; border: 1.5px solid #F3B6C0; padding: 28px; border-radius: 16px; box-shadow: 0 6px 18px rgba(133, 14, 53, 0.06);">
        
        <?php if ($is_karya): ?>
            <!-- FORM EDIT KARYA POPULER -->
            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Label Peringkat (Badge)</label>
                <input type="text" name="badge" value="<?= htmlspecialchars($data['badge'] ?? ''); ?>" required style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Judul Album</label>
                <input type="text" name="judul" value="<?= htmlspecialchars($data['judul'] ?? ''); ?>" required style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Nama Artis / Band</label>
                <input type="text" name="artis" value="<?= htmlspecialchars($data['artis'] ?? ''); ?>" required style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Tahun Rilis</label>
                <input type="number" name="tahun" value="<?= htmlspecialchars($data['tahun'] ?? ''); ?>" required style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Genre Musik</label>
                <input type="text" name="genre" value="<?= htmlspecialchars($data['genre'] ?? ''); ?>" required style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Total Durasi</label>
                <input type="text" name="durasi" value="<?= htmlspecialchars($data['durasi'] ?? ''); ?>" required style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Deskripsi Album</label>
                <textarea name="deskripsi" required style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; height: 100px; box-sizing: border-box; font-family: inherit;"><?= htmlspecialchars($data['deskripsi'] ?? ''); ?></textarea>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Daftar Lagu (Tulis 1 judul lagu per baris)</label>
                <textarea name="daftar_lagu" required style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; height: 160px; box-sizing: border-box; font-family: inherit;"><?= htmlspecialchars($data['daftar_lagu'] ?? ''); ?></textarea>
            </div>

        <?php else: ?>
            <!-- FORM EDIT KOLEKSI -->
            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Kode Registrasi</label>
                <input type="text" name="kode_koleksi" value="<?= htmlspecialchars($data['kode_koleksi'] ?? ''); ?>" required style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Nama Koleksi</label>
                <input type="text" name="nama_koleksi" value="<?= htmlspecialchars($data['nama_koleksi'] ?? ''); ?>" required style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; box-sizing: border-box;">
            </div>
            
            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Kategori</label>
                <select name="kategori" required style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; background: white; box-sizing: border-box;">
                    <option value="Audio Fisik" <?= (isset($data['kategori']) && $data['kategori'] == 'Audio Fisik') ? 'selected' : ''; ?>>Audio Fisik</option>
                    <option value="Alat Musik Tradisional" <?= (isset($data['kategori']) && $data['kategori'] == 'Alat Musik Tradisional') ? 'selected' : ''; ?>>Alat Musik Tradisional</option>
                    <option value="Cetak & Memorabilia" <?= (isset($data['kategori']) && $data['kategori'] == 'Cetak & Memorabilia') ? 'selected' : ''; ?>>Cetak & Memorabilia</option>
                    <option value="Lainnya" <?= (isset($data['kategori']) && $data['kategori'] == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                </select>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Tahun Rilis / Perolehan</label>
                <input type="number" name="tahun_perolehan" value="<?= htmlspecialchars($data['tahun_perolehan'] ?? ''); ?>" required style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; box-sizing: border-box;">
            </div>
            
            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Deskripsi</label>
                <textarea name="deskripsi" required style="width: 100%; padding: 11px; border: 1.5px solid #dcd0d4; border-radius: 8px; height: 100px; box-sizing: border-box; font-family: inherit;"><?= htmlspecialchars($data['deskripsi'] ?? ''); ?></textarea>
            </div>
        <?php endif; ?>
        
        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Gambar Saat Ini</label>
            <?php if (!empty($data['gambar'])): ?>
                <img src="images/<?= htmlspecialchars($data['gambar']); ?>" width="150" style="border-radius: 8px; display: block; border: 1px solid #f0d4d8;">
            <?php else: ?>
                <p style="color: #b71c1c;">Belum ada gambar</p>
            <?php endif; ?>
        </div>
        
        <div style="margin-bottom: 22px;">
            <label style="display: block; margin-bottom: 6px; font-weight: 700; color: #850E35;">Ganti Gambar (Opsional)</label>
            <input type="file" name="gambar" accept="image/*" style="width: 100%; padding: 10px; border: 1.5px solid #dcd0d4; border-radius: 8px; background: white; box-sizing: border-box;">
            <small style="color: #666;">Biarkan kosong jika tidak ingin mengganti gambar.</small>
        </div>
        
        <button type="submit" style="background-color: #ffc107; color: #222; padding: 12px 22px; border: none; border-radius: 8px; cursor: pointer; font-weight: 700; font-size: 15px;">
            <?= $is_karya ? 'Update Karya Populer' : 'Update Koleksi'; ?>
        </button>
        <a href="<?= $redirect; ?>" style="margin-left: 16px; color: #850E35; font-weight: 700; text-decoration: none; font-size: 15px;">Batal</a>
    </form>
</main>

<?php include 'layout/footer.php'; ?>