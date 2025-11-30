<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budżet Domowy - Zarządzaj swoim budżetem</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Windows 3.0 Retro Style */
        :root {
            --primary: #000080;
            --secondary: #0a246a;
            --background: #c0c0c0;
            --light: #ffffff;
            --dark: #808080;
            --highlight: #dfdfdf;
            --shadow: #808080;
        }

        * {
            font-family: "MS Sans Serif", "MS Shell Dlg", Arial, sans-serif;
        }

        html, body {
            height: 100%;
        }

        body {
            background-color: var(--background);
            color: #000000;
            margin: 0;
            padding: 0;
        }

        /* Windows 3.0 Beveled Border */
        .win3-panel {
            border: 2px solid;
            border-color: var(--highlight) var(--shadow) var(--shadow) var(--highlight);
            background-color: var(--background);
        }

        .win3-inset {
            border: 2px solid;
            border-color: var(--shadow) var(--highlight) var(--highlight) var(--shadow);
            background-color: var(--background);
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(to right, #000080, #1084d7);
            border-bottom: 2px solid var(--shadow);
            padding: 2px;
            margin-bottom: 10px;
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 11px;
            color: var(--light) !important;
            font-family: "MS Sans Serif", Arial, sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .navbar-nav .nav-link {
            color: var(--light) !important;
            margin: 0 2px;
            padding: 2px 6px !important;
            font-size: 11px;
            border: 1px solid transparent;
        }

        .navbar-nav .nav-link:hover {
            background-color: rgba(255,255,255,0.2);
            border: 1px solid var(--light);
        }

        /* Button Style - Windows 3.0 */
        .btn {
            border: 2px solid;
            border-color: var(--highlight) var(--shadow) var(--shadow) var(--highlight);
            background-color: var(--background);
            color: #000000;
            font-family: "MS Sans Serif", Arial, sans-serif;
            padding: 4px 12px;
            font-weight: bold;
            font-size: 11px;
        }

        .btn:hover {
            border-color: var(--shadow) var(--highlight) var(--highlight) var(--shadow);
        }

        .btn:active {
            border-color: var(--shadow) var(--highlight) var(--highlight) var(--shadow);
        }

        .btn-primary {
            background-color: var(--background);
            color: #000000;
            border-color: var(--highlight) var(--shadow) var(--shadow) var(--highlight);
        }

        .btn-primary:hover {
            background-color: var(--background);
            border-color: var(--shadow) var(--highlight) var(--highlight) var(--shadow);
            color: #000000;
        }

        .btn-secondary {
            background-color: var(--background);
        }

        .btn-warning {
            background-color: var(--background);
            color: #000000;
        }

        .btn-danger {
            background-color: var(--background);
            color: #000000;
        }

        /* Cards */
        .card {
            border: 2px solid;
            border-color: var(--highlight) var(--shadow) var(--shadow) var(--highlight);
            background-color: var(--background);
            box-shadow: none;
            margin-bottom: 10px;
        }

        .card-header {
            background: linear-gradient(to right, #000080, #1084d7);
            color: var(--light);
            border-bottom: 1px solid var(--shadow);
            padding: 2px 4px;
            font-weight: bold;
            font-size: 11px;
        }

        .card-body {
            padding: 4px;
            background-color: var(--background);
        }

        /* Input Fields */
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        input[type="date"],
        select,
        textarea {
            border: 2px solid;
            border-color: var(--shadow) var(--highlight) var(--highlight) var(--shadow);
            background-color: var(--light);
            color: #000000;
            padding: 3px 2px;
            font-family: "MS Sans Serif", Arial, sans-serif;
            font-size: 11px;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="number"]:focus,
        input[type="date"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            background-color: var(--light);
        }

        .form-label {
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 2px;
        }

        .form-control {
            border: 2px solid var(--shadow) !important;
            border-color: var(--shadow) var(--highlight) var(--highlight) var(--shadow) !important;
            padding: 3px 2px !important;
            font-size: 11px !important;
        }

        /* Table */
        .table {
            border-collapse: collapse;
            background-color: var(--light);
            border: 2px solid;
            border-color: var(--highlight) var(--shadow) var(--shadow) var(--highlight);
        }

        .table thead th {
            background: linear-gradient(to right, #000080, #1084d7);
            color: var(--light);
            border: 1px solid var(--shadow);
            padding: 2px 4px;
            font-weight: bold;
            font-size: 11px;
            text-align: left;
        }

        .table tbody td {
            border: 1px solid #c0c0c0;
            padding: 2px 4px;
            font-size: 11px;
        }

        .table tbody tr:hover {
            background-color: #000080;
            color: var(--light);
        }

        /* Alert */
        .alert {
            border: 2px solid;
            border-color: var(--highlight) var(--shadow) var(--shadow) var(--highlight);
            margin-bottom: 10px;
            padding: 4px;
            font-size: 11px;
        }

        .alert-success {
            background-color: #c0ffc0;
            color: #004600;
        }

        .alert-danger {
            background-color: #ffc0c0;
            color: #c00000;
        }

        .alert-info {
            background-color: #c0e0ff;
            color: #000080;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(to right, #000080, #1084d7);
            color: var(--light);
            padding: 20px;
            text-align: center;
            border: 2px solid;
            border-color: var(--highlight) var(--shadow) var(--shadow) var(--highlight);
            margin-bottom: 10px;
        }

        .hero-section h1 {
            font-size: 20px;
            margin-bottom: 8px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .hero-section p {
            font-size: 12px;
            margin-bottom: 12px;
        }

        /* Container */
        .container-main {
            min-height: calc(100vh - 300px);
            padding: 10px 0;
        }

        /* Footer */
        footer {
            background: linear-gradient(to right, #000080, #1084d7);
            color: var(--light);
            text-align: center;
            padding: 4px;
            margin-top: 10px;
            border-top: 2px solid var(--shadow);
            font-size: 11px;
        }

        /* Badge */
        .badge {
            border: 1px solid var(--shadow);
            padding: 2px 4px;
            background: linear-gradient(to right, #000080, #1084d7);
            color: var(--light);
            font-size: 10px;
        }

        /* Feature Cards */
        .feature-card-link {
            text-decoration: none;
            display: block;
            height: 100%;
        }

        .feature-card {
            border: 2px solid;
            border-color: var(--highlight) var(--shadow) var(--shadow) var(--highlight);
            background-color: var(--background);
            padding: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
            height: 100%;
        }

        .feature-card:hover {
            border-color: var(--shadow) var(--highlight) var(--highlight) var(--shadow);
        }

        .feature-card:active {
            border-color: var(--shadow) var(--highlight) var(--highlight) var(--shadow);
        }

        .feature-icon {
            font-size: 24px;
            font-weight: bold;
            color: var(--light);
            margin-bottom: 8px;
            background: linear-gradient(to right, #000080, #1084d7);
            width: 40px;
            height: 40px;
            line-height: 40px;
            margin-left: auto;
            margin-right: auto;
            border: 2px solid;
            border-color: var(--highlight) var(--shadow) var(--shadow) var(--highlight);
        }

        .feature-title {
            font-size: 12px;
            font-weight: bold;
            color: #000000;
            margin: 6px 0;
        }

        .feature-desc {
            font-size: 10px;
            color: #333333;
            line-height: 1.3;
        }

        /* Security Card */
        .security-card {
            border: 2px solid;
            border-color: var(--highlight) var(--shadow) var(--shadow) var(--highlight);
            background-color: var(--background);
            padding: 12px;
            margin-bottom: 10px;
        }

        .security-icon {
            text-align: center;
            font-size: 32px;
            margin-bottom: 8px;
        }

        .security-card h4 {
            font-weight: bold;
            color: #000080;
            margin-bottom: 8px;
            border-bottom: 1px solid #000080;
            padding-bottom: 4px;
            font-size: 12px;
        }

        .security-content ul {
            list-style-type: none;
            padding-left: 0;
            margin: 0;
        }

        .security-content li {
            margin-bottom: 6px;
            padding-left: 16px;
            position: relative;
            font-size: 11px;
        }

        .security-content li:before {
            content: "▪";
            position: absolute;
            left: 0;
            color: #000080;
            font-weight: bold;
        }

        /* Stat Card */
        .stat-card {
            border: 2px solid;
            border-color: var(--highlight) var(--shadow) var(--shadow) var(--highlight);
            background-color: var(--background);
            padding: 12px;
            text-align: center;
            min-height: 100px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .stat-label {
            font-size: 10px;
            color: #333;
            margin-bottom: 4px;
            font-weight: bold;
        }

        .stat-value {
            font-size: 18px;
            color: #000080;
            font-weight: bold;
            margin-bottom: 3px;
        }

        .stat-count {
            font-size: 10px;
            color: #666;
        }

        /* Trend Card */
        .trend-card {
            border: 2px solid;
            border-color: var(--highlight) var(--shadow) var(--shadow) var(--highlight);
            background-color: var(--background);
            padding: 12px;
            margin-top: 10px;
        }

        .trend-title {
            color: #000080;
            font-weight: bold;
            margin-bottom: 12px;
            font-size: 12px;
        }

        .trend-container {
            display: flex;
            justify-content: space-around;
            align-items: flex-end;
            height: 150px;
            gap: 10px;
        }

        .trend-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
        }

        .trend-bar-container {
            width: 40px;
            height: 120px;
            background-color: #e0e0e0;
            border: 2px solid;
            border-color: var(--shadow) var(--highlight) var(--highlight) var(--shadow);
            display: flex;
            align-items: flex-end;
            margin-bottom: 6px;
        }

        .trend-bar {
            width: 100%;
            background: linear-gradient(to right, #000080, #1084d7);
            border-top: 1px solid var(--light);
            transition: all 0.3s ease;
        }

        .trend-month {
            font-size: 10px;
            color: #333;
            font-weight: bold;
            text-align: center;
            width: 40px;
        }

        .trend-amount {
            font-size: 9px;
            color: #333;
            margin-top: 3px;
            text-align: center;
            width: 40px;
        }

        /* Monthly Stat Card */
        .monthly-stat-card {
            border: 2px solid;
            border-color: var(--highlight) var(--shadow) var(--shadow) var(--highlight);
            background-color: var(--background);
            padding: 12px;
            text-align: center;
            min-height: 100px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .stat-month {
            font-size: 10px;
            color: #333;
            margin-bottom: 6px;
            font-weight: bold;
        }

        .stat-total {
            font-size: 18px;
            color: #000080;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .stat-info {
            font-size: 10px;
            color: #666;
            display: flex;
            justify-content: space-around;
            margin-top: 4px;
        }

        .stat-count, .stat-categories {
            padding: 2px 4px;
        }

        /* ASCII Logo */
        .ascii-logo {
            font-family: "Courier New", monospace;
            font-size: 8px;
            line-height: 1;
            color: #ffffff;
            white-space: pre;
            margin-right: 8px;
            vertical-align: middle;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .brand-text {
            font-weight: bold;
            font-size: 10px;
            color: #ffffff !important;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Sortable Headers */
        .table thead th a {
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .table thead th a:hover {
            color: #1084d7 !important;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('home') ?? '/' }}">
                <span class="ascii-logo">
█▀▀▄ █  █ █▀▀▄ ▄
█▀▀▄ █  █ █▀▀▄ ▀
█▄▄▀ ▀▄▄▀ █▄▄▀ ▄
                </span>
                <span class="brand-text">Budżet</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('expenses.index') }}">Moje Wydatki</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('expenses.create') }}">Nowy Wydatek</a>
                        </li>
                        <li class="nav-item">
                            <span class="nav-link">Uzytkownik: {{ Auth::user()->name }}</span>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link" style="color: white;">Wyloguj</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Zaloguj sie</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Zarejestruj sie</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container-main">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <p>Copyright 2025 Budżet Domowy - Zarządzaj swoim budżetem domowym</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
