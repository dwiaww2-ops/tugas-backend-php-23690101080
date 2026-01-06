<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Portofolio JUMARTINA</title>
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width-device-width=1.0">
</head>
<body>
    <header>
        <h1>Portofolio Jumartina</h1>
        <p>Selamat Datang di Portofolio Jumartina</p>
        <button id="themeButton">Ubah Tema</button>
    </header>

    <nav>
        <ul>
            <li><a href="#about me">Tentang Saya</a></li>
            <li><a href="#skills">Keahlian</a></li>
            <li><a href="#contact">Kontak</a></li>
        </ul>
    </nav>

    <main>
        <section>
            <p>Form Kontak</p>
            <form action="process.php" method="POST">
                <label for="name">Nama:</label>
                <input type="text" id="name" name="name" required><br><br>
                <label for="message">Pesan:</label>
                <textarea id="message" name="message" required></textarea><br><br>
                <button type="submit">Kirim</button>
            </form>
        </section>
        
        <section class="about me">
            <h2>Tentang Saya</h2>
            <p>Assalamualaikum, Saya Jumartina seorang mahasiswa UNIM BONE angkatan 2023.</p>
            <article>
                <h3>Pengalaman Kerja</h3>
                <p>Pengalaman saya sebagai driver ledies dan rental mobil, dengan fokus pada kenyamanan dan pemeliharaan kendaraan untuk kepuasan pelanggan.</p>
            </article>
            <button id="greetButton">Sapa Saya</button>
            <p id="greeting"></p>
        </section>

        <section class="skills">
            <h4>Keahlian</h4>
            <div class="skills-grid">
               <p class="skills-grid">Mengemudi</p>
               <p class="skills-grid">Pemeliharaan Kendaraan</p>
               <p class="skills-grid">Layanan Pelanggan</p> 
            </div>
        </section>
    </main>

    <aside>
        <h5>Ikuti Saya</h5>
        <ul>
            <li><a href="https://www.instagram.com/jumartina_dai/?igsh=aTdudDRyM2hxMGl6&utm_source=qr#" target="_blank">Instagram</a></li>
            <li><a href="http://www.youtube.com/@jumartinadewy" target="_blank">YouTube</a></li>
        </ul>
        <blockquote>
            "Mengemudi bukan tentang seberapa cepatki sampai nak,tapi bagaimana bisaki buat penumpang'ta diperjalanan menjadi nyaman,aman,dan selamat sampai tujuan." [Jumartina.Ai]
        </blockquote>
    </aside>

    <footer>
        <p>&copy; 2025 Jumartina. Semua hak cipta dilindungi.</p>
        <p>Kontak: jumartina100306@gmail.com | Telepon: 082-344-913-360</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>