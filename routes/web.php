<?php

use App\Http\Controllers\AccesoRapidoController;
use App\Http\Controllers\Academico\Asignacion\AsignacionController;
use App\Http\Controllers\AvisoController;
use App\Http\Controllers\BannerInformativoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Acudiente\AcademicoController as AcudienteAcademicoController;
use App\Http\Controllers\Acudiente\ComportamientoController as AcudienteComportamientoController;
use App\Http\Controllers\Acudiente\PerfilController as AcudientePerfilController;
use App\Http\Controllers\Acudiente\PermisoController as AcudientePermisoController;
use App\Http\Controllers\Docente\HorarioController as DocenteHorarioController;
use App\Http\Controllers\Docente\PerfilController as DocentePerfilController;
use App\Http\Controllers\Estudiante\AcademicoController as EstudianteAcademicoController;
use App\Http\Controllers\Estudiante\ComportamientoController as EstudianteComportamientoController;
use App\Http\Controllers\Estudiante\PerfilController as EstudiantePerfilController;
use App\Http\Controllers\Estudiante\PermisoController as EstudiantePermisoController;
use App\Http\Controllers\Estudiante\PlaneacionController as EstudiantePlaneacionController;
use App\Http\Controllers\Estudiante\RecursoController as EstudianteRecursoController;
use App\Http\Controllers\Academico\Calificaciones\BoletinController;
use App\Http\Controllers\Academico\Calificaciones\PeriodoController;
use App\Http\Controllers\Academico\Calificaciones\PlanillaController;
use App\Http\Controllers\Academico\Asignacion\HorarioController;
use App\Http\Controllers\Academico\Asignacion\JefeAreaController;
use App\Http\Controllers\Academico\Asignacion\PlanEstudioController;
use App\Http\Controllers\Academico\Asignacion\TitularController;
use App\Http\Controllers\Academico\Colegio\AreaController;
use App\Http\Controllers\Academico\Colegio\CursoController;
use App\Http\Controllers\Academico\Colegio\DatosGeneralesController;
use App\Http\Controllers\Academico\Colegio\EspecialidadController;
use App\Http\Controllers\Academico\Colegio\GradoController;
use App\Http\Controllers\Academico\Colegio\GrupoController;
use App\Http\Controllers\Academico\Colegio\JornadaController;
use App\Http\Controllers\Academico\Colegio\SedeController;
use App\Http\Controllers\Academico\CompromisoController;
use App\Http\Controllers\Academico\DesempenoController;
use App\Http\Controllers\Academico\DocumentoController;
use App\Http\Controllers\Academico\EstadisticaController;
use App\Http\Controllers\Academico\EstimuloController;
use App\Http\Controllers\Academico\EventoAcademicoController;
use App\Http\Controllers\Academico\HistoricoController;
use App\Http\Controllers\Academico\PiarController;
use App\Http\Controllers\Academico\SeguimientoAcademicoController;
use App\Http\Controllers\Academico\SitioSugeridoController;
use App\Http\Controllers\Academico\VideoconferenciaController;
use App\Http\Controllers\Administrativo\Estudiante\CentroInteresController;
use App\Http\Controllers\Administrativo\CertificadoEstudioController;
use App\Http\Controllers\Administrativo\ConstanciaController;
use App\Http\Controllers\Administrativo\GraduadoController;
use App\Http\Controllers\Administrativo\ListaController;
use App\Http\Controllers\Administrativo\PermisoModuloController;
use App\Http\Controllers\Comportamiento\ActaController;
use App\Http\Controllers\Comportamiento\CitacionController;
use App\Http\Controllers\Comportamiento\DiarioCampoController;
use App\Http\Controllers\Comportamiento\DisciplinaController;
use App\Http\Controllers\Comportamiento\EnfermeriaController;
use App\Http\Controllers\Comportamiento\IngresoSalidaController;
use App\Http\Controllers\Comportamiento\OrganizacionAulaController;
use App\Http\Controllers\Comportamiento\PermisoController;
use App\Http\Controllers\Comportamiento\SalidaPedagogicaController;
use App\Http\Controllers\Comportamiento\InasistenciaDocenteController;
use App\Http\Controllers\Comportamiento\InasistenciaEstudianteController;
use App\Http\Controllers\Comportamiento\OrientacionController;
use App\Http\Controllers\Comportamiento\RemisionController;
use App\Http\Controllers\Comportamiento\RetardoController;
use App\Http\Controllers\Financiero\BecaController;
use App\Http\Controllers\Financiero\CajaMenorController;
use App\Http\Controllers\Financiero\CategoriaGastoController;
use App\Http\Controllers\Financiero\ConceptoCobroController;
use App\Http\Controllers\Financiero\ConsultaEgresoController;
use App\Http\Controllers\Financiero\ConsultaFinancieraController;
use App\Http\Controllers\Financiero\ContableController;
use App\Http\Controllers\Financiero\DevolucionController;
use App\Http\Controllers\Financiero\NominaController;
use App\Http\Controllers\Financiero\OrdenCompraController;
use App\Http\Controllers\Financiero\PresupuestoGastoController;
use App\Http\Controllers\Financiero\ProveedorController;
use App\Http\Controllers\Financiero\ReciboController;
use App\Http\Controllers\Financiero\RequisicionController;
use App\Http\Controllers\Sgc\AccionMejoraController;
use App\Http\Controllers\Sgc\RiesgoOportunidadController;
use App\Http\Controllers\Sgc\SugerenciaController;
use App\Http\Controllers\Varios\CarnetController;
use App\Http\Controllers\Varios\EleccionController;
use App\Http\Controllers\Varios\MensajePrincipalController;
use App\Http\Controllers\Varios\PazSalvoController;
use App\Http\Controllers\Administrativo\Personal\PersonalController;
use App\Http\Controllers\Administrativo\Personal\SeguimientoController as PersonalSeguimientoController;
use App\Http\Controllers\Administrativo\Estudiante\AcudienteController;
use App\Http\Controllers\Administrativo\Estudiante\ClaveAccesoController;
use App\Http\Controllers\Administrativo\Estudiante\ControlAccesoController;
use App\Http\Controllers\Administrativo\Estudiante\EstudianteController;
use App\Http\Controllers\Administrativo\Estudiante\MatriculaController;
use App\Http\Controllers\Administrativo\Estudiante\ReubicarController;
use App\Http\Controllers\Account\ComingSoonController as AccountComingSoonController;
use App\Http\Controllers\Account\MensajeController;
use App\Http\Controllers\Account\ReporteController;
use App\Http\Controllers\Account\PasswordController;
use App\Http\Controllers\Account\PhotoController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\ComingSoonController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/dashboard/avisos', [AvisoController::class, 'store'])->name('avisos.store');
    Route::put('/dashboard/avisos/{aviso}', [AvisoController::class, 'update'])->name('avisos.update');
    Route::delete('/dashboard/avisos/{aviso}', [AvisoController::class, 'destroy'])->name('avisos.destroy');

    Route::post('/dashboard/accesos-rapidos', [AccesoRapidoController::class, 'store'])->name('accesos-rapidos.store');
    Route::put('/dashboard/accesos-rapidos/{accesoRapido}', [AccesoRapidoController::class, 'update'])->name('accesos-rapidos.update');
    Route::delete('/dashboard/accesos-rapidos/{accesoRapido}', [AccesoRapidoController::class, 'destroy'])->name('accesos-rapidos.destroy');

    Route::put('/dashboard/banner', [BannerInformativoController::class, 'update'])->name('banner.update');
    Route::delete('/dashboard/banner/imagen', [BannerInformativoController::class, 'destroyImagen'])->name('banner.destroy-imagen');

    Route::get('/proximamente', [ComingSoonController::class, 'show'])->name('coming-soon');

    Route::prefix('cuenta')->name('account.')->group(function () {
        Route::get('/clave', [PasswordController::class, 'edit'])->name('password.edit');
        Route::put('/clave', [PasswordController::class, 'update'])->name('password.update');

        Route::get('/foto', [PhotoController::class, 'edit'])->name('photo.edit');
        Route::post('/foto', [PhotoController::class, 'update'])->name('photo.update');

        // Mensajería interna
        Route::get('/buzon-mensajes', [MensajeController::class, 'index'])->name('mensajes.index');
        Route::get('/mensajes/nuevo', [MensajeController::class, 'create'])->name('mensajes.create');
        Route::post('/mensajes', [MensajeController::class, 'store'])->name('mensajes.store');
        Route::get('/mensajes/{mensaje}', [MensajeController::class, 'show'])->name('mensajes.show');
        Route::post('/mensajes/{mensaje}/responder', [MensajeController::class, 'responder'])->name('mensajes.responder');
        Route::put('/mensajes/{mensaje}/no-leido', [MensajeController::class, 'marcarNoLeido'])->name('mensajes.no-leido');
        Route::delete('/mensajes/{mensaje}', [MensajeController::class, 'destroy'])->name('mensajes.destroy');
        Route::get('/mensajes/{mensaje}/adjunto', [MensajeController::class, 'adjunto'])->name('mensajes.adjunto');

        Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');

        Route::get('/{slug}', [AccountComingSoonController::class, 'show'])->name('coming-soon');
    });

    Route::middleware('rol:directivo,administrativo')->prefix('academico/colegio')->name('academico.colegio.')->group(function () {
        Route::get('/datos-generales', [DatosGeneralesController::class, 'edit'])->name('datos-generales.edit');
        Route::put('/datos-generales', [DatosGeneralesController::class, 'update'])->name('datos-generales.update');

        Route::get('/sedes', [SedeController::class, 'index'])->name('sedes.index');
        Route::post('/sedes', [SedeController::class, 'store'])->name('sedes.store');
        Route::delete('/sedes/{sede}', [SedeController::class, 'destroy'])->name('sedes.destroy');

        Route::get('/jornadas', [JornadaController::class, 'index'])->name('jornadas.index');
        Route::post('/jornadas', [JornadaController::class, 'store'])->name('jornadas.store');
        Route::delete('/jornadas/{jornada}', [JornadaController::class, 'destroy'])->name('jornadas.destroy');

        Route::get('/especialidades', [EspecialidadController::class, 'index'])->name('especialidades.index');
        Route::post('/especialidades', [EspecialidadController::class, 'store'])->name('especialidades.store');
        Route::delete('/especialidades/{especialidad}', [EspecialidadController::class, 'destroy'])->name('especialidades.destroy');

        Route::get('/grados', [GradoController::class, 'index'])->name('grados.index');
        Route::post('/grados', [GradoController::class, 'store'])->name('grados.store');
        Route::delete('/grados/{grado}', [GradoController::class, 'destroy'])->name('grados.destroy');

        Route::get('/cursos', [CursoController::class, 'index'])->name('cursos.index');
        Route::post('/cursos', [CursoController::class, 'store'])->name('cursos.store');
        Route::delete('/cursos/{curso}', [CursoController::class, 'destroy'])->name('cursos.destroy');

        Route::get('/grupos', [GrupoController::class, 'index'])->name('grupos.index');
        Route::post('/grupos', [GrupoController::class, 'store'])->name('grupos.store');
        Route::delete('/grupos/{grupo}', [GrupoController::class, 'destroy'])->name('grupos.destroy');

        Route::get('/areas', [AreaController::class, 'index'])->name('areas.index');
        Route::post('/areas', [AreaController::class, 'store'])->name('areas.store');
        Route::delete('/areas/{area}', [AreaController::class, 'destroy'])->name('areas.destroy');
    });

    Route::middleware('rol:directivo,administrativo')->prefix('academico/asignacion')->name('academico.asignacion.')->group(function () {
        Route::get('/plan-estudios', [PlanEstudioController::class, 'index'])->name('plan-estudios.index');
        Route::post('/plan-estudios', [PlanEstudioController::class, 'store'])->name('plan-estudios.store');
        Route::delete('/plan-estudios/{planEstudio}', [PlanEstudioController::class, 'destroy'])->name('plan-estudios.destroy');

        Route::get('/asignaciones', [AsignacionController::class, 'index'])->name('asignaciones.index');
        Route::post('/asignaciones', [AsignacionController::class, 'store'])->name('asignaciones.store');
        Route::delete('/asignaciones/{asignacion}', [AsignacionController::class, 'destroy'])->name('asignaciones.destroy');

        Route::get('/titulares', [TitularController::class, 'index'])->name('titulares.index');
        Route::put('/titulares/{grupo}', [TitularController::class, 'update'])->name('titulares.update');

        Route::get('/jefes-area', [JefeAreaController::class, 'index'])->name('jefes-area.index');
        Route::put('/jefes-area/{area}', [JefeAreaController::class, 'update'])->name('jefes-area.update');

        Route::get('/horarios', [HorarioController::class, 'index'])->name('horarios.index');
        Route::post('/horarios', [HorarioController::class, 'store'])->name('horarios.store');
        Route::delete('/horarios/{horario}', [HorarioController::class, 'destroy'])->name('horarios.destroy');
    });

    Route::middleware('rol:directivo,administrativo,docente')->prefix('academico/documentos')->name('academico.documentos.')->group(function () {
        Route::get('/{categoria}', [DocumentoController::class, 'index'])->name('index');
        Route::post('/{categoria}', [DocumentoController::class, 'store'])->name('store');
        Route::delete('/documento/{documento}', [DocumentoController::class, 'destroy'])->name('destroy');
    });

    Route::middleware('rol:directivo,administrativo,docente')->prefix('academico/recursos')->name('academico.recursos.')->group(function () {
        Route::get('/compromisos', [CompromisoController::class, 'index'])->name('compromisos.index');
        Route::post('/compromisos', [CompromisoController::class, 'store'])->name('compromisos.store');
        Route::delete('/compromisos/{compromiso}', [CompromisoController::class, 'destroy'])->name('compromisos.destroy');

        Route::get('/videoconferencias', [VideoconferenciaController::class, 'index'])->name('videoconferencias.index');
        Route::post('/videoconferencias', [VideoconferenciaController::class, 'store'])->name('videoconferencias.store');
        Route::delete('/videoconferencias/{videoconferencia}', [VideoconferenciaController::class, 'destroy'])->name('videoconferencias.destroy');

        Route::get('/sitios-sugeridos', [SitioSugeridoController::class, 'index'])->name('sitios-sugeridos.index');
        Route::post('/sitios-sugeridos', [SitioSugeridoController::class, 'store'])->name('sitios-sugeridos.store');
        Route::delete('/sitios-sugeridos/{sitio}', [SitioSugeridoController::class, 'destroy'])->name('sitios-sugeridos.destroy');
    });

    Route::middleware('rol:directivo,administrativo,docente')->prefix('academico/planeacion')->name('academico.planeacion.')->group(function () {
        Route::get('/{categoria}', [EventoAcademicoController::class, 'index'])->name('index');
        Route::post('/{categoria}', [EventoAcademicoController::class, 'store'])->name('store');
        Route::delete('/evento/{evento}', [EventoAcademicoController::class, 'destroy'])->name('destroy');
    });

    Route::middleware('rol:directivo,administrativo')->prefix('administrativo/estudiante')->name('administrativo.estudiante.')->group(function () {
        Route::get('/listar', [EstudianteController::class, 'index'])->name('listar');
        Route::post('/listar', [EstudianteController::class, 'store'])->name('store');
        Route::delete('/listar/{estudiante}', [EstudianteController::class, 'destroy'])->name('destroy');

        Route::get('/matricula/{categoria}', [MatriculaController::class, 'index'])->name('matricula.index');
        Route::post('/matricula/{categoria}', [MatriculaController::class, 'store'])->name('matricula.store');
        Route::put('/matricula/registro/{matricula}', [MatriculaController::class, 'updateEstado'])->name('matricula.update-estado');
        Route::delete('/matricula/registro/{matricula}', [MatriculaController::class, 'destroy'])->name('matricula.destroy');

        Route::get('/reubicar', [ReubicarController::class, 'index'])->name('reubicar.index');
        Route::put('/reubicar/{matricula}', [ReubicarController::class, 'update'])->name('reubicar.update');

        Route::get('/claves-acceso', [ClaveAccesoController::class, 'index'])->name('claves-acceso.index');
        Route::post('/claves-acceso/{estudiante}/crear', [ClaveAccesoController::class, 'crear'])->name('claves-acceso.crear');
        Route::post('/claves-acceso/{estudiante}/restablecer', [ClaveAccesoController::class, 'restablecer'])->name('claves-acceso.restablecer');

        Route::get('/control-acceso', [ControlAccesoController::class, 'index'])->name('control-acceso.index');
        Route::post('/control-acceso/{estudiante}/toggle', [ControlAccesoController::class, 'toggle'])->name('control-acceso.toggle');

        Route::get('/centros-interes', [CentroInteresController::class, 'index'])->name('centros-interes.index');
        Route::post('/centros-interes', [CentroInteresController::class, 'store'])->name('centros-interes.store');
        Route::delete('/centros-interes/{centro}', [CentroInteresController::class, 'destroy'])->name('centros-interes.destroy');

        Route::get('/acudientes', [AcudienteController::class, 'index'])->name('acudientes.index');
        Route::post('/acudientes/{estudiante}/crear', [AcudienteController::class, 'crear'])->name('acudientes.crear');
        Route::post('/acudientes/{estudiante}/vincular-existente', [AcudienteController::class, 'vincularExistente'])->name('acudientes.vincular-existente');
        Route::delete('/acudientes/{estudiante}/{acudiente}', [AcudienteController::class, 'desvincular'])->name('acudientes.desvincular');
        Route::post('/acudientes/{acudiente}/restablecer', [AcudienteController::class, 'restablecer'])->name('acudientes.restablecer');
        Route::post('/acudientes/{acudiente}/datos', [AcudienteController::class, 'actualizarDatos'])->name('acudientes.actualizar-datos');
        Route::post('/acudientes/{estudiante}/{acudiente}/parentesco', [AcudienteController::class, 'actualizarParentesco'])->name('acudientes.actualizar-parentesco');
    });

    Route::middleware('rol:directivo,administrativo,docente')->prefix('academico/calificaciones')->name('academico.calificaciones.')->group(function () {
        Route::get('/periodos', [PeriodoController::class, 'index'])->name('periodos.index')->middleware('rol:directivo,administrativo');
        Route::post('/periodos', [PeriodoController::class, 'store'])->name('periodos.store')->middleware('rol:directivo,administrativo');
        Route::post('/periodos/{periodo}/toggle', [PeriodoController::class, 'toggle'])->name('periodos.toggle')->middleware('rol:directivo,administrativo');
        Route::post('/periodos/{periodo}/toggle-boletin', [PeriodoController::class, 'toggleBoletin'])->name('periodos.toggle-boletin')->middleware('rol:directivo,administrativo');
        Route::delete('/periodos/{periodo}', [PeriodoController::class, 'destroy'])->name('periodos.destroy')->middleware('rol:directivo,administrativo');

        Route::get('/planillas', [PlanillaController::class, 'index'])->name('planillas.index');
        Route::post('/planillas', [PlanillaController::class, 'store'])->name('planillas.store');

        Route::get('/boletines/pdf', [BoletinController::class, 'pdf'])->name('boletines.pdf');
        Route::get('/boletines/observaciones', [BoletinController::class, 'observaciones'])->name('boletines.observaciones');
        Route::post('/boletines/observaciones', [BoletinController::class, 'guardarObservaciones'])->name('boletines.observaciones.store');
        Route::get('/boletines/{modo}', [BoletinController::class, 'index'])->name('boletines.index');
        Route::get('/consolidados', [BoletinController::class, 'consolidados'])->name('consolidados')->middleware('rol:directivo,administrativo');
    });

    Route::get('/academico/estimulos/{modo}', [EstimuloController::class, 'index'])->name('academico.estimulos.index')->middleware('rol:directivo,administrativo');
    Route::get('/academico/estadisticas/{modo}', [EstadisticaController::class, 'index'])->name('academico.estadisticas.index')->middleware('rol:directivo,administrativo');

    Route::middleware('rol:directivo,administrativo')->prefix('academico/piar')->name('academico.piar.')->group(function () {
        Route::get('/', [PiarController::class, 'index'])->name('index');
        Route::post('/', [PiarController::class, 'store'])->name('store');
        Route::delete('/{piar}', [PiarController::class, 'destroy'])->name('destroy');
    });

    Route::middleware('rol:directivo,administrativo,docente')->prefix('academico/seguimiento')->name('academico.seguimiento.')->group(function () {
        Route::get('/{tipo}', [SeguimientoAcademicoController::class, 'index'])->name('index');
        Route::post('/{tipo}', [SeguimientoAcademicoController::class, 'store'])->name('store');
        Route::delete('/registro/{seguimiento}', [SeguimientoAcademicoController::class, 'destroy'])->name('destroy');
    });

    Route::middleware('rol:directivo,administrativo,docente')->prefix('academico/desempenos')->name('academico.desempenos.')->group(function () {
        Route::get('/editar', [DesempenoController::class, 'editar'])->name('editar');
        Route::post('/editar', [DesempenoController::class, 'store'])->name('store');
        Route::delete('/editar/{desempeno}', [DesempenoController::class, 'destroy'])->name('destroy');
        Route::get('/seguimiento', [DesempenoController::class, 'seguimiento'])->name('seguimiento')->middleware('rol:directivo,administrativo');
    });

    Route::middleware('rol:directivo,administrativo')->prefix('academico/historico')->name('academico.historico.')->group(function () {
        Route::get('/rendimiento-final', [HistoricoController::class, 'rendimientoFinal'])->name('rendimiento-final');
        Route::get('/libro-matricula', [HistoricoController::class, 'libroMatricula'])->name('libro-matricula');
        Route::get('/libro-diplomas', [HistoricoController::class, 'libroDiplomas'])->name('libro-diplomas');
    });

    Route::middleware('rol:directivo,administrativo')->prefix('administrativo/personal')->name('administrativo.personal.')->group(function () {
        Route::get('/{rol}', [PersonalController::class, 'index'])->name('index');
        Route::post('/{rol}', [PersonalController::class, 'store'])->name('store');
        Route::delete('/{rol}/{usuario}', [PersonalController::class, 'destroy'])->name('destroy');
        Route::post('/{rol}/{usuario}/restablecer', [PersonalController::class, 'restablecer'])->name('restablecer');

        Route::get('/{rol}/{usuario}/hoja-vida', [PersonalController::class, 'hojaVida'])->name('hoja-vida');

        Route::get('/{rol}/{usuario}/seguimiento', [PersonalSeguimientoController::class, 'index'])->name('seguimiento.index');
        Route::post('/{rol}/{usuario}/seguimiento', [PersonalSeguimientoController::class, 'store'])->name('seguimiento.store');
        Route::delete('/{rol}/{usuario}/seguimiento/{seguimiento}', [PersonalSeguimientoController::class, 'destroy'])->name('seguimiento.destroy');
    });

    Route::middleware('rol:directivo,administrativo')->prefix('administrativo')->name('administrativo.')->group(function () {
        Route::get('/constancia/{tipo}', [ConstanciaController::class, 'index'])->name('constancia.index');

        Route::get('/certificado/por-grupo', [CertificadoEstudioController::class, 'porGrupo'])->name('certificado.por-grupo');
        Route::get('/certificado/{modo}', [CertificadoEstudioController::class, 'porEstudiante'])->name('certificado.por-estudiante');

        Route::get('/graduados/diploma', [GraduadoController::class, 'diploma'])->name('graduados.diploma');
        Route::get('/graduados/acta', [GraduadoController::class, 'acta'])->name('graduados.acta');
        Route::get('/graduados/invitacion', [GraduadoController::class, 'invitacion'])->name('graduados.invitacion');

        Route::get('/listas/asistencia-capacitacion', [ListaController::class, 'asistenciaCapacitacion'])->name('listas.asistencia-capacitacion');
        Route::get('/listas/cumpleaneros', [ListaController::class, 'cumpleaneros'])->name('listas.cumpleaneros');
        Route::get('/listas/{tipo}', [ListaController::class, 'porGrupo'])->name('listas.por-grupo');

        Route::get('/permisos-modulo', [PermisoModuloController::class, 'index'])->name('permisos-modulo.index');
        Route::post('/permisos-modulo/{usuario}/toggle', [PermisoModuloController::class, 'toggle'])->name('permisos-modulo.toggle');
    });

    Route::middleware('rol:directivo,administrativo,docente')->prefix('comportamiento')->name('comportamiento.')->group(function () {
        Route::get('/inasistencias-docentes', [InasistenciaDocenteController::class, 'index'])->name('inasistencias-docentes.index')->middleware('rol:directivo,administrativo');
        Route::post('/inasistencias-docentes', [InasistenciaDocenteController::class, 'store'])->name('inasistencias-docentes.store')->middleware('rol:directivo,administrativo');
        Route::delete('/inasistencias-docentes/{inasistencia}', [InasistenciaDocenteController::class, 'destroy'])->name('inasistencias-docentes.destroy')->middleware('rol:directivo,administrativo');

        Route::get('/inasistencias-estudiantes', [InasistenciaEstudianteController::class, 'index'])->name('inasistencias-estudiantes.index');
        Route::post('/inasistencias-estudiantes', [InasistenciaEstudianteController::class, 'store'])->name('inasistencias-estudiantes.store');
        Route::put('/inasistencias-estudiantes/{inasistencia}/justificar', [InasistenciaEstudianteController::class, 'justificar'])->name('inasistencias-estudiantes.justificar');
        Route::delete('/inasistencias-estudiantes/{inasistencia}', [InasistenciaEstudianteController::class, 'destroy'])->name('inasistencias-estudiantes.destroy');

        Route::get('/retardos', [RetardoController::class, 'index'])->name('retardos.index');
        Route::post('/retardos', [RetardoController::class, 'store'])->name('retardos.store');
        Route::delete('/retardos/{retardo}', [RetardoController::class, 'destroy'])->name('retardos.destroy');

        Route::get('/disciplina/observador', [DisciplinaController::class, 'observador'])->name('disciplina.observador');
        Route::get('/disciplina', [DisciplinaController::class, 'index'])->name('disciplina.index');
        Route::post('/disciplina', [DisciplinaController::class, 'store'])->name('disciplina.store');
        Route::delete('/disciplina/{disciplina}', [DisciplinaController::class, 'destroy'])->name('disciplina.destroy');

        Route::get('/remisiones', [RemisionController::class, 'index'])->name('remisiones.index');
        Route::post('/remisiones', [RemisionController::class, 'store'])->name('remisiones.store');
        Route::put('/remisiones/{remision}/atender', [RemisionController::class, 'atender'])->name('remisiones.atender')->middleware('rol:directivo,administrativo');
        Route::delete('/remisiones/{remision}', [RemisionController::class, 'destroy'])->name('remisiones.destroy');

        Route::get('/orientacion/sesiones', [OrientacionController::class, 'sesiones'])->name('orientacion.sesiones')->middleware('rol:directivo,administrativo');
        Route::post('/orientacion/sesiones', [OrientacionController::class, 'storeSesion'])->name('orientacion.sesiones.store')->middleware('rol:directivo,administrativo');
        Route::delete('/orientacion/sesiones/{sesion}', [OrientacionController::class, 'destroySesion'])->name('orientacion.sesiones.destroy')->middleware('rol:directivo,administrativo');
        Route::get('/orientacion/agenda', [OrientacionController::class, 'agenda'])->name('orientacion.agenda')->middleware('rol:directivo,administrativo');

        Route::get('/citaciones', [CitacionController::class, 'index'])->name('citaciones.index')->middleware('rol:directivo,administrativo');
        Route::post('/citaciones', [CitacionController::class, 'store'])->name('citaciones.store')->middleware('rol:directivo,administrativo');
        Route::put('/citaciones/{citacion}/atender', [CitacionController::class, 'atender'])->name('citaciones.atender')->middleware('rol:directivo,administrativo');
        Route::get('/citaciones/{citacion}/imprimir', [CitacionController::class, 'imprimir'])->name('citaciones.imprimir')->middleware('rol:directivo,administrativo');
        Route::delete('/citaciones/{citacion}', [CitacionController::class, 'destroy'])->name('citaciones.destroy')->middleware('rol:directivo,administrativo');

        Route::get('/ingreso-salida', [IngresoSalidaController::class, 'index'])->name('ingreso-salida.index')->middleware('rol:directivo,administrativo');
        Route::post('/ingreso-salida', [IngresoSalidaController::class, 'store'])->name('ingreso-salida.store')->middleware('rol:directivo,administrativo');
        Route::delete('/ingreso-salida/{registro}', [IngresoSalidaController::class, 'destroy'])->name('ingreso-salida.destroy')->middleware('rol:directivo,administrativo');

        Route::get('/permisos/{tipo}', [PermisoController::class, 'index'])->name('permisos.index');
        Route::post('/permisos/{tipo}', [PermisoController::class, 'store'])->name('permisos.store');
        Route::put('/permisos/registro/{permiso}', [PermisoController::class, 'actualizarEstado'])->name('permisos.estado')->middleware('rol:directivo,administrativo');
        Route::delete('/permisos/registro/{permiso}', [PermisoController::class, 'destroy'])->name('permisos.destroy')->middleware('rol:directivo,administrativo');

        Route::get('/salidas-pedagogicas', [SalidaPedagogicaController::class, 'index'])->name('salidas-pedagogicas.index')->middleware('rol:directivo,administrativo');
        Route::post('/salidas-pedagogicas', [SalidaPedagogicaController::class, 'store'])->name('salidas-pedagogicas.store')->middleware('rol:directivo,administrativo');
        Route::put('/salidas-pedagogicas/{salida}/estado', [SalidaPedagogicaController::class, 'actualizarEstado'])->name('salidas-pedagogicas.estado')->middleware('rol:directivo,administrativo');
        Route::delete('/salidas-pedagogicas/{salida}', [SalidaPedagogicaController::class, 'destroy'])->name('salidas-pedagogicas.destroy')->middleware('rol:directivo,administrativo');

        Route::get('/enfermeria', [EnfermeriaController::class, 'index'])->name('enfermeria.index')->middleware('rol:directivo,administrativo');
        Route::post('/enfermeria', [EnfermeriaController::class, 'store'])->name('enfermeria.store')->middleware('rol:directivo,administrativo');
        Route::delete('/enfermeria/{visita}', [EnfermeriaController::class, 'destroy'])->name('enfermeria.destroy')->middleware('rol:directivo,administrativo');

        Route::get('/organizacion-aula', [OrganizacionAulaController::class, 'index'])->name('organizacion-aula.index');
        Route::put('/organizacion-aula/{matricula}/puesto', [OrganizacionAulaController::class, 'actualizarPuesto'])->name('organizacion-aula.puesto');

        Route::get('/actas/{categoria}', [ActaController::class, 'index'])->name('actas.index')->middleware('rol:directivo,administrativo');
        Route::post('/actas/{categoria}', [ActaController::class, 'store'])->name('actas.store')->middleware('rol:directivo,administrativo');
        Route::get('/actas/registro/{acta}/imprimir', [ActaController::class, 'imprimir'])->name('actas.imprimir')->middleware('rol:directivo,administrativo');
        Route::delete('/actas/registro/{acta}', [ActaController::class, 'destroy'])->name('actas.destroy')->middleware('rol:directivo,administrativo');

        Route::get('/diario-campo', [DiarioCampoController::class, 'index'])->name('diario-campo.index');
        Route::post('/diario-campo', [DiarioCampoController::class, 'store'])->name('diario-campo.store');
        Route::delete('/diario-campo/{entrada}', [DiarioCampoController::class, 'destroy'])->name('diario-campo.destroy');
    });

    Route::middleware('rol:directivo,administrativo')->prefix('sgc')->name('sgc.')->group(function () {
        Route::get('/sugerencias', [SugerenciaController::class, 'index'])->name('sugerencias.index');
        Route::post('/sugerencias', [SugerenciaController::class, 'store'])->name('sugerencias.store');
        Route::put('/sugerencias/{sugerencia}', [SugerenciaController::class, 'actualizarEstado'])->name('sugerencias.actualizar-estado');
        Route::delete('/sugerencias/{sugerencia}', [SugerenciaController::class, 'destroy'])->name('sugerencias.destroy');

        Route::get('/riesgos', [RiesgoOportunidadController::class, 'index'])->name('riesgos.index');
        Route::post('/riesgos', [RiesgoOportunidadController::class, 'store'])->name('riesgos.store');
        Route::put('/riesgos/{riesgo}', [RiesgoOportunidadController::class, 'actualizarEstado'])->name('riesgos.actualizar-estado');
        Route::delete('/riesgos/{riesgo}', [RiesgoOportunidadController::class, 'destroy'])->name('riesgos.destroy');

        Route::get('/acciones', [AccionMejoraController::class, 'index'])->name('acciones.index');
        Route::post('/acciones', [AccionMejoraController::class, 'store'])->name('acciones.store');
        Route::put('/acciones/{accion}', [AccionMejoraController::class, 'actualizarEstado'])->name('acciones.actualizar-estado');
        Route::delete('/acciones/{accion}', [AccionMejoraController::class, 'destroy'])->name('acciones.destroy');
    });

    Route::prefix('varios')->name('varios.')->group(function () {
        Route::get('/elecciones/{tipo}', [EleccionController::class, 'index'])->name('elecciones.index')->middleware('rol:directivo,administrativo');
        Route::post('/elecciones/{tipo}/candidatos', [EleccionController::class, 'agregarCandidato'])->name('elecciones.candidatos.store')->middleware('rol:directivo,administrativo');
        Route::put('/elecciones/candidatos/{candidato}/voto', [EleccionController::class, 'votar'])->name('elecciones.candidatos.votar')->middleware('rol:directivo,administrativo');
        Route::delete('/elecciones/candidatos/{candidato}', [EleccionController::class, 'eliminarCandidato'])->name('elecciones.candidatos.destroy')->middleware('rol:directivo,administrativo');

        Route::get('/mensaje-principal', [MensajePrincipalController::class, 'edit'])->name('mensaje-principal.edit')->middleware('rol:directivo,administrativo');
        Route::put('/mensaje-principal', [MensajePrincipalController::class, 'update'])->name('mensaje-principal.update')->middleware('rol:directivo,administrativo');

        Route::get('/carnet/mio', [CarnetController::class, 'mio'])->name('carnet.mio');
        Route::get('/carnet/personal', [CarnetController::class, 'seleccionarPersonal'])->name('carnet.personal')->middleware('rol:directivo,administrativo');
        Route::get('/carnet/docentes', [CarnetController::class, 'seleccionarDocentes'])->name('carnet.docentes')->middleware('rol:directivo,administrativo');
        Route::get('/carnet/estudiantes', [CarnetController::class, 'seleccionarEstudiantes'])->name('carnet.estudiantes')->middleware('rol:directivo,administrativo,acudiente');

        Route::get('/paz-salvo/personal', [PazSalvoController::class, 'seleccionarPersonal'])->name('paz-salvo.personal')->middleware('rol:directivo,administrativo');
        Route::get('/paz-salvo/estudiantes', [PazSalvoController::class, 'seleccionarEstudiantes'])->name('paz-salvo.estudiantes')->middleware('rol:directivo,administrativo');
    });

    Route::middleware('modulo:financiero')->group(function () {
        Route::prefix('financiero/ingresos')->name('financiero.ingresos.')->group(function () {
            Route::get('/configuracion', [ConceptoCobroController::class, 'index'])->name('configuracion');
            Route::post('/conceptos', [ConceptoCobroController::class, 'store'])->name('conceptos.store');
            Route::post('/conceptos/{concepto}/toggle', [ConceptoCobroController::class, 'toggle'])->name('conceptos.toggle');
            Route::delete('/conceptos/{concepto}', [ConceptoCobroController::class, 'destroy'])->name('conceptos.destroy');

            Route::get('/becados', [BecaController::class, 'index'])->name('becados');
            Route::post('/becas', [BecaController::class, 'store'])->name('becas.store');
            Route::post('/becas/{beca}/toggle', [BecaController::class, 'toggle'])->name('becas.toggle');
            Route::delete('/becas/{beca}', [BecaController::class, 'destroy'])->name('becas.destroy');

            Route::get('/recibos', [ReciboController::class, 'index'])->name('recibos.index');
            Route::post('/recibos', [ReciboController::class, 'store'])->name('recibos.store');
            Route::post('/recibos/{recibo}/pagar', [ReciboController::class, 'pagar'])->name('recibos.pagar');
            Route::delete('/recibos/{recibo}', [ReciboController::class, 'destroy'])->name('recibos.destroy');
            Route::get('/pagos/{pago}/imprimir', [ReciboController::class, 'imprimirPago'])->name('pagos.imprimir');

            Route::get('/retirados', [ConsultaFinancieraController::class, 'retirados'])->name('retirados');
            Route::get('/consultas', [ConsultaFinancieraController::class, 'consultas'])->name('consultas');
            Route::get('/historico', [ConsultaFinancieraController::class, 'historico'])->name('historico');
        });

        Route::prefix('financiero/egresos')->name('financiero.egresos.')->group(function () {
            Route::get('/configuracion', [CategoriaGastoController::class, 'index'])->name('configuracion');
            Route::post('/categorias', [CategoriaGastoController::class, 'store'])->name('categorias.store');
            Route::delete('/categorias/{categoria}', [CategoriaGastoController::class, 'destroy'])->name('categorias.destroy');

            Route::get('/proveedores', [ProveedorController::class, 'index'])->name('proveedores.index');
            Route::post('/proveedores', [ProveedorController::class, 'store'])->name('proveedores.store');
            Route::post('/proveedores/{proveedor}/toggle', [ProveedorController::class, 'toggle'])->name('proveedores.toggle');
            Route::delete('/proveedores/{proveedor}', [ProveedorController::class, 'destroy'])->name('proveedores.destroy');

            Route::get('/requisiciones', [RequisicionController::class, 'index'])->name('requisiciones.index');
            Route::post('/requisiciones', [RequisicionController::class, 'store'])->name('requisiciones.store');
            Route::put('/requisiciones/{requisicion}', [RequisicionController::class, 'actualizarEstado'])->name('requisiciones.actualizar-estado');
            Route::delete('/requisiciones/{requisicion}', [RequisicionController::class, 'destroy'])->name('requisiciones.destroy');

            Route::get('/ordenes', [OrdenCompraController::class, 'index'])->name('ordenes.index');
            Route::post('/ordenes', [OrdenCompraController::class, 'store'])->name('ordenes.store');
            Route::put('/ordenes/{orden}', [OrdenCompraController::class, 'actualizarEstado'])->name('ordenes.actualizar-estado');
            Route::delete('/ordenes/{orden}', [OrdenCompraController::class, 'destroy'])->name('ordenes.destroy');

            Route::get('/devoluciones', [DevolucionController::class, 'index'])->name('devoluciones.index');
            Route::post('/devoluciones', [DevolucionController::class, 'store'])->name('devoluciones.store');
            Route::delete('/devoluciones/{devolucion}', [DevolucionController::class, 'destroy'])->name('devoluciones.destroy');

            Route::get('/nomina', [NominaController::class, 'index'])->name('nomina.index');
            Route::post('/nomina', [NominaController::class, 'store'])->name('nomina.store');
            Route::post('/nomina/{nomina}/pagar', [NominaController::class, 'marcarPagada'])->name('nomina.pagar');
            Route::delete('/nomina/{nomina}', [NominaController::class, 'destroy'])->name('nomina.destroy');

            Route::get('/caja-menor', [CajaMenorController::class, 'index'])->name('caja-menor.index');
            Route::post('/caja-menor', [CajaMenorController::class, 'store'])->name('caja-menor.store');
            Route::delete('/caja-menor/{movimiento}', [CajaMenorController::class, 'destroy'])->name('caja-menor.destroy');

            Route::get('/presupuesto', [PresupuestoGastoController::class, 'index'])->name('presupuesto');
            Route::post('/presupuesto', [PresupuestoGastoController::class, 'store'])->name('presupuesto.store');
            Route::delete('/presupuesto/{presupuesto}', [PresupuestoGastoController::class, 'destroy'])->name('presupuesto.destroy');

            Route::get('/consultas', [ConsultaEgresoController::class, 'consultas'])->name('consultas');
            Route::get('/historico', [ConsultaEgresoController::class, 'historico'])->name('historico');
        });

        Route::prefix('financiero/contable')->name('financiero.contable.')->group(function () {
            Route::get('/tesoreria', [ContableController::class, 'tesoreria'])->name('tesoreria');
            Route::get('/presupuesto-general', [ContableController::class, 'presupuestoGeneral'])->name('presupuesto-general');
            Route::get('/reportes', [ContableController::class, 'reportesFinancieros'])->name('reportes');
            Route::get('/interfaz-contable', [ContableController::class, 'interfazContable'])->name('interfaz-contable');
            Route::get('/interfaz-contable/csv', [ContableController::class, 'descargarCsv'])->name('interfaz-contable.csv');
        });
    });

    Route::middleware('rol:docente')->prefix('docente')->name('docente.')->group(function () {
        Route::get('/horario', [DocenteHorarioController::class, 'index'])->name('horario');
        Route::get('/perfil', [DocentePerfilController::class, 'index'])->name('perfil');
    });

    Route::middleware('rol:estudiante')->prefix('estudiante')->name('estudiante.')->group(function () {
        Route::get('/horario', [EstudianteAcademicoController::class, 'horario'])->name('horario');
        Route::get('/calificaciones', [EstudianteAcademicoController::class, 'calificaciones'])->name('calificaciones');
        Route::get('/desempenos', [EstudianteAcademicoController::class, 'desempenos'])->name('desempenos');
        Route::get('/recursos', [EstudianteRecursoController::class, 'index'])->name('recursos');
        Route::get('/planeacion', [EstudiantePlaneacionController::class, 'index'])->name('planeacion');
        Route::get('/comportamiento', [EstudianteComportamientoController::class, 'index'])->name('comportamiento');
        Route::get('/permisos', [EstudiantePermisoController::class, 'index'])->name('permisos.index');
        Route::post('/permisos', [EstudiantePermisoController::class, 'store'])->name('permisos.store');
        Route::get('/perfil', [EstudiantePerfilController::class, 'index'])->name('perfil');
    });

    Route::middleware('rol:acudiente')->prefix('acudiente')->name('acudiente.')->group(function () {
        Route::get('/horario', [AcudienteAcademicoController::class, 'horario'])->name('horario');
        Route::get('/calificaciones', [AcudienteAcademicoController::class, 'calificaciones'])->name('calificaciones');
        Route::get('/desempenos', [AcudienteAcademicoController::class, 'desempenos'])->name('desempenos');
        Route::get('/comportamiento', [AcudienteComportamientoController::class, 'index'])->name('comportamiento');
        Route::get('/permisos', [AcudientePermisoController::class, 'index'])->name('permisos.index');
        Route::post('/permisos', [AcudientePermisoController::class, 'store'])->name('permisos.store');
        Route::get('/perfil', [AcudientePerfilController::class, 'index'])->name('perfil');
    });
});
