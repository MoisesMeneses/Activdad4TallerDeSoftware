<?php

use App\Http\Controllers\AmbienteInventarioController;
use App\Http\Controllers\AsignaturaController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\CursoEstudianteController;
use App\Http\Controllers\CursoHorarioController;
use App\Http\Controllers\CursoInventarioController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\DocenteController;
use App\Http\Controllers\AsistenciaDocenteController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\AsistenciaEstudianteController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AsistenciaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Rutas para administradores
Route::middleware(['auth'])->prefix('/admin')->group(function () {
    Route::get('/health', function () {
        return 'Ruta de salud del admin';
    })->name('admin.health');

    Route::get('/usuarios', function () {
        return view('usuarios');
    })->middleware(['auth', 'verified'])->name('usuarios');

    Route::get('/asistencia_estudiantes/faltas-permisos', [AsistenciaEstudianteController::class, 'faltasPermisos'])
        ->name('asistencia_estudiantes.faltaspermisos');

    Route::resource('asistencia_estudiantes', AsistenciaEstudianteController::class)
    ->parameters(['asistencia_estudiantes' => 'asistencia_estudiante'])
    ->except(['show']);

    Route::post('/asistencias/entrada/{ci}', [AsistenciaDocenteController::class, 'registrarEntrada'])->name('asistencia.entrada');
    Route::post('/asistencias/salida/{ci}', [AsistenciaDocenteController::class, 'registrarSalida'])->name('asistencia.salida');

    Route::get('/estudiantes-por-curso', [AsistenciaEstudianteController::class, 'getEstudiantesPorCurso'])->name('get.curso.estudiante');

    Route::resource('usuarios', UsuarioController::class)->parameters(['usuarios' => 'usuario']);
    
    Route::resource('docentes', DocenteController::class)->parameter('docentes', 'ci');

    Route::get('/admin/docentes/{ci}/asistencias', [AsistenciaDocenteController::class, 'index'])
    ->name('docentes.asistencias');

    //RUTAS PARA REPORTES PDF
    Route::get('/asistencias/estudiantes/atrasos-pdf', [AsistenciaEstudianteController::class, 'atrasosPorRango'])
    ->name('asistencia_estudiantes.atrasos_pdf');


    Route::get('/asistencia_estudiantes/faltas-permisos/pdf', [AsistenciaEstudianteController::class, 'reporteFaltasPermisosPDF'])
    ->name('asistencia_estudiantes.faltaspermisos_pdf');

    Route::get('/reporte/estudiantes/pdf', [CursoEstudianteController::class, 'generarReportePDF'])
    ->name('reporte.estudiantes.pdf');

    Route::get('/notas/pdf/{id_estudiante}', [NotaController::class, 'exportarPDF'])->name('notas.pdf');

    Route::get('/reporte/inventario/{ambiente_id}/pdf', [AmbienteInventarioController::class, 'exportarPDF'])
    ->name('reporte.inventario.pdf');

    Route::get('/reportes/personal-docente', [DocenteController::class, 'exportarDocentesPDF'])->name('personal.pdf.docentes');

    Route::get('/reportes/asistencias-docentes', [AsistenciaDocenteController::class, 'exportarPDF'])
        ->name('asistencias.docentes.pdf');
    
    //RUTAS NOTAS
    Route::get('/notas/seleccionar', [NotaController::class, 'seleccionar'])->name('notas.seleccionar');
    Route::get('/admin/notas/ingresarnotas', [NotaController::class, 'ingresar'])->name('notas.ingresar');
    Route::post('/notas/guardar', [NotaController::class, 'guardar'])->name('notas.guardar');
    Route::post('/admin/notas/listar', [NotaController::class, 'listar'])->name('notas.listar');
    Route::get('/admin/notas/vernotas', [NotaController::class, 'verNotas'])->name('vernotas');

    // Ruta para los horarios
    Route::resource('curso.horario',CursoHorarioController::class); 
    Route::get('/horarios', [CursoHorarioController::class, 'cursos'])->name('curso.horario.lista_cursos');
});

// Rutas para directores
Route::middleware(['auth', 'role:director'])->prefix('/director')->group(function () {
    Route::get('/health', function () {
        return 'Ruta de salud del director';
    })->name('director.health');
});

// Rutas para docentes
Route::middleware(['auth'])->prefix('/dashboard')->group(function () {
    Route::resource('curso.estudiantes', CursoEstudianteController::class)
        ->parameter('estudiantes','estudiante');
});

// Rutas para inventario
Route::prefix('dashboard')->group(function(){
    Route::resource('ambiente.inventario', AmbienteInventarioController::class)
        ->except(['show']);
    Route::get('ambiente/inventario', [AmbienteInventarioController::class, 'cursos'])->name('ambiente.inventario.lista_cursos');
});

// Ruta para los  cursos
Route::resource('curso', CursoController::class);

// Ruta para asignaturas con nombres personalizados
Route::get('/curso/{curso}/asignatura/asignar', [CursoController::class, 'createAsignatura'])
    ->name('curso.asignatura.create');

Route::post('/curso/{curso}/asignatura', [CursoController::class, 'storeAsignatura'])
    ->name('curso.asignatura.store');
Route::controller(AsignaturaController::class)
    ->prefix('asignaturas')
    ->as('curso.asignatura.')
    ->group(function () {
        Route::get('/{asignacionCursoMateria}', 'show')->name('show');
        Route::get('/{asignacionCursoMateria}/docente', 'docente')->name('docente');
        Route::put('/{asignacionCursoMateria}/docente', 'update')->name('asignar_docente');
        Route::delete('/{asignacionCursoMateria}/docente', 'destroy')->name('destroy');
    });
// Rutas para notas
/*
Route::middleware(['auth'])->controller(NotaController::class)->prefix('/notas')->group(function () {
    Route::get('/curso', 'cursos')->name('notas.cursos');
    Route::get('/curso/{curso}/estudiantes', 'estudiantes')->name('notas.estudiantes');
    Route::get('/estudiantes/{estudiante}/nota', 'notaEstudiante')->name('notas.estudiante');
});
*/