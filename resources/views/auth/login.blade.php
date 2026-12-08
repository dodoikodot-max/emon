@extends('layouts.app')
@section('content')
<div class="row justify-content-center"><div class="col-md-5"><div class="card shadow-sm"><div class="card-body p-4"><h1 class="h4 mb-4">Masuk ke E-Monitoring Audit</h1>
<form method="post" action="{{ route('login.post') }}">@csrf
<div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus>@error('email')<div class="text-danger small">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label class="form-label">Kata sandi</label><input class="form-control" type="password" name="password" required>@error('password')<div class="text-danger small">{{ $message }}</div>@enderror</div>
<div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" value="1" id="remember"><label for="remember" class="form-check-label">Ingat saya</label></div>
<button class="btn btn-primary w-100">Masuk</button></form></div></div></div></div>
@endsection
