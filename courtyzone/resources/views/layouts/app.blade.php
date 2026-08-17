<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>CourtyZone Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

html,
body{
    margin:0;
    padding:0;
    min-height:100vh;

    background:
        radial-gradient(
            circle at top right,
            rgba(34,197,94,.18),
            transparent 30%
        ),

        radial-gradient(
            circle at bottom left,
            rgba(59,130,246,.18),
            transparent 30%
        ),

        radial-gradient(
            circle at center,
            rgba(168,85,247,.10),
            transparent 40%
        ),

        #f5f7fb;

    background-attachment:fixed;
}

body{
    font-family:'Segoe UI',sans-serif;
}


.wrapper{
    display:flex;
    min-height:100vh;
}

/* SIDEBAR */

.sidebar{
    width:290px;
    background:linear-gradient(180deg,#031124,#071d3d);
    color:white;
    position:fixed;
    top:0;
    left:0;
    height:100vh;
    padding:25px;
    overflow-y:auto;
    display:flex;
    flex-direction:column;
}

.logo{
    display:flex;
    align-items:center;
    gap:12px;
    font-size:22px;
    font-weight:700;
    margin-bottom:35px;
    padding-bottom:20px;
    border-bottom:1px solid rgba(255,255,255,.1);
}

.logo-icon{
    width:42px;
    height:42px;
    background:#22c55e;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
}

.menu-title{
    color:#94a3b8;
    font-size:12px;
    text-transform:uppercase;
    margin:25px 0 12px;
    font-weight:600;
}

.sidebar-menu a{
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

.sidebar-menu a:hover{
    background:rgba(34,197,94,.15);
}

.sidebar-menu a.active{
    background:#22c55e;
}

.sidebar-card{
    margin-top:30px;
    background:rgba(255,255,255,.05);
    border:1px solid rgba(255,255,255,.08);
    border-radius:18px;
    padding:20px;
}

.sidebar-card .icon{
    font-size:45px;
}

.sidebar-card h5{
    margin-top:10px;
}

.sidebar-card p{
    color:#cbd5e1;
    font-size:14px;
}

.logout-wrapper{
    margin-top:auto;
    padding-top:30px;
}

.logout-btn{
    width:100%;
    border:none;
    background:rgba(239,68,68,.15);
    color:#f87171;
    padding:14px;
    border-radius:12px;
    font-weight:600;
    transition:.3s;
}

.logout-btn:hover{
    background:#ef4444;
    color:white;
}

/* MAIN */

.main-content{
    margin-left:290px;
    width:calc(100% - 290px);
    background:transparent;
}

/* TOPBAR */

.topbar{
    height:80px;
    background:rgba(255,255,255,.8);
    backdrop-filter:blur(15px);
    border-bottom:1px solid #e5e7eb;

    display:flex;
    justify-content:space-between; /* FIX */
    align-items:center;

    padding:0 30px;
}

.topbar-left h5{
    font-size:18px;
    color:#111827;
    letter-spacing:.3px;
}

.admin-info{
    display:flex;
    align-items:center;
    gap:15px;
}

.notification{
    font-size:22px;
}

.admin-avatar{
    width:45px;
    height:45px;
    background:#22c55e;
    color:white;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    font-weight:700;
    cursor:pointer;
    transition:.3s;
}

.admin-avatar:hover{
    transform:scale(1.08);
}

.dropdown-menu{
    border-radius:16px;
    overflow:hidden;
}

.content{
    padding:30px;
    background:transparent;
}

@media(max-width:992px){

.sidebar{
    width:90px;
}

.logo-text,
.text-menu,
.menu-title,
.sidebar-card{
    display:none;
}

.main-content{
    margin-left:90px;
    width:calc(100% - 90px);
}

}

</style>
</head>

<body>

<div class="wrapper">

    <div class="sidebar">

        <div class="logo">
            <div class="logo-icon">
                <i class="bi bi-grid"></i>
            </div>

            <span class="logo-text">
                CourtyZone
            </span>
        </div>

        <div class="menu-title">
            Menu Utama
        </div>

        <div class="sidebar-menu">

            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-house"></i>
                <span class="text-menu">Dashboard</span>
            </a>

            <a href="{{ route('admin.courts.index') }}"
               class="{{ request()->routeIs('admin.courts.*') ? 'active' : '' }}">
                <i class="bi bi-bounding-box"></i>
                <span class="text-menu">Kelola Lapangan</span>
            </a>

            <a href="{{ route('admin.reservations.index') }}"
               class="{{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-event"></i>
                <span class="text-menu">Kelola Reservasi</span>
            </a>

            <a href="{{ route('admin.rackets.index') }}"
               class="{{ request()->routeIs('admin.rackets.*') ? 'active' : '' }}">
                <i class="bi bi-dribbble"></i>
                <span class="text-menu">Kelola Raket</span>
            </a>

            <a href="{{ route('admin.racket-rentals.index') }}"
               class="{{ request()->routeIs('admin.racket-rentals.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-repeat"></i>
                <span class="text-menu">Rental Raket</span>
            </a>

        </div>

        <div class="sidebar-card">
            <div class="icon"></div>

            <h5>CourtyZone</h5>

            <p>
                Kelola lapanganmu,kuasai permainanmu.
            </p>
        </div>

        <div class="logout-wrapper">

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-btn">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="text-menu"> Logout</span>
                </button>
            </form>

        </div>

    </div>
<div class="main-content">

    <!-- TOPBAR -->
    <div class="topbar">
    
    <div class="topbar-left">
        <h5 style="margin:0; font-weight:700;">
            Dashboard Admin
        </h5>
    </div>

        <div class="admin-info">

            <div class="admin-avatar">
                {{ strtoupper(substr(Auth::guard('admin')->user()->name,0,1)) }}
            </div>

            <div>
                <strong>
                    {{ Auth::guard('admin')->user()->name }}
                </strong>

                <div class="text-muted small">
                    Administrator
                </div>
            </div>

        </div>

    </div>

    <!-- CONTENT -->
    <div class="content">
        @yield('content')
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>