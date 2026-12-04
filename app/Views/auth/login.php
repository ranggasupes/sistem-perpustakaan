
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PustakaPro | Sistem Informasi Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --ink: #263b40;
            --navy: #293f43;
            --green: #526d65;
            --brown: #a87854;
            --cream: #f4f0e7;
            --paper: #fffefa;
            --muted: #85877f;
            --line: #e9e4d9;
            --page: #f8f6f0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--page);
            color: var(--ink);
            font-family: 'DM Sans', sans-serif;
            position: relative;
            overflow-x: hidden;
        }

        body::before,
        body::after {
            content: "";
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }

        body::before {
            width: 420px;
            height: 420px;
            top: -180px;
            right: -140px;
            background: radial-gradient(circle, rgba(168, 120, 84, .14), transparent 68%);
        }

        body::after {
            width: 480px;
            height: 480px;
            bottom: -220px;
            left: -160px;
            background: radial-gradient(circle, rgba(82, 109, 101, .13), transparent 68%);
        }

        .login-shell {
            width: 100%;
            max-width: 940px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: var(--paper);
            border: 1px solid var(--line);
            box-shadow: 0 30px 70px rgba(38, 59, 64, .10);
            position: relative;
            z-index: 1;
        }

        /* VISUAL PANEL */

        .login-visual {
            background: var(--navy);
            color: #f4eee0;
            padding: 52px 46px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .login-visual::before {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            right: -120px;
            bottom: -120px;
            border: 1px solid rgba(244, 238, 224, .12);
            border-radius: 50%;
        }

        .login-visual::after {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            right: -60px;
            bottom: -60px;
            border: 1px solid rgba(244, 238, 224, .10);
            border-radius: 50%;
        }

        .login-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            z-index: 1;
        }

        .login-brand-icon {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            background: rgba(244, 238, 224, .12);
            border: 1px solid rgba(244, 238, 224, .22);
            border-radius: 3px;
            font-size: 20px;
        }

        .login-brand-name {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 24px;
            font-weight: 600;
            letter-spacing: -.6px;
            line-height: 1.1;
        }

        .login-brand-sub {
            font-size: 9px;
            letter-spacing: 2px;
            color: rgba(244, 238, 224, .55);
        }

        .login-quote {
            position: relative;
            z-index: 1;
            margin-top: 60px;
        }

        .login-quote-kicker {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: #d8c4a8;
        }

        .login-quote h2 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 34px;
            font-weight: 500;
            line-height: 1.25;
            letter-spacing: -.6px;
            margin: 14px 0 16px;
        }

        .login-quote p {
            font-size: 12px;
            line-height: 1.8;
            color: rgba(244, 238, 224, .65);
            max-width: 300px;
            margin: 0;
        }

        .login-visual-footer {
            position: relative;
            z-index: 1;
            margin-top: 40px;
            font-size: 10px;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            color: rgba(244, 238, 224, .4);
        }

        /* FORM PANEL */

        .login-panel {
            padding: 54px 52px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-kicker {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 2.4px;
            color: var(--brown);
            text-transform: uppercase;
            margin-bottom: 9px;
        }

        .login-title {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 32px;
            font-weight: 600;
            letter-spacing: -.8px;
            line-height: 1.15;
            margin: 0 0 8px;
            color: var(--ink);
        }

        .login-subtitle {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
            margin: 0 0 26px;
        }

        /* ALERTS */

        .login-alert {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding: 11px 14px;
            margin-bottom: 18px;
            border: 1px solid var(--line);
            border-radius: 3px;
            font-size: 11.5px;
            line-height: 1.6;
        }

        .login-alert i {
            font-size: 14px;
            margin-top: 1px;
        }

        .login-alert.error {
            background: #f5e7e3;
            border-color: #e5cfc7;
            color: #a65348;
        }

        .login-alert.success {
            background: #e8efe6;
            border-color: #cfdcc9;
            color: #52745d;
        }

        /* FIELDS */

        .login-field {
            margin-bottom: 18px;
        }

        .login-label {
            display: block;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #6f7269;
            margin-bottom: 8px;
        }

        .login-input {
            width: 100%;
            border: 1px solid var(--line);
            background: var(--cream);
            color: var(--ink);
            border-radius: 2px;
            padding: 13px 15px;
            font-size: 13px;
            font-family: inherit;
            transition: .2s ease;
        }

        .login-input::placeholder {
            color: #a9aa9f;
        }

        .login-input:focus {
            outline: none;
            border-color: var(--green);
            background: var(--paper);
            box-shadow: 0 0 0 3px rgba(82, 109, 101, .10);
        }

        .login-button {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 14px 18px;
            background: var(--navy);
            border: 1px solid var(--navy);
            border-radius: 2px;
            color: #f4eee0;
            font-family: inherit;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            cursor: pointer;
            transition: .2s ease;
        }

        .login-button:hover {
            background: var(--green);
            border-color: var(--green);
        }

        .login-button i {
            font-size: 14px;
        }

        .login-footer {
            text-align: center;
            color: var(--muted);
            font-size: 10px;
            letter-spacing: .4px;
            margin: 24px 0 0;
        }

        .login-footer span {
            color: var(--brown);
            font-weight: 600;
        }

        @media (max-width: 820px) {
            .login-shell {
                grid-template-columns: 1fr;
                max-width: 460px;
            }

            .login-visual {
                padding: 34px;
            }

            .login-quote {
                margin-top: 30px;
            }

            .login-quote h2 {
                font-size: 26px;
            }

            .login-visual-footer {
                display: none;
            }

            .login-panel {
                padding: 38px 32px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 16px;
            }

            .login-visual {
                padding: 28px 24px;
            }

            .login-quote p {
                display: none;
            }

            .login-quote h2 {
                font-size: 23px;
                margin-bottom: 0;
            }

            .login-panel {
                padding: 32px 22px;
            }

            .login-title {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>

<div class="login-shell">

    <aside class="login-visual">
        <div class="login-brand">
            <div class="login-brand-icon">
                <i class="bi bi-book-half"></i>
            </div>
            <div>
                <div class="login-brand-name">PustakaPro</div>
                <div class="login-brand-sub">LIBRARY MANAGEMENT</div>
            </div>
        </div>

        <div class="login-quote">
            <div class="login-quote-kicker">Sistem Informasi Perpustakaan</div>
            <h2>Ruang baca untuk setiap gagasan.</h2>
            <p>Temukan koleksi, kelola peminjaman, dan pantau seluruh aktivitas perpustakaan dalam satu tempat.</p>
        </div>

        <div class="login-visual-footer">Est. 2026 · PustakaPro</div>
    </aside>

    <section class="login-panel">
        <div class="login-kicker">Selamat Datang</div>
        <h1 class="login-title">Masuk ke Akun</h1>
        <p class="login-subtitle">Silakan gunakan email dan password akun perpustakaanmu.</p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="login-alert error">
                <i class="bi bi-exclamation-circle"></i>
                <div><?= esc(session()->getFlashdata('error')) ?></div>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="login-alert success">
                <i class="bi bi-check-circle"></i>
                <div><?= esc(session()->getFlashdata('success')) ?></div>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('login') ?>" method="post">
            <?= csrf_field() ?>

            <div class="login-field">
                <label class="login-label" for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="login-input"
                    placeholder="nama@perpustakaan.com"
                    value="<?= esc(old('email') ?? '') ?>"
                    required
                    autocomplete="username"
                >
            </div>

            <div class="login-field">
                <label class="login-label" for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="login-input"
                    placeholder="Masukkan password"
                    required
                    autocomplete="current-password"
                >
            </div>

            <button type="submit" class="login-button">
                <i class="bi bi-box-arrow-in-right"></i>
                Masuk
            </button>
        </form>

        <p class="login-footer">
            © <?= date('Y') ?> <span>PustakaPro</span> · Sistem Informasi Perpustakaan
        </p>
    </section>

</div>

</body>
</html>
