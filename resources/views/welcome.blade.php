<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD IFB</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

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
            /* Latar belakang yang mensimulasikan kedalaman dengan gradien radial */
            background: radial-gradient(circle at 15% 50%, var(--bg-nebula), var(--bg-deep) 40%, var(--bg-ocean));
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: var(--text-main);
            position: relative;
            overflow: hidden;
        }

        /* Ornamen cahaya latar belakang untuk menambah kedalaman (depth) */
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

        .card {
            /* Mekanisme Glassmorphism */
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            width: 100%;
            max-width: 900px;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.1);
            display: flex;
            z-index: 1;
            position: relative;
        }

        .left {
            flex: 1.2;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            background: linear-gradient(135deg, rgba(255,255,255,0.01), rgba(255,255,255,0));
        }

        .left h1 {
            font-size: 46px;
            margin-bottom: 20px;
            background: linear-gradient(to right, #38bdf8, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -1px;
        }

        .left p {
            color: var(--text-muted);
            line-height: 1.8;
            font-size: 16px;
            font-weight: 300;
        }

        .right {
            flex: 1;
            padding: 60px 50px;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .logo {
            font-size: 65px;
            color: #38bdf8;
            margin-bottom: 25px;
            filter: drop-shadow(0 0 15px rgba(56, 189, 248, 0.4));
        }

        .right h2 {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .right p {
            color: var(--text-muted);
            margin-bottom: 30px;
            font-size: 14px;
        }

        .btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 16px;
            margin-bottom: 15px;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .login {
            background: linear-gradient(135deg, #0284c7, #3b82f6);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.2);
        }

        .login:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px rgba(59, 130, 246, 0.4);
            background: linear-gradient(135deg, #0369a1, #2563eb);
        }

        .register {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-main);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .register:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .card {
                flex-direction: column;
                max-width: 400px;
            }

            .left {
                padding: 40px 30px;
                text-align: center;
                border-right: none;
                border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            }

            .left h1 {
                font-size: 36px;
            }

            .right {
                padding: 40px 30px;
            }

            body::before {
                width: 200px;
                height: 200px;
            }
        }
    </style>

</head>
<body>

<div class="card">
    <div class="left">
        <h1>SIAKAD IFB</h1>
        <p>
            Sistem Informasi Akademik Mahasiswa. Kelola data mahasiswa, dosen,
            mata kuliah, jadwal kuliah, dan Kartu Rencana Studi (KRS)
            secara presisi, terpusat, dan terintegrasi.
        </p>
    </div>

    <div class="right">
        <div class="logo">
            <i class="fas fa-graduation-cap"></i>
        </div>

        <h2>Selamat Datang</h2>
        <p>Tugas Besar Pemrograman Web Lanjut</p>

        <a href="{{ route('login') }}" class="btn login">
            <i class="fas fa-sign-in-alt"></i>
            Login Sistem
        </a>

        <a href="{{ route('register') }}" class="btn register">
            <i class="fas fa-user-plus"></i>
            Registrasi Baru
        </a>
    </div>
</div>

</body>
</html>