<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Sistem Pakar Tuberkulosis' }}</title>
    <style>
        :root{
            --bg: #f5f7fb;
            --surface: #ffffff;
            --surface-2: #f8fafc;
            --border: #e5e7eb;
            --text: #1f2937;
            --muted: #6b7280;
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --success: #16a34a;
            --success-dark: #15803d;
            --danger: #dc2626;
            --warning: #d97706;
            --shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
            --radius: 16px;

            /* dibuat lebih lebar */
            --container: 1560px;

            /* gutter desktop diperkecil biar lebih penuh */
            --gutter: 28px;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .page-shell {
            min-height: 100vh;
        }

        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .topbar-inner {
            width: min(var(--container), calc(100% - var(--gutter)));
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 16px 0;
        }

        .brand {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .brand-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--primary);
        }

        .brand-subtitle {
            font-size: 13px;
            color: var(--muted);
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .container {
            width: min(var(--container), calc(100% - var(--gutter)));
            margin: 28px auto 40px;
        }

        .hero {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: white;
            border-radius: 24px;
            padding: 34px 36px;
            box-shadow: var(--shadow);
            margin-bottom: 24px;
        }

        .hero.success {
            background: linear-gradient(135deg, #16a34a, #166534);
        }

        .hero.dark {
            background: linear-gradient(135deg, #0f172a, #1e293b);
        }

        .hero h1 {
            margin: 0 0 10px;
            font-size: 34px;
        }

        .hero p {
            margin: 0;
            font-size: 15px;
            color: rgba(255,255,255,0.92);
            max-width: 900px;
            line-height: 1.7;
        }

        .section-title {
            margin: 28px 0 14px;
            font-size: 22px;
            font-weight: 700;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 22px;
        }

        .col-3 { grid-column: span 3; }
        .col-4 { grid-column: span 4; }
        .col-6 { grid-column: span 6; }
        .col-8 { grid-column: span 8; }
        .col-12 { grid-column: span 12; }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 24px;
            box-shadow: var(--shadow);
        }

        .card h3 {
            margin: 0 0 10px;
            font-size: 22px;
            color: var(--primary);
        }

        .card p {
            margin: 0 0 18px;
            color: var(--muted);
            line-height: 1.7;
            font-size: 15px;
        }

        .badge {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            padding: 7px 11px;
            border-radius: 999px;
            background: #dbeafe;
            color: var(--primary-dark);
            margin-bottom: 12px;
        }

        .badge.success {
            background: #dcfce7;
            color: var(--success-dark);
        }

        .badge.dark {
            background: #e2e8f0;
            color: #334155;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 16px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 700;
            transition: 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .btn-success {
            background: var(--success);
            color: white;
        }

        .btn-success:hover {
            background: var(--success-dark);
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #111827;
        }

        .btn-dark {
            background: #111827;
            color: white;
        }

        .btn-outline {
            background: white;
            color: var(--primary);
            border: 1px solid #bfdbfe;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .table-wrap {
            overflow-x: auto;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: var(--shadow);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 760px;
        }

        thead {
            background: #eff6ff;
        }

        th, td {
            padding: 15px 16px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            vertical-align: top;
            font-size: 14px;
        }

        th {
            color: #1e3a8a;
            font-weight: 700;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .form-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: var(--shadow);
            padding: 24px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 18px;
        }

        .field {
            grid-column: span 12;
        }

        .field-half {
            grid-column: span 6;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 700;
            color: #111827;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            font-size: 14px;
            background: white;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #93c5fd;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.10);
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .empty-state {
            padding: 28px;
            text-align: center;
            color: var(--muted);
        }

        .inline-form {
            display: inline;
        }

        .small-text {
            font-size: 13px;
            color: var(--muted);
        }

        .spacer-16 {
            height: 16px;
        }

        @media (max-width: 1200px) {
            :root{
                --container: 1400px;
                --gutter: 24px;
            }
        }

        @media (max-width: 992px) {
            .col-3,
            .col-4,
            .col-6,
            .col-8 {
                grid-column: span 6;
            }
        }

        @media (max-width: 768px) {
            :root{
                --gutter: 18px;
            }

            .hero {
                padding: 24px;
                border-radius: 18px;
            }

            .hero h1 {
                font-size: 26px;
            }

            .col-3,
            .col-4,
            .col-6,
            .col-8,
            .col-12,
            .field-half,
            .field {
                grid-column: span 12;
            }

            table {
                min-width: 640px;
            }
        }
    </style>
</head>
<body>
    <div class="page-shell">
        <div class="topbar">
            <div class="topbar-inner">
                <div class="brand">
                    <div class="brand-title">Sistem Pakar Tuberkulosis</div>
                    <div class="brand-subtitle">Forward Chaining &amp; Certainty Factor</div>
                </div>

                <div class="topbar-actions">
                    @yield('topbar-actions')
                </div>
            </div>
        </div>

        <main class="container">
            @yield('content')
        </main>
    </div>
</body>
</html>