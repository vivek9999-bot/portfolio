<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Vivek Portfolio</title>
    <style>
    *,
    *::before,
    *::after {
        box-sizing: border-box;
        margin: 0;
        padding: 0
    }

    body {
        background: #080808;
        color: #e8e0cc;
        font-family: 'Segoe UI', sans-serif;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center
    }

    .login-box {
        width: 100%;
        max-width: 380px;
        padding: 20px
    }

    .login-logo {
        text-align: center;
        margin-bottom: 32px
    }

    .login-logo-text {
        font-size: 28px;
        font-weight: 900;
        background: linear-gradient(90deg, #d4af37, #f5d76e);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text
    }

    .login-logo-sub {
        font-size: 11px;
        color: rgba(232, 224, 204, 0.3);
        letter-spacing: 0.12em;
        text-transform: uppercase;
        margin-top: 4px
    }

    .login-card {
        background: #111;
        border: 0.5px solid rgba(212, 175, 55, 0.2);
        border-radius: 14px;
        padding: 28px 24px
    }

    .login-title {
        font-size: 16px;
        font-weight: 700;
        color: #fff;
        margin-bottom: 22px;
        text-align: center
    }

    .fgroup {
        margin-bottom: 16px
    }

    .flabel {
        display: block;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: rgba(232, 224, 204, 0.32);
        margin-bottom: 7px
    }

    .finput {
        width: 100%;
        background: rgba(255, 255, 255, 0.03);
        border: 0.5px solid rgba(212, 175, 55, 0.12);
        border-radius: 8px;
        padding: 11px 14px;
        color: #e8e0cc;
        font-size: 13px;
        outline: none;
        transition: border-color 0.2s
    }

    .finput:focus {
        border-color: rgba(212, 175, 55, 0.4)
    }

    .finput::placeholder {
        color: rgba(232, 224, 204, 0.2)
    }

    .ferr {
        background: rgba(239, 68, 68, 0.08);
        border: 0.5px solid rgba(239, 68, 68, 0.25);
        border-radius: 7px;
        padding: 10px 14px;
        font-size: 12px;
        color: #f87171;
        margin-bottom: 14px
    }

    .fbtn {
        width: 100%;
        background: linear-gradient(90deg, #d4af37, #f5d76e);
        color: #080808;
        font-size: 14px;
        font-weight: 700;
        padding: 12px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        transition: opacity 0.2s;
        margin-top: 4px
    }

    .fbtn:hover {
        opacity: 0.88
    }

    .back-link {
        text-align: center;
        margin-top: 16px;
        font-size: 12px;
        color: rgba(232, 224, 204, 0.3)
    }

    .back-link a {
        color: rgba(212, 175, 55, 0.6);
        text-decoration: none
    }

    .back-link a:hover {
        color: #d4af37
    }
    </style>
</head>

<body>
    <div class="login-box">
        <div class="login-logo">
            <div class="login-logo-text">VIVEK.DEV</div>
            <div class="login-logo-sub">Admin Panel</div>
        </div>
        <div class="login-card">
            <div class="login-title">🔐 Login Karo</div>
            @if($errors->any())
            <div class="ferr">❌ {{ $errors->first() }}</div>
            @endif
            @if(session('error'))
            <div class="ferr">❌ {{ session('error') }}</div>
            @endif
            <form method="POST" action="{{ route('admin.login.post') }}">
                @csrf
                <div class="fgroup">
                    <label class="flabel">Email</label>
                    <input type="email" name="email" class="finput" placeholder="admin@vivek.dev"
                        value="{{ old('email') }}" required autofocus>
                </div>
                <div class="fgroup">
                    <label class="flabel">Password</label>
                    <input type="password" name="password" class="finput" placeholder="••••••••" required>
                </div>
                <button type="submit" class="fbtn">Login →</button>
            </form>
        </div>
        <div class="back-link"><a href="{{ route('home') }}">← Back to Portfolio</a></div>
    </div>
</body>

</html>