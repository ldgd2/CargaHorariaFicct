<?php

namespace App\Http\Controllers;

use App\Models\AsistenciaSesion;
use App\Models\CargaHoraria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\URL;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class AsistenciaSesionController extends Controller
{
    // ============================
    // API básica (lista / CRUD)
    // ============================
    public function index(Request $request)
    {
        $q = AsistenciaSesion::query();

        if ($request->filled('id_carga')) {
            $q->where('id_carga', $request->id_carga);
        }
        if ($request->filled('desde')) {
            $q->whereDate('fecha_sesion', '>=', $request->desde);
        }
        if ($request->filled('hasta')) {
            $q->whereDate('fecha_sesion', '<=', $request->hasta);
        }
        if ($request->filled('estado')) {
            $q->where('estado', $request->estado);
        }

        return response()->json($q->orderBy('fecha_sesion','desc')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_carga'       => ['required','integer'],
            'fecha_sesion'   => ['required','date'],
            'hora_registro'  => ['nullable','date_format:H:i'],
            'tipo_registro'  => ['required', Rule::in(['QR','Manual'])],
            // aquí normalmente será el id del usuario-docente logueado
            'registrado_por' => ['nullable','integer'],
            'estado'         => ['nullable', Rule::in([
                'Presente','Tardanza','Falta','Manual Validado','Pendiente','Anulado'
            ])],
            'motivo'         => ['nullable','string'],
        ]);

        // si viene vacío, usamos el docente/usuario actual
        if (!isset($data['registrado_por']) && Auth::check()) {
            $data['registrado_por'] = Auth::id(); // aquí va el id del docente (usuario)
        }
        if (!isset($data['hora_registro'])) {
            $data['hora_registro'] = now()->format('H:i');
        }

        try {
            $row = AsistenciaSesion::create($data);
            return response()->json($row, 201);
        } catch (QueryException $e) {
            return response()->json([
                'message' => 'No se pudo registrar la asistencia (posible duplicado o FK inválida).',
                'error'   => $e->getMessage(),
            ], 422);
        }
    }

    public function show($id)
    {
        $row = AsistenciaSesion::find($id);
        if (!$row) return response()->json(['message'=>'No encontrado'], 404);
        return response()->json($row);
    }

    public function update(Request $request, $id)
    {
        $row = AsistenciaSesion::find($id);
        if (!$row) return response()->json(['message'=>'No encontrado'], 404);

        $data = $request->validate([
            'hora_registro'  => ['sometimes','date_format:H:i'],
            'tipo_registro'  => ['sometimes', Rule::in(['QR','Manual'])],
            'registrado_por' => ['nullable','integer'],
            'estado'         => ['sometimes', Rule::in([
                'Presente','Tardanza','Falta','Manual Validado','Pendiente','Anulado'
            ])],
            'motivo'         => ['nullable','string'],
        ]);

        try {
            $row->update($data);
            return response()->json($row);
        } catch (QueryException $e) {
            return response()->json([
                'message' => 'Error al actualizar.',
                'error'   => $e->getMessage(),
            ], 422);
        }
    }

    public function destroy($id)
    {
        $row = AsistenciaSesion::find($id);
        if (!$row) return response()->json(['message'=>'No encontrado'], 404);

        $row->delete();
        return response()->json(['message'=>'Eliminado']);
    }

    // ======================================================
    //  QR PARA DOCENTE (generar QR + marcar asistencia)
    // ======================================================

    /**
     * Muestra la vista con el QR para una carga horaria específica.
     * El QR contiene un link firmado a la ruta de marcación.
     */
    public function qr($idCarga)
    {
        $carga = CargaHoraria::findOrFail($idCarga);

        // fecha de la sesión (hoy); si luego quieres generar para otra fecha, se parametriza
        $fechaSesion = now()->toDateString();

        // link firmado para evitar manipulación de parámetros
        $signedUrl = URL::signedRoute('asistencia.qr.marcar', [
            'carga' => $carga->id_carga,
            'fecha' => $fechaSesion,
        ]);

        return view('asistencia.qr', compact('carga','fechaSesion','signedUrl'));
    }

    /**
     * Ruta que se abre al escanear el QR.
     * Requiere estar logueado. Marca la asistencia y muestra la pantalla "Asistencia marcada".
     */
