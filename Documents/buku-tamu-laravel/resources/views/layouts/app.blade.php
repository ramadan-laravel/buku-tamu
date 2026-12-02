<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Buku Tamu') · {{ config('app.name') }}</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
@auth
<nav class="navbar navbar-expand-md navbar-dark bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand" href="{{ route('admin.dashboard') }}">📒 Buku Tamu</a>
    <div class="navbar-nav me-auto">
      <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
      <a class="nav-link" href="{{ route('admin.kunjungan.index') }}">Data Kunjungan</a>
      <a class="nav-link" href="{{ route('admin.qr') }}">QR Code</a>
      @if(auth()->user()->role === 'admin')<a class="nav-link" href="{{ route('admin.staff.index') }}">Guru/Staf</a>@endif
    </div>
    <form method="post" action="{{ route('logout') }}" class="d-flex align-items-center gap-2">@csrf
      <span class="text-white small">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
      <button class="btn btn-sm btn-light">Keluar</button>
    </form>
  </div>
</nav>
@endauth
<main class="container pb-5">
  @if(session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
  @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
  @yield('content')
</main>
@stack('scripts')
</body>
</html>
