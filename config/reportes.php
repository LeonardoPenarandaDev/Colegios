<?php

/*
|--------------------------------------------------------------------------
| Lista de reportes (Cuenta → Lista de reportes)
|--------------------------------------------------------------------------
|
| Catálogo de las consultas, listados y documentos imprimibles que ya existen
| en la aplicación, agrupados por categoría. Cada reporte indica:
|
|   roles    → roles que lo ven (deben coincidir con el middleware `rol` de la ruta)
|   permiso  → (opcional) módulo exigido con User::puedeAcceder(), p. ej. financiero
|   formatos → pantalla | imprimible | csv
|
| Al agregar un reporte nuevo aquí, tests/Feature/ReportesTest comprueba
| que cada rol pueda abrir todo lo que se le lista.
*/

$personal = ['directivo', 'administrativo'];
$personalYDocente = ['directivo', 'administrativo', 'docente'];

return [
    'categorias' => [
        'academico' => ['titulo' => 'Académico', 'icono' => '📘'],
        'estudiantes' => ['titulo' => 'Estudiantes, certificados y constancias', 'icono' => '🎓'],
        'listas' => ['titulo' => 'Listas y directorios', 'icono' => '📋'],
        'comportamiento' => ['titulo' => 'Comportamiento y convivencia', 'icono' => '🧭'],
        'financiero' => ['titulo' => 'Financiero', 'icono' => '💰'],
        'personal' => ['titulo' => 'Mis reportes', 'icono' => '👤'],
    ],

    'reportes' => [
        // ── Académico ────────────────────────────────────────────────
        ['categoria' => 'academico', 'titulo' => 'Planillas de calificaciones', 'descripcion' => 'Notas por asignatura y grupo en cada periodo, con observaciones académicas.', 'href' => '/academico/calificaciones/planillas', 'roles' => $personalYDocente, 'formatos' => ['pantalla']],
        ['categoria' => 'academico', 'titulo' => 'Preinforme de boletines', 'descripcion' => 'Vista previa del boletín de cada estudiante antes de generarlo.', 'href' => '/academico/calificaciones/boletines/preinforme', 'roles' => $personalYDocente, 'formatos' => ['pantalla']],
        ['categoria' => 'academico', 'titulo' => 'Boletines de calificaciones', 'descripcion' => 'Genera e imprime los boletines del periodo por grupo o por estudiante.', 'href' => '/academico/calificaciones/boletines/generar', 'roles' => $personal, 'formatos' => ['imprimible']],
        ['categoria' => 'academico', 'titulo' => 'Consolidado de calificaciones', 'descripcion' => 'Sábana de notas por grupo: todas las áreas y periodos en una sola tabla.', 'href' => '/academico/calificaciones/consolidados', 'roles' => $personal, 'formatos' => ['pantalla']],
        ['categoria' => 'academico', 'titulo' => 'Estadísticas de rendimiento', 'descripcion' => 'Promedios, aprobados y reprobados por grupo, área y periodo.', 'href' => '/academico/estadisticas/rendimiento', 'roles' => $personal, 'formatos' => ['pantalla']],
        ['categoria' => 'academico', 'titulo' => 'Gráficas de rendimiento', 'descripcion' => 'Las estadísticas académicas en gráficas comparativas.', 'href' => '/academico/estadisticas/graficas', 'roles' => $personal, 'formatos' => ['pantalla']],
        ['categoria' => 'academico', 'titulo' => 'Rendimiento final', 'descripcion' => 'Aprobados, reprobados y porcentaje de aprobación al cierre del año.', 'href' => '/academico/historico/rendimiento-final', 'roles' => $personal, 'formatos' => ['pantalla']],
        ['categoria' => 'academico', 'titulo' => 'Libro de matrícula', 'descripcion' => 'Registro oficial de los estudiantes matriculados en el año.', 'href' => '/academico/historico/libro-matricula', 'roles' => $personal, 'formatos' => ['pantalla', 'imprimible']],
        ['categoria' => 'academico', 'titulo' => 'Libro de diplomas', 'descripcion' => 'Registro de los diplomas otorgados a los graduados.', 'href' => '/academico/historico/libro-diplomas', 'roles' => $personal, 'formatos' => ['pantalla', 'imprimible']],

        // ── Estudiantes, certificados y constancias ──────────────────
        ['categoria' => 'estudiantes', 'titulo' => 'Listado de estudiantes', 'descripcion' => 'Estudiantes matriculados con su grupo, documento y datos de contacto.', 'href' => '/administrativo/estudiante/listar', 'roles' => $personal, 'formatos' => ['pantalla']],
        ['categoria' => 'estudiantes', 'titulo' => 'Acudientes', 'descripcion' => 'Acudientes registrados y los estudiantes que tienen a cargo.', 'href' => '/administrativo/estudiante/acudientes', 'roles' => $personal, 'formatos' => ['pantalla']],
        ['categoria' => 'estudiantes', 'titulo' => 'Certificado de estudios por estudiante', 'descripcion' => 'Certificado con las calificaciones de un estudiante.', 'href' => '/administrativo/certificado/por-estudiante', 'roles' => $personal, 'formatos' => ['imprimible']],
        ['categoria' => 'estudiantes', 'titulo' => 'Certificados de estudios por grupo', 'descripcion' => 'Certificados de todos los estudiantes de un grupo de una sola vez.', 'href' => '/administrativo/certificado/por-grupo', 'roles' => $personal, 'formatos' => ['imprimible']],
        ['categoria' => 'estudiantes', 'titulo' => 'Certificado de validación', 'descripcion' => 'Certificado para estudiantes que validaron un grado.', 'href' => '/administrativo/certificado/de-validacion', 'roles' => $personal, 'formatos' => ['imprimible']],
        ['categoria' => 'estudiantes', 'titulo' => 'Constancia de estudio', 'descripcion' => 'Constancia de que el estudiante está matriculado.', 'href' => '/administrativo/constancia/estudio', 'roles' => $personal, 'formatos' => ['imprimible']],
        ['categoria' => 'estudiantes', 'titulo' => 'Constancia de desempeño', 'descripcion' => 'Constancia con el desempeño académico del estudiante.', 'href' => '/administrativo/constancia/desempeno', 'roles' => $personal, 'formatos' => ['imprimible']],
        ['categoria' => 'estudiantes', 'titulo' => 'Constancia de servicio social', 'descripcion' => 'Constancia de las horas de servicio social cumplidas.', 'href' => '/administrativo/constancia/servicio-social', 'roles' => $personal, 'formatos' => ['imprimible']],
        ['categoria' => 'estudiantes', 'titulo' => 'Constancia laboral', 'descripcion' => 'Constancia laboral para directivos, administrativos y docentes.', 'href' => '/administrativo/constancia/laboral', 'roles' => $personal, 'formatos' => ['imprimible']],
        ['categoria' => 'estudiantes', 'titulo' => 'Paz y salvo de estudiantes', 'descripcion' => 'Paz y salvo para retiro o fin de año.', 'href' => '/varios/paz-salvo/estudiantes', 'roles' => $personal, 'formatos' => ['imprimible']],
        ['categoria' => 'estudiantes', 'titulo' => 'Paz y salvo del personal', 'descripcion' => 'Paz y salvo de directivos, administrativos y docentes.', 'href' => '/varios/paz-salvo/personal', 'roles' => $personal, 'formatos' => ['imprimible']],
        ['categoria' => 'estudiantes', 'titulo' => 'Diplomas', 'descripcion' => 'Diplomas de los graduados listos para imprimir.', 'href' => '/administrativo/graduados/diploma', 'roles' => $personal, 'formatos' => ['imprimible']],
        ['categoria' => 'estudiantes', 'titulo' => 'Acta de grado', 'descripcion' => 'Acta individual de grado.', 'href' => '/administrativo/graduados/acta', 'roles' => $personal, 'formatos' => ['imprimible']],
        ['categoria' => 'estudiantes', 'titulo' => 'Tarjetas de invitación a grados', 'descripcion' => 'Invitaciones a la ceremonia de grado.', 'href' => '/administrativo/graduados/invitacion', 'roles' => $personal, 'formatos' => ['imprimible']],
        ['categoria' => 'estudiantes', 'titulo' => 'Carnés de estudiantes', 'descripcion' => 'Carnés estudiantiles por grupo o por estudiante.', 'href' => '/varios/carnet/estudiantes', 'roles' => $personal, 'formatos' => ['imprimible']],

        // ── Listas y directorios ─────────────────────────────────────
        ['categoria' => 'listas', 'titulo' => 'Lista de control de asistencia', 'descripcion' => 'Lista del grupo con casillas para tomar asistencia a mano.', 'href' => '/administrativo/listas/control-asistencia', 'roles' => $personal, 'formatos' => ['imprimible']],
        ['categoria' => 'listas', 'titulo' => 'Lista de uso general', 'descripcion' => 'Lista del grupo con columnas en blanco para cualquier uso.', 'href' => '/administrativo/listas/uso-general', 'roles' => $personal, 'formatos' => ['imprimible']],
        ['categoria' => 'listas', 'titulo' => 'Asistencia a capacitación', 'descripcion' => 'Planilla de firmas para capacitaciones del personal.', 'href' => '/administrativo/listas/asistencia-capacitacion', 'roles' => $personal, 'formatos' => ['imprimible']],
        ['categoria' => 'listas', 'titulo' => 'Cumpleañeros', 'descripcion' => 'Estudiantes y personal que cumplen años en el mes.', 'href' => '/administrativo/listas/cumpleaneros', 'roles' => $personal, 'formatos' => ['pantalla']],
        ['categoria' => 'listas', 'titulo' => 'Directorio de docentes', 'descripcion' => 'Docentes con datos de contacto y hoja de vida imprimible.', 'href' => '/administrativo/personal/docentes', 'roles' => $personal, 'formatos' => ['pantalla', 'imprimible']],
        ['categoria' => 'listas', 'titulo' => 'Directorio de administrativos', 'descripcion' => 'Personal administrativo con datos de contacto y hoja de vida.', 'href' => '/administrativo/personal/administrativos', 'roles' => $personal, 'formatos' => ['pantalla', 'imprimible']],
        ['categoria' => 'listas', 'titulo' => 'Directorio de directivos', 'descripcion' => 'Directivos con datos de contacto y hoja de vida.', 'href' => '/administrativo/personal/directivos', 'roles' => $personal, 'formatos' => ['pantalla', 'imprimible']],
        ['categoria' => 'listas', 'titulo' => 'Horarios de clase', 'descripcion' => 'Horario por grupo y por docente.', 'href' => '/academico/asignacion/horarios', 'roles' => $personal, 'formatos' => ['pantalla']],

        // ── Comportamiento y convivencia ─────────────────────────────
        ['categoria' => 'comportamiento', 'titulo' => 'Consolidado de disciplina', 'descripcion' => 'Faltas registradas por estudiante, tipo y fecha.', 'href' => '/comportamiento/disciplina', 'roles' => $personalYDocente, 'formatos' => ['pantalla']],
        ['categoria' => 'comportamiento', 'titulo' => 'Observador del alumno', 'descripcion' => 'Historial de comportamiento de un estudiante.', 'href' => '/comportamiento/disciplina/observador', 'roles' => $personalYDocente, 'formatos' => ['pantalla', 'imprimible']],
        ['categoria' => 'comportamiento', 'titulo' => 'Inasistencias de estudiantes', 'descripcion' => 'Inasistencias por estudiante y grupo, con su justificación.', 'href' => '/comportamiento/inasistencias-estudiantes', 'roles' => $personalYDocente, 'formatos' => ['pantalla']],
        ['categoria' => 'comportamiento', 'titulo' => 'Retardos', 'descripcion' => 'Llegadas tarde registradas por estudiante.', 'href' => '/comportamiento/retardos', 'roles' => $personalYDocente, 'formatos' => ['pantalla']],
        ['categoria' => 'comportamiento', 'titulo' => 'Inasistencias de docentes', 'descripcion' => 'Consolidado de ausencias del personal docente.', 'href' => '/comportamiento/inasistencias-docentes', 'roles' => $personal, 'formatos' => ['pantalla']],
        ['categoria' => 'comportamiento', 'titulo' => 'Citaciones a acudientes', 'descripcion' => 'Citaciones registradas, con formato imprimible para entregar.', 'href' => '/comportamiento/citaciones', 'roles' => $personal, 'formatos' => ['pantalla', 'imprimible']],
        ['categoria' => 'comportamiento', 'titulo' => 'Actas del comité de convivencia', 'descripcion' => 'Actas de reunión del comité, imprimibles.', 'href' => '/comportamiento/actas/comite-convivencia', 'roles' => $personal, 'formatos' => ['pantalla', 'imprimible']],
        ['categoria' => 'comportamiento', 'titulo' => 'Actas de comisión de evaluación', 'descripcion' => 'Actas de la comisión de evaluación y promoción.', 'href' => '/comportamiento/actas/comision-evaluacion', 'roles' => $personal, 'formatos' => ['pantalla', 'imprimible']],
        ['categoria' => 'comportamiento', 'titulo' => 'Sesiones de orientación escolar', 'descripcion' => 'Registro de las sesiones de orientación.', 'href' => '/comportamiento/orientacion/sesiones', 'roles' => $personal, 'formatos' => ['pantalla']],

        // ── Financiero (requiere el permiso del módulo) ──────────────
        ['categoria' => 'financiero', 'titulo' => 'Consultas de ingresos', 'descripcion' => 'Pagos recibidos filtrados por fecha, concepto o estudiante.', 'href' => '/financiero/ingresos/consultas', 'roles' => $personal, 'permiso' => 'financiero', 'formatos' => ['pantalla']],
        ['categoria' => 'financiero', 'titulo' => 'Histórico de ingresos', 'descripcion' => 'Ingresos de años anteriores.', 'href' => '/financiero/ingresos/historico', 'roles' => $personal, 'permiso' => 'financiero', 'formatos' => ['pantalla']],
        ['categoria' => 'financiero', 'titulo' => 'Estudiantes retirados', 'descripcion' => 'Recibos pendientes de pago de los estudiantes retirados.', 'href' => '/financiero/ingresos/retirados', 'roles' => $personal, 'permiso' => 'financiero', 'formatos' => ['pantalla']],
        ['categoria' => 'financiero', 'titulo' => 'Consultas de egresos', 'descripcion' => 'Órdenes, pagos a proveedores y caja menor por fecha.', 'href' => '/financiero/egresos/consultas', 'roles' => $personal, 'permiso' => 'financiero', 'formatos' => ['pantalla']],
        ['categoria' => 'financiero', 'titulo' => 'Histórico de egresos', 'descripcion' => 'Egresos de años anteriores.', 'href' => '/financiero/egresos/historico', 'roles' => $personal, 'permiso' => 'financiero', 'formatos' => ['pantalla']],
        ['categoria' => 'financiero', 'titulo' => 'Reportes financieros', 'descripcion' => 'Ingresos por concepto y egresos por categoría de gasto del año.', 'href' => '/financiero/contable/reportes', 'roles' => $personal, 'permiso' => 'financiero', 'formatos' => ['pantalla']],
        ['categoria' => 'financiero', 'titulo' => 'Interfaz contable', 'descripcion' => 'Movimientos listos para importar al programa de contabilidad.', 'href' => '/financiero/contable/interfaz-contable', 'roles' => $personal, 'permiso' => 'financiero', 'formatos' => ['pantalla', 'csv']],

        // ── Mis reportes (docente, estudiante, acudiente) ────────────
        ['categoria' => 'personal', 'titulo' => 'Mi horario', 'descripcion' => 'Tus clases de la semana por día y hora.', 'href' => '/docente/horario', 'roles' => ['docente'], 'formatos' => ['pantalla']],
        ['categoria' => 'personal', 'titulo' => 'Mi hoja de vida', 'descripcion' => 'Tus datos personales y profesionales registrados.', 'href' => '/docente/perfil', 'roles' => ['docente'], 'formatos' => ['pantalla']],

        ['categoria' => 'personal', 'titulo' => 'Mis calificaciones', 'descripcion' => 'Notas por área y periodo.', 'href' => '/estudiante/calificaciones', 'roles' => ['estudiante'], 'formatos' => ['pantalla']],
        ['categoria' => 'personal', 'titulo' => 'Mis desempeños / DBA', 'descripcion' => 'Desempeños y derechos básicos de aprendizaje de cada área.', 'href' => '/estudiante/desempenos', 'roles' => ['estudiante'], 'formatos' => ['pantalla']],
        ['categoria' => 'personal', 'titulo' => 'Mi comportamiento', 'descripcion' => 'Inasistencias, retardos, disciplina y citaciones.', 'href' => '/estudiante/comportamiento', 'roles' => ['estudiante'], 'formatos' => ['pantalla']],
        ['categoria' => 'personal', 'titulo' => 'Mi horario', 'descripcion' => 'Tus clases de la semana por día y hora.', 'href' => '/estudiante/horario', 'roles' => ['estudiante'], 'formatos' => ['pantalla']],
        ['categoria' => 'personal', 'titulo' => 'Documentos y estado de cuenta', 'descripcion' => 'Tus datos, documentos y lo que está pendiente de pago.', 'href' => '/estudiante/perfil', 'roles' => ['estudiante'], 'formatos' => ['pantalla']],

        ['categoria' => 'personal', 'titulo' => 'Calificaciones de mis hijos', 'descripcion' => 'Notas por área y periodo de cada estudiante a cargo.', 'href' => '/acudiente/calificaciones', 'roles' => ['acudiente'], 'formatos' => ['pantalla']],
        ['categoria' => 'personal', 'titulo' => 'Desempeños / DBA', 'descripcion' => 'Desempeños y derechos básicos de aprendizaje de cada área.', 'href' => '/acudiente/desempenos', 'roles' => ['acudiente'], 'formatos' => ['pantalla']],
        ['categoria' => 'personal', 'titulo' => 'Comportamiento y seguimiento', 'descripcion' => 'Inasistencias, retardos, disciplina, citaciones y seguimiento.', 'href' => '/acudiente/comportamiento', 'roles' => ['acudiente'], 'formatos' => ['pantalla']],
        ['categoria' => 'personal', 'titulo' => 'Horario de clases', 'descripcion' => 'Horario semanal del estudiante.', 'href' => '/acudiente/horario', 'roles' => ['acudiente'], 'formatos' => ['pantalla']],
        ['categoria' => 'personal', 'titulo' => 'Documentos y estado de cuenta', 'descripcion' => 'Datos, documentos y saldo pendiente de cada estudiante a cargo.', 'href' => '/acudiente/perfil', 'roles' => ['acudiente'], 'formatos' => ['pantalla']],
        ['categoria' => 'personal', 'titulo' => 'Carné de mis hijos', 'descripcion' => 'Carné estudiantil de cada estudiante a cargo.', 'href' => '/varios/carnet/estudiantes', 'roles' => ['acudiente'], 'formatos' => ['imprimible']],

        ['categoria' => 'personal', 'titulo' => 'Mi carné digital', 'descripcion' => 'Tu carné institucional con foto.', 'href' => '/varios/carnet/mio', 'roles' => ['directivo', 'administrativo', 'docente', 'estudiante'], 'formatos' => ['imprimible']],
    ],
];
