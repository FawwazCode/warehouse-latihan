<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Petugas</title>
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
            max-width: 900px;
            margin: auto;
            padding: 25px;
        }

        h1 {
            font-size: 24px;
            font-weight: 600;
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

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn:hover {
            opacity: 0.85;
        }

        .card {
            background: var(--card);
            padding: 20px;
            border-radius: 12px;
            border: 1px solid var(--border);
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .menu a {
            padding: 12px;
            border-radius: 8px;
            text-decoration: none;
            color: var(--text);
            border: 1px solid var(--border);
            background: white;
            transition: 0.2s;
            font-size: 14px;
        }

        .menu a:hover {
            background: #f1f5f9;
        }

    </style>
</head>
<body>

<div class="container">

    <div class="top-bar">
        <h1>Dashboard Petugas</h1>

        <form method="POST" action="/logout">
            @csrf
            <button class="btn btn-danger" type="submit">Logout</button>
        </form>
    </div>

    <div class="card">
        <h3 style="color: var(--subtext); margin-bottom:15px;">Menu Petugas</h3>

        <div class="menu">
            <a href="/barang-masuk">📥 Barang Masuk</a>
            <a href="/barang-keluar">📤 Barang Keluar</a>
        </div>
    </div>

</div>

</body>
</html>