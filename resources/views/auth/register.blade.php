@extends('layouts.app')

@section('content')
<div class="row justify-content-center" style="min-height:100vh; align-items:center;">
    <div class="col-md-5 col-lg-4">
        <div style="text-align:center; margin-bottom:32px;">
            <div style="width:56px; height:56px; background:var(--accent); border-radius:14px; display:flex; align-items:center; justify-content:center; margin:0 auto 16px;">
                <i class="bi bi-boxes" style="color:#fff; font-size:26px;"></i>
            </div>
            <h1 style="font-size:22px; font-weight:700; color:var(--text); margin:0 0 4px;">Stoqqy Inventory</h1>
            <p class="text-muted" style="font-size:14px; margin:0;">Daftar akun baru</p>
        </div>

        <div class="card-box" style="padding:32px;">
            <h2 style="font-size:16px; font-weight:600; margin:0 0 20px;">Register</h2>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}" required autofocus placeholder="Nama lengkap">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}" required placeholder="email@example.com">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                        required placeholder="Min. 8 karakter">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control"
                        required placeholder="Ulangi password">
                </div>
                <button type="submit" class="btn-accent w-100" style="justify-content:center; padding:10px;">
                    <i class="bi bi-person-plus"></i> Daftar Sekarang
                </button>
            </form>
        </div>

        <div class="auth-footer">
            &copy; {{ date('Y') }} Stoqqy Inventory System
        </div>
    </div>
</div>
@endsection