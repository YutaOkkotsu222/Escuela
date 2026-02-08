<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? 'EscuelaApp (Laravel)' }}</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <style>
    body { background: #f6f7fb; }
    .card-soft { border: 0; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,.06); }
    .badge-soft { background: rgba(13,110,253,.12); color: #0d6efd; }
    .group-pill { border-radius: 999px; padding: .35rem .7rem; display:inline-block; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
      <i class="bi bi-mortarboard"></i> EscuelaApp (Laravel)
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="{{ route('students.create') }}"><i class="bi bi-person-plus"></i> Registro Alumnos</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('groups.index') }}"><i class="bi bi-diagram-3"></i> Registro Grupos</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}"><i class="bi bi-list-check"></i> Alumnos Registrados</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('catalogs.index') }}"><i class="bi bi-gear"></i> Catálogos</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-4">
  @if (session('flash'))
    @php($f = session('flash'))
    <div class="alert alert-{{ $f['type'] ?? 'info' }} alert-dismissible fade show card-soft" role="alert">
      {{ $f['msg'] ?? '' }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
