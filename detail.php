<?php
// Data Project Lengkap (QA, System Analyst, & Web Development)
$projects = [
    'juragan' => [
        'nama' => 'Juragan Seragam ERP',
        'peran' => 'System Analyst, Fullstack Developer & QA Manual Tester',
        'kategori' => 'qa_sa', 
        'deskripsi' => 'Sistem Enterprise berbasis website untuk pengelolaan operasional konveksi secara menyeluruh.',
        'link' => 'https://juraganseragam.free.nf/',
        'test_plan_link' => 'https://docs.google.com/document/d/1qmdZN8KM9JqT-GduPPNtmrjjnuSfUVG-/edit?usp=drive_link',
        'test_case_link' => 'https://docs.google.com/spreadsheets/d/1etlDa5zuEpop2vNqxTmTDQF7yaso3WW4/edit?usp=sharing',
    ],
    'one' => [
        'nama' => 'One Enterprise',
        'peran' => 'System Analyst, Fullstack Developer & QA Manual Tester',
        'kategori' => 'allrole', 
        'deskripsi' => 'Sistem manajemen stok gudang terintegrasi.',
        'link' => 'https://oneenterprise.free.nf/login.php',
        'test_plan_link' => '#', 
        'test_case_link' => '#', 
    ],
    'keysha_beauty' => [
        'nama' => 'Keysha Beauty Salon Booking System',
        'peran' => 'System Analyst & Web Developer',
        'kategori' => 'web_dev', 
        'deskripsi' => 'Pengembangan sistem pemesanan jadwal layanan salon berbasis web untuk mengotomatisasi antrean pelanggan dan pengelolaan jadwal kapster.',
        'link' => '#',
        'tech_stack' => 'React.js, Node.js, Express, MongoDB, Figma',
        'test_plan_link' => '#',
        'test_case_link' => '#'
    ],
    'vibe' => [
        'nama' => 'Professional Company Profile Website',
        'peran' => 'Web Developer With AI (Vibe Coding)',
        'kategori' => 'vibe', 
        'deskripsi' => 'Proyek ini merupakan pengembangan platform digital interaktif untuk Professional Sourcing Asia yang bergerak di bidang keagenan, manajemen logistik, dan rantai pasok (supply chain) internasional. Melalui pendekatan ilmiah bidang Sistem Informasi, platform ini dirancang untuk menjembatani kebutuhan ekspansi bisnis korporat global secara digital, memastikan informasi layanan disajikan dengan arsitektur yang terstruktur, responsif, dan optimal di berbagai perangkat.',
        'link' => 'https://professionalsourcingasia-kappa.vercel.app/index.html',
        'test_plan_link' => '#',
        'test_case_link' => '#'
    ]
];

$id = $_GET['id'] ?? '';
$data = $projects[$id] ?? null;

