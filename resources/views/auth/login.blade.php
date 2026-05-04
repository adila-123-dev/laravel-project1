<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — Nosh Kitchens</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700&family=Cormorant+Garamond:ital,wght@0,400;1,400&family=Rajdhani:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: #0d0a05;
            color: #f5e9d0;
            font-family: 'Rajdhani', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            width: 100%;
            max-width: 420px;
            padding: 2rem;
        }
        .logo {
            font-family: 'Cinzel Decorative', serif;
            font-size: 1.4rem;
            color: #c9933a;
            text-align: center;
            margin-bottom: 0.5rem;
            text-decoration: none;
            display: block;
        }
        .logo span { color: #ff4b1f; }
        .subtitle {
            font-family: 'Cormorant Garamond', serif;
            font-style: italic;
            text-align: center;
            color: rgba(245,233,208,0.45);
            font-size: 1rem;
            margin-bottom: 2.5rem;
        }
        .card {
            background: #1a1208;
            border: 1px solid rgba(201,147,58,0.2);
            padding: 2.5rem;
        }
        .card-title {
            font-family: 'Cinzel Decorative', serif;
            font-size: 1.2rem;
            color: #f5e9d0;
            margin-bottom: 2rem;
            text-align: center;
        }
        .form-group { margin-bottom: 1.5rem; }
        label {
            display: block;
            font-size: 0.75rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: rgba(245,233,208,0.6);
            margin-bottom: 0.5rem;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            background: #0d0a05;
            border: 1px solid rgba(201,147,58,0.25);
            color: #f5e9d0;
            padding: 0.8rem 1rem;
            font-family: 'Rajdhani', sans-serif;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.3s;
        }
        input:focus { border-color: #c9933a; }
        .remember {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            color: rgba(245,233,208,0.5);
            margin-bottom: 1.5rem;
        }
        input[type="checkbox"] { accent-color: #c9933a; }
        .btn {
            width: 100%;
            background: linear-gradient(135deg, #c9933a, #ff9f00);
            color: #0d0a05;
            border: none;
            padding: 0.9rem;
            font-family: 'Rajdhani', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            cursor: pointer;
            transition: opacity 0.3s;
        }
        .btn:hover { opacity: 0.85; }
        .links {
            display: flex;
            justify-content: space-between;
            margin-top: 1.5rem;
            font-size: 0.85rem;
        }
        .links a {
            color: rgba(245,233,208,0.45);
            text-decoration: none;
            transition: color 0.3s;
        }
        .links a:hover { color: #c9933a; }
        .divider {
            text-align: center;
            color: rgba(201,147,58,0.3);
            margin: 1.5rem 0;
            font-size: 0.75rem;
            letter-spacing: 0.3em;
        }
        .register-link {
            text-align: center;
            font-size: 0.85rem;
            color: rgba(245,233,208,0.45);
        }
        .register-link a { color: #c9933a; text-decoration: none; }
        .register-link a:hover { color: #f0b866; }
        .error {
            background: rgba(255,75,31,0.1);
            border: 1px solid rgba(255,75,31,0.3);
            color: #ff4b1f;
            padding: 0.8rem 1rem;
            font-size: 0.85rem;
            margin-bottom: 1.5rem;
        }
        .back-link {
            text-align: center;
            margin-top: 1.5rem;
        }
        .back-link a {
            font-size: 0.8rem;
            letter-spacing: 0.15em;
            color: rgba(245,233,208,0.3);
            text-decoration: none;
            text-transform: uppercase;
        }
        .back-link a:hover { color: #c9933a; }
    </style>
</head>
<body>
    <div class="container">
        <a href="/" class="logo">NOSH <span>❋</span> KITCHENS</a>
        <p class="subtitle">Sign in to place your order</p>

        <div class="card">
            <div class="card-title">Welcome Back</div>

            @if($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <div class="remember">
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember" style="text-transform:none; letter-spacing:0; margin:0;">Remember me</label>
                </div>
                <button type="submit" class="btn">Sign In & Order</button>
                <div class="links">
                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}">Forgot password?</a>
                    @endif
                    <a href="{{ route('register') }}">Create account →</a>
                </div>
            </form>
        </div>

        <div class="back-link">
            <a href="/">← Back to Nosh Kitchens</a>
        </div>
    </div>
</body>
</html>