<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Utama Sistem Pakar Tuberkulosis</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f4f6f9;
            color: #333;
        }

        .container {
            max-width: 900px;
            margin: 60px auto;
            padding: 20px;
            text-align: center;
        }

        .header {
            background: #2563eb;
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 30px;
        }

        .header h1 {
            margin: 0 0 10px;
        }

        .header p {
            margin: 0;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .card h2 {
            margin-top: 0;
            color: #1d4ed8;
        }

        .btn {
            display: inline-block;
            margin-top: 15px;
            padding: 12px 18px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 10px;
        }

        .btn:hover {
            background: #1d4ed8;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Sistem Pakar Diagnosis Tuberkulosis</h1>
            <p>Pilih tampilan sesuai kebutuhan pengguna.</p>
        </div>

        <div class="grid">
            <div class="card">
                <h2>Admin</h2>
                <p>Kelola data gejala, penyakit, rules, dan rule details.</p>
                <a href="{{ route('admin.dashboard') }}" class="btn">Masuk sebagai Admin</a>
            </div>

            <div class="card">
                <h2>User</h2>
                <p>Lakukan konsultasi dan lihat hasil diagnosis awal.</p>
                <a href="{{ route('user.dashboard') }}" class="btn">Masuk sebagai User</a>
            </div>
        </div>
    </div>
</body>
</html>