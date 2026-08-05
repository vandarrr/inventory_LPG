<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT Gema Bumi Arta - Inventory LPG</title>
    
    <link rel="icon" type="image/png" href="{{ asset('images/elpigi.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        html{
            scroll-behavior:smooth;
        }

        body{
            font-family: 'Segoe UI', sans-serif;
            overflow-x:hidden;
            background:#0f172a;
        }

        /* =======================
           NAVBAR
        ======================= */

        .navbar{
            position:absolute;
            width:100%;
            z-index:1000;
            padding:20px 0;
        }

        .navbar-brand{
            color:white !important;
            font-size:28px;
            font-weight:700;
        }

        .nav-link{
            color:white !important;
            margin-left:20px;
            font-weight:500;
            transition:.3s;
        }

        .nav-link:hover{
            color:#38bdf8 !important;
        }

        /* =======================
           HERO
        ======================= */

        .hero-section{
            position:relative;
            min-height:100vh;
            overflow:hidden;
        }

        .hero-bg{
            position:absolute;
            top:0;
            left:0;
            width:100%;
            height:100%;
            object-fit:cover;
        }

        .hero-overlay{
            position:absolute;
            inset:0;
            background:
            linear-gradient(
                90deg,
                rgba(15,23,42,.92) 0%,
                rgba(15,23,42,.75) 35%,
                rgba(15,23,42,.30) 70%,
                rgba(15,23,42,.15) 100%
            );
        }

        .hero-content{
            position:relative;
            z-index:2;
            min-height:100vh;

            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:flex-start;
        }

        .badge-company{
            background:#38bdf8;
            color:white;
            padding:10px 20px;
            border-radius:50px;
            font-size:14px;
            font-weight:600;
            margin-bottom:20px;
        }

        .hero-title{
            color:white;
            font-size:72px;
            font-weight:800;
            line-height:1.1;
            margin-bottom:20px;
        }

        .hero-text{
            color:#e2e8f0;
            font-size:22px;
            max-width:650px;
            margin-bottom:35px;
        }

        .btn-login{
            background:#38bdf8;
            color:white;
            padding:16px 40px;
            border-radius:50px;
            font-size:18px;
            font-weight:600;
            text-decoration:none;
            transition:.3s;
        }

        .btn-login:hover{
            background:#0ea5e9;
            color:white;
            transform:translateY(-2px);
        }

        /* =======================
           FITUR
        ======================= */

        .fitur-section{
            background:#0f172a;
            padding:100px 0;
            color:white;
        }

        .section-title{
            text-align:center;
            font-size:42px;
            font-weight:700;
            margin-bottom:60px;
        }

        .feature-card{
            background:#1e293b;
            border:none;
            border-radius:20px;
            color:white;
            transition:.3s;
            box-shadow:0 10px 30px rgba(0,0,0,.15);
        }

        .feature-card:hover{
            transform:translateY(-8px);
        }

        /* =======================
           TENTANG
        ======================= */

        .about-section{
            background:#111827;
            color:white;
            padding:100px 0;
        }

        .about-box{
            background:#1e293b;
            padding:40px;
            border-radius:25px;
        }

        /* =======================
           FOOTER
        ======================= */

        footer{
            background:#020617;
            color:#94a3b8;
            text-align:center;
            padding:25px;
        }

        /* =======================
           RESPONSIVE
        ======================= */

        @media(max-width:768px){

            .hero-title{
                font-size:42px;
            }

            .hero-text{
                font-size:18px;
            }

            .navbar-nav{
                background:rgba(15,23,42,.95);
                padding:15px;
                border-radius:10px;
                margin-top:15px;
            }

        }

    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand" href="#">
            PT Gema Bumi Arta
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="#"></a>
                <a class="nav-link" href="#fitur"></a>
                <a class="nav-link" href="#tentang"></a>
            </div>

        </div>

    </div>
</nav>

<!-- HERO -->
<section class="hero-section">

    <img
        src="{{ asset('images/lpg-hero.png') }}"
        class="hero-bg"
        alt="Distribusi LPG">

    <div class="hero-overlay"></div>

    <div class="container hero-content">

        <span class="badge-company">
            Sistem Inventory Gas LPG
        </span>

        <h1 class="hero-title">
            Kelola Distribusi
            <br>
            Gas LPG
        </h1>

        <p class="hero-text">
            PT Gema Bumi Arta menghadirkan sistem inventory LPG
            untuk mengelola stok tabung, transaksi barang masuk,
            distribusi barang keluar, retur tabung, dan laporan
            persediaan secara cepat, akurat, dan terintegrasi.
        </p>

        <a href="{{ route('login') }}"
           class="btn-login">
            Masuk
        </a>

    </div>

</section>

<!-- FITUR -->
<section id="fitur" class="fitur-section">

    <div class="container">

        <h2 class="section-title">
            Fitur Sistem
        </h2>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card feature-card p-4 h-100">
                    <h4>🛢️ Stok LPG</h4>
                    <p>
                        Monitoring jumlah tabung LPG secara realtime
                        dan akurat.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card p-4 h-100">
                    <h4>📥 Barang Masuk</h4>
                    <p>
                        Pencatatan penerimaan LPG dari supplier
                        secara terstruktur.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card p-4 h-100">
                    <h4>🚚 Distribusi LPG</h4>
                    <p>
                        Kelola pengiriman tabung LPG ke pelanggan
                        dengan mudah dan cepat.
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card feature-card p-4 h-100">
                    <h4>🔄 Retur Tabung</h4>
                    <p>
                        Kelola pengembalian dan pencatatan tabung
                        LPG secara sistematis.
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card feature-card p-4 h-100">
                    <h4>📊 Laporan Inventory</h4>
                    <p>
                        Menyediakan laporan stok dan transaksi
                        untuk mendukung pengambilan keputusan.
                    </p>
                </div>
            </div>

        </div>

    </div>

</section>

<!-- TENTANG -->
<section id="tentang" class="about-section">

    <div class="container">

        <h2 class="section-title">
            Tentang Sistem
        </h2>

        <div class="about-box">

            <p class="lead mb-0">
                Sistem Inventory LPG PT Gema Bumi Arta dirancang
                untuk membantu pengelolaan stok tabung gas LPG,
                distribusi, transaksi, retur, dan pelaporan secara
                efektif sehingga operasional perusahaan menjadi
                lebih cepat, efisien, dan terkontrol.
            </p>

        </div>

    </div>

</section>

<!-- FOOTER -->
<footer>
    © {{ date('Y') }} PT Gema Bumi Arta - Sistem Inventory LPG
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>