@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <h3 class="mb-0"><i class="bi bi-list-check"></i> Alumnos Registrados</h3>
  <a href="{{ route('catalogs.index') }}" class="btn btn-outline-primary">
    <i class="bi bi-gear"></i> Conf. Catálogos
  </a>
</div>

<div class="accordion" id="acc">
  @php($i=0)
  @foreach($byCareer as $careerName => $items)
    @php($i++)
    <div class="accordion-item card-soft mb-3">
      <h2 class="accordion-header">
        <button class="accordion-button {{ $i===1 ? '' : 'collapsed' }}" type="button"
                data-bs-toggle="collapse" data-bs-target="#c{{ $i }}">
          {{ $careerName }} <span class="ms-2 badge badge-soft">{{ count($items) }} alumnos</span>
        </button>
      </h2>
      <div id="c{{ $i }}" class="accordion-collapse collapse {{ $i===1 ? 'show' : '' }}" data-bs-parent="#acc">
        <div class="accordion-body">
          <div class="table-responsive">
            <table class="table align-middle">
              <thead>
                <tr>
                  <th style="width:80px;">ID</th>
                  <th>Alumno</th>
                  <th style="width:160px;">Grupo</th>
                  <th style="width:220px;" class="text-end">Acciones</th>
                </tr>
              </thead>
              <tbody>
              @foreach($items as $r)
                @php($cls = ($r->status==='ACTIVO') ? 'table-success' : 'table-danger')
                <tr class="{{ $cls }}">
                  <td class="fw-semibold">{{ $r->id }}</td>
                  <td>{{ $r->alumno }}</td>
                  <td class="fw-bold">{{ $r->group_code }}</td>
                  <td class="text-end">
                    <a class="btn btn-outline-secondary btn-sm" href="{{ route('students.edit', $r->id) }}" title="Actualizar">
                      <i class="bi bi-arrow-right-circle"></i>
                    </a>
                    <a class="btn btn-outline-success btn-sm" href="{{ route('students.activate', $r->id) }}" title="Activo">
                      <i class="bi bi-check-circle"></i>
                    </a>
                    <a class="btn btn-outline-danger btn-sm" href="{{ route('students.archive', $r->id) }}" title="Archivar">
                      <i class="bi bi-x-circle"></i>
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
  @endforeach
</div>
@endsection
