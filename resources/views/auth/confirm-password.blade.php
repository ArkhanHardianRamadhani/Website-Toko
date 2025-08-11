<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Password</title>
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

        .btn-confirm {
            background-color: #007CFF;
            border: none;
            color: white;
        }

        .btn-confirm:hover {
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
            <img src="{{ asset('assets/img/forgot.jpg') }}" class="img-fluid" alt="Confirm Password Image">
        </div>
        <div class="col-md-6 login-form">
            <h3>Confirm Password</h3>

            <p class="text-sm mb-3 text-light">
                {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
            </p>

            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password"
                           class="form-control @error('password') is-invalid @enderror"
                           name="password" required autocomplete="current-password">
                    @error('password')
                    <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <div class="d-grid mt-3">
                    <button type="submit" class="btn btn-confirm">
                        {{ __('Confirm') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
