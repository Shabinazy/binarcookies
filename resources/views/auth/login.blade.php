@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="row justify-content-center align-items-center">
    <div class="col-sm-10 col-md-6 col-lg-5 col-xl-5">
        <div class="card">
            <div class="card-body p-4 p-lg-5 auth-panel">
                <div class="text-center mb-4">
                    <div class="display-5 mb-2"><img src="{{ asset('bakery/mark.svg') }}" width="60" alt=""></div>
                    <h1 class="h3 fw-bold mb-1">Selamat datang</h1>
                    <p class="text-body-secondary mb-0">Masuk untuk melanjutkan pesananmu.</p>
                </div>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" name="remember" class="form-check-input" id="ingat">
                        <label class="form-check-label" for="ingat">Ingat saya</label>
                    </div>
                    <button class="btn btn-cokelat btn-lg w-100">Masuk</button>
                </form>
                <p class="text-center mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
