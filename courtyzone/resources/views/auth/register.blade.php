```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - CourtyZone</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        *{
            font-family:'Segoe UI',sans-serif;
        }

        body{
            margin:0;
            min-height:100vh;
            overflow-x:hidden;
            background:#061419;
        }

        .auth-wrapper{
            min-height:100vh;
            display:flex;
        }

        .auth-left{
            width:55%;
            background:
                linear-gradient(rgba(0,0,0,.60),
                rgba(0,0,0,.75)),
                url('{{ asset("images/padel.jpg") }}');
            background-size:cover;
            background-position:center;
            display:flex;
            align-items:center;
            padding:80px;
        }

        .auth-content{
            max-width:500px;
        }

        .auth-content h1{
            font-size:70px;
            font-weight:800;
            color:white;
            line-height:1.1;
        }

        .auth-content p{
            color:#d1d5db;
            font-size:22px;
            margin-top:25px;
        }

        .auth-right{
            width:45%;
            background:linear-gradient(135deg,#081c24,#031015);
            display:flex;
            justify-content:center;
            align-items:center;
            padding:50px;
        }

        .auth-card{
            width:100%;
            max-width:500px;
        }

        .logo{
            font-size:56px;
            font-weight:800;
            color:white;
            line-height:1.2;
            margin-bottom:10px;
        }

        .logo span{
            color:#4ade80;
        }

        .subtitle{
            color:#94a3b8;
            margin-bottom:35px;
        }

        .form-label{
            color:white;
            font-weight:500;
            margin-bottom:8px;
        }

        .form-control{
            background:#0c2830;
            border:1px solid #1d4d58;
            color:white;
            height:55px;
            border-radius:15px;
        }

        .form-control:focus{
            background:#0c2830;
            color:white;
            border-color:#4ade80;
            box-shadow:none;
        }

        .btn-register{
            width:100%;
            height:55px;
            border:none;
            border-radius:15px;
            background:#4ade80;
            color:#06281c;
            font-weight:700;
            font-size:17px;
            margin-top:10px;
        }

        .btn-register:hover{
            background:#22c55e;
        }

        .login-link{
            margin-top:20px;
            text-align:center;
            color:#94a3b8;
        }

        .login-link a{
            color:#4ade80;
            text-decoration:none;
            font-weight:600;
        }

        @media(max-width:992px){

            .auth-left{
                display:none;
            }

            .auth-right{
                width:100%;
            }

            .logo{
                font-size:42px;
            }

        }
    </style>
</head>

<body>

<div class="auth-wrapper">

    <div class="auth-left">
        <div class="auth-content">
            <h1>Main Padel Lebih Mudah</h1>

            <p>
                Booking lapangan, sewa raket, dan kelola jadwal bermain
                hanya dalam satu platform modern.
            </p>
        </div>
    </div>

    <div class="auth-right">

        <div class="auth-card">

            <h1 class="logo">
                Courty<span>Zone</span>
            </h1>

            <p class="subtitle">
                Buat akun baru dan mulai bermain.
            </p>

            <form action="{{ route('register.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">
                        Nama
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Password
                    </label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        Konfirmasi Password
                    </label>

                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           required>
                </div>

                <button type="submit" class="btn-register">
                    Daftar Sekarang
                </button>

                <div class="login-link">
                    Sudah punya akun?
                    <a href="{{ route('login') }}">
                        Login
                    </a>
                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>
