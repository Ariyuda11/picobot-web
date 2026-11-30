
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Akun Pasien | PICOBOT</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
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
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 20px;
            background: linear-gradient(135deg, #071b36, #0d3155, #087e8b);
        }

        .login-container {
            width: 1050px;
            max-width: 100%;
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(0,0,0,.25);
        }

        .login-banner {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 45px;
            color: white;
            background: linear-gradient(145deg, #0c3155, #087e8b);
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .logo-icon {
            display: grid;
            place-items: center;
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: rgba(255,255,255,.15);
            font-size: 27px;
        }

        .brand-logo h1 { font-size: 27px; }
        .brand-logo small { color: #d1e9ee; font-size: 11px; }
        .banner-content { margin-top: 45px; }
        .banner-content h2 { font-size: 30px; margin-bottom: 16px; }
        .banner-content p { color: #d1e9ee; line-height: 1.8; }

        .hospital-logo-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 30px 0;
        }

        .hospital-logo {
            width: 180px;
            max-width: 100%;
            object-fit: contain;
            background: white;
            padding: 10px;
            border-radius: 15px;
        }

        .hospital-name { text-align: center; font-size: 13px; }
        .banner-footer { margin-top: 25px; font-size: 12px; color: #d1e9ee; }

        .login-form {
            padding: 50px 42px;
        }

        .form-label-top {
            display: inline-block;
            padding: 8px 13px;
            background: #e5f8f6;
            color: #078b88;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .login-form h2 {
            font-size: 27px;
            margin-bottom: 12px;
            color: #173b5c;
        }

        .subtitle {
            color: #526a7e;
            font-size: 15px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #344b63;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 14px;
            border: 1px solid #dce5ed;
            border-radius: 10px;
            background: #f8fafc;
            font-size: 16px;
            color: #243b53;
        }

        .form-group input:focus {
            outline: none;
            border-color: #087e8b;
            box-shadow: 0 0 0 4px rgba(8,126,139,.1);
        }

        .field-hint {
            display: block;
            margin-top: 7px;
            color: #64748b;
            font-size: 12px;
            line-height: 1.6;
        }

        .login-button {
            width: 100%;
            min-height: 48px;
            border: none;
            border-radius: 10px;
            background: #087e8b;
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
        }

        .login-button:hover { background: #066b76; }

        .error-message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 9px;
            background: #fff1f2;
            color: #b91c1c;
            font-size: 14px;
        }

        .error-list {
            padding-left: 20px;
            line-height: 1.8;
        }

        .switch-link {
            margin-top: 22px;
            text-align: center;
            font-size: 14px;
            color: #64748b;
        }

        .switch-link a {
            color: #087e8b;
            font-weight: 700;
            text-decoration: none;
        }

        .form-footer {
            margin-top: 30px;
            text-align: center;
            color: #64748b;
            font-size: 12px;
        }

        @media(max-width: 800px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 520px;
            }
            .login-banner {
                padding: 30px;
            }
            .banner-content { margin-top: 25px; }
            .banner-content h2 { font-size: 23px; }
            .hospital-logo-wrapper { display: none; }
            .hospital-name { margin-top: 20px; }
            .login-form { padding: 35px 26px; }
        }
    </style>
</head>

<body>

    <main class="login-container">

        <section class="login-banner">

            <div class="brand-logo">
                <div class="logo-icon">✚</div>
                <div>
                    <h1>PICOBOT</h1>
                    <small>REHABILITATION SYSTEM</small>
                </div>
            </div>

            <div class="banner-content">
                <h2>Pantau Perkembangan.<br>Dukung Pemulihan.</h2>
                <p>
                    Platform monitoring rehabilitasi pasien,
                    pencatatan follow-up, dan evaluasi progres
                    pemulihan secara terintegrasi.
                </p>
            </div>

            <div class="hospital-logo-wrapper">
                <img
                    src="{{ asset('images/rsud-logo.png') }}"
                    class="hospital-logo"
                    alt="Logo RSUD Dr. Soetomo"
                >
            </div>

            <div class="hospital-name">
                RSUD Dr. Soetomo Surabaya
            </div>

            <div class="banner-footer">
                &copy; {{ date('Y') }} PICOBOT
            </div>

        </section>

        <section class="login-form">

            <span class="form-label-top">
                PENDAFTARAN PASIEN
            </span>

            <h2>Buat Akun Pasien</h2>

            <p class="subtitle">
                Pilih username dan password Anda sendiri.
                Akun langsung aktif untuk mengisi follow-up
                dan melihat progres. Email bersifat opsional.
            </p>

            @if($errors->any())
                <div class="error-message" role="alert">
                    <ul class="error-list">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                action="{{ route('register.process') }}"
                method="POST"
            >
                @csrf

                <div class="form-group">
                    <label for="name">
                        NAMA LENGKAP *
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Nama sesuai identitas"
                        maxlength="255"
                        autocomplete="name"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="username">
                        USERNAME *
                    </label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="Contoh: pasien123"
                        minlength="3"
                        maxlength="50"
                        pattern="[A-Za-z0-9_-]+"
                        autocomplete="username"
                        required
                    >

                    <span class="field-hint">
                        Minimal 3 karakter. Gunakan huruf,
                        angka, underscore, atau tanda hubung.
                    </span>
                </div>

                <div class="form-group">
                    <label for="email">
                        EMAIL (OPSIONAL)
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        autocomplete="email"
                        maxlength="255"
                    >
                </div>

                <div class="form-group">
                    <label for="password">
                        PASSWORD *
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        minlength="8"
                        maxlength="72"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password_confirmation">
                        KONFIRMASI PASSWORD *
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        minlength="8"
                        maxlength="72"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <button type="submit" class="login-button">
                    Daftar Sebagai Pasien
                </button>
            </form>

            <div class="switch-link">
                Sudah memiliki akun?
                <a href="{{ route('login') }}">
                    Masuk di sini
                </a>
            </div>

            <div class="form-footer">
                PICOBOT - Rehabilitation Monitoring System
            </div>

        </section>

    </main>

</body>
</html>
