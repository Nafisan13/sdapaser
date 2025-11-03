<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SDAPASER</title>
    <link rel="stylesheet" href="./css/style.css" />

    <!-- icons -->
    <link rel="stylesheet" type="text/css"
        href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css" />
    <link rel="stylesheet" type="text/css"
        href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/light/style.css" />
    <link rel="stylesheet" type="text/css"
        href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/fill/style.css" />
</head>

<body>
    <header>
        <nav>
            <img src="./img/logo-paser.png" alt="" />
            <div class="title">
                <h6>SDA SETDA</h6>
                <span>KAB.PASER</span>
            </div>
        </nav>
        <nav>
            <ul>
                <li>
                    <div class="dropdown">
                        <button class="dropbtn">
                            Informasi <i class="ph ph-caret-down"></i>
                        </button>
                        <div class="dropdown-content">
                            <a href="#layanan">Layanan</a>
                            <a href="#kontak">Kontak Kami</a>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="dropdown2">
                        <button class="dropbtn2">
                            Sub.Koordinator <i class="ph ph-caret-down"></i>
                        </button>
                        <div class="dropdown-content2">
                            <a href="/login/pertambangan">Bidang Pertambangan dan Lingkungan Hidup</a>
                            <a href="/login/pertanian">Bidang Pertanian, Kehutanan, Kelautan</a>
                            <a href="/login/energi">Bidang Energi dan Air</a>
                        </div>
                    </div>
                </li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <main>
            <div class="container">
                <h4>Selamat Datang</h4>
                <p>
                    Website Pemerintah Kabupaten Paser Sekretariat Daerah BAGIAN SDA
                </p>
                <a href="/lapor" class="lapor-btn">
                    <i class="ph-fill ph-chats"></i> Lapor
                </a>
            </div>
            <img class="garuda" src="./img/lambang-negara.png" alt="" />
        </main>
    </section>

    <section class="layanan">
        <div id="layanan">
            <h4>Layanan</h4>
            <p class="p-layanan">
                Layanan pengaduan untuk menyampaikan keluhan atau masukan terkait
                layanan kami. Akses informasi terbaru mengenai kebijakan, program, dan kegiatan kami.
            </p>
            <div class="container">
                <div class="card">
                    <img src="./img/icon/lapor.png" alt="">
                    <h5>Pengaduan</h5>
                </div>
                <div class="card">
                    <img src="./img/icon/info.png" alt="">
                    <h5>Informasi</h5>
                </div>
            </div>
        </div>
    </section>

    <section class="pimpinan">
        <div id="kontak">
            <h4>Kontak Kami</h4>
            <div class="container">
                <div class="card-pimpinan">
                    <h6>Pimpinan</h6>
                    <img src="./img/pimpinan.jpg" alt="" />
                    <h5>Khozinatul Asror, S.Sos, M.Si</h5>
                    <span>Kepala Bagian SDA</span>
                </div>
                <div class="card-kontak">
                    <form action="">
                        <ul>
                            <label for="nama">Nama <span>*</span></label>
                            <input id="nama" type="text" name="nama">
                        </ul>
                        <ul>
                            <label for="email">Email <span>(opsional)</span></label>
                            <input id="email" type="email" name="email" autocomplete="off">
                        </ul>
                        <ul>
                            <label for="pesan">Pesan <span>*</span></label>
                            <textarea name="pesan" id="pesan" cols="" rows="5"></textarea>
                        </ul>
                        <button type="submit">Kirim</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="footer">
        <div class="container">
            <p>© 2025 Bagian SDA Setda Kab.Paser. All rights reserved.</p>
        </div>
    </section>

    <script src="./js/script.js"></script>
</body>

</html>
