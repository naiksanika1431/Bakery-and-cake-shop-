<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @include('admin.partials.favicon')
    <title>Save Recovery Codes | ZAPCODEX Bakery</title>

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
        }

        .recovery-wrapper {
            width: 100%;
            max-width: 620px;
            padding: 40px;
            background: #fffdf9;
            border: 1px solid #e8d9cb;
            border-radius: 28px;
            box-shadow: 0 25px 60px rgba(92,64,51,.12);
        }

        .brand { text-align: center; margin-bottom: 25px; }

        .brand-icon {
            width: 62px;
            height: 62px;
            margin: 0 auto 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 19px;
            background: #f5e9dc;
            font-size: 29px;
        }

        .brand h1 {
            font-family: 'DM Serif Display', Georgia, serif;
            font-size: 28px;
            font-weight: 400;
            color: #70401f;
        }

        .brand p { margin-top: 5px; color: #92765f; font-size: 12px; }

        .success-icon {
            width: 58px;
            height: 58px;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #e8f4e9;
            color: #367343;
            font-size: 28px;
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
            text-align: center;
            color: #8a6e58;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .warning {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #ead6a8;
            border-radius: 13px;
            background: #fff7e8;
            color: #805b20;
            font-size: 12px;
            line-height: 1.7;
        }

        .warning strong { display: block; margin-bottom: 4px; font-size: 13px; }

        .codes-box {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            padding: 18px;
            background: #fffaf5;
            border: 1px solid #ead9c8;
            border-radius: 16px;
            margin-bottom: 20px;
        }

        .code {
            padding: 12px 8px;
            text-align: center;
            background: #f5e9dc;
            border: 1px solid #ead9c8;
            border-radius: 9px;
            color: #492713;
            font-family: monospace;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 1px;
            user-select: all;
        }

        .copy-button {
            width: 100%;
            min-height: 46px;
            margin-bottom: 12px;
            border: 1px solid #c9a98b;
            border-radius: 12px;
            background: #fffaf5;
            color: #70401f;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .continue-button {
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
        }

        .continue-button:hover { background: #492713; }

        .footer {
            margin-top: 23px;
            text-align: center;
            color: #a38d79;
            font-size: 11px;
        }

        @media (max-width: 480px) {
            .recovery-wrapper { padding: 28px 18px; }
            .codes-box { gap: 8px; padding: 12px; }
            .code { font-size: 12px; }
            h2 { font-size: 24px; }
        }
    </style>
</head>
<body>

<main class="recovery-wrapper">

    <div class="brand">
        <div class="brand-icon">??</div>
        <h1>ZAPCODEX Bakery</h1>
        <p>Bakery &amp; Cake Shop Management System</p>
    </div>

    <div class="success-icon">?</div>

    <h2>Two-Factor Authentication Enabled</h2>

    <p class="description">
        Your account is now protected. Save these recovery codes before continuing.
        Each code can be used only once if you cannot access your authenticator app.
    </p>

    <div class="warning">
        <strong>Important: Save these codes securely</strong>
        These codes are shown only once. Store them somewhere private and safe.
        Anyone with access to a recovery code may be able to access your account.
    </div>

    <div class="codes-box" id="recoveryCodes">
        @foreach($recoveryCodes as $code)
            <div class="code">{{ $code }}</div>
        @endforeach
    </div>

    <button type="button" class="copy-button" id="copyCodes">
        Copy All Recovery Codes
    </button>

    <a href="{{ $dashboardUrl }}" style="display:block;text-decoration:none;">
        <button type="button" class="continue-button">
            Continue to Dashboard
        </button>
    </a>

    <div class="footer">
        &copy; {{ date('Y') }} ZAPCODEX Bakery. All rights reserved.
    </div>

</main>

<script>
    document.getElementById('copyCodes').addEventListener('click', async function () {
        const codes = Array.from(
            document.querySelectorAll('#recoveryCodes .code')
        ).map(element => element.textContent.trim()).join('\n');

        try {
            await navigator.clipboard.writeText(codes);
            this.textContent = 'Recovery Codes Copied';
        } catch (error) {
            this.textContent = 'Select and copy the codes manually';
        }
    });
</script>

</body>
</html>

