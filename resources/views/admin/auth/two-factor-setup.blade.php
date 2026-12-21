<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @include('admin.partials.favicon')
    <title>Set Up Two-Factor Authentication | ZAPCODEX Bakery</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: 'DM Sans', sans-serif;
            color: #5c4033;
            background: #f8efe6;
            background-image:
                radial-gradient(circle at 12% 18%, rgba(255,255,255,.7) 0%, transparent 28%),
                radial-gradient(circle at 88% 82%, rgba(232,210,190,.6) 0%, transparent 32%);
        }

        .setup-wrapper {
            width: 100%;
            max-width: 680px;
            background: #fffdf9;
            border: 1px solid #e8d9cb;
            border-radius: 28px;
            padding: 42px;
            box-shadow: 0 25px 60px rgba(92,64,51,.12);
        }

        .brand { text-align: center; margin-bottom: 28px; }

        .brand-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            background: #f5e9dc;
            font-size: 30px;
        }

        .brand h1 {
            font-family: 'DM Serif Display', Georgia, serif;
            font-size: 29px;
            font-weight: 400;
            color: #70401f;
        }

        .brand p { margin-top: 6px; color: #92765f; font-size: 13px; }

        .security-icon {
            width: 54px;
            height: 54px;
            margin: 0 auto 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 17px;
            background: #fce4d8;
            font-size: 25px;
        }

        h2 {
            text-align: center;
            font-family: 'DM Serif Display', Georgia, serif;
            font-size: 28px;
            font-weight: 400;
            color: #492713;
            margin-bottom: 9px;
        }

        .description {
            max-width: 510px;
            margin: 0 auto 26px;
            text-align: center;
            color: #8a6e58;
            font-size: 14px;
            line-height: 1.7;
        }

        .steps {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 24px;
        }

        .step {
            padding: 17px;
            background: #fff8f1;
            border: 1px solid #eee0d2;
            border-radius: 15px;
        }

        .step-number {
            width: 27px;
            height: 27px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 9px;
            border-radius: 9px;
            background: #70401f;
            color: white;
            font-size: 12px;
            font-weight: 700;
        }

        .step strong { display: block; color: #70401f; font-size: 13px; margin-bottom: 5px; }
        .step p { color: #92765f; font-size: 12px; line-height: 1.6; }

        .qr-section {
            text-align: center;
            padding: 23px;
            background: #fffaf5;
            border: 1px solid #ead9c8;
            border-radius: 18px;
            margin-bottom: 22px;
        }

        .qr-section h3 { color: #70401f; font-size: 15px; margin-bottom: 14px; }

        .qr-frame {
            display: inline-flex;
            padding: 12px;
            background: white;
            border: 1px solid #eadfd3;
            border-radius: 13px;
        }

        .qr-frame img { display: block; width: 220px; height: 220px; }

        .manual-label {
            margin: 17px 0 7px;
            color: #92765f;
            font-size: 12px;
            font-weight: 700;
        }

        .manual-secret {
            display: inline-block;
            max-width: 100%;
            padding: 11px 14px;
            background: #f5e9dc;
            border: 1px dashed #c9a98b;
            border-radius: 10px;
            color: #492713;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 2px;
            overflow-wrap: anywhere;
            user-select: all;
        }

        .form-group { margin-bottom: 18px; }

        label {
            display: block;
            margin-bottom: 9px;
            color: #70401f;
            font-size: 13px;
            font-weight: 700;
        }

        input {
            width: 100%;
            height: 58px;
            padding: 12px 16px;
            border: 1px solid #e8d3bf;
            border-radius: 13px;
            background: #fffaf5;
            color: #492713;
            font-family: inherit;
            font-size: 25px;
            font-weight: 700;
            letter-spacing: 10px;
            text-align: center;
            outline: none;
        }

        input:focus {
            border-color: #b9854d;
            box-shadow: 0 0 0 4px rgba(185,133,77,.13);
        }

        input::placeholder { color: #c9b6a5; letter-spacing: 7px; }

        .hint { margin-top: 8px; color: #92765f; font-size: 12px; line-height: 1.6; }

        .alert {
            padding: 13px 15px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 13px;
            line-height: 1.5;
        }

        .alert-error { background: #fff0ed; border: 1px solid #f2c7bd; color: #9b3428; }
        .alert-warning { background: #fff7e8; border: 1px solid #ead6a8; color: #805b20; }

        .submit-button {
            width: 100%;
            min-height: 53px;
            border: none;
            border-radius: 13px;
            background: #70401f;
            color: white;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s, transform .2s;
        }

        .submit-button:hover { background: #492713; transform: translateY(-1px); }

        .footer {
            margin-top: 25px;
            text-align: center;
            color: #a38d79;
            font-size: 11px;
        }

        @media (max-width: 560px) {
            .setup-wrapper { padding: 30px 20px; border-radius: 22px; }
            .steps { grid-template-columns: 1fr; }
            .qr-frame img { width: 190px; height: 190px; }
            h2 { font-size: 24px; }
        }
    </style>
</head>
<body>

<main class="setup-wrapper">

    <div class="brand">
        <div class="brand-icon">??</div>
        <h1>ZAPCODEX Bakery</h1>
        <p>Bakery &amp; Cake Shop Management System</p>
    </div>

    <div class="security-icon">??</div>

    <h2>Secure Your Account</h2>

    <p class="description">
        Two-factor authentication is required for all staff accounts.
        Connect your authenticator app to continue to your dashboard.
    </p>

    @if(session('warning'))
        <div class="alert alert-warning">{{ session('warning') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="steps">
        <div class="step">
            <span class="step-number">1</span>
            <strong>Open your authenticator app</strong>
            <p>Use Google Authenticator or another compatible TOTP authenticator app.</p>
        </div>

        <div class="step">
            <span class="step-number">2</span>
            <strong>Scan this QR code</strong>
            <p>Add a new account and scan the QR code displayed below.</p>
        </div>
    </div>

    <section class="qr-section">
        <h3>Scan QR Code</h3>

        <div class="qr-frame">
            <img src="{{ $qrCodeDataUri }}" alt="Authenticator setup QR code">
        </div>

        <p class="manual-label">Can't scan? Enter this setup key manually</p>
        <div class="manual-secret">{{ $manualSecret }}</div>
    </section>

    <form method="POST" action="{{ route('admin.two-factor.confirm') }}">
        @csrf

        <div class="form-group">
            <label for="code">Enter the 6-digit code from your app</label>

            <input
                type="text"
                id="code"
                name="code"
                value="{{ old('code') }}"
                placeholder="000000"
                maxlength="6"
                pattern="[0-9]{6}"
                inputmode="numeric"
                autocomplete="one-time-code"
                autofocus
                required
            >

            <p class="hint">
                Enter the current six-digit code shown in your authenticator app.
            </p>
        </div>

        <button type="submit" class="submit-button">
            Verify &amp; Continue
        </button>
    </form>

    <div class="footer">
        &copy; {{ date('Y') }} ZAPCODEX Bakery. All rights reserved.
    </div>

</main>

</body>
</html>