if (!$data) { header("Location: index.php"); exit; }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail: <?php echo $data['nama']; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        :root {
            --primary-color: #2563eb;
            --primary-dark: #1e3a8a;
            --text-dark: #0f172a;
            --text-light: #475569;
            --bg-light: #f8fafc;
            --border-color: #e2e8f0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            margin: 0;
            line-height: 1.6;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            color: var(--primary-color);
            font-weight: 500;
            font-size: 0.95rem;
            margin-bottom: 25px;
            transition: transform 0.2s ease;
        }

        .back-link:hover {
            transform: translateX(-3px);
        }

        .tp-container {
            background: white;
            padding: 45px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05), 0 2px 4px -2px rgb(0 0 0 / 0.05);
            border: 1px solid var(--border-color);
        }

        h1 {
            font-size: 2.2rem;
            font-weight: 700;
            margin: 0 0 10px 0;
            letter-spacing: -0.03em;
        }

        .role-focus-text {
            color: var(--text-light);
            font-size: 1.05rem;
            margin-bottom: 30px;
        }

        .role-focus-text strong {
            color: var(--primary-color);
            font-weight: 600;
        }

        hr {
            border: 0;
            height: 1px;
            background: var(--border-color);
            margin: 30px 0;
        }

        /* Group Tombol Aksi */
        .btn-group {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 22px;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }

        .btn-blue { background-color: #334155; }
        .btn-blue:hover { background-color: #1e293b; }
        .btn-dark { background-color: #0f172a; }
        .btn-dark:hover { background-color: #000000; }
        .btn-green { background-color: var(--primary-color); }
        .btn-green:hover { background-color: var(--primary-dark); }

        /* Struktur Konten Dokumentasi */
        .tp-section {
            margin-bottom: 35px;
        }

        .tp-section h3 {
            color: #0f172a;
            font-size: 1.3rem;
            font-weight: 600;
            border-left: 4px solid var(--primary-color);
            padding-left: 15px;
            margin: 0 0 15px 0;
        }

        .tp-section h4 {
            color: #1e40af;
            font-size: 1.05rem;
            margin: 20px 0 10px 0;
            font-weight: 600;
        }

        ul {
            padding-left: 20px;
            margin: 0;
        }

        li {
            margin-bottom: 10px;
            color: var(--text-light);
            font-size: 1rem;
        }

        li strong {
            color: var(--text-dark);
        }

        p {
            color: var(--text-light);
            font-size: 1rem;
            margin: 0 0 15px 0;
            text-align: justify;
        }

        footer {
            text-align: center;
            padding: 40px 20px;
            color: #94a3b8;
            font-size: 0.85rem;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<div class="container">
    <div>
        <a href="index.php" class="back-link">&larr; Kembali ke Beranda</a>
    </div>

    <div class="tp-container">
        <h1><?php echo $data['nama']; ?></h1>
        <p class="role-focus-text">Fokus Peran: <strong><?php echo $data['peran']; ?></strong></p>
        
        <hr>

        <!-- Tombol Akses & Unduhan Dokumen Dinamis -->
        <div class="btn-group">
            <?php if (isset($data['test_plan_link']) && !empty($data['test_plan_link']) && $data['test_plan_link'] !== '#'): ?>
                <a href="<?php echo $data['test_plan_link']; ?>" target="_blank" class="btn btn-blue">📄 Lihat Test Plan (Word)</a>
            <?php endif; ?>

            <?php if (isset($data['test_case_link']) && !empty($data['test_case_link']) && $data['test_case_link'] !== '#'): ?>
                <a href="<?php echo $data['test_case_link']; ?>" target="_blank" class="btn btn-dark">📊 Lihat Test Case (Excel)</a>
            <?php endif; ?>

            <?php if (isset($data['link']) && $data['link'] !== '#'): ?>
                <a href="<?php echo $data['link']; ?>" target="_blank" class="btn btn-green">Kunjungi Website Proyek</a>
            <?php endif; ?>
        </div>

        <hr>

        <!-- TAMPILAN JIKA KATEGORI QA & SYSTEM ANALYST (JURAGAN ATAU ONE ENTERPRISE) -->
        <?php if(isset($data['kategori']) && ($data['kategori'] == 'qa_sa' || $data['kategori'] == 'allrole')): ?>
            
            <div class="tp-section">
                <h3>1. Pendahuluan</h3>
                <ul>
                    <li><strong>Nama Proyek Pengujian:</strong> Pengujian Fungsional Sistem ERP Berbasis Web (Studi Kasus Hak Akses: Owner).</li>
                    <li><strong>Tujuan:</strong> Melakukan validasi menyeluruh pada seluruh modul fungsional guna memastikan sistem berjalan dengan stabil, minim galat, serta sesuai dengan matriks kebutuhan (requirement matrix).</li>
                    <li><strong>Cakupan (Scope):</strong> Validasi berfokus pada gerbang otentikasi login, modul manajemen inventaris bahan baku, pelaporan finansial eksekutif, serta monitoring log aktivitas transaksi.</li>
                </ul>
            </div>

            <div class="tp-section">
                <h3>2. Sasaran Pengujian (Objectives)</h3>
                <p>Memastikan seluruh fungsionalitas sistem berjalan presisi sesuai rancangan arsitektur. Fitur utama yang divalidasi meliputi:</p>
                <ul>
                    <li><strong>Manajemen Otoritas:</strong> Pembatasan hak akses menu agar proteksi data sensitif di tingkat Owner terjaga.</li>
                    <li><strong>Master Data Produk:</strong> Pengujian integritas input katalog, kategori, dan akurasi relasi basis data.</li>
                    <li><strong>Inventory Control & Produksi:</strong> Sinkronisasi pemotongan stok bahan baku otomatis saat instruksi kerja (Work Order) diterbitkan.</li>
                </ul>
                <p>Target Akhir: Mengeliminasi potensi bug kritis pada pencatatan laporan keuangan dan kalkulasi stok fisik gudang.</p>
            </div>

            <div class="tp-section">
                <h3>3. Ruang Lingkup Pengujian</h3>
                <h4>Termasuk dalam Cakupan (In-Scope):</h4>
                <ul>
                    <li>Pengujian sesi pengguna (Session Handling) dan pencegahan bypass URL ilegal.</li>
                    <li>Pengujian transaksi ujung-ke-ujung (End-to-End) mulai dari transaksi masuk hingga pembentukan laporan laba rugi.</li>
                    <li>Pengujian nilai batas (Boundary Value Analysis) pada form input jumlah stok.</li>
                </ul>
                <h4>Di Luar Cakupan (Out-of-Scope):</h4>
                <ul>
                    <li>Pengujian hak akses peran pendukung (Admin Gudang & Staf Produksi) guna menjaga fokus validasi akurasi data konsolideit pada level eksekutif (Owner).</li>
                    <li>Pengujian performa beban tinggi (Load Testing) dan penetrasi keamanan enkripsi basis data tingkat lanjut.</li>
                </ul>
            </div>

            <div class="tp-section">
                <h3>4. Lingkungan Pengujian (Test Environment)</h3>
                <ul>
                    <li><strong>Perangkat Keras:</strong> Komputasi Laptop Arsitektur Intel i3, Memori Utama RAM 8GB.</li>
                    <li><strong>Perangkat Lunak:</strong> Lingkungan Server Lokal XAMPP, Peramban Google Chrome, Editor VS Code, dan Spreadsheet Excel untuk pemetaan *Test Suite*.</li>
                </ul>
            </div>

            <div class="tp-section">
                <h3>5. Kriteria Masuk & Keluar (Entry & Exit Criteria)</h3>
                <h4>Kriteria Masuk:</h4>
                <p>Aplikasi telah dideploy dengan stabil di lingkungan pengujian lokahost, serta data awal (stok awal dan akun uji coba) telah dikonfigurasi.</p>
                <h4>Kriteria Keluar:</h4>
                <p>Seluruh skenario pengujian pada Test Case telah dieksekusi 100%, bug kategori kritis telah dilaporkan ke log pelacakan, dan dokumen pelaporan penjaminan mutu telah diverifikasi lengkap.</p>
            </div>

            <div class="tp-section">
                <h3>6. Peran & Tanggung Jawab</h3>
                <p><strong>Software QA Tester:</strong> Muhammad Ridwan — Bertanggung jawab penuh menyusun rancangan dokumen Test Plan, memetakan Test Case Suite, melakukan eksekusi pengujian manual, hingga menyusun ringkasan laporan akhir (Test Summary Report).</p>
            </div>

        <!-- TAMPILAN JIKA KATEGORI WEB DEVELOPMENT & WORDPRESS / VIBE -->
        <?php else: ?>
            <div class="tp-section">
                <h3>Deskripsi Proyek</h3>
                <p><?php echo $data['deskripsi']; ?></p>
            </div>

            <div class="tp-section">
                <h3>Kontribusi & Proses Pengembangan</h3>
                <p>Dalam menyelaraskan teori akademik ke dalam praktik industri, fokus pengerjaan proyek ini bertumpu pada kompetensi inti di bidang rekayasa sistem:</p>
                <ul>
                    <li><strong>Analisis Kebutuhan Sistem (Requirement Gathering):</strong> Mengaplikasikan pemahaman mendalam dari latar belakang keilmuan <em>Sistem Informasi</em> untuk memetakan arsitektur informasi, mentransformasikan model bisnis B2B logistik global, serta menyusun kebutuhan fungsional sistem agar tepat sasaran.</li>
                    <li><strong>Proses Implementasi & Pengembangan Berbasis AI:</strong> 
                        <?php if($data['kategori'] == 'vibe'): ?>
                            Menerapkan metode inovatif <em>Vibe Coding</em> dengan memanfaatkan kapabilitas AI secara cerdas untuk mempercepat penulisan struktur kode yang bersih, mengoptimalkan rendering performa halaman (*speed performance*), serta membangun antarmuka web modern yang sepenuhnya responsif di berbagai resolusi layar.
                        <?php else: ?>
                            Mengembangkan komponen antarmuka pengguna (*front-end*) yang dinamis dan menghubungkannya dengan arsitektur backend serta pengelolaan database yang efisien.
                        <?php endif; ?>
                    </li>
                    <li><strong>Pengujian Validitas (Sanity Testing):</strong> Melakukan proses penjaminan mutu mandiri secara berkala guna memastikan integritas alur tautan halaman berjalan tanpa kendala teknis sebelum sistem di-deploy ke lingkungan produksi.</li>
                </ul>
            </div>
        <?php endif; ?>

    </div>
</div>

<footer>
    <p>&copy; 2026 Muhammad Ridwan. Desain Portofolio Diselaraskan.</p>
</footer>

</body>
</html>