@extends('layouts.app')
@section('content')
<style>
    body {
        margin: 0;
        padding: 0;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;

        /* background gradasi biru adem */
        background: linear-gradient(135deg, #89CFF0, #4682B4);
        font-family: Arial, sans-serif;
    }

    body::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(255,255,255,0.15);
        z-index: 0;
    }

    .register-box {
        position: relative;
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        padding: 40px;
        width: 380px;
        text-align: center;
        z-index: 1;

        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);

        box-shadow: 0px 8px 25px rgba(0,0,0,0.2);
    }

    .register-box img {
        width: 80px;
        height: auto;
        margin-bottom: 20px;
    }

    .register-logo {
        font-weight: bold;
        font-size: 22px;
        margin-bottom: 10px;
        color: #1E3A8A;
    }

    .login-box-msg {
        margin-bottom: 20px;
        color: #333;
    }

    .input-group {
        margin-bottom: 20px;
    }

    .form-control {
        border-radius: 25px;
        padding: 12px;
        border: 1px solid #87CEEB;
        background: rgba(255, 255, 255, 0.9);
        outline: none;
        transition: 0.3s;
    }

    .form-control:focus {
        border-color: #1E90FF;
        box-shadow: 0 0 8px rgba(30,144,255,0.4);
    }

    .btn-primary {
        width: 100%;
        border-radius: 25px;
        padding: 12px;
        background: linear-gradient(135deg, #1E90FF, #4169E1);
        border: none;
        color: #fff;
        font-weight: 600;
        letter-spacing: 1px;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #4682B4, #1E3A8A);
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }

    .auth-footer {
        margin-top: 20px;
        text-align: center;
    }

    .auth-footer a {
        color: #1E3A8A;
        font-weight: bold;
        text-decoration: none;
        transition: 0.3s;
    }

    .auth-footer a:hover {
        color: #4682B4;
        text-decoration: underline;
    }

    .alert-danger {
        background: rgba(255, 0, 0, 0.1);
        border: 1px solid #ff6b6b;
        color: #b91c1c;
        border-radius: 10px;
        padding: 10px;
        margin-bottom: 20px;
        text-align: left;
    }
</style>


<div class="register-box">
    <img src="{{ asset('image/image.png') }}" alt="Logo">
    <div class="register-logo">
        <b>Register</b> Akun
    </div>

    <p class="login-box-msg">Buat akun baru</p>

    @if ($errors->any())
        <div class="alert alert-danger" style="text-align: left;">
            <ul style="margin:0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register') }}" method="post">
        @csrf
        <div class="input-group mb-3">
            <input type="text" class="form-control" placeholder="Nama Lengkap" name="name" required>
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-user"></span>
                </div>
            </div>
        </div>
        <div class="input-group mb-3">
            <input type="email" class="form-control" placeholder="Email" name="email" required>
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-envelope"></span>
                </div>
            </div>
        </div>
        <div class="input-group mb-3">
            <input type="password" class="form-control" placeholder="Password" name="password" required>
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-lock"></span>
                </div>
            </div>
        </div>
        <div class="input-group mb-3">
            <input type="password" class="form-control" placeholder="Konfirmasi Password" name="password_confirmation" required>
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-lock"></span>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Register</button>
    </form>

    <div class="auth-footer">
        <span>Sudah punya akun? </span>
        <a href="{{ route('login') }}">Login</a>
    </div>
</div>
@endsection
