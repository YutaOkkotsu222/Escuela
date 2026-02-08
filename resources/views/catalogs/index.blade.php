@extends('layouts.app')

@section('content')
<div class="row g-4">
  <div class="col-lg-4">
    <div class="card card-soft">
      <div class="card-body p-4">
        <h4><i class="bi bi-bookmark-plus"></i> Agregar carrera</h4>
        <form method="post" action="{{ route('catalogs.career.add') }}" class="row g-3">
          @csrf
          <div class="col-12">
            <label class="form-label">Nombre</label>
            <input class="form-control" name="name" required>
          </div>
          <div class="col-12">
            <label class="form-label">Abreviación</label>
            <input class="form-control" name="abbr" required>
            <div class="small text-muted">Ej: ISC (se usa en ISC1101-V).</div>
          </div>
          <div class="col-12 d-grid">
            <button class="btn btn-primary"><i class="bi bi-plus-circle"></i> Guardar</button>
          </div>
        </form>
      </div>
    </div>

    <div class="card card-soft mt-4">
      <div class="card-body p-4">
        <h4><i class="bi bi-clock"></i> Agregar turno</h4>
        <form method="post" action="{{ route('catalogs.shift.add') }}" class="row g-3">
          @csrf
          <div class="col-8">
            <label class="form-label">Nombre</label>
            <input class="form-control" name="name" required>
          </div>
          <div class="col-4">
            <label class="form-label">Código</label>
            <input class="form-control" name="code" maxlength="1" required>
          </div>
          <div class="col-12 d-grid">
            <button class="btn btn-primary"><i class="bi bi-plus-circle"></i> Guardar</button>
          </div>
        </form>
      </div>
    </div>

    <div class="card card-soft mt-4">
      <div class="card-body p-4">
        <h4><i class="bi bi-123"></i> Agregar grado</h4>
        <form method="post" action="{{ route('catalogs.grade.add') }}" class="row g-3">
          @csrf
          <div class="col-12">
            <label class="form-label">Grado</label>
            <input type="number" class="form-control" name="grade" min="1" max="99" required>
          </div>
          <div class="col-12 d-grid">
            <button class="btn btn-primary"><i class="bi bi-plus-circle"></i> Guardar</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="card card-soft mb-4">
      <div class="card-body p-4">
        <h4 class="mb-3"><i class="bi bi-mortarboard"></i> Carreras</h4>
        <div class="table-responsive">
          <table class="table align-middle">
            <thead><tr><th>Nombre</th><th>Abbr</th><th class="text-end">Acción</th></tr></thead>
            <tbody>
              @foreach($careers as $c)
                @php($cls = ((int)$c->active===1) ? 'table-success' : 'table-danger')
                <tr class="{{ $cls }}">
                  <td>{{ $c->name }}</td>
                  <td class="fw-bold">{{ $c->abbr }}</td>
                  <td class="text-end">
                    <a class="btn btn-outline-{{ ((int)$c->active===1)?'danger':'success' }} btn-sm"
                      href="{{ route('catalogs.career.toggle', $c->id) }}">
                      <i class="bi bi-{{ ((int)$c->active===1)?'x-circle':'check-circle' }}"></i>
                    </a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="card card-soft mb-4">
      <div class="card-body p-4">
        <h4 class="mb-3"><i class="bi bi-clock-history"></i> Turnos</h4>
        <div class="table-responsive">
          <table class="table align-middle">
            <thead><tr><th>Nombre</th><th>Código</th><th class="text-end">Acción</th></tr></thead>
            <tbody>
              @foreach($shifts as $s)
                @php($cls = ((int)$s->active===1) ? 'table-success' : 'table-danger')
                <tr class="{{ $cls }}">
                  <td>{{ $s->name }}</td>
                  <td class="fw-bold">{{ $s->code }}</td>
                  <td class="text-end">
                    <a class="btn btn-outline-{{ ((int)$s->active===1)?'danger':'success' }} btn-sm"
                      href="{{ route('catalogs.shift.toggle', $s->id) }}">
                      <i class="bi bi-{{ ((int)$s->active===1)?'x-circle':'check-circle' }}"></i>
                    </a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="card card-soft">
      <div class="card-body p-4">
        <h4 class="mb-3"><i class="bi bi-123"></i> Grados</h4>
        <div class="table-responsive">
          <table class="table align-middle">
            <thead><tr><th>Grado</th><th class="text-end">Acción</th></tr></thead>
            <tbody>
              @foreach($grades as $g)
                @php($cls = ((int)$g->active===1) ? 'table-success' : 'table-danger')
                <tr class="{{ $cls }}">
                  <td class="fw-bold">{{ $g->grade }}</td>
                  <td class="text-end">
                    <a class="btn btn-outline-{{ ((int)$g->active===1)?'danger':'success' }} btn-sm"
                      href="{{ route('catalogs.grade.toggle', $g->id) }}">
                      <i class="bi bi-{{ ((int)$g->active===1)?'x-circle':'check-circle' }}"></i>
                    </a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection
