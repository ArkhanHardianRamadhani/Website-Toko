<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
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
            margin-bottom: 30px;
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

        .img-box {
            background-color: white;
            padding: 20px;
        }
    </style>
</head>
<body>
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="row login-container w-75">
        <div class="col-md-6 img-box d-flex align-items-center justify-content-center">
            <img src="{{ asset('assets/img/forgot.jpg') }}" class="img-fluid" alt="Reset Password Image">
        </div>
        <div class="col-md-6 login-form">
            <h3>Reset Password</h3>

            <form method="POST" action="{{ route('password.store') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input id="email" type="email"
                           class="form-control @error('email') is-invalid @enderror"
                           name="email" value="{{ old('email', $request->email) }}" required autofocus>
                    @error('email')
                    <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">New Password</label>
                    <input id="password" type="password"
                           class="form-control @error('password') is-invalid @enderror"
                           name="password" required autocomplete="new-password">
                    @error('password')
                    <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirm New Password</label>
                    <input id="password_confirmation" type="password"
                           class="form-control @error('password_confirmation') is-invalid @enderror"
                           name="password_confirmation" required autocomplete="new-password">
                    @error('password_confirmation')
                    <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-login">
                        Reset Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
