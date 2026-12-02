@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="row justify-content-center mt-5"><div class="col-md-4">
  <div class="card shadow-sm"><div class="card-body">
    <h4 class="mb-3">Login Petugas</h4>
    <form method="post">@csrf
      <input class="form-control mb-2" type="email" name="email" value="{{ old('email') }}" placeholder="Email" required autofocus>
      <input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
      <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="r"><label class="form-check-label" for="r">Ingat saya</label></div>
      <button class="btn btn-primary w-100">Masuk</button>
    </form>
  </div></div>
</div></div>
@endsection
