<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CourtyZone</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        *{
            font-family:'Segoe UI',sans-serif;
        }

        body{
            background:#071216;
            color:white;
            overflow-x:hidden;
        }

        html{
            scroll-behavior:smooth;
        }

        /* NAVBAR */

        .navbar{
            background:rgba(0,0,0,.4);
            backdrop-filter:blur(10px);
        }

        .navbar-brand{
            font-size:32px;
            font-weight:800;
            color:white;
        }

        .navbar-brand span{
            color:#4ade80;
        }

        .nav-link{
            color:white !important;
            margin:0 10px;
        }

        /* HERO */

        .hero{
    min-height:100vh;
    background:
        linear-gradient(
            rgba(0,0,0,.65),
            rgba(0,0,0,.80)
        ),
        url("{{ asset('images/lapanganpaddle.jpg.avif') }}");

    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    display: flex;
    align-items: center;
}

        .hero h1{
            font-size:5rem;
            font-weight:800;
        }

        .hero h1 span{
            color:#4ade80;
        }

        .hero p{
            color:#d1d5db;
            font-size:1.2rem;
        }

        .badge-cz{
            display:inline-block;
            padding:10px 20px;
            border-radius:30px;
            background:rgba(74,222,128,.1);
            color:#4ade80;
            border:1px solid rgba(74,222,128,.4);
            margin-bottom:25px;
        }

        .btn-main{
            background:#4ade80;
            border:none;
            color:#071216;
            font-weight:600;
            padding:14px 35px;
            border-radius:12px;
        }

        .btn-outline-main{
            border:1px solid white;
            color:white;
            padding:14px 35px;
            border-radius:12px;
        }

        /* SECTION */

        section{
            padding:90px 0;
        }

        .section-title{
            font-size:40px;
            font-weight:700;
        }

        .section-title span{
            color:#4ade80;
        }

        /* CARD */

        .feature-card{
            background:#0d1b20;
            border:1px solid rgba(255,255,255,.05);
            border-radius:20px;
            padding:40px;
            transition:.3s;
            height:100%;
        }

        .feature-card:hover{
            transform:translateY(-10px);
            border-color:#4ade80;
        }

        .feature-icon{
            width:70px;
            height:70px;
            background:#4ade80;
            border-radius:50%;
            display:flex;
            justify-content:center;
            align-items:center;
            font-size:30px;
            margin-bottom:20px;
            color:black;
        }

        /* CARA KERJA */

        .step-number{
            width:60px;
            height:60px;
            background:#4ade80;
            border-radius:50%;
            color:black;
            font-size:25px;
            font-weight:700;
            display:flex;
            justify-content:center;
            align-items:center;
            margin:auto;
        }

        /* CTA */

        .cta{
            background:linear-gradient(135deg,#102820,#071216);
            border:1px solid rgba(74,222,128,.2);
            border-radius:25px;
            padding:60px;
        }

        /* FOOTER */

        footer{
            background:#050b0d;
            padding:50px 0;
            color:#9ca3af;
        }

        @media(max-width:768px){

            .hero h1{
                font-size:3rem;
            }

            .section-title{
                font-size:30px;
            }

        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">

        <a class="navbar-brand" href="#">
            Courty<span>Zone</span>
        </a>

        <button class="navbar-toggler bg-light"
                data-bs-toggle="collapse"
                data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a href="#" class="nav-link">Beranda</a>
                </li>
                <li class="nav-item">
                    <a href="#fitur" class="nav-link">Fitur</a>
                </li>
                <li class="nav-item">
                    <a href="#cara" class="nav-link">Cara Kerja</a>
                </li>
            </ul>

            <div class="d-flex gap-2">
                <a href="{{ route('login') }}"
                   class="btn btn-outline-light">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="btn btn-success">
                    Daftar
                </a>
            </div>

        </div>

    </div>
</nav>

<!-- HERO -->

<section class="hero">

    <div class="container">

        <div class="col-lg-7">

            <div class="badge-cz">
                ⚡ Booking lapangan jadi lebih mudah
            </div>

            <h1>
                Courty<span>Zone</span>
            </h1>

            <p class="my-4">
                Platform booking lapangan padel dan penyewaan raket
                yang cepat, modern, dan mudah digunakan.
            </p>

            <div class="d-flex gap-3 flex-wrap">

                <a href="{{ route('register') }}"
                   class="btn btn-main">
                    Daftar Sekarang
                </a>

                <a href="{{ route('login') }}"
                   class="btn btn-outline-main">
                    Login
                </a>

            </div>

        </div>

    </div>

</section>

<!-- MENGAPA -->

<section>

    <div class="container text-center">

        <h2 class="section-title">
            Mengapa Memilih <span>CourtyZone?</span>
        </h2>

        <p class="text-secondary mt-3">
            Booking lapangan, sewa raket, dan kelola jadwal bermain
            dalam satu platform yang modern.
        </p>

    </div>

</section>

<!-- FITUR -->

<section id="fitur">

    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title">
                Fitur <span>Utama</span>
            </h2>
        </div>

        <div class="row g-4">

            <div class="col-md-4">

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>

                    <h4>Booking Lapangan</h4>

                    <p class="text-secondary">
                        Reservasi lapangan padel kapan saja.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-dribbble"></i>
                    </div>

                    <h4>Sewa Raket</h4>

                    <p class="text-secondary">
                        Sewa raket padel dengan mudah.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>

                    <h4>Riwayat Reservasi</h4>

                    <p class="text-secondary">
                        Lihat seluruh aktivitas booking.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- CARA KERJA -->

<section id="cara">

    <div class="container text-center">

        <h2 class="section-title mb-5">
            Cara <span>Kerja</span>
        </h2>

        <div class="row">

            <div class="col-md-3 mb-4">
                <div class="step-number">1</div>
                <h5 class="mt-3">Pilih Lapangan</h5>
            </div>

            <div class="col-md-3 mb-4">
                <div class="step-number">2</div>
                <h5 class="mt-3">Pilih Jadwal</h5>
            </div>

            <div class="col-md-3 mb-4">
                <div class="step-number">3</div>
                <h5 class="mt-3">Pembayaran</h5>
            </div>

            <div class="col-md-3 mb-4">
                <div class="step-number">4</div>
                <h5 class="mt-3">Mulai Bermain</h5>
            </div>

        </div>

    </div>

</section>

<!-- CTA -->

<section>

    <div class="container">

        <div class="cta text-center">

            <h2>
                Siap Bermain Padel?
            </h2>

            <p class="text-secondary">
                Daftar sekarang dan mulai booking lapangan favoritmu.
            </p>

            <a href="{{ route('register') }}"
               class="btn btn-main mt-3">
                Mulai Sekarang
            </a>

        </div>

    </div>

</section>

<!-- FOOTER -->

<footer>

    <div class="container text-center">

        <h3>
            Courty<span style="color:#4ade80">Zone</span>
        </h3>

        <p>
            Platform reservasi lapangan padel dan penyewaan raket.
        </p>

        <small>
            © 2026 CourtyZone. All Rights Reserved.
        </small>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>