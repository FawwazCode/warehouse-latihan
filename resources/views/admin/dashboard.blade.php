<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <style>
        :root {
            --primary: #2563eb;
            --danger: #dc2626;
            --bg: #f8fafc;
            --card: #ffffff;
            --text: #1e293b;
            --subtext: #64748b;
            --border: #e2e8f0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 25px;
        }

        h1 {
            font-size: 24px;
            font-weight: 600;
        }

        h3 {
            margin-bottom: 15px;
            font-size: 16px;
            color: var(--subtext);
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn {
            padding: 8px 14px;
            border-radius: 6px;
            border: none;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn:hover {
            opacity: 0.85;
        }

        .menu {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .menu a {
            background: var(--card);
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            color: var(--text);
            border: 1px solid var(--border);
            font-size: 13px;
            transition: 0.2s;
        }

        .menu a:hover {
            background: #f1f5f9;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 768px) {
            .grid {
                grid-template-columns: 1fr;
            }
        }

        .card {
            background: var(--card);
            padding: 18px;
            border-radius: 12px;
            border: 1px solid var(--border);
        }

        .item {
            margin-bottom: 18px;
        }

        .label {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .label span:last-child {
            color: var(--subtext);
        }

        .bar-container {
            width: 100%;
            height: 8px;
            background: #e5e7eb;
            border-radius: 999px;
            overflow: hidden;
        }

        .bar {
            height: 100%;
            border-radius: 999px;
        }

        .green {
            background: linear-gradient(to right, #16a34a, #22c55e);
        }

        .red {
            background: linear-gradient(to right, #dc2626, #ef4444);
        }

    </style>
</head>
<body>

<div class="container">

    <div class="top-bar">
        <h1>Dashboard Admin</h1>

        <form method="POST" action="/logout">
            @csrf
            <button class="btn btn-danger" type="submit">Logout</button>
        </form>
    </div>

    <div class="menu">
        <a href="/barang">📦 Kelola Barang</a>
        <a href="/supplier">🏢 Supplier</a>
        <a href="/user">👤 User</a>
    </div>

    <div class="grid">

        <!-- STOK TERBANYAK -->
        <div class="card">
            <h3>Stok Terbanyak</h3>

            @php
                $max = $terbanyak->max('stok') ?: 1;
            @endphp

            @foreach($terbanyak as $b)
                @php
                    $percent = ($b->stok / $max) * 100;
                @endphp

                <div class="item">
                    <div class="label">
                        <span>{{ $b->nama_barang }}</span>
                        <span>{{ $b->stok }}</span>
                    </div>

                    <div class="bar-container">
                        <div class="bar green" style="width: {{ $percent }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- STOK TERSEDIKIT -->
        <div class="card">
            <h3>Stok Tersedikit</h3>

            @php
                $max2 = $tersedikit->max('stok') ?: 1;
            @endphp

            @foreach($tersedikit as $b)
                @php
                    $percent = ($b->stok / $max2) * 100;
                @endphp

                <div class="item">
                    <div class="label">
                        <span>{{ $b->nama_barang }}</span>
                        <span>{{ $b->stok }}</span>
                    </div>

                    <div class="bar-container">
                        <div class="bar red" style="width: {{ $percent }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>

</div>

</body>
</html>