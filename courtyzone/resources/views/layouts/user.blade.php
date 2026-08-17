<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CourtyZone User</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>

    body{
        margin:0;
        font-family:'Segoe UI',sans-serif;
        background:#f5f7fb;
    }

    .wrapper{
        display:flex;
        min-height:100vh;
    }

    /* SIDEBAR */

    .sidebar{
        width:270px;
        background:linear-gradient(180deg,#031124,#071d3d);
        color:white;
        position:fixed;
        top:0;
        left:0;
        height:100vh;
        padding:25px;
    }

    .logo{
        font-size:24px;
        font-weight:700;
        margin-bottom:35px;
        border-bottom:1px solid rgba(255,255,255,.1);
        padding-bottom:20px;
    }

    .sidebar a{
        display:flex;
        align-items:center;
        gap:12px;
        color:white;
        text-decoration:none;
        padding:14px 16px;
        border-radius:12px;
        margin-bottom:10px;
        transition:.3s;
    }

    .sidebar a:hover{
        background:rgba(34,197,94,.2);
    }

    .sidebar a.active{
        background:#22c55e;
    }

    .main-content{
    margin-left:270px;
    width:calc(100% - 270px);
    background:#081c24;
    min-height:100vh;
}

   .topbar{
    height:80px;
    background:#0c2830;
    border-bottom:1px solid rgba(255,255,255,.08);
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:0 30px;
}

.user-info{
    display:flex;
    align-items:center;
    gap:15px;
    color:white;
}

.avatar{
    width:45px;
    height:45px;
    border-radius:50%;
    background:#22c55e;
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:bold;
}

    .content{
    padding:30px;
    min-height:calc(100vh - 80px);
    background:transparent;
}

    </style>
</head>

<body>

<div class="wrapper">

    <div class="sidebar">

        <div class="logo">
            CourtyZone
        </div>

        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-house"></i>
            Dashboard
        </a>

        <a href="{{ route('reservations.create') }}">
            <i class="bi bi-calendar-plus"></i>
            Reservasi
        </a>

        <a href="{{ route('courts.index') }}">
            <i class="bi bi-grid"></i>
            Lapangan
        </a>

        <a href="{{ route('rackets.index') }}">
            <i class="bi bi-dribbble"></i>
            Sewa Raket
        </a>

        <a href="{{ route('reservations.history') }}">
            <i class="bi bi-clock-history"></i>
            Riwayat Reservasi
        </a>

        <a href="{{ route('racket-rentals.history') }}">
            <i class="bi bi-receipt"></i>
            Riwayat Rental
        </a>

        <form action="{{ route('logout') }}"
              method="POST"
              class="mt-4">
            @csrf

            <button class="btn btn-danger w-100">
                Logout
            </button>
        </form>

    </div>

    <div class="main-content">

    <div class="topbar">

    <h5 class="mb-0 text-white fw-bold">
        Dashboard User
    </h5>

    <div class="dropdown">

        <button class="btn dropdown-toggle d-flex align-items-center gap-2 text-white"
                type="button"
                data-bs-toggle="dropdown"
                style="border:none;">

            <div class="avatar">
                {{ strtoupper(substr(Auth::user()->name,0,1)) }}
            </div>

            <span>
                {{ Auth::user()->name }}
            </span>

        </button>

        <ul class="dropdown-menu dropdown-menu-end">

            <li>
                <span class="dropdown-item-text fw-bold">
                    {{ Auth::user()->name }}
                </span>
            </li>

            <li><hr class="dropdown-divider"></li>

            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button class="dropdown-item text-danger">
                        Logout
                    </button>
                </form>
            </li>

        </ul>

    </div>

</div>

        <div class="content">
            @yield('content')
        </div>

    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>