<?php
session_start();
require_once 'koneksi.php';

// Proteksi Akses
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php?pesan=belum_login&redirect=reservasi.php");
    exit;
}

$is_admin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');

include 'layout/header.php';

$status_proses = false;
$pesan_error = "";
$nama_pemesan = $email_pemesan = $tanggal_kunjungan = $kategori_tiket = $sesi_kunjungan = "";
$total_tarif = 0;

if (!$is_admin && $_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id            = $_SESSION['user_id'] ?? NULL;
    $nama_pemesan       = mysqli_real_escape_string($koneksi, trim($_POST['nama_pemesan'] ?? ''));
    $email_pemesan      = mysqli_real_escape_string($koneksi, trim($_POST['email_pemesan'] ?? ''));
    $tanggal_kunjungan  = mysqli_real_escape_string($koneksi, $_POST['tgl_kunjungan'] ?? '');
    $kategori_tiket     = mysqli_real_escape_string($koneksi, $_POST['kategori_tiket'] ?? '');
    $sesi_kunjungan     = mysqli_real_escape_string($koneksi, $_POST['sesi_kunjungan'] ?? '');
    
    $fasilitas_arr      = $_POST['fasilitas'] ?? [];
    $fasilitas_str      = mysqli_real_escape_string($koneksi, implode(", ", $fasilitas_arr));

    if (empty($nama_pemesan) || empty($email_pemesan) || empty($tanggal_kunjungan) || empty($kategori_tiket) || empty($sesi_kunjungan)) {
        $pesan_error = "Pemesanan gagal, harap isi semua bidang wajib (*).";
    } else {
        if ($kategori_tiket == "pelajar") {
            $total_tarif = 10000;
        } else if ($kategori_tiket == "umum") {
            $total_tarif = 20000;
        } else if ($kategori_tiket == "rombongan") {
            $total_tarif = 15000;
        }

        $query_insert = "INSERT INTO reservasi 
                         (user_id, nama_pemesan, email, tanggal_kunjungan, kategori_tiket, sesi_kunjungan, fasilitas, total_tarif) 
                         VALUES 
                         ('$user_id', '$nama_pemesan', '$email_pemesan', '$tanggal_kunjungan', '$kategori_tiket', '$sesi_kunjungan', '$fasilitas_str', '$total_tarif')";

        if (mysqli_query($koneksi, $query_insert)) {
            $status_proses = true;
        } else {
            $pesan_error = "Gagal menyimpan transaksi ke database: " . mysqli_error($koneksi);
        }
    }
}
?>

