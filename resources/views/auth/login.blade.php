<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD IFB - Login</title>

    <style>
        :root {
            --primary-glow: #0ea5e9;
            --bg-deep: #020617;
            --bg-ocean: #0f172a;
            --bg-nebula: #1e1b4b;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: radial-gradient(circle at 15% 50%, var(--bg-nebula), var(--bg-deep) 40%, var(--bg-ocean));
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--text-main);
            position: relative;
            overflow: hidden;
        }

        /* Cahaya kosmik di latar belakang */
        body::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: var(--primary-glow);
            border-radius: 50%;
            filter: blur(150px);
            opacity: 0.15;
            top: -10%;
            left: -10%;
            z-index: 0;
        }

        .container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
            z-index: 1;
            position: relative;
        }

        .card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 40px;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.1);
        }

        .logo {
            text-align: center;
            font-size: 50px;
            margin-bottom: 10px;
            filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.2));
        }

        h1 {
            text-align: center;
            margin-bottom: 8px;
            font-size: 32px;
            background: linear-gradient(to right, #38bdf8, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
        }

        .subtitle {
            text-align: center;
            color: var(--text-muted);
            margin-bottom: 30px;
            font-size: 15px;
        }

        /* Penyesuaian Kotak Error agar menyatu dengan tema gelap */
        .alert-error {
            background-color: rgba(220, 38, 38, 0.1);
            color: #fca5a5;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            border: 1px solid rgba(220, 38, 38, 0.3);
            backdrop-filter: blur(5px);
        }
        .alert-error ul {
            padding-left: 20px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-muted);
            font-weight: 500;
            font-size: 14px;
        }

        .input-group input {
            width: 100%;
            padding: 14px;
            /* Latar belakang input dibuat gelap transparan */
            background: rgba(0, 0, 0, 0.2); 
            color: var(--text-main);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            outline: none;
            transition: all 0.3s ease;
        }

        .input-group input::placeholder {
            color: rgba(255, 255, 255, 0.2);
        }

        .input-group input:focus {
            border-color: #38bdf8;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.15);
            background: rgba(0, 0, 0, 0.4);
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 25px;
            color: var(--text-muted);
            font-size: 14px;
        }

        /* Styling checkbox default agar sedikit lebih rapi di dark mode */
        .remember input[type="checkbox"] {
            accent-color: #38bdf8;
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .btn {
            width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 15px;
            background: linear-gradient(135deg, #0284c7, #3b82f6);
            color: white;
            font-size: 16px;
            font-weight: 600;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.2);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px rgba(59, 130, 246, 0.4);
            background: linear-gradient(135deg, #0369a1, #2563eb);
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            color: rgba(255, 255, 255, 0.2);
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <div class="logo">🎓</div>

        <h1>SIAKAD IFB</h1>

        <p class="subtitle">
            Portal Autentikasi Mahasiswa
        </p>

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="input-group">
                <label>Email Akademik</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}" 
                    placeholder="Masukkan email"
                    required
                    autofocus
                >
            </div>

            <div class="input-group">
                <label>Kata Sandi</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan sandi"
                    required
                >
            </div>

            <div class="remember">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember" style="cursor: pointer; margin: 0;">Ingat Saya</label>
            </div>

            <button type="submit" class="btn">
                Masuk Sistem
            </button>
        </form>

        <div class="footer">
            © 2026 Sistem Informasi IFB
        </div>
    </div>
</div>

</body>
</html>