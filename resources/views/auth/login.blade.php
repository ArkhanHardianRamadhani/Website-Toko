<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Icon --}}
    <link rel="icon" href="{{ asset('assets/img/shop2.png') }}" type="image/svg+xml">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            background: linear-gradient(to right, #007CFF, #347ede);
        }

        .login-container {
            background-color: #1A2035;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .login-form {
            padding: 30px;
            color: white;
        }

        .login-form h3 {
            font-weight: bold;
        }

        .form-control {
            background-color: #f1f5f9;
            border: none;
        }

        .form-control:focus {
            box-shadow: none;
            border: 2px solid #007CFF;
        }

        .btn-login {
            background-color: #007CFF;
            border: none;
            color: white;
        }

        .btn-login:hover {
            background-color: #347ede;
        }

        .btn-register {
            background-color: transparent;
            border: 1px solid #007CFF;
            color: #007CFF;
        }

        .btn-register:hover {
            background-color: #347ede;
            color: white;
        }

        .img-box {
            background-color: white;
            padding: 20px;
        }

        a {
            color: #347ede;
        }
    </style>
</head>
<body>
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="row login-container w-75">
        <div class="col-md-6 img-box d-flex align-items-center justify-content-center">
            <img src="{{ asset('assets/img/login.jpg') }}" class="img-fluid" alt="Login Image">
        </div>
        <div class="col-md-6 login-form">
            <h3>Login</h3>

            {{-- Show session status (misal: berhasil logout, dll) --}}
            @if (session('status'))
                <div class="alert alert-success mb-3">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input id="email" type="email"
                           class="form-control @error('email') is-invalid @enderror"
                           name="email" value="{{ old('email') }}" required autofocus>
                    @error('email')
                    <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password"
                           class="form-control @error('password') is-invalid @enderror"
                           name="password" required>
                    @error('password')
                    <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3 form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember"
                           {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">
                        Remember Me
                    </label>
                </div>

                <div class="d-grid mb-2">
                    <button type="submit" class="btn btn-login">
                        Login
                    </button>
                </div>

                @if (Route::has('password.request'))
                    <div class="text-center my-2">
                        <a href="{{ route('password.request') }}">Forgot your password?</a>
                    </div>
                @endif

                <div class="text-center">
                    <span>Don't have an account?</span>
                </div>
                <div class="d-grid mt-2">
                    <a href="{{ url('/register') }}" class="btn btn-register">
                        Register
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
