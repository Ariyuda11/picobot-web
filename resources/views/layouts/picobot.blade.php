
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'PICOBOT')</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    >
    <link
        rel="stylesheet"
        href="{{ asset('css/patient-portal.css') }}"
    >

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f3f7fb;
            color: #19344d;
        }

        .navbar {
            min-height: 75px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 12px 5%;
            box-shadow: 0 2px 15px rgba(0,0,0,.05);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: inherit;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #087e8b;
            color: white;
            display: grid;
            place-items: center;
            font-size: 20px;
        }

        .brand h2 {
            font-size: 20px;
            font-weight: 800;
            color: #123c5a;
        }

        .brand small {
            display: block;
            color: #8193a5;
            font-size: 10px;
            letter-spacing: 1px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-name {
            text-align: right;
            font-size: 13px;
            font-weight: 700;
        }

        .user-name small {
            display: block;
            margin-top: 4px;
            color: #078b88;
            font-size: 11px;
        }

        .logout-button {
            border: none;
            border-radius: 8px;
            padding: 10px 17px;
            background: #fff0f0;
            color: #dc4545;
            font-weight: 600;
            cursor: pointer;
            font-size: 13px;
        }

        .logout-button:hover {
            background: #dc4545;
            color: white;
        }

        .portal-nav {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            padding: 14px 5%;
            background: white;
            border-top: 1px solid #edf1f5;
            border-bottom: 1px solid #edf1f5;
        }

        .portal-nav a {
            display: inline-flex;
            align-items: center;
            min-height: 40px;
            padding: 9px 14px;
            border-radius: 8px;
            color: #526a7e;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .portal-nav a:hover,
        .portal-nav a[aria-current="page"] {
            background: #e5f8f6;
            color: #087e8b;
        }

        .container {
            max-width: 1200px;
            margin: 35px auto;
            padding: 0 25px;
        }

        .welcome {
            background: linear-gradient(110deg, #0c3155, #087e8b);
            color: white;
            padding: 30px 35px;
            border-radius: 18px;
            margin-bottom: 25px;
        }

        .welcome h1 {
            font-size: 25px;
            margin-bottom: 9px;
        }

        .welcome p {
            color: #d5eeee;
            font-size: 13px;
            line-height: 1.7;
        }

        .breadcrumb {
            display: flex;
            gap: 9px;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 22px;
            font-size: 13px;
            color: #64748b;
        }

        .breadcrumb a {
            color: #087e8b;
            text-decoration: none;
        }

        .section-title {
            font-size: 18px;
            margin-bottom: 17px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .stat-card,
        .content-card,
        .form-card,
        .detail-card {
            min-width: 0;
            background: white;
            padding: 24px;
            border-radius: 14px;
            border: 1px solid #edf1f5;
            box-shadow: 0 5px 20px rgba(0,0,0,.035);
        }

        .stat-card small {
            display: block;
            color: #8493a5;
            font-size: 12px;
        }

        .stat-card h2 {
            margin-top: 10px;
            color: #123c5a;
            font-size: 28px;
        }

        .card-header,
        .form-header,
        .detail-header {
            margin-bottom: 22px;
        }

        .card-header h3,
        .form-header h2,
        .detail-header h2 {
            font-size: 18px;
            margin-bottom: 7px;
        }

        .card-header p,
        .form-header p,
        .detail-header p {
            color: #8493a5;
            font-size: 13px;
            line-height: 1.6;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .search-box,
        .form-control {
            width: 100%;
            min-height: 43px;
            padding: 11px 14px;
            border: 1px solid #dfe7ee;
            border-radius: 8px;
            color: #19344d;
            background: white;
            font-size: 14px;
            outline: none;
        }

        .search-box {
            max-width: 340px;
        }

        .search-box:focus,
        .form-control:focus {
            border-color: #087e8b;
            box-shadow: 0 0 0 3px rgba(8,126,139,.10);
        }

        .form-control.is-invalid {
            border-color: #dc4545;
        }

        .form-grid,
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .form-group.full,
        .detail-item.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 600;
        }

        .required,
        .error-message {
            color: #dc4545;
        }

        .error-message {
            font-size: 12px;
        }

        .form-note {
            margin-top: 22px;
            padding: 14px;
            border-radius: 8px;
            background: #eaf7f7;
            color: #347d80;
            font-size: 13px;
        }

        .form-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 28px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 41px;
            padding: 11px 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-primary,
        .btn-submit {
            background: #087e8b;
            color: white;
        }

        .btn-cancel {
            background: #edf1f5;
            color: #526a7e;
        }

        .btn-detail {
            background: #e8f3fa;
            color: #28749b;
        }

        .btn-edit {
            background: #fff4df;
            color: #a87415;
        }

        .btn-delete {
            background: #fff0f0;
            color: #dc4545;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f3f7fb;
        }

        th {
            padding: 14px 12px;
            text-align: left;
            color: #647b8e;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #edf1f5;
            vertical-align: top;
            font-size: 13px;
        }

        tbody tr:hover {
            background: #f8fbfd;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-ringan {
            background: #e5f8ef;
            color: #218653;
        }

        .badge-sedang {
            background: #fff4df;
            color: #a87415;
        }

        .badge-berat {
            background: #fff0f0;
            color: #dc4545;
        }

        .badge-neutral {
            background: #e5f8f6;
            color: #078b88;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-success {
            background: #e5f8ef;
            color: #218653;
        }

        .alert-error {
            background: #fff0f0;
            color: #dc4545;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #8493a5;
            line-height: 1.8;
        }

        .pagination {
            margin-top: 20px;
        }

        .detail-item {
            padding: 17px;
            background: #f8fafc;
            border: 1px solid #edf1f5;
            border-radius: 10px;
        }

        .detail-item small {
            display: block;
            margin-bottom: 9px;
            color: #8493a5;
            font-size: 12px;
        }

        .detail-item h3 {
            color: #19344d;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .footer {
            margin-top: 45px;
            padding: 20px 0;
            color: #9aa7b5;
            text-align: center;
            font-size: 12px;
        }

        @media(max-width: 850px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
            .form-grid,
            .detail-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 600px) {
            .navbar {
                padding: 14px 18px;
            }
            .user-name {
                display: none;
            }
            .brand small {
                font-size: 9px;
            }
            .brand h2 {
                font-size: 18px;
            }
            .portal-nav {
                padding: 12px 15px;
            }
            .container {
                margin-top: 24px;
                padding: 0 15px;
            }
            .welcome {
                padding: 25px;
            }
            .stats {
                grid-template-columns: 1fr;
            }
            .content-card,
            .form-card,
            .detail-card {
                padding: 18px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- NAVBAR UTAMA --}}
    <nav class="navbar" aria-label="Navigasi akun">

        <a href="{{ route('dashboard') }}" class="brand">
            <div class="brand-icon">
                <i class="fa-solid fa-heart-pulse"></i>
            </div>

            <div>
                <h2>PICOBOT</h2>
                <small>REHABILITATION SYSTEM</small>
            </div>
        </a>

        <div class="user-info">

            <div class="user-name">
                {{ auth()->user()->name }}

                <small>
                    {{ strtoupper(auth()->user()->role) }}
                </small>
            </div>

            <form
                action="{{ route('logout') }}"
                method="POST"
            >
                @csrf

                <button type="submit" class="logout-button">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Keluar
                </button>
            </form>

        </div>
    </nav>

    {{-- NAVIGASI BERDASARKAN ROLE --}}
    <nav class="portal-nav" aria-label="Menu PICOBOT">

        <a
            href="{{ route('dashboard') }}"
            @if(request()->routeIs('dashboard'))
                aria-current="page"
            @endif
        >
            <i class="fa-solid fa-house"></i>&nbsp; Beranda
        </a>

        @if(auth()->user()->isPasien())

            <a
                href="{{ route('patient-follow-ups.index') }}"
                @if(request()->routeIs('patient-follow-ups.*'))
                    aria-current="page"
                @endif
            >
                <i class="fa-solid fa-clipboard-question"></i>&nbsp;
                Follow-up Saya
            </a>

            <a
                href="{{ route('progress.mine') }}"
                @if(request()->routeIs('progress.mine'))
                    aria-current="page"
                @endif
            >
                <i class="fa-solid fa-chart-line"></i>&nbsp;
                Progres Saya
            </a>

            <a
                href="{{ route('my-exercise-histories.index') }}"
                @if(request()->routeIs('my-exercise-histories.*'))
                    aria-current="page"
                @endif
            >
                <i class="fa-solid fa-dumbbell"></i>&nbsp;
                Riwayat Latihan
            </a>

            <a
                href="{{ route('patient-profile.edit') }}"
                @if(request()->routeIs('patient-profile.*'))
                    aria-current="page"
                @endif
            >
                <i class="fa-solid fa-user"></i>&nbsp;
                Profil Saya
            </a>

        @elseif(auth()->user()->isAdmin())

            <a
                href="{{ route('patients.index') }}"
                @if(request()->routeIs('patients.*'))
                    aria-current="page"
                @endif
            >
                <i class="fa-solid fa-hospital-user"></i>&nbsp;
                Data Pasien
            </a>

            <a
                href="{{ route('exercise-histories.index') }}"
                @if(request()->routeIs('exercise-histories.*'))
                    aria-current="page"
                @endif
            >
                <i class="fa-solid fa-clipboard-list"></i>&nbsp;
                Riwayat Latihan
            </a>

            <a
                href="{{ route('progress.index') }}"
                @if(request()->routeIs('progress.*', 'follow-up-reviews.*'))
                    aria-current="page"
                @endif
            >
                <i class="fa-solid fa-chart-line"></i>&nbsp;
                Monitoring Progres
            </a>

            <a
                href="{{ route('users.index') }}"
                @if(request()->routeIs('users.*'))
                    aria-current="page"
                @endif
            >
                <i class="fa-solid fa-users-gear"></i>&nbsp;
                Kelola Pengguna
            </a>

        @endif

    </nav>

    {{-- KONTEN HALAMAN --}}
    <main class="container">

        @if(session('success'))
            <div class="alert alert-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

        <footer class="footer">
            &copy; {{ date('Y') }}
            PICOBOT - RSUD Dr. Soetomo Surabaya
        </footer>

    </main>

    @stack('scripts')

</body>
</html>
