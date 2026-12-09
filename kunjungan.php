<?php include 'layout/header.php'; ?>

<main>
    <section id="kunjungan">
        <h2>Informasi Kunjungan</h2>
        <p>Rencanakan kedatangan Anda ke Museum Musik Indonesia di Kota Malang.</p>

        <div class="collection-grid">
            <div class="info-box">
                <div>
                    <h3>Jam Operasional</h3>
                    <p><strong>Selasa - Minggu:</strong> 09.00 - 21.00 WIB</p>
                    <p><strong>Senin:</strong> Tutup</p>
                </div>
            </div>

            <div class="info-box">
                <div>
                    <h3>Harga Tiket</h3>
                    <p><strong>Pelajar / Mahasiswa:</strong> Rp 10.000 / orang</p>
                    <p><strong>Umum:</strong> Rp 15.000 / orang</p>
                    <p><strong>Rombongan:</strong> Rp 8.000 / 10 orang</p>
                </div>
                <a href="reservasi.php" class="btn-card-ticket">Pesan Tiket Sekarang</a>
            </div>

            <div class="info-box">
                <div>
                    <h3>Aturan Kunjungan</h3>
                    <p>1. Boleh mengambil foto tanpa menggunakan <em>flash</em>.</p>
                    <p>2. Dilarang membawa makanan &amp; minuman ke area pameran.</p>
                    <p>3. Dilarang menyentuh koleksi fisik tanpa pemandu.</p>
                </div>
            </div>
        </div>

        <div class="maps-container">
            <h3>Lokasi Museum</h3>
            <p>Jl. Soekarno Hatta Indah IV No. 18, Mojolangu, Kec. Lowokwaru, Kota Malang, Jawa Timur 65142</p>
            <div>
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3951.493863486241!2d112.6247!3d-7.9478!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e788280f339d4e5%3A0x6b876d75d31b262a!2sMuseum%20Musik%20Indonesia!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
                    width="100%" 
                    height="350" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </section>
</main>

<?php include 'layout/footer.php'; ?>