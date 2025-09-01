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

    /* overlay tipis */
    body::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(255,255,255,0.15);
        z-index: 0;
    }

    .login-box {
        position: relative;
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        padding: 40px;
        width: 350px;
        box-shadow: 0px 8px 25px rgba(0,0,0,0.2);
        text-align: center;
        z-index: 1;
        backdrop-filter: blur(8px);
    }

    .login-box img {
        width: 80px;
        height: auto;
        margin-bottom: 20px;
    }

    .login-box h2 {
        font-weight: bold;
        margin-bottom: 25px;
        color: #1E3A8A; /* biru tua adem */
    }

    .input-group {
        margin-bottom: 20px;
        text-align: left;
    }

    .input-group label {
        font-weight: bold;
        color: #1E3A8A;
    }

    .input-group input {
        width: 100%;
        padding: 12px;
        border-radius: 25px;
        border: 1px solid #87CEEB;
        margin-top: 5px;
        outline: none;
        transition: 0.3s;
    }

    .input-group input:focus {
        border-color: #1E90FF;
        box-shadow: 0 0 8px rgba(30,144,255,0.5);
    }

    .btn-login {
        width: 100%;
        background: linear-gradient(135deg, #1E90FF, #4169E1);
        color: white;
        padding: 12px;
        border-radius: 25px;
        font-weight: bold;
        border: none;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-login:hover {
        background: linear-gradient(135deg, #4682B4, #1E3A8A);
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }

    .register-link {
        margin-top: 15px;
        display: inline-block;
        font-weight: bold;
        text-decoration: none;
        color: #1E3A8A;
        transition: 0.3s;
    }

    .register-link:hover {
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
    }
</style>


<div class="login-box">
    <img src="{{ asset('image/image.png') }}" alt="Logo">
    <h2>SILAHKAN LOGIN</h2>

    @if ($errors->any())
        <div class="alert alert-danger" style="text-align: left;">
            <ul style="margin:0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login') }}" method="post">
        @csrf
        <div class="input-group">
            <label>Username :</label>
            <input type="email" name="email" placeholder="Masukkan email" required>
        </div>
        <div class="input-group">
            <label>Password :</label>
            <input type="password" name="password" placeholder="Masukkan password" required>
        </div>
        <button type="submit" class="btn-login">LOGIN</button>
    </form>

    <a href="{{ route('register') }}" class="register-link">Daftar Akun</a>
</div>
@endsection
