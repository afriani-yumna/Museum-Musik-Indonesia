<?php include 'layout/header.php'; ?>

<main>
    <section class="center-container">
        <div class="search-container">
            <form class="search-form" action="Koleksi.php" method="get" role="search">
                <div class="search-box">
                    <input
                        type="search"
                        name="cari"
                        class="search-input"
                        placeholder="Cari lagu, album, dan koleksi..."
                        aria-label="Cari lagu, album, dan koleksi"
                        required
                    >
                    <button type="submit" class="btn-search">Cari</button>
                </div>
            </form>
        </div>
    </section>

    <section id="beranda" class="hero">
        <div class="hero-content">
            <h1>Museum Musik Indonesia</h1>
            <p>
                Melestarikan warisan musik Nusantara dari masa ke masa
                melalui koleksi instrumen, rekaman, dan dokumentasi bersejarah.
            </p>
        </div>
    </section>

    <section id="tentang-singkat">
        <h2>Tentang MMI</h2>
        <div class="about-content">
            <div class="about-text">
                <p>
                    Museum Musik Indonesia (MMI) adalah lembaga kebudayaan
                    yang didedikasikan untuk melestarikan, mendokumentasikan,
                    dan memamerkan warisan musik tradisional maupun modern,
                    baik nasional maupun internasional.
                </p>
                <p>
                    Platform digital MMI menjadi ruang arsip budaya dan
                    kumpulan narasi di balik karya bersejarah untuk
                    menyuarakan kembali identitas kebudayaan musik Indonesia.
                </p>
            </div>
            <div class="about-image">
                <img src="./images/MMI.jpg" alt="Gedung Museum Musik Indonesia">
            </div>
        </div>
    </section>
</main>

<?php include 'layout/footer.php'; ?>