<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @include('admin.partials.favicon')
    <title>Two-Factor Verification | ZAPCODEX Bakery</title>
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
                radial-gradient(circle at 12% 18%, rgba(255,255,255,.7), transparent 28%),
                radial-gradient(circle at 88% 82%, rgba(232,210,190,.6), transparent 32%);
        }
        .challenge-wrapper {
            width: 100%;
            max-width: 520px;
            background: #fffdf9;
            border: 1px solid #e8d9cb;
            border-radius: 28px;
            padding: 44px;
            box-shadow: 0 25px 60px rgba(92,64,51,.12);
        }
        .brand { text-align: center; margin-bottom: 30px; }
        .brand-icon {
            width: 66px; height: 66px; margin: 0 auto 13px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 21px; background: #f5e9dc; font-size: 32px;
        }
        .brand h1 {
            font-family: 'DM Serif Display', Georgia, serif;
            font-size: 29px; font-weight: 400; color: #70401f;
        }
        .brand p { margin-top: 6px; color: #92765f; font-size: 12px; }
        .security-icon {
            width: 58px; height: 58px; display: flex;
            align-items: center; justify-content: center;
            margin: 0 auto 17px; border-radius: 18px;
            background: #fce4d8; color: #70401f; font-size: 27px;
        }
        h2 {
            text-align: center; font-family: 'DM Serif Display', Georgia, serif;
            font-size: 27px; font-weight: 400; color: #492713; margin-bottom: 10px;
        }
        .description {
            text-align: center; color: #8a6e58; font-size: 13px;
            line-height: 1.7; margin-bottom: 27px;
        }
        .alert {
            padding: 13px 15px; border-radius: 12px;
            margin-bottom: 19px; font-size: 13px; line-height: 1.5;
        }
        .alert-error { background: #fff0ed; border: 1px solid #f2c7bd; color: #9b3428; }
        .alert-success { background: #edf8ef; border: 1px solid #c8e5cd; color: #28643a; }
        .form-group { margin-bottom: 18px; }
        label {
            display: block; margin-bottom: 9px; font-size: 13px;
            font-weight: 700; color: #70401f;
        }
        input {
            width: 100%; height: 58px; padding: 12px 16px;
            border: 1px solid #e8d3bf; border-radius: 13px;
            background: #fffaf5; color: #492713;
            font-family: inherit; font-size: 25px; font-weight: 700;
            letter-spacing: 9px; text-align: center; outline: none;
        }
        input:focus { border-color: #b9854d; box-shadow: 0 0 0 4px rgba(185,133,77,.13); }
        input::placeholder { color: #c9b6a5; letter-spacing: 7px; }
        .hint { margin-top: 9px; color: #92765f; font-size: 12px; line-height: 1.6; }
        .submit-button {
            width: 100%; min-height: 53px; border: none; border-radius: 13px;
            background: #70401f; color: white; font-family: inherit;
            font-size: 14px; font-weight: 700; cursor: pointer;
        }
        .submit-button:hover { background: #492713; }
        .recovery-toggle {
            display: block; width: 100%; margin-top: 19px; padding: 10px;
            border: none; background: transparent; color: #8a5b35;
            font-family: inherit; font-size: 13px; font-weight: 700;
            cursor: pointer; text-decoration: underline; text-underline-offset: 3px;
        }
        .back-link {
            display: block; margin-top: 15px; text-align: center;
            color: #8a6e58; text-decoration: none; font-size: 13px; font-weight: 600;
        }
        .back-link:hover { color: #70401f; }
        .footer { margin-top: 27px; text-align: center; color: #a38d79; font-size: 11px; }
        @media (max-width: 520px) {
            .challenge-wrapper { padding: 34px 23px; border-radius: 22px; }
            .brand h1 { font-size: 26px; }
            h2 { font-size: 24px; }
        }
    </style>
</head>
<body>
<main class="challenge-wrapper">
    <div class="brand">
        <div class="brand-icon">🥐</div>
        <h1>ZAPCODEX Bakery</h1>
        <p>Bakery &amp; Cake Shop Management System</p>
    </div>

    <div class="security-icon">🔐</div>
    <h2>Two-Factor Verification</h2>
    <p class="description">
        Verify your identity using your authenticator app to securely access your account.
    </p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.two-factor.verify') }}">
        @csrf
        <div class="form-group">
            <label for="code" id="codeLabel">6-digit authenticator code</label>
            <input
                type="text"
                id="code"
                name="code"
                value="{{ old('code') }}"
                placeholder="000000"
                maxlength="20"
                autocomplete="one-time-code"
                inputmode="numeric"
                autofocus
                required
            >
            <p class="hint" id="codeHint">
                Open your authenticator app and enter the current six-digit code.
            </p>
        </div>
        <button type="submit" class="submit-button">Verify &amp; Login</button>
    </form>

    <button type="button" class="recovery-toggle" id="recoveryToggle">
        Use recovery code instead
    </button>

    @php($isSuperAdminLogin = session('admin_2fa_login_type') === 'super_admin')
<a href="{{ $isSuperAdminLogin ? route('super-admin.login') : route('admin.login') }}" class="back-link">Return to Login</a>

    <div class="footer">
        &copy; {{ date('Y') }} ZAPCODEX Bakery. All rights reserved.
    </div>
</main>

<script>
    const codeInput = document.getElementById('code');
    const codeLabel = document.getElementById('codeLabel');
    const codeHint = document.getElementById('codeHint');
    const recoveryToggle = document.getElementById('recoveryToggle');

    let recoveryMode = false;

    recoveryToggle.addEventListener('click', function () {
        recoveryMode = !recoveryMode;
        codeInput.value = '';
        codeInput.maxLength = recoveryMode ? 10 : 6;
        codeInput.placeholder = recoveryMode ? 'XXXXXXXXXX' : '000000';
        codeInput.inputMode = recoveryMode ? 'text' : 'numeric';
        codeInput.style.letterSpacing = recoveryMode ? '3px' : '9px';

        codeLabel.textContent = recoveryMode
            ? 'Enter your 10-character recovery code'
            : '6-digit authenticator code';

        codeHint.textContent = recoveryMode
            ? 'Enter one unused recovery code that you saved during two-factor setup.'
            : 'Open your authenticator app and enter the current six-digit code.';

        recoveryToggle.textContent = recoveryMode
            ? 'Use authenticator code instead'
            : 'Use recovery code instead';

        codeInput.focus();
    });
</script>
</body>
</html>

