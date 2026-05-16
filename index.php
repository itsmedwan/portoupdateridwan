<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Muhammad Ridwan | Professional Portfolio</title>
    <!-- Menggunakan font modern agar tampilan lebih fresh dan bersih -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Embed CSS tambahan langsung di sini untuk memastikan tampilan clean & modern */
        :root {
            --primary-color: #2563eb; /* Biru modern */
            --text-dark: #1e293b;
            --text-light: #64748b;
            --bg-light: #f8fafc;
            --card-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05), 0 2px 4px -2px rgb(0 0 0 / 0.05);
            --card-hover-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            margin: 0;
            line-height: 1.6;
        }

        header {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            color: white;
            padding: 80px 20px;
            text-align: center;
        }

        header h1 {
            font-size: 2.8rem;
            font-weight: 700;
            margin: 0 0 10px 0;
            letter-spacing: -0.05em;
        }

        header p {
            font-size: 1.2rem;
            font-weight: 300;
            opacity: 0.9;
            margin: 0;
        }

        nav {
            background-color: white;
            box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1);
            position: sticky;
            top: 0;
            z-index: 50;
            text-align: center;
            padding: 15px 0;
        }

        nav a {
            color: var(--text-dark);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            margin: 0 20px;
            transition: color 0.2s ease;
        }

        nav a:hover {
            color: var(--primary-color);
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 60px 20px;
        }

        .section {
            margin-bottom: 60px;
        }

        .section h2 {
            font-size: 1.8rem;
            font-weight: 700;
            position: relative;
            margin-bottom: 30px;
            color: #0f172a;
        }

        .section h2::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 50px;
            height: 4px;
            background-color: var(--primary-color);
            border-radius: 2px;
        }

        #about p {
            font-size: 1.1rem;
            color: var(--text-light);
            max-width: 800px;
            text-align: justify;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            margin-top: 20px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: var(--card-shadow);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--card-hover-shadow);
            border-color: #bfdbfe;
        }

        .card h3 {
            font-size: 1.4rem;
            margin: 0 0 15px 0;
            color: #0f172a;
        }

        .card p {
            color: var(--text-light);
            font-size: 0.95rem;
            margin-bottom: 25px;
            flex-grow: 1;
        }

        .btn {
            display: inline-block;
            background-color: #f1f5f9;
            color: #334155;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 500;
            font-size: 0.9rem;
            text-align: center;
            transition: all 0.2s ease;
        }

        .card:hover .btn {
            background-color: var(--primary-color);
            color: white;
        }

        footer {
            background-color: #0f172a;
            color: white;
            text-align: center;
            padding: 50px 20px;
            margin-top: 40px;
        }

        footer h3 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .social-icons a {
            color: #94a3b8;
            text-decoration: none;
            margin: 0 10px;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .social-icons a:hover {
            color: white;
        }
    </style>
</head>
<body>

<header>
    <h1>PORTOFOLIO</h1>
    <p>System Analyst &bull; QA Manual Tester &bull; Web Developer</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="#about">About</a>
    <a href="#portfolio">Portfolio</a>
    <a href="#contact">Contact</a>
</nav>

<div class="container">
    
    <!-- Bagian About Me yang sudah disesuaikan secara akademis dan profesional -->
    <section id="about" class="section">
        <p><center>
            <h1>Muhammamad Ridwan</h1>
            Saya adalah mahasiswa program studi <strong>Sistem Informasi di Universitas Budi Luhur</strong>. 
            Berbekal fondasi akademis yang kuat di bidang perancangan sistem dan proses bisnis, saya memfokuskan keahlian profesional saya sebagai seorang <strong>System Analyst</strong> dan <strong>QA Manual Tester</strong>. 
            Saya memiliki spesialisasi dalam melakukan analisis mendalam terhadap kebutuhan sistem (requirement gathering), pemodelan alur bisnis, serta penjaminan kualitas perangkat lunak guna memastikan setiap solusi digital yang dikembangkan berjalan dengan optimal, stabil, dan tepat sasaran.
        </center></p>
    </section>

    <section id="portfolio" class="section">
        <h2>Portofolio Proyek</h2>
        <div class="card-grid">
            
            <!-- Card 1 -->
            <div class="card">
                <div>
                    <h3>Juragan Seragam ERP</h3>
                    <p>Studi kasus komprehensif penjaminan mutu (Quality Assurance) mendalam dan analisis sistem struktural pada platform Enterprise Resource Planning pengelolaan konveksi.</p>
                </div>
                <a href="detail.php?id=juragan" class="btn">Detail Proyek</a>
            </div>

            <!-- Card 2 -->
            <div class="card">
                <div>
                    <h3>One Enterprise</h3>
                    <p>Sistem manajemen kontrol inventaris gudang dan pelaporan transaksi penjualan terintegrasi yang dirancang untuk efisiensi operasional bisnis.</p>
                </div>
                <a href="detail.php?id=one" class="btn">Detail Proyek</a>
            </div>

            <!-- Card 3 (Professional Sourcing Asia - URL disinkronkan ke 'vibe') -->
            <div class="card">
                <div>
                    <h3>Company Profile</h3>
                    <p>Pengembangan platform profil perusahaan digital interaktif untuk Professional Sourcing Asia guna optimalisasi branding layanan rantai pasok global.</p>
                </div>
                <a href="detail.php?id=vibe" class="btn">Detail Proyek</a>
            </div>

        </div>
    </section>

</div>

<footer id="contact">
    <h3>Hubungi Saya</h3>
    <div class="social-icons">
        <a href="https://wa.me/085718385194" target="_blank">WhatsApp</a>
        <span style="color: #475569;">&bull;</span>
        <a href="mailto:onedwan09@gmail.com">Gmail</a>
    </div>
    <p style="margin-top: 30px; font-size: 0.8rem; opacity: 0.5;">&copy; Portofolio 2026 Muhammad Ridwan.</p>
</footer>

</body>
</html>