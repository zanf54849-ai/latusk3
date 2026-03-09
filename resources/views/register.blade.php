<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — MOTO-X EV</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rajdhani:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --volt: #CEFF00;
            --volt-dark: #A5CC00;
            --volt-glow: rgba(206, 255, 0, 0.35);
            --bg: #0A0A0A;
            --card: #141414;
            --border: rgba(206, 255, 0, 0.07);
            --border-volt: rgba(206, 255, 0, 0.4);
            --text: #FFFFFF;
            --text-dim: #A0A0A0;
            --font-display: 'Bebas Neue', sans-serif;
            --font-ui: 'Rajdhani', sans-serif;
            --font-body: 'Inter', sans-serif;
            --ease: cubic-bezier(0.22, 1, 0.36, 1);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        ::selection { background: var(--volt); color: #000; }

        body {
            font-family: var(--font-body);
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        /* Animated Background */
        .bg-grid {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(206, 255, 0, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(206, 255, 0, 0.04) 1px, transparent 1px);
            background-size: 50px 50px;
            pointer-events: none;
            z-index: 0;
        }

        .bg-glow {
            position: fixed;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(206, 255, 0, 0.12) 0%, transparent 70%);
            top: -100px;
            right: -100px;
            pointer-events: none;
            z-index: 0;
        }

        .bg-glow-2 {
            position: fixed;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(0, 229, 255, 0.07) 0%, transparent 70%);
            bottom: -50px;
            left: -50px;
            pointer-events: none;
            z-index: 0;
        }

        /* Layout */
        .register-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 460px;
        }

        /* Brand */
        .brand {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .brand-logo {
            font-family: var(--font-display);
            font-size: 3rem;
            color: var(--text);
            letter-spacing: 4px;
            line-height: 1;
        }

        .brand-logo span { color: var(--volt); text-shadow: 0 0 15px var(--volt-glow); }

        .brand-tagline {
            display: inline-block;
            margin-top: 0.5rem;
            font-family: var(--font-ui);
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: var(--text-dim);
        }

        /* Card */
        .register-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
        }

        .register-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--volt), var(--volt-dark));
        }

        /* Alert */
        .alert-msg {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            background: rgba(206, 255, 0, 0.08);
            border: 1px solid rgba(206, 255, 0, 0.25);
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            font-size: 0.85rem;
            color: #E2FF70;
        }

        /* Form heading */
        .form-heading {
            font-family: var(--font-ui);
            font-size: 1.4rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--text);
            margin-bottom: 0.25rem;
        }

        .form-subheading {
            font-size: 0.8rem;
            color: var(--text-dim);
            margin-bottom: 2rem;
        }

        /* Form group */
        .form-group { margin-bottom: 1.25rem; }

        .form-lbl {
            display: block;
            font-family: var(--font-ui);
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--text-dim);
            margin-bottom: 0.5rem;
        }

        .form-control-custom {
            width: 100%;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 6px;
            padding: 0.85rem 1rem;
            color: var(--text);
            font-family: var(--font-body);
            font-size: 0.9rem;
            outline: none;
            transition: border-color 0.2s var(--ease), box-shadow 0.2s var(--ease);
        }

        .form-control-custom::placeholder { color: rgba(255,255,255,0.2); }

        .form-control-custom:focus {
            border-color: var(--volt);
            box-shadow: 0 0 18px rgba(0, 242, 255, 0.2);
            background: rgba(0, 242, 255, 0.04);
        }

        /* Divider */
        .divider {
            height: 1px;
            background: var(--border);
            margin: 1.75rem 0;
        }

        /* Primary Button */
        .btn-primary-custom {
            width: 100%;
            padding: 1rem;
            background: var(--volt);
            border: 2px solid var(--volt);
            border-radius: 6px;
            color: #000;
            font-family: var(--font-ui);
            font-size: 0.9rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.18s var(--ease), transform 0.18s var(--ease), box-shadow 0.18s var(--ease);
            box-shadow: 0 0 25px var(--volt-glow);
            position: relative;
            overflow: hidden;
        }

        .btn-primary-custom::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.12), transparent);
            transform: translateX(-100%);
            transition: transform 0.5s var(--ease);
        }

        .btn-primary-custom:hover::before { transform: translateX(100%); }

        .btn-primary-custom:hover {
            background: var(--volt-dark);
            border-color: var(--volt-dark);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 10px 30px var(--volt);
        }

        /* Links */
        .login-link {
            text-align: center;
            font-size: 0.82rem;
            color: var(--text-dim);
            margin-top: 1.5rem;
        }

        .login-link a {
            color: var(--volt);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.15s;
        }

        .login-link a:hover { color: #ADFBFF; }

        /* Back link */
        .back-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 2rem;
            text-decoration: none;
            color: var(--text-dim);
            font-family: var(--font-ui);
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            transition: color 0.15s;
        }

        .back-link:hover { color: var(--volt); }

        .back-link svg {
            width: 14px; height: 14px;
            transition: transform 0.18s;
        }

        .back-link:hover svg { transform: translateX(-4px); }
    </style>
</head>

<body>
    <div class="moto-container">
        

        <div class="main-content">
            <div class="bg-grid"></div>
            <div class="bg-glow"></div>
            <div class="bg-glow-2"></div> 

            <div class="register-wrapper">
                <div class="brand">
                    <div class="brand-logo">MOTO<span>X</span></div>
                    <span class="brand-tagline">High-Voltage Performance</span>
                </div>

                <div class="register-card">
                    <div class="form-heading">Buat Akun</div>
                    <p class="form-subheading">Bergabung dengan ekosistem MOTO-X EV.</p>

                    @if(Session::has('message'))
                        <div class="alert-msg">
                            <i data-lucide="info" style="width:16px;height:16px;flex-shrink:0;"></i>
                            <span>{{ Session::get('message') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('actionregister') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-lbl">Nama Lengkap</label>
                            <input type="text" name="username" placeholder="Nama kamu" required class="form-control-custom" value="{{ old('username') }}">
                        </div>

                        <div class="form-group">
                            <label class="form-lbl">Alamat Email</label>
                            <input type="email" name="email" placeholder="email@example.com" required class="form-control-custom" value="{{ old('email') }}">
                        </div>

                        <div class="form-group">
                            <label class="form-lbl">Password</label>
                            <input type="password" name="password" placeholder="Min. 8 karakter" required class="form-control-custom">
                        </div>

                        <div class="form-group">
                            <label class="form-lbl">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" placeholder="Ulangi password" required class="form-control-custom">
                        </div>

                        <input type="hidden" name="role" value="Guest">

                        <div class="divider"></div>

                        <button type="submit" class="btn-primary-custom">
                            Buat Akun Sekarang
                        </button>
                    </form>
            <p class="login-link">
                Sudah punya akun? <a href="/admin/login">Masuk di sini</a>
            </p>
        </div><!-- /.register-card -->

        <a href="/" class="back-link">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            Kembali ke Beranda
        </a>
            </div><!-- /.register-wrapper -->
        </div><!-- /.main-content -->
    </div><!-- /.moto-container -->

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