<main>
    <?php if ($is_admin): ?>
        <!-- TAMPILAN KHUSUS ADMIN: DAFTAR DATA RESERVASI TIKET -->
        <section id="admin-reservasi">
            <h2>Data Reservasi Tiket Masuk</h2>
            <p class="section-desc">Daftar seluruh pemesanan tiket kunjungan Museum Musik Indonesia yang tercatat di sistem.</p>

            <?php
            $query_data = "SELECT * FROM reservasi ORDER BY id DESC";
            $result_data = mysqli_query($koneksi, $query_data);
            ?>

            <div class="table-card">
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pemesan</th>
                                <th>Email</th>
                                <th>Tanggal Kunjungan</th>
                                <th>Kategori</th>
                                <th>Sesi</th>
                                <th>Fasilitas</th>
                                <th>Total Tarif</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result_data && mysqli_num_rows($result_data) > 0): ?>
                                <?php $no = 1; while ($row = mysqli_fetch_assoc($result_data)): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><strong><?= htmlspecialchars($row['nama_pemesan']); ?></strong></td>
                                        <td><?= htmlspecialchars($row['email']); ?></td>
                                        <td><?= htmlspecialchars($row['tanggal_kunjungan']); ?></td>
                                        <td style="text-transform: capitalize;"><?= htmlspecialchars($row['kategori_tiket']); ?></td>
                                        <td><?= $row['sesi_kunjungan'] == 'sesi_1' ? 'Pagi (09:00 - 12:00)' : 'Siang (13:00 - 16:00)'; ?></td>
                                        <td><?= !empty($row['fasilitas']) ? htmlspecialchars($row['fasilitas']) : '-'; ?></td>
                                        <td><strong>Rp <?= number_format($row['total_tarif'], 0, ',', '.'); ?></strong></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" style="text-align: center; padding: 24px; color: #666;">Belum ada data pemesanan tiket yang masuk.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

    <?php else: ?>
        <!-- TAMPILAN PENGUNJUNG: FORMULIR RESERVASI TIKET -->
        <section id="tiket-kunjungan">
            <h2>Reservasi Tiket Kunjungan</h2>
            <p class="section-desc">Isi formulir di bawah ini untuk melakukan pemesanan tiket kunjungan ke Museum Musik Indonesia.</p>

            <div id="notification-box" style="display: none;"></div>

            <?php if (!empty($pesan_error)): ?>
                <div class="alert-notification alert-danger">
                    <div class="alert-content">
                        <h4>Pemesanan Tiket Gagal</h4>
                        <p><?= $pesan_error; ?></p>
                    </div>
                </div>
            <?php elseif ($status_proses): ?>
                <div class="alert-notification alert-success">
                    <div class="alert-content">
                        <h4>Pemesanan Tiket Berhasil</h4>
                        <p>Terima kasih <strong><?= htmlspecialchars($nama_pemesan); ?></strong>, reservasi tiket Anda telah tersimpan.</p>
                        <p>Total Tarif: <strong>Rp <?= number_format($total_tarif, 0, ',', '.'); ?></strong></p>
                    </div>
                </div>
            <?php endif; ?>

            <form id="ticketForm" action="" method="POST" class="ticket-form" novalidate>
                <div class="form-group">
                    <label for="nama_pemesan">Nama Lengkap Pemesan *</label>
                    <input type="text" id="nama_pemesan" name="nama_pemesan" placeholder="Masukkan nama lengkap Anda" value="<?= htmlspecialchars($nama_pemesan); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email_pemesan">Alamat Email *</label>
                    <input type="email" id="email_pemesan" name="email_pemesan" placeholder="contoh: nama@email.com" value="<?= htmlspecialchars($email_pemesan); ?>" required>
                </div>

                <div class="form-group">
                    <label for="tgl_kunjungan">Tanggal Kunjungan *</label>
                    <input type="date" id="tgl_kunjungan" name="tgl_kunjungan" value="<?= htmlspecialchars($tanggal_kunjungan); ?>" required>
                </div>

                <div class="form-group">
                    <label for="kategori_tiket">Kategori Pengunjung *</label>
                    <select id="kategori_tiket" name="kategori_tiket" required>
                        <option value="">-- Pilih Kategori Tiket --</option>
                        <option value="pelajar" <?= $kategori_tiket == 'pelajar' ? 'selected' : ''; ?>>Pelajar / Mahasiswa (Rp 10.000)</option>
                        <option value="umum" <?= $kategori_tiket == 'umum' ? 'selected' : ''; ?>>Umum (Rp 20.000)</option>
                        <option value="rombongan" <?= $kategori_tiket == 'rombongan' ? 'selected' : ''; ?>>Rombongan (&gt;10 Orang - Rp 15.000)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Pilih Sesi Jam Kunjungan *</label>
                    <div class="radio-group">
                        <label class="radio-option">
                            <input type="radio" name="sesi_kunjungan" value="sesi_1" <?= $sesi_kunjungan == 'sesi_1' ? 'checked' : ''; ?> required> Sesi Pagi (09:00 - 12:00 WIB)
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="sesi_kunjungan" value="sesi_2" <?= $sesi_kunjungan == 'sesi_2' ? 'checked' : ''; ?>> Sesi Siang (13:00 - 16:00 WIB)
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label>Fasilitas / Layanan Tambahan (Opsional)</label>
                    <div class="checkbox-group">
                        <label class="checkbox-option">
                            <input type="checkbox" name="fasilitas[]" value="tour_guide"> Pemandu Tur (Tour Guide)
                        </label>
                        <label class="checkbox-option">
                            <input type="checkbox" name="fasilitas[]" value="audio_guide"> Pemutar Audio Guide Perorangan
                        </label>
                        <label class="checkbox-option">
                            <input type="checkbox" name="fasilitas[]" value="pemandu_isyarat"> Pemandu Bahasa Isyarat
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Pesan Tiket Sekarang</button>
            </form>
        </section>

        <script>
        document.getElementById('ticketForm').addEventListener('submit', function(event) {
            const notifBox = document.getElementById('notification-box');
            const nama = document.getElementById('nama_pemesan').value.trim();
            const email = document.getElementById('email_pemesan').value.trim();
            const tanggal = document.getElementById('tgl_kunjungan').value;
            const kategori = document.getElementById('kategori_tiket').value;
            const sesiSelected = document.querySelector('input[name="sesi_kunjungan"]:checked');
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!nama || !email || !tanggal || !kategori || !sesiSelected) {
                event.preventDefault();
                notifBox.className = 'alert-notification alert-danger';
                notifBox.style.display = 'block';
                notifBox.innerHTML = `
                    <div class="alert-content">
                        <h4>Pemesanan Tiket Gagal</h4>
                        <p>Mohon lengkapi seluruh bidang formulir yang bertanda bintang (*) sebelum mengirim.</p>
                    </div>
                `;
                notifBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            } else if (!emailPattern.test(email)) {
                event.preventDefault();
                notifBox.className = 'alert-notification alert-danger';
                notifBox.style.display = 'block';
                notifBox.innerHTML = `
                    <div class="alert-content">
                        <h4>Pemesanan Tiket Gagal</h4>
                        <p>Format alamat email tidak valid. Gunakan format seperti nama@email.com.</p>
                    </div>
                `;
                notifBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        });
        </script>
    <?php endif; ?>
</main>

<?php include 'layout/footer.php'; ?>