<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Laundry Alinda</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #0f172a;
            background-image: radial-gradient(at 0% 0%, rgba(37, 99, 235, 0.25) 0px, transparent 50%),
                              radial-gradient(at 100% 100%, rgba(16, 185, 129, 0.15) 0px, transparent 50%);
            padding: 20px;
        }

        .login-card {
            display: flex;
            width: 880px;
            max-width: 100%;
            min-height: 520px;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
        }

        .login-banner {
            width: 45%;
            background: linear-gradient(135deg, #1e3a8a, #0f172a);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 45px;
            position: relative;
        }

        .brand-header {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 22px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
        }

        .brand-title {
            font-size: 19px;
            font-weight: 800;
            letter-spacing: -0.3px;
        }

        .banner-content h2 {
            font-size: 26px;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 12px;
        }

        .banner-content p {
            color: #94a3b8;
            font-size: 14px;
            line-height: 1.6;
        }

        .default-accounts {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 10px;
            padding: 12px 14px;
            margin-top: 15px;
            font-size: 12px;
        }

        .default-accounts p {
            color: #cbd5e1;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .account-badge {
            display: flex;
            justify-content: space-between;
            color: #94a3b8;
            padding: 2px 0;
        }

        .account-badge span {
            color: #60a5fa;
            font-family: monospace;
        }

        .banner-footer {
            font-size: 12px;
            color: #64748b;
        }

        .login-form-area {
            width: 55%;
            padding: 45px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header {
            margin-bottom: 25px;
        }

        .form-header h3 {
            font-size: 24px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .form-header p {
            font-size: 14px;
            color: #64748b;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 7px;
        }

        .input-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-group i {
            position: absolute;
            left: 14px;
            color: #94a3b8;
            font-size: 17px;
        }

        .input-group input {
            width: 100%;
            padding: 12px 14px 12px 42px;
            font-size: 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            color: #0f172a;
            outline: none;
            transition: all 0.2s;
        }

        .input-group input:focus {
            background: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
            transition: all 0.2s;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35);
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #dcfce7;
            color: #15803d;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        @media(max-width: 768px) {
            .login-card {
                flex-direction: column;
            }
            .login-banner {
                width: 100%;
                padding: 30px;
            }
            .login-form-area {
                width: 100%;
                padding: 35px 25px;
            }
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-banner">
        <div class="brand-header">
            <div class="brand-icon">
                <i class="bi bi-droplet-half"></i>
            </div>
            <div class="brand-title">Laundry Alinda</div>
        </div>

        <div class="banner-content">
            <h2>Solusi Cerdas Pengelolaan Laundry.</h2>
            <p>Kelola antrian cucian, rekap transaksi harian, dan cetak nota kasir secara mudah & cepat.</p>

            <div class="default-accounts">
                <p><i class="bi bi-key-fill"></i> Akun Login Default:</p>
                <div class="account-badge">
                    <span>admin@laundryalinda.com</span>
                    <span>admin123</span>
                </div>
                <div class="account-badge">
                    <span>kasir@laundryalinda.com</span>
                    <span>kasir123</span>
                </div>
            </div>
        </div>

        <div class="banner-footer">
            &copy; {{ date('Y') }} Laundry Alinda Management System.
        </div>
    </div>

    <div class="login-form-area">
        <div class="form-header">
            <h3>Masuk ke Akun</h3>
            <p>Gunakan Username atau Email dan kata sandi Anda.</p>
        </div>

        @if(session('success'))
            <div class="alert-success">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label" for="login">Username / Email</label>
                <div class="input-group">
                    <i class="bi bi-person"></i>
                    <input type="text" id="login" name="login" value="{{ old('login') }}" placeholder="admin / admin@laundryalinda.com" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="input-group">
                    <i class="bi bi-lock"></i>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                Masuk Sekarang <i class="bi bi-arrow-right"></i>
            </button>
        </form>
    </div>
</div>

</body>
</html>
