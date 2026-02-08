@extends('layouts.app')

@section('content')
@php
  $editing = $editing ?? false;
  $student = $student ?? null;
  $action = $editing ? route('students.update', $student->id) : route('students.store');

  $selectedCareer = (int)($student->career_id ?? 0);
  $selectedShift  = (int)($student->shift_id ?? 0);
  $selectedGrade  = (int)($student->grade_id ?? 0);
@endphp

<div class="card card-soft">
  <div class="card-body p-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
      <h4 class="mb-0"><i class="bi bi-person-plus"></i> {{ $editing ? 'Actualizar alumno' : 'Registro de alumnos' }}</h4>
      <span class="badge badge-soft">{{ $editing ? 'Modo edición' : 'Nuevo registro' }}</span>
    </div>

    @if($errors->any())
      <div class="alert alert-danger">
        <div class="fw-semibold mb-1">Revisa estos campos:</div>
        <ul class="mb-0">
          @foreach($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="post" action="{{ $action }}" class="row g-3">
      @csrf
      <div class="col-md-4">
        <label class="form-label">Nombre</label>
        <input class="form-control" name="first_name" value="{{ old('first_name', $student->first_name ?? '') }}" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Apellido Paterno</label>
        <input class="form-control" name="last_name_p" value="{{ old('last_name_p', $student->last_name_p ?? '') }}" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Apellido Materno</label>
        <input class="form-control" name="last_name_m" value="{{ old('last_name_m', $student->last_name_m ?? '') }}" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Carrera</label>
        <select class="form-select" name="career_id" id="career_id" required>
          <option value="">Selecciona…</option>
          @foreach($careers as $c)
            <option value="{{ $c->id }}" {{ (int)old('career_id',$selectedCareer)===(int)$c->id ? 'selected' : '' }}>
              {{ $c->name }} ({{ $c->abbr }})
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label">Turno</label>
        <select class="form-select" name="shift_id" id="shift_id" required>
          <option value="">Selecciona…</option>
          @foreach($shifts as $s)
            <option value="{{ $s->id }}" {{ (int)old('shift_id',$selectedShift)===(int)$s->id ? 'selected' : '' }}>
              {{ $s->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label">Grado</label>
        <select class="form-select" name="grade_id" id="grade_id" required>
          <option value="">Selecciona…</option>
          @foreach($grades as $g)
            <option value="{{ $g->id }}" {{ (int)old('grade_id',$selectedGrade)===(int)$g->id ? 'selected' : '' }}>
              {{ $g->grade }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-12">
        <div class="p-3 bg-white border rounded-3 d-flex align-items-center justify-content-between">
          <div>
            <div class="fw-semibold">Vista previa del grupo que “tocaría” ahora</div>
            <div class="text-muted small">Cicla 01 → 02 → 03 → 01 por carrera+turno+grado</div>
          </div>
          <div class="text-end">
            <div id="preview_code" class="fw-bold fs-5">—</div>
            <div id="preview_slots" class="small text-muted"></div>
          </div>
        </div>
      </div>

      <div class="col-12 d-grid">
        <button class="btn btn-primary btn-lg">
          <i class="bi bi-check2-circle"></i> {{ $editing ? 'Guardar cambios' : 'Registrar' }}
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
async function refreshPreview(){
  const career = document.getElementById('career_id').value;
  const shift  = document.getElementById('shift_id').value;
  const grade  = document.getElementById('grade_id').value;

  const codeEl = document.getElementById('preview_code');
  const slotsEl = document.getElementById('preview_slots');

  if(!career || !shift || !grade){
    codeEl.textContent = '—';
    slotsEl.textContent = '';
    return;
  }

  const url = `{{ route('api.preview_group') }}?career_id=${career}&shift_id=${shift}&grade_id=${grade}`;
  const res = await fetch(url);
  const data = await res.json();

  if(!data.ok){
    codeEl.textContent = '—';
    slotsEl.textContent = data.error || 'Error';
    return;
  }

  codeEl.textContent = data.current_code;
  const codes = data.codes || [];
  const next = data.next_slot;

  slotsEl.innerHTML = codes.map((c,i)=>{
    const slot = i+1;
    const active = (slot === next) ? 'fw-bold text-primary' : '';
    return `<span class="me-2 ${active}">${c}</span>`;
  }).join('');
}

['career_id','shift_id','grade_id'].forEach(id=>{
  document.getElementById(id).addEventListener('change', refreshPreview);
});
refreshPreview();
</script>
@endpush
