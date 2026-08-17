```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - CourtyZone</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        *{
            font-family:'Segoe UI',sans-serif;
        }

        body{
            margin:0;
            min-height:100vh;
            overflow-x:hidden;
            background:#08131d;
        }

        .auth-wrapper{
            min-height:100vh;
            display:flex;
        }

        .auth-left{
            width:55%;
            background:
                linear-gradient(
                    rgba(0,0,0,.65),
                    rgba(0,0,0,.80)
                ),
                url('{{ asset("images/padel.jpg") }}');

            background-size:cover;
            background-position:center;

            display:flex;
            align-items:center;
            padding:80px;
        }

        .auth-content h1{
            font-size:70px;
            color:white;
            font-weight:800;
        }

        .auth-content p{
            color:#d1d5db;
            font-size:22px;
            margin-top:20px;
        }

        .auth-right{
            width:45%;
            background:linear-gradient(135deg,#0f172a,#111827);
            display:flex;
            align-items:center;
            justify-content:center;
            padding:50px;
        }

        .auth-card{
            width:100%;
            max-width:450px;
        }

        .logo{
            font-size:55px;
            font-weight:800;
            color:white;
        }

        .logo span{
            color:#38bdf8;
        }

        .subtitle{
            color:#94a3b8;
            margin-bottom:35px;
        }

        .form-label{
            color:white;
            margin-bottom:8px;
        }

        .form-control{
            height:55px;
            border-radius:14px;
            background:#1e293b;
            border:1px solid #334155;
            color:white;
        }

        .form-control:focus{
            background:#1e293b;
            color:white;
            border-color:#38bdf8;
            box-shadow:none;
        }

        .btn-login{
            width:100%;
            height:55px;
            border:none;
            border-radius:14px;
            background:#38bdf8;
            color:white;
            font-weight:700;
            margin-top:10px;
        }

        .btn-login:hover{
            background:#0ea5e9;
        }

        @media(max-width:992px){

            .auth-left{
                display:none;
            }

            .auth-right{
                width:100%;
            }
        }
    </style>
</head>

<body>

<div class="auth-wrapper">

    <div class="auth-left">

        <div class="auth-content">
            <h1>Admin Panel</h1>

            <p>
                Kelola lapangan, reservasi, dan rental raket
                melalui dashboard administrator.
            </p>
        </div>

    </div>

    <div class="auth-right">

        <div class="auth-card">

            <h1 class="logo">
                Courty<span>Zone</span>
            </h1>

            <p class="subtitle">
                Login sebagai administrator.
            </p>

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('admin.login.store') }}"
                  method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">
                        Email Admin
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        Password
                    </label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           required>
                </div>

                <button class="btn-login">
                    Login Admin
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>
