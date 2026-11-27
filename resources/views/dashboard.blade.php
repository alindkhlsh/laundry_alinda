
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Laundry Alinda</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #1e293b;
        }

        .sidebar {
            position: fixed;
            width: 240px;
            height: 100vh;
            background: #172554;
            color: white;
            padding: 30px 20px;
        }

        .sidebar h2 {
            margin-bottom: 40px;
            font-size: 21px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .main {
            margin-left: 240px;
            padding: 35px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            gap: 15px;
        }

        .header h1 {
            font-size: 25px;
        }

        .header p {
            color: #64748b;
            margin-top: 7px;
        }

        .logout button {
            background: #dc2626;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 8px;
            cursor: pointer;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 13px;
            box-shadow: 0 3px 15px #00000008;
        }

        .card h3 {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .card h2 {
            font-size: 28px;
            color: #1e3a8a;
        }

        @media(max-width: 750px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>LAUNDRY ALINDA</h2>

    <a href="{{ route('dashboard') }}" class="active">
        Dashboard
    </a>

    <a href="#">Data Pelanggan</a>
    <a href="#">Data Paket</a>
    <a href="#">Transaksi</a>
</div>

<div class="main">

    <div class="header">
        <div>
            <h1>Dashboard</h1>
            <p>Selamat datang, {{ Auth::user()->name }}!</p>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <div class="cards">

        <div class="card">
            <h3>Total Pelanggan</h3>
            <h2>{{ \App\Models\Pelanggan::count() }}</h2>
        </div>

        <div class="card">
            <h3>Total Paket</h3>
            <h2>{{ \App\Models\Paket::count() }}</h2>
        </div>

        <div class="card">
            <h3>Total Transaksi</h3>
            <h2>{{ \App\Models\Transaksi::count() }}</h2>
        </div>

    </div>

</div>

</body>
</html>
