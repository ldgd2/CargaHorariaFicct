<?php

use Illuminate\Support\Facades\Route;

// --------- Controladores ---------
use App\Http\Controllers\{
    AuthController, AdminController, CoordinadorController,
    RolController, UsuarioController, DocenteController, EstudianteController, CarreraController,
    AulaController, GrupoController, MateriaController, PeriodoAcademicoController,
    MateriaCarreraController, BloqueoAulaController, DisponibilidadDocenteController,
    AsistenciaSesionController, SesionDocenteTokenController, BitacoraController,
    ReaperturaHistorialController, ReporteCargaHorariaController, ReporteUsoAulaController,
    CargaHorariaController, ImportacionController, EditorSemanalController
};

/*
|--------------------------------------------------------------------------
| PÚBLICO / AUTH
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('auth.login'));
Route::get('/login',  [AuthController::class,'showLogin'])->name('login');
Route::post('/login', [AuthController::class,'login'])->name('login.post');
Route::post('/logout',[AuthController::class,'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| RUTAS PROTEGIDAS (auth)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------
    | PANEL COORDINADOR
    |--------------------------------------
    */
    Route::get('/coordinador', [CoordinadorController::class, 'index'])
        ->name('coordinador.dashboard');

    /*
    |--------------------------------------
    | PERÍODOS ACADÉMICOS
    |--------------------------------------
    */
    Route::patch('/periodos/{periodo}/estado', [PeriodoAcademicoController::class,'cambiarEstado'])
        ->name('periodos.estado');

    Route::post('/periodos/{periodo}/reabrir', [PeriodoAcademicoController::class,'reabrir'])
        ->name('periodos.reabrir');

    Route::apiResource('periodos', PeriodoAcademicoController::class);

    /*
    |--------------------------------------
    | ADMIN (módulo)
    |--------------------------------------
    */
    Route::prefix('admin')->as('admin.')->group(function () {

        Route::get('/', [AdminController::class,'dashboard'])->name('dashboard');

        // Usuarios (signup + import)
        Route::get('/usuarios/signup', [UsuarioController::class,'create'])->name('usuarios.signup');
        Route::post('/usuarios/signup', [UsuarioController::class,'storeSignup'])->name('usuarios.signup.post');
        Route::post('/usuarios/import', [UsuarioController::class,'import'])->name('usuarios.import');

        // Carreras (vista administrativa)
        Route::get('/carreras/view', [CarreraController::class,'view'])->name('carreras.view');

        // Roles (módulo)
        Route::prefix('roles')->as('roles.')->group(function () {
            Route::get('/',               [RolController::class,'index'])->name('index');
            Route::post('/',              [RolController::class,'store'])->name('store');
            Route::put('/{rol}',          [RolController::class,'update'])->name('update');
            Route::patch('/{rol}/toggle', [RolController::class,'toggle'])->name('toggle');
            Route::delete('/{rol}',       [RolController::class,'destroy'])->name('destroy');
            Route::post('/asignar',       [RolController::class,'asignarRol'])->name('asignar');
            Route::delete('/revocar',     [RolController::class,'revocarRol'])->name('revocar');
        });

        // Importación masiva (archivos)
        Route::get('/importacion',  [ImportacionController::class,'form'])->name('import.form');
        Route::post('/importacion', [ImportacionController::class,'import'])->name('import.run');
    });

    /*
    |--------------------------------------
    | DOCENTE (panel + disponibilidad)
    |--------------------------------------
    */
    Route::prefix('docente')->as('docente.')->group(function () {
        Route::get('/', [DocenteController::class, 'dashboard'])->name('dashboard');

        Route::get('/disponibilidad', [DocenteController::class, 'disponibilidad'])->name('disp.view');

        Route::get('/mi-disponibilidad', [DisponibilidadDocenteController::class, 'index'])->name('disp.index');
        Route::post('/mi-disponibilidad', [DisponibilidadDocenteController::class, 'store'])->name('disp.store');
        Route::match(['put','patch'],'/mi-disponibilidad/{disponibilidad}',
            [DisponibilidadDocenteController::class, 'update'])->name('disp.update');
        Route::delete('/mi-disponibilidad/{disponibilidad}',
            [DisponibilidadDocenteController::class, 'destroy'])->name('disp.destroy');

        Route::post('/mi-disponibilidad/batch',
            [DisponibilidadDocenteController::class,'storeBatch'])->name('disp.storeBatch');
    });

    /*
    |--------------------------------------
    | CARGA HORARIA + EDITOR SEMANAL
    |--------------------------------------
    */
    Route::get('/carga/nueva',  [CargaHorariaController::class,'create'])->name('carga.create');
    Route::post('/carga',       [CargaHorariaController::class,'store'])->name('carga.store');
    Route::post('/carga/batch', [CargaHorariaController::class,'storeBatch'])->name('carga.storeBatch');

    // Editor semanal (CU13) – vista
    Route::get('/cargas/editor', [EditorSemanalController::class, 'editor'])->name('cargas.editor');

    // APIs de apoyo (listas, disponibilidad, grid del editor)
    Route::prefix('api')->group(function () {

        // selects
        Route::get('/periodos',  [CargaHorariaController::class,'apiPeriodos'])->name('api.periodos');
        Route::get('/grupos',    [CargaHorariaController::class,'apiGrupos'])->name('api.grupos');
        Route::get('/docentes',  [CargaHorariaController::class,'apiDocentes'])->name('api.docentes');
        Route::get('/aulas',     [CargaHorariaController::class,'apiAulas'])->name('api.aulas');

        Route::get('/docentes/{docenteId}/disponibilidad',
            [CargaHorariaController::class,'apiDisponibilidadDocente'])
            ->name('api.docente.disponibilidad');

        // editor semanal
        Route::get('/cargas/grid',   [EditorSemanalController::class, 'apiGridWeek'])->name('cargas.grid');
        Route::post('/cargas/check', [EditorSemanalController::class, 'apiValidateSlot'])->name('cargas.check');
        Route::patch('/cargas/drag', [EditorSemanalController::class, 'dragUpdate'])->name('cargas.drag');
    });

    /*
    |--------------------------------------
    | ASISTENCIA + QR
    |--------------------------------------
    */

    // Página del coordinador: selector / generador de QR
 // --- COORDINADOR ---
    Route::prefix('coordinador')->as('coordinador.')->group(function () {

        // Selector de cargas para generar QR
        Route::get('/asistencia/qr', 
            [AsistenciaSesionController::class, 'selectorQr']
        )->name('asistencia.qr.selector');

        // Vista del QR de una carga (la que estás abriendo)
        Route::get('/carga/{carga}/qr-asistencia',
            [AsistenciaSesionController::class, 'qrCoordinador']
        )->name('asistencia.qr');   // 👈 SIN ->middleware('signed')
    });
    // Generación MASIVA de QR (por período/carrera/carga)
    Route::get('/coordinador/asistencia/qr/masivo',
        [AsistenciaSesionController::class, 'qrMasivo'])
        ->name('coordinador.asistencia.qr.masivo');



    // Página que abre el DOCENTE al escanear el QR
    Route::prefix('docente')->as('docente.')->group(function () {

        // Página que se abre al escanear el QR
        Route::get('/asistencia/qr/marcar/{carga}/{fecha}',
            [AsistenciaSesionController::class, 'marcarDesdeQr']
        )->name('asistencia.marcar');   // luego vemos si queremos 'signed' aquí
    });

    // API REST de asistencia
    Route::apiResource('asistencia-sesion', AsistenciaSesionController::class)->parameters([
        'asistencia-sesion' => 'id',
    ]);

    /*
    |--------------------------------------
    | BITÁCORA / REAPERTURAS / REPORTES CARGA
    |--------------------------------------
    */
    Route::apiResource('sesiones-tokens', SesionDocenteTokenController::class);
    Route::apiResource('bitacora', BitacoraController::class);
    Route::apiResource('reaperturas', ReaperturaHistorialController::class);
    Route::apiResource('reportes-carga', ReporteCargaHorariaController::class);

    /*
    |--------------------------------------
    | REPORTES – USO DE AULAS
    |--------------------------------------
    */
    Route::get('/reportes/uso-aulas/view', [ReporteUsoAulaController::class, 'view'])
        ->name('reportes.uso_aulas.view');

    // API/descarga (json, pdf, xlsx)
    Route::get('/api/reporte-uso-aulas', [ReporteUsoAulaController::class, 'index'])
        ->name('reportes.uso_aulas');

    /*
    |--------------------------------------
    | RECURSOS BASE
    |--------------------------------------
    */
    Route::apiResource('aulas', AulaController::class);
    Route::apiResource('grupos', GrupoController::class);
    Route::apiResource('materias', MateriaController::class);
    Route::apiResource('estudiantes', EstudianteController::class);
    Route::apiResource('roles', RolController::class);
    Route::apiResource('usuarios', UsuarioController::class);
    Route::apiResource('docentes', DocenteController::class);
    Route::apiResource('carreras', CarreraController::class);

    // Materia–Carrera (tabla pivote)
    Route::get('materia-carrera', [MateriaCarreraController::class, 'index']);
    Route::post('materia-carrera', [MateriaCarreraController::class, 'store']);
    Route::get('materia-carrera/{id_materia}/{id_carrera}', [MateriaCarreraController::class, 'show']);
    Route::delete('materia-carrera/{id_materia}/{id_carrera}', [MateriaCarreraController::class, 'destroy']);

    // Bloqueos / disponibilidad directo por API
    Route::apiResource('bloqueos-aula', BloqueoAulaController::class)->parameters([
        'bloqueos-aula' => 'id'
    ]);
    Route::apiResource('disponibilidad-docente', DisponibilidadDocenteController::class)->parameters([
        'disponibilidad-docente' => 'id'
    ]);
});
