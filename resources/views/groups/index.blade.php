@extends('layouts.app')

@section('content')
<div class="row g-4">
  <div class="col-lg-5">
    <div class="card card-soft">
      <div class="card-body p-4">
        <h4 class="mb-3"><i class="bi bi-diagram-3"></i> Registro de Grupos</h4>

        <form method="post" action="{{ route('groups.create') }}" class="row g-3">
          @csrf
          <div class="col-12">
            <label class="form-label">Carrera</label>
            <select class="form-select" name="career_id" id="career_id" required>
              <option value="">Selecciona…</option>
              @foreach($careers as $c)
                <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->abbr }})</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Turno</label>
            <select class="form-select" name="shift_id" id="shift_id" required>
              <option value="">Selecciona…</option>
              @foreach($shifts as $s)
                <option value="{{ $s->id }}">{{ $s->name }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Grado</label>
            <select class="form-select" name="grade_id" id="grade_id" required>
              <option value="">Selecciona…</option>
              @foreach($grades as $g)
                <option value="{{ $g->id }}">{{ $g->grade }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-12">
            <label class="form-label">Grupo (visible “en este momento”)</label>
            <input class="form-control" id="preview_code" placeholder="Selecciona arriba..." readonly>
            <div class="small text-muted mt-2" id="preview_slots"></div>
          </div>

          <div class="col-12 d-grid">
            <button class="btn btn-primary btn-lg"><i class="bi bi-check2-circle"></i> Registrar</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card card-soft">
      <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <h4 class="mb-0"><i class="bi bi-table"></i> Configuraciones existentes</h4>
          <span class="badge badge-soft">Ciclo 01 → 02 → 03</span>
        </div>

        <div class="table-responsive">
          <table class="table align-middle">
            <thead>
              <tr>
                <th>Carrera</th>
                <th>Turno</th>
                <th>Grado</th>
                <th>Siguiente grupo</th>
                <th class="text-end">Acciones</th>
              </tr>
            </thead>
            <tbody>
            @foreach($counters as $row)
              @php($cls = ((int)$row->active === 1) ? 'table-success' : 'table-danger')
              <tr class="{{ $cls }}">
                <td>{{ $row->career_name }} ({{ $row->abbr }})</td>
                <td>{{ $row->shift_name }}</td>
                <td>{{ $row->grade_value }}</td>
                <td class="fw-bold">{{ $row->current_code }}</td>
                <td class="text-end">
                  <a class="btn btn-outline-secondary btn-sm" href="{{ route('groups.reset', $row->id) }}">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                  </a>

                  <a class="btn btn-outline-{{ ((int)$row->active===1)?'danger':'success' }} btn-sm"
                     href="{{ route('groups.toggle', $row->id) }}">
                    <i class="bi bi-{{ ((int)$row->active===1)?'x-circle':'check-circle' }}"></i>
                    {{ ((int)$row->active===1)?'Archivar':'Activar' }}
                  </a>
                </td>
              </tr>
            @endforeach
            </tbody>
          </table>
        </div>

        <div class="text-muted small">
          Nota: aunque no configures aquí, el sistema puede crear el contador automáticamente al registrar un alumno.
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
async function refreshPreview(){
  const career = document.getElementById('career_id').value;
  const shift  = document.getElementById('shift_id').value;
  const grade  = document.getElementById('grade_id').value;

  const codeEl  = document.getElementById('preview_code');
  const slotsEl = document.getElementById('preview_slots');

  if(!career || !shift || !grade){
    codeEl.value = '';
    slotsEl.textContent = '';
    return;
  }

  const url = `{{ route('api.preview_group') }}?career_id=${career}&shift_id=${shift}&grade_id=${grade}`;
  const res = await fetch(url);
  const data = await res.json();

  if(!data.ok){
    codeEl.value = '';
    slotsEl.textContent = data.error || 'Error';
    return;
  }

  codeEl.value = data.current_code;
  const codes = data.codes || [];
  const next = data.next_slot;

  slotsEl.innerHTML = codes.map((c,i)=>{
    const slot = i+1;
    const active = (slot === next) ? 'fw-bold text-primary' : '';
    return `<span class="me-2 ${active} group-pill border">${c}</span>`;
  }).join('');
}

['career_id','shift_id','grade_id'].forEach(id=>{
  document.getElementById(id).addEventListener('change', refreshPreview);
});
</script>
@endpush