public function marcarDesdeQr(Request $request, $cargaId, $fecha)
{
    // 1) Traemos la carga con sus relaciones para mostrar info linda
    $carga = CargaHoraria::with(['docente','grupo.materia','aula'])
        ->findOrFail($cargaId);

    // 2) Normalizamos la fecha de la sesión
    $fechaSesion = Carbon::parse($fecha)->toDateString();   // '2025-11-13'
    
    // 3) Hora programada (hora_inicio de la carga)
    $horaProgramada = $carga->hora_inicio;                  // ej. '08:00'
    $programada = Carbon::parse($fechaSesion.' '.$horaProgramada);

    // 4) Hora real del marcado
    $ahora = now();
    $horaMarcado = $ahora->format('H:i');

    // 5) Diferencia en minutos (positivo = llegó después)
    $desfaseMinutos = $programada->diffInMinutes($ahora, false);

    // 6) Clasificación según desfase
    if ($desfaseMinutos <= 5) {
        $clasificacion = 'puntual';      // Presente en horario
        $estado        = 'Presente';
    } elseif ($desfaseMinutos <= 15) {
        $clasificacion = 'tarde';        // Tardanza leve
        $estado        = 'Manual Validado'; // o 'Tardanza' si luego quieres crear ese estado
    } else {
        $clasificacion = 'muy_tarde';    // Muy tarde / casi falta
        $estado        = 'Pendiente';    // o algo como 'Fuera de horario'
    }

    // 7) Registramos/actualizamos la asistencia
    $row = AsistenciaSesion::updateOrCreate(
        [
            'id_carga'     => $carga->id_carga,
            'fecha_sesion' => $fechaSesion,
        ],
        [
            'hora_registro' => $horaMarcado,
            'tipo_registro' => 'QR',
            'registrado_por'=> aUTH::id(),   // aquí ya queda "quién" marcó
            'estado'        => $estado,
            'motivo'        => null,
        ]
    );

    // 8) Enviamos TODO a la vista (ojo: aquí estaba tu error, faltaba 'fechaSesion')
    return view('asistencia.marcada', [
        'carga'          => $carga,
        'fechaSesion'    => $fechaSesion,
        'horaProgramada' => $horaProgramada,
        'horaMarcado'    => $horaMarcado,
        'estado'         => $row->estado,
        'clasificacion'  => $clasificacion,
        'desfaseMinutos' => $desfaseMinutos,
    ]);
}

    /**
     * Regla de negocio de puntualidad:
     *  diff <= 5  min  → Presente (asistencia normal)
     *  6–15 min       → Tardanza
     *  >15 min        → Falta
     *  (antes de la hora también cuenta como "Presente").
     */
    private function clasificarPuntualidad(Carbon $horaInicio, Carbon $momentoRegistro): array
    {
        $diffMin = $horaInicio->diffInMinutes($momentoRegistro, false); // negativo si es antes

        // Ejemplo de reglas:
        if ($diffMin <= 5) {
            return ['Presente', 'Marcó dentro del margen permitido (hasta 5 minutos).'];
        }

        if ($diffMin > 5 && $diffMin <= 30) {
            return ['Manual Validado', 'Tardanza registrada (más de 5 y hasta 30 minutos).'];
        }

        // Más de 30 minutos -> Falta
        return ['Anulado', 'Superó el límite de 30 minutos: se considera falta.'];
    }

     public function qrCoordinador($cargaId)
    {
        $carga = CargaHoraria::with(['docente', 'grupo.materia', 'aula'])
            ->findOrFail($cargaId);

        // Hoy (por ahora usamos la fecha actual; luego podemos
        // permitir elegir fecha desde la vista)
        $hoy = now()->toDateString();

        // URL que abrirá el docente al escanear
        $qrUrl = route('docente.asistencia.marcar', [
            'carga' => $carga->id_carga,
            'fecha' => $hoy,
        ]);

        // Generar el SVG del QR con BaconQrCode
        $qrSvg = $this->makeQrSvg($qrUrl, 260);

        return view('asistencia.qr_coordinador', [
            'carga' => $carga,
            'hoy'   => $hoy,
            'qrUrl' => $qrUrl,
            'qrSvg' => $qrSvg,
        ]);
    }

    /**
     * Helper privado para crear un QR en SVG (sin librerías extras).
     */
    private function makeQrSvg(string $data, int $size = 260): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle($size),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);

        // Devuelve un string con el SVG completo
        return $writer->writeString($data);
    }


    public function selectorQr()
    {

        $cargas = CargaHoraria::query()
            ->with(['docente', 'aula'])   // asumiendo que tienes estas relaciones
            ->orderBy('id_carga', 'desc')
            ->limit(100)
            ->get();

        return view('asistencia.selector_qr', compact('cargas'));
    }
}
