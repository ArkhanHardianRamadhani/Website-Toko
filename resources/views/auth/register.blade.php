<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  
  {{-- Icon --}}
  <link rel="icon" href="{{ asset('assets/img/shop2.png') }}" type="image/svg+xml">

  <style>
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
      background: linear-gradient(to right, #007CFF, #347ede);
    }

    .register-container {
      background-color: #1A2035;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
      overflow: hidden;
    }

    .register-form {
      padding: 30px;
      color: white;
    }

    .register-form h3 {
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

    .btn-register {
      background-color: #007CFF;
      border: none;
      color: white;
    }

    .btn-register:hover {
      background-color: #347ede;
    }

    .btn-login {
      background-color: transparent;
      border: 1px solid #007CFF;
      color: #007CFF;
    }

    .btn-login:hover {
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
  <div class="row register-container w-75">
    <div class="col-md-6 img-box d-flex align-items-center justify-content-center">
      <img src="{{ asset('assets/img/register.jpg') }}" class="img-fluid" alt="Register Image" />
    </div>
    <div class="col-md-6 register-form">
      <h3>Register</h3>

      <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
          <label for="name" class="form-label">Name</label>
          <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                 name="name" value="{{ old('name') }}" required autofocus>
          @error('name')
          <span class="text-danger small">{{ $message }}</span>
          @enderror
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                 name="email" value="{{ old('email') }}" required>
          @error('email')
          <span class="text-danger small">{{ $message }}</span>
          @enderror
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                 name="password" required>
          @error('password')
          <span class="text-danger small">{{ $message }}</span>
          @enderror
        </div>

        <div class="mb-3">
          <label for="password_confirmation" class="form-label">Confirm Password</label>
          <input id="password_confirmation" type="password" class="form-control"
                 name="password_confirmation" required>
        </div>

        <div class="d-grid mb-2">
          <button type="submit" class="btn btn-register">
            Register
          </button>
        </div>

        <div class="text-center">
          <span>Already have an account?</span>
        </div>
        <div class="d-grid mt-2">
          <a href="{{ route('login') }}" class="btn btn-login">
            Login
          </a>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>