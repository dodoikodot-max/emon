@extends('layouts.app')

@section('title', 'Ganti kata sandi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Ganti kata sandi</h1>
                <p class="text-muted">Demi keamanan, ganti kata sandi awal sebelum melanjutkan.</p>
                <form method="post" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label" for="current_password">Kata sandi saat ini</label>
                        <input class="form-control" id="current_password" name="current_password" type="password" required autocomplete="current-password">
                        @error('current_password')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Kata sandi baru (minimal 12 karakter)</label>
                        <input class="form-control" id="password" name="password" type="password" required autocomplete="new-password">
                        @error('password')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password_confirmation">Ulangi kata sandi baru</label>
                        <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
                    </div>
                    <button class="btn btn-primary w-100">Simpan kata sandi baru</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
