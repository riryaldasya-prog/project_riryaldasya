<!-- resources/views/auth/login.blade.php -->
@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="container">
    <div class="login-box">
        <div class="text-center mb-4">
            <i class="bi bi-laptop" style="font-size: 48px; color: #4a90d9;"></i>
            <h4>SIM Perawatan Lab</h4>
            <p class="subtitle">Silahkan login untuk melanjutkan</p>
        </div>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Masukkan Password Sistem</label>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
                <input type="hidden" name="username" value="admin">
            </div>
            <button type="submit" class="btn btn-custom w-100">LOGIN</button>
        </form>
    </div>
</div>
@endsection
