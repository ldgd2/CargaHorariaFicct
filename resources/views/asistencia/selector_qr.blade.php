@extends('layouts.app')

@section('content')
<div class="app-container">
  <div class="card">
    <h1 class="text-xl font-bold mb-2">Generar códigos QR de asistencia</h1>
    <p class="text-muted mb-4">
      Selecciona una carga horaria para generar el QR que el docente escaneará
      al inicio de su clase.
    </p>

    <div class="coor-table-wrap">
      <table class="min-w-full coor-recent" style="width:100%">
        <thead>
          <tr>
            <th class="coor-th">ID carga</th>
            <th class="coor-th">Docente</th>
            <th class="coor-th">Aula</th>
            <th class="coor-th">Día</th>
            <th class="coor-th">Horario</th>
            <th class="coor-th" style="width:160px"></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
          @forelse($cargas as $c)
            <tr>
              <td class="coor-td">{{ $c->id_carga }}</td>
              <td class="coor-td">
                {{ $c->docente->nro_documento ?? 'Docente '.$c->id_docente }}
              </td>
              <td class="coor-td">
                {{ $c->aula->nombre_aula ?? 'Aula '.$c->id_aula }}
              </td>
              <td class="coor-td">{{ $c->dia_semana }}</td>
              <td class="coor-td">{{ $c->hora_inicio }} – {{ $c->hora_fin }}</td>
              <td class="coor-td">
                <a href="{{ route('coordinador.asistencia.qr', ['carga' => $c->id_carga]) }}"
                   class="btn btn--primary">
                  📷 Generar QR
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="coor-td text-center text-muted">
                No hay cargas registradas para generar QR.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
