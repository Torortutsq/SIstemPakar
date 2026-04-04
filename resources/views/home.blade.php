<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Utama Sistem Pakar</title>
    <style>
        :root{
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --dark-1: #0f172a;
            --dark-2: #13284b;
            --dark-3: #183766;
            --text: #1f2937;
            --muted: #6b7280;
            --bg: #f5f7fb;
            --white: #ffffff;
            --border: #dbe3f0;
            --shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
            --container: 1450px;
        }

        * {
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            width: min(var(--container), calc(100% - 48px));
            margin: 0 auto;
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid #e5e7eb;
        }

        .navbar-inner {
            min-height: 84px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .brand-title {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            color: var(--primary);
        }

        .brand-subtitle {
            font-size: 13px;
            color: var(--muted);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 24px;
            flex-wrap: wrap;
        }

        .nav-links a {
            font-size: 14px;
            font-weight: 600;
            color: #374151;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 18px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 10px 22px rgba(37, 99, 235, 0.20);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .btn-outline {
            background: white;
            color: var(--primary);
            border: 1px solid #bfdbfe;
        }

        .btn-danger {
            background: #dc2626;
            color: white;
        }

        .hero-wrap {
            background:
                radial-gradient(circle at top left, rgba(37, 99, 235, 0.23), transparent 30%),
                radial-gradient(circle at bottom right, rgba(29, 78, 216, 0.18), transparent 30%),
                linear-gradient(135deg, var(--dark-1), var(--dark-2), var(--dark-3));
            color: white;
            overflow: hidden;
        }

        .hero {
            min-height: 720px;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 30px;
            align-items: center;
            padding: 58px 0 82px;
            position: relative;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255,255,255,0.08) 1px, transparent 1px);
            background-size: 18px 18px;
            opacity: 0.16;
            pointer-events: none;
        }

        .hero-content,
        .hero-visual {
            position: relative;
            z-index: 2;
        }

        .hero-badge {
            display: inline-block;
            background: rgba(255,255,255,0.14);
            border: 1px solid rgba(255,255,255,0.18);
            color: #dbeafe;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .hero-title {
            margin: 0 0 18px;
            font-size: 58px;
            line-height: 1.08;
            font-weight: 800;
            letter-spacing: -1px;
            max-width: 760px;
        }

        .hero-desc {
            margin: 0;
            font-size: 17px;
            line-height: 1.8;
            color: rgba(255,255,255,0.90);
            max-width: 700px;
        }

        .hero-actions {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            margin-top: 28px;
        }

        .btn-light {
            background: white;
            color: var(--primary);
        }

        .btn-dark-outline {
            background: transparent;
            color: white;
            border: 1px solid rgba(255,255,255,0.25);
        }

        .hero-points {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-top: 30px;
        }

        .point-box {
            background: rgba(255,255,255,0.10);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 18px;
            padding: 16px;
        }

        .point-box strong {
            display: block;
            font-size: 24px;
            margin-bottom: 6px;
        }

        .point-box span {
            font-size: 13px;
            color: rgba(255,255,255,0.82);
            line-height: 1.5;
        }

        .hero-visual {
            min-height: 520px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .visual-circle {
            width: 370px;
            height: 370px;
            border-radius: 999px;
            background: rgba(255,255,255,0.95);
            position: relative;
            box-shadow: 0 20px 50px rgba(0,0,0,0.18);
        }

        .visual-pin {
            position: absolute;
            top: -34px;
            left: -40px;
            width: 210px;
            height: 210px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border-radius: 120px 120px 120px 20px;
            transform: rotate(42deg);
            box-shadow: 0 18px 40px rgba(37, 99, 235, 0.34);
        }

        .visual-pin::before {
            content: "";
            position: absolute;
            width: 70px;
            height: 70px;
            border-radius: 999px;
            background: #f8fafc;
            top: 42px;
            left: 70px;
        }

        .visual-dot {
            position: absolute;
            width: 26px;
            height: 26px;
            border-radius: 999px;
            background: #2563eb;
            bottom: 76px;
            left: 110px;
        }

        .visual-line-1,
        .visual-line-2,
        .visual-line-3 {
            position: absolute;
            background: rgba(15, 23, 42, 0.28);
            border-radius: 999px;
        }

        .visual-line-1 {
            width: 160px;
            height: 2px;
            top: 90px;
            right: 70px;
        }

        .visual-line-2 {
            width: 120px;
            height: 2px;
            top: 170px;
            right: 95px;
        }

        .visual-line-3 {
            width: 140px;
            height: 2px;
            bottom: 82px;
            right: 82px;
        }

        .float-card {
            position: absolute;
            background: white;
            color: var(--text);
            border-radius: 18px;
            padding: 16px 18px;
            box-shadow: var(--shadow);
            min-width: 200px;
        }

        .float-card small {
            display: block;
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 6px;
        }

        .float-card strong {
            font-size: 18px;
            color: var(--primary);
        }

        .card-1 {
            top: 28px;
            right: 8px;
        }

        .card-2 {
            bottom: 48px;
            left: 8px;
        }

        .card-3 {
            bottom: 0;
            right: 52px;
        }

        section {
            padding: 84px 0;
        }

        .section-head {
            text-align: center;
            max-width: 900px;
            margin: 0 auto 38px;
        }

        .section-head h2 {
            margin: 0 0 14px;
            font-size: 40px;
            color: #111827;
        }

        .section-head p {
            margin: 0;
            color: var(--muted);
            line-height: 1.8;
            font-size: 16px;
        }

        .about-grid,
        .feature-grid,
        .steps-grid {
            display: grid;
            gap: 20px;
        }

        .about-grid {
            grid-template-columns: 1fr 1fr;
        }

        .feature-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .steps-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .card-box {
            background: white;
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 28px;
            box-shadow: var(--shadow);
        }

        .card-box h3 {
            margin: 0 0 14px;
            font-size: 24px;
            color: #111827;
        }

        .card-box p {
            margin: 0;
            color: var(--muted);
            line-height: 1.8;
            font-size: 15px;
        }

        .icon-box {
            width: 56px;
            height: 56px;
            border-radius: 18px;
            background: #eff6ff;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 22px;
            margin-bottom: 18px;
        }

        .cta-box {
            text-align: center;
            max-width: 920px;
            margin: 0 auto;
            background: white;
            border: 1px solid var(--border);
            border-radius: 28px;
            padding: 34px 28px;
            box-shadow: var(--shadow);
        }

        .cta-box h3 {
            margin: 0 0 12px;
            font-size: 30px;
            color: #111827;
        }

        .cta-box p {
            margin: 0;
            color: var(--muted);
            line-height: 1.8;
        }

        .cta-actions {
            display: flex;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
            margin-top: 24px;
        }

        .footer {
            background: #0f172a;
            color: rgba(255,255,255,0.88);
            padding: 28px 0;
        }

        .footer-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .footer small {
            color: rgba(255,255,255,0.68);
        }

        @media (max-width: 1100px) {
            .hero {
                grid-template-columns: 1fr;
                min-height: auto;
            }

            .hero-title {
                font-size: 46px;
            }

            .feature-grid {
                grid-template-columns: 1fr 1fr;
            }

            .steps-grid {
                grid-template-columns: 1fr 1fr;
            }

            .about-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .container {
                width: min(var(--container), calc(100% - 24px));
            }

            .navbar-inner {
                min-height: auto;
                padding: 16px 0;
                flex-direction: column;
                align-items: flex-start;
            }

            .hero {
                padding: 34px 0 56px;
            }

            .hero-title {
                font-size: 36px;
            }

            .hero-desc {
                font-size: 15px;
            }

            .hero-points,
            .feature-grid,
            .steps-grid {
                grid-template-columns: 1fr;
            }

            .visual-circle {
                width: 280px;
                height: 280px;
            }

            .visual-pin {
                width: 160px;
                height: 160px;
                top: -22px;
                left: -22px;
            }

            .visual-pin::before {
                width: 54px;
                height: 54px;
                top: 32px;
                left: 53px;
            }

            .float-card {
                position: static;
                margin-top: 14px;
            }

            .hero-visual {
                min-height: auto;
                flex-direction: column;
                gap: 14px;
            }

            .section-head h2 {
                font-size: 30px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container navbar-inner">
            <div class="brand">
                <div class="brand-title">Sistem Pakar Tuberkulosis</div>
                <div class="brand-subtitle">Forward Chaining &amp; Certainty Factor</div>
            </div>

            <div class="nav-links">
                <a href="#beranda">Beranda</a>
                <a href="#tentang">Tentang</a>
                <a href="#layanan">Layanan</a>
                <a href="#alur">Alur</a>
                <a href="#kontak">Kontak</a>
            </div>

            <div class="nav-actions">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">Dashboard</a>
                    @else
                        <a href="{{ route('user.dashboard') }}" class="btn btn-outline">Dashboard</a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn btn-danger">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="hero-wrap" id="beranda">
        <div class="container hero">
            <div class="hero-content">
                

                <h1 class="hero-title">
                    Sistem Pakar <br>
                    Tuberkulosis
                </h1>

                <p class="hero-desc">
                    Sistem pakar ini digunakan untuk membantu diagnosis awal tuberkulosis
                    berdasarkan gejala yang dirasakan pengguna. Sistem akan mencocokkan
                    gejala dengan basis aturan, kemudian menghitung tingkat keyakinan hasil
                    diagnosis menggunakan metode certainty factor.
                </p>

                <div class="hero-actions">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-light">Masuk Dashboard</a>
                        @else
                            <a href="{{ route('konsultasi.create') }}" class="btn btn-light">Mulai Diagnosa</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-light">Mulai Diagnosa</a>
                    @endauth

                    <a href="#tentang" class="btn btn-dark-outline">Pelajari Sistem</a>
                </div>

                <div class="hero-points">
                    <div class="point-box">
                        <strong>13</strong>
                        <span>Gejala digunakan sebagai dasar konsultasi diagnosis awal.</span>
                    </div>
                    <div class="point-box">
                        <strong>3</strong>
                        <span>Jenis tuberkulosis dianalisis berdasarkan rule sistem.</span>
                    </div>
                    <div class="point-box">
                        <strong>CF</strong>
                        <span>Nilai keyakinan dihitung agar hasil lebih realistis.</span>
                    </div>
                </div>
            </div>

            <div class="hero-visual">
                <div class="visual-circle">
                    <div class="visual-pin"></div>
                    <div class="visual-dot"></div>
                    <div class="visual-line-1"></div>
                    <div class="visual-line-2"></div>
                    <div class="visual-line-3"></div>
                </div>

                <div class="float-card card-1">
                    <small>Metode Utama</small>
                    <strong>Forward Chaining</strong>
                </div>

                <div class="float-card card-2">
                    <small>Perhitungan</small>
                    <strong>Certainty Factor</strong>
                </div>

                <div class="float-card card-3">
                    <small>Output</small>
                    <strong>Diagnosis &amp; Persentase</strong>
                </div>
            </div>
        </div>
    </div>

    <section id="tentang">
        <div class="container">
            <div class="section-head">
                <h2>Tentang Sistem Pakar</h2>
                <p>
                    Sistem pakar adalah sistem berbasis pengetahuan yang dirancang untuk meniru
                    cara berpikir seorang pakar dalam mengambil keputusan. Pada aplikasi ini,
                    sistem pakar digunakan untuk membantu diagnosis awal tuberkulosis berdasarkan
                    gejala klinis yang dipilih pengguna.
                </p>
            </div>

            <div class="about-grid">
                <div class="card-box">
                    <h3>Apa yang dilakukan sistem ini?</h3>
                    <p>
                        Sistem menerima input berupa gejala yang dirasakan pengguna, kemudian
                        mencocokkannya dengan basis aturan diagnosis tuberkulosis. Setelah itu,
                        sistem menghitung tingkat keyakinan hasil menggunakan metode certainty factor.
                    </p>
                </div>

                <div class="card-box">
                    <h3>Apa manfaatnya?</h3>
                    <p>
                        Sistem ini membantu memberikan gambaran diagnosis awal secara cepat dan
                        sistematis. Hasil yang ditampilkan dapat menjadi pendukung untuk deteksi
                        dini sebelum pengguna melakukan pemeriksaan langsung ke tenaga medis.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section id="layanan" style="background:#eef4ff;">
        <div class="container">
            <div class="section-head">
                <h2>Layanan Sistem</h2>
                <p>
                    Halaman utama ini dibuat lebih modern dan informatif tanpa mengubah warna biru
                    utama yang sudah kamu gunakan di seluruh aplikasi.
                </p>
            </div>

            <div class="feature-grid">
                <div class="card-box">
                    <div class="icon-box">1</div>
                    <h3>Konsultasi Gejala</h3>
                    <p>
                        User dapat memilih gejala yang dirasakan lalu menentukan tingkat keyakinan
                        untuk setiap gejala sebelum sistem memproses diagnosis.
                    </p>
                </div>

                <div class="card-box">
                    <div class="icon-box">2</div>
                    <h3>Diagnosis Awal</h3>
                    <p>
                        Sistem menampilkan hasil diagnosis awal berdasarkan rule Forward Chaining
                        yang dipadukan dengan perhitungan Certainty Factor.
                    </p>
                </div>

                <div class="card-box">
                    <div class="icon-box">3</div>
                    <h3>Riwayat Konsultasi</h3>
                    <p>
                        User dapat melihat riwayat konsultasi miliknya sendiri, sedangkan admin
                        dapat memantau seluruh riwayat konsultasi yang tersimpan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section id="alur">
        <div class="container">
            <div class="section-head">
                <h2>Alur Kerja Sistem</h2>
                <p>
                    Alur sistem dibuat sederhana agar mudah digunakan, namun tetap mengikuti
                    konsep sistem pakar yang kamu bangun pada project ini.
                </p>
            </div>

            <div class="steps-grid">
                <div class="card-box">
                    <div class="icon-box">1</div>
                    <h3>Pilih Gejala</h3>
                    <p>User memilih gejala yang dirasakan pada halaman konsultasi.</p>
                </div>

                <div class="card-box">
                    <div class="icon-box">2</div>
                    <h3>Tentukan Keyakinan</h3>
                    <p>User memilih tingkat keyakinan terhadap gejala yang dirasakan.</p>
                </div>

                <div class="card-box">
                    <div class="icon-box">3</div>
                    <h3>Proses Diagnosa</h3>
                    <p>Sistem mencocokkan gejala dengan rule dan menghitung nilai certainty factor.</p>
                </div>

                <div class="card-box">
                    <div class="icon-box">4</div>
                    <h3>Tampilkan Hasil</h3>
                    <p>Sistem menampilkan diagnosis awal, persentase, dan solusi atau saran.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="kontak" style="background:#eef4ff;">
        <div class="container">
            <div class="section-head">
                <h2>Mulai Gunakan Sistem</h2>
                <p>
                    Gunakan sistem pakar ini untuk membantu diagnosis awal tuberkulosis secara
                    cepat, sistematis, dan mudah dipahami.
                </p>
            </div>

            <div class="cta-box">
                <h3>Sistem Pakar Tuberkulosis</h3>
                <p>
                    Aplikasi berbasis web untuk membantu diagnosis awal tuberkulosis menggunakan
                    metode Forward Chaining dan Certainty Factor.
                </p>

                <div class="cta-actions">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Masuk Dashboard</a>
                        @else
                            <a href="{{ route('konsultasi.create') }}" class="btn btn-primary">Mulai Diagnosa</a>
                            <a href="{{ route('user.dashboard') }}" class="btn btn-outline">Dashboard</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">Mulai Diagnosa</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container footer-inner">
            <div>
                <strong>Sistem Pakar Tuberkulosis</strong><br>
                <small>Forward Chaining &amp; Certainty Factor</small>
            </div>

            <small>© {{ date('Y') }} Sistem Pakar Tuberkulosis. All rights reserved.</small>
        </div>
    </footer>
</body>
</html>