<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @include('admin.partials.favicon')
    <title>Super Admin Login | ZAPCODEX Bakery</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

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
                radial-gradient(circle at 12% 18%, rgba(255, 255, 255, 0.7) 0%, transparent 28%),
                radial-gradient(circle at 88% 82%, rgba(232, 210, 190, 0.6) 0%, transparent 32%),
                radial-gradient(circle at 70% 20%, rgba(255, 245, 235, 0.5) 0%, transparent 25%);
            position: relative;
            overflow-x: hidden;
        }

        /* Decorative background leaves (same style as the landing) */
        .bg-leaf {
            position: absolute;
            opacity: 0.35;
            pointer-events: none;
            z-index: 0;
        }
        .bg-leaf-1 {
            top: 8%;
            left: 4%;
            width: 90px;
            transform: rotate(-25deg);
        }
        .bg-leaf-2 {
            bottom: 12%;
            right: 5%;
            width: 110px;
            transform: rotate(35deg);
        }
        .bg-leaf-3 {
            top: 45%;
            right: 8%;
            width: 70px;
            transform: rotate(15deg);
            opacity: 0.25;
        }

        .login-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 920px;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            background: #fffdf9;
            border-radius: 32px;
            overflow: hidden;
            box-shadow:
                0 25px 60px rgba(92, 64, 51, 0.12),
                0 8px 20px rgba(92, 64, 51, 0.06);
            border: 1px solid #e8d9cb;
        }
        /* Left visual panel - matches the product photo area */
        .visual-panel {
            position: relative;
            background: linear-gradient(160deg, #f5e9dc 0%, #f0e0d0 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 30px;
            overflow: hidden;
        }

        .visual-panel::before {
            content: '';
            position: absolute;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: radial-gradient(circle, #fff9f2 0%, transparent 70%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0.7;
        }

        .product-image-wrap {
            position: relative;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            overflow: hidden;
            box-shadow:
                0 20px 40px rgba(92, 64, 51, 0.18),
                0 0 0 12px rgba(255, 253, 249, 0.7);
            z-index: 2;
        }

        .product-image-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Small decorative bakery items under the circle */
        .mini-illustrations {
            display: flex;
            gap: 18px;
            margin-top: 28px;
            z-index: 2;
        }

        .mini-item {
            width: 52px;
            height: 52px;
            background: #fffdf9;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            box-shadow: 0 6px 16px rgba(92, 64, 51, 0.1);
            border: 1px solid #f0e4d8;
        }

        .visual-caption {
            margin-top: 22px;
            text-align: center;
            z-index: 2;
        }

        .visual-caption h3 {
            font-family: 'DM Serif Display', Georgia, serif;
            font-size: 22px;
            color: #8b5e3c;
            font-weight: 400;
            letter-spacing: 0.3px;
        }

        .visual-caption p {
            font-size: 13px;
            color: #a08b7a;
            margin-top: 4px;
        }

        /* Right form panel */
        .form-panel {
            padding: 48px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #fffdf9;
        }

        .brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand-icon {
            width: 62px;
            height: 62px;
            margin: 0 auto 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            background: linear-gradient(145deg, #8b5e3c, #6b4423);
            color: #f8efe6;
            font-size: 28px;
            box-shadow: 0 8px 18px rgba(107, 68, 35, 0.25);
        }

        .brand h1 {
            font-family: 'DM Serif Display', Georgia, serif;
            font-size: 32px;
            color: #8b5e3c;
            font-weight: 400;
            letter-spacing: 0.5px;
        }

        .brand p {
            margin-top: 6px;
            font-size: 13.5px;
            color: #a08b7a;
        }

        .welcome {
            margin-bottom: 26px;
            text-align: center;
        }

        .welcome h2 {
            font-size: 20px;
            color: #5c4033;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .welcome p {
            font-size: 14px;
            color: #a08b7a;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-size: 13.5px;
            font-weight: 600;
            color: #6b5344;
        }

        input[type="email"],
        input[type="password"],
        input[type="text"] {
            width: 100%;
            height: 50px;
            padding: 0 16px;
            border: 1.5px solid #e5d5c4;
            border-radius: 14px;
            outline: none;
            background: #fffdf9;
            color: #5c4033;
            font-family: inherit;
            font-size: 14.5px;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }

        input::placeholder {
            color: #c4b0a0;
        }

        input:focus {
            border-color: #c9a27a;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(201, 162, 122, 0.18);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 72px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 14px;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #8b5e3c;
            cursor: pointer;
            font-family: inherit;
            font-weight: 600;
            font-size: 13px;
            padding: 4px 6px;
            border-radius: 6px;
            transition: background 0.15s;
        }

        .toggle-password:hover {
            background: #f5ebe0;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 4px 0 24px;
            color: #7a6555;
            font-size: 14px;
            cursor: pointer;
        }

        .remember input {
            accent-color: #8b5e3c;
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .login-button {
            width: 100%;
            height: 52px;
            border: none;
            border-radius: 14px;
            background: linear-gradient(135deg, #a dig  67  3c, #6b4423);
            background: linear-gradient(135deg, #a67c52, #6b4423);
            color: #fff;
            font-family: inherit;
            font-size: 15.5px;
            font-weight: 700;
            letter-spacing: 0.3px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 8px 20px rgba(107, 68, 35, 0.28);
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(107, 68, 35, 0.35);
        }

        .login-button:active {
            transform: translateY(0);
        }

        .error-message {
            margin-top: 6px;
            color: #b42318;
            font-size: 12.5px;
        }

        .alert {
            padding: 12px 14px;
            margin-bottom: 18px;
            border-radius: 12px;
            font-size: 13px;
            text-align: center;
        }

        .alert-error {
            background: #fff0ee;
            color: #a12a20;
            border: 1px solid #f2c5bf;
        }

        .alert-success {
            background: #edf8ef;
            color: #28613a;
            border: 1px solid #c5e5cd;
        }

        .footer {
            margin-top: 28px;
            text-align: center;
            color: #b09a88;
            font-size: 12px;
        }

        /* Responsive */
        @media (max-width: 860px) {
            .login-wrapper {
                grid-template-columns: 1fr;
                max-width: 440px;
            }

            .visual-panel {
                padding: 36px 24px 28px;
            }

            .product-image-wrap {
                width: 220px;
                height: 220px;
            }

            .form-panel {
                padding: 36px 28px 40px;
            }
        }

        @media (max-width: 420px) {
            body {
                padding: 16px;
            }

            .form-panel {
                padding: 30px 22px 34px;
            }

            .brand h1 {
                font-size: 28px;
            }

            .product-image-wrap {
                width: 190px;
                height: 190px;
            }
        }
    </style>
</head>

<body>

    <!-- Decorative background leaves -->
    <svg class="bg-leaf bg-leaf-1" viewBox="0 0 100 100" fill="none">
        <path d="M20 80 Q35 40 50 30 Q65 40 80 80 Q50 70 20 80" fill="#d4b89a" opacity="0.6"/>
        <path d="M50 30 Q55 50 50 70" stroke="#c9a27a" stroke-width="2" fill="none"/>
    </svg>
    <svg class="bg-leaf bg-leaf-2" viewBox="0 0 100 100" fill="none">
        <path d="M25 75 Q40 35 55 25 Q70 35 85 75 Q55 65 25 75" fill="#d4b89a" opacity="0.55"/>
        <path d="M55 25 Q60 45 55 65" stroke="#c9a27a" stroke-width="2" fill="none"/>
    </svg>
    <svg class="bg-leaf bg-leaf-3" viewBox="0 0 100 100" fill="none">
        <path d="M30 70 Q45 40 55 30 Q65 40 80 70 Q55 60 30 70" fill="#e0c9b0" opacity="0.5"/>
    </svg>

    <div class="login-wrapper">

        <!-- Left visual side (matches the landing page photo treatment) -->
        <div class="visual-panel">
            <div class="product-image-wrap">
                <!-- Replace the src with your actual product photo if you have one hosted -->
                <img src="https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=600&q=80"
                     alt="Delicious chocolate cookies">
            </div>

            <div class="mini-illustrations">
                <div class="mini-item"><i class="bi bi-cake2"></i></div>
                <div class="mini-item"><i class="bi bi-cup-hot"></i></div>
                <div class="mini-item"><i class="bi bi-cookie"></i></div>
            </div>

            <div class="visual-caption">
                <h3>Special Cookies</h3>
                <p>Freshly baked every morning</p>
            </div>
        </div>

        <!-- Right form side -->
        <div class="form-panel">
            <div class="brand">
                <div class="brand-icon"><i class="bi bi-cake2"></i></div>
                <h1>Delight Bakery</h1>
                <p>Super Admin Control Panel</p>
            </div>

            <div class="welcome">
                <h2>Super Admin Portal</h2>
                <p>Sign in with your Super Admin account to continue.</p>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('super-admin.login.submit') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your Super Admin email"
                        autocomplete="username"
                        required
                        autofocus
                    >
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >
                        <button type="button" class="toggle-password" onclick="togglePassword()">
                            Show
                        </button>
                    </div>
                </div>

                <label class="remember">
                    <input type="checkbox" name="remember" value="1">
                    Remember me
                </label>

                <button type="submit" class="login-button">
                    Sign In as Super Admin
                </button>
            </form>

            <div class="footer">
                &copy; {{ date('Y') }} Delight Bakery. All rights reserved.
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const button = document.querySelector('.toggle-password');

            if (password.type === 'password') {
                password.type = 'text';
                button.textContent = 'Hide';
            } else {
                password.type = 'password';
                button.textContent = 'Show';
            }
        }
    </script>

</body>
</html>


