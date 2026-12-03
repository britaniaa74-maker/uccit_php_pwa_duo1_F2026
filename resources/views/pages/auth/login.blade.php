
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Login | UCC IT Portal</title>

    @PwaHead

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f5ee;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #173e36;
        }

        header {
            background: #173e36;
            color: white;
            padding: 22px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        header strong {
            font-size: 22px;
        }

        header a {
            color: #d5e88e;
            text-decoration: none;
        }

        main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
        }

        .login-card {
            background: white;
            width: 100%;
            max-width: 440px;
            padding: 35px;
            border-radius: 20px;
            border-top: 6px solid #173e36;
            box-shadow: 0 12px 40px rgba(23, 62, 54, 0.12);
        }

        .badge {
            display: inline-block;
            background: #d5e88e;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        h1 {
            margin-bottom: 10px;
        }

        .description {
            color: #66756f;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 14px;
            border: 1px solid #cbd5ce;
            border-radius: 9px;
            font-size: 15px;
            margin-bottom: 18px;
        }

        input:focus {
            outline: 2px solid #173e36;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: normal;
            margin-bottom: 20px;
        }

        button {
            width: 100%;
            background: #173e36;
            color: white;
            border: none;
            border-radius: 9px;
            padding: 15px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #28594f;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #173e36;
            text-decoration: none;
        }

        .error {
            background: #fff0f0;
            color: #a12626;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .status {
            color: #173e36;
            margin-bottom: 15px;
        }

        footer {
            text-align: center;
            padding: 20px;
            font-size: 13px;
        }

        .email-fab {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #d5e88e;
            color: #173e36;
            border-radius: 50%;
            width: 55px;
            height: 55px;
            display: grid;
            place-items: center;
            font-size: 25px;
            text-decoration: none;
            box-shadow: 0 5px 15px #0002;
        }
    </style>
</head>

<body>

    <header>
        <strong>UCC IT Portal</strong>
        <a href="{{ url('/') }}">Home</a>
    </header>

    <main>
        <div class="login-card">

            <span class="badge">STAFF ACCESS</span>

            <h1>Welcome Back</h1>

            <p class="description">
                Sign in to manage the UCC Department
                of Information Technology portal.
            </p>

            <!-- Display login errors -->
            @if ($errors->any())
                <div class="error" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('status'))
                <div class="status" role="status">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Laravel authentication form -->
            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <label for="email">Email Address</label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your email"
                    autocomplete="email"
                    required
                    autofocus
                >

                <label for="password">Password</label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >

                <label class="remember">
                    <input type="checkbox" name="remember"
                        @checked(old('remember'))>
                    Remember me
                </label>

                <button type="submit" data-test="login-button">
                    Sign In
                </button>

            </form>

            @if (Route::has('password.request'))
                <a class="back" href="{{ route('password.request') }}">
                    Forgot your password?
                </a>
            @endif

            <a class="back" href="{{ url('/') }}">
                &larr; Return to Homepage
            </a>

        </div>
    </main>

    <footer>
        &copy; {{ date('Y') }} UCC Department of Information Technology
    </footer>

    <a class="email-fab"
       href="mailto:Iseymour@ucconline.ucc.edu.jm"
       aria-label="Email the HOD">
        &#9993;
    </a>

    @RegisterServiceWorkerScript

</body>
</html>
