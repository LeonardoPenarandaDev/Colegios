<?php

// Menú del rol Administrativo/Directivo, mapeado desde plan.md.
// Cada item: 'label' (obligatorio), 'href' (opcional, '#' si aún no existe la pantalla),
// 'children' (opcional, array de items con la misma forma -> genera un flyout anidado).
$administracion = [
    [
        'label' => 'Académico',
        'items' => [
            ['label' => 'Colegio', 'children' => [
                ['label' => 'Datos generales', 'href' => '/academico/colegio/datos-generales'],
                ['label' => 'Sede', 'href' => '/academico/colegio/sedes'],
                ['label' => 'Jornadas', 'href' => '/academico/colegio/jornadas'],
                ['label' => 'Especialidades', 'href' => '/academico/colegio/especialidades'],
                ['label' => 'Grados', 'href' => '/academico/colegio/grados'],
                ['label' => 'Cursos', 'href' => '/academico/colegio/cursos'],
                ['label' => 'Grupos', 'href' => '/academico/colegio/grupos'],
                ['label' => 'Áreas', 'href' => '/academico/colegio/areas'],
            ]],
            ['label' => 'Asignación', 'children' => [
                ['label' => 'Plan de estudios', 'href' => '/academico/asignacion/plan-estudios'],
                ['label' => 'Por docente', 'href' => '/academico/asignacion/asignaciones?vista=docente'],
                ['label' => 'Por curso', 'href' => '/academico/asignacion/asignaciones?vista=curso'],
                ['label' => 'Titulares', 'href' => '/academico/asignacion/titulares'],
                ['label' => 'Jefe de área', 'href' => '/academico/asignacion/jefes-area'],
                ['label' => 'Horario', 'href' => '/academico/asignacion/horarios'],
            ]],
            ['label' => 'Documentos', 'children' => [
                ['label' => 'P.E.I.', 'href' => '/academico/documentos/pei'],
                ['label' => 'S.I.E.E.', 'href' => '/academico/documentos/siee'],
                ['label' => 'Manual de convivencia', 'href' => '/academico/documentos/manual-convivencia'],
                ['label' => 'Planes de área', 'href' => '/academico/documentos/planes-area'],
                ['label' => 'Proyectos', 'href' => '/academico/documentos/proyectos'],
                ['label' => 'Plan de aula', 'href' => '/academico/documentos/plan-aula'],
                ['label' => 'P.I.A.R.', 'href' => '/academico/piar'],
            ]],
            ['label' => 'Recursos', 'children' => [
                ['label' => 'Agenda de compromisos', 'href' => '/academico/recursos/compromisos'],
                ['label' => 'Guías/talleres', 'href' => '/academico/documentos/guias-talleres'],
                ['label' => 'Foros'],
                ['label' => 'Wiki/EVA'],
                ['label' => 'Pruebas online'],
                ['label' => 'Videoconferencia', 'href' => '/academico/recursos/videoconferencias'],
                ['label' => 'Sitios sugeridos', 'href' => '/academico/recursos/sitios-sugeridos'],
            ]],
            ['label' => 'Planeación', 'children' => [
                ['label' => 'Calendario académico', 'href' => '/academico/planeacion/calendario'],
                ['label' => 'Cronograma de actividades', 'href' => '/academico/planeacion/cronograma'],
            ]],
            ['label' => 'Desempeños/DBA', 'children' => [
                ['label' => 'Editar', 'href' => '/academico/desempenos/editar'],
                ['label' => 'Seguimiento', 'href' => '/academico/desempenos/seguimiento'],
            ]],
            ['label' => 'Seguimiento', 'children' => [
                ['label' => 'Registrar', 'href' => '/academico/seguimiento/general'],
                ['label' => 'Faltas académicas', 'href' => '/academico/seguimiento/falta-academica'],
                ['label' => 'Configurar formatos'], ['label' => 'Imprimir formatos'],
            ]],
            ['label' => 'Calificaciones', 'children' => [
                ['label' => 'Habilitar', 'href' => '/academico/calificaciones/periodos'],
                ['label' => 'Consultar planillas', 'href' => '/academico/calificaciones/planillas'],
                ['label' => 'Observaciones académicas', 'href' => '/academico/calificaciones/planillas'],
                ['label' => 'Control'],
                ['label' => 'Extemporáneos'],
                ['label' => 'Calificación mínima', 'href' => '/academico/colegio/datos-generales'],
            ]],
            ['label' => 'Boletines', 'children' => [
                ['label' => 'Preinforme', 'href' => '/academico/calificaciones/boletines/preinforme'],
                ['label' => 'Habilitar', 'href' => '/academico/calificaciones/periodos'],
                ['label' => 'Comportamiento y observaciones', 'href' => '/academico/calificaciones/boletines/observaciones'],
                ['label' => 'Generar boletines', 'href' => '/academico/calificaciones/boletines/generar'],
                ['label' => 'Consolidados', 'href' => '/academico/calificaciones/consolidados'],
            ]],
            ['label' => 'Actas', 'children' => [
                ['label' => 'Comisión de evaluación', 'href' => '/comportamiento/actas/comision-evaluacion'],
                ['label' => 'Compromiso académico', 'href' => '/comportamiento/actas/compromiso-academico'],
                ['label' => 'Nivelación', 'href' => '/comportamiento/actas/nivelacion'],
                ['label' => 'Reuniones varias', 'href' => '/comportamiento/actas/reuniones-varias'],
            ]],
            ['label' => 'Histórico', 'children' => [
                ['label' => 'Libro final', 'href' => '/academico/calificaciones/consolidados'],
                ['label' => 'Consolidado', 'href' => '/academico/calificaciones/consolidados'],
                ['label' => 'Rendimiento final', 'href' => '/academico/historico/rendimiento-final'],
                ['label' => 'Libro de matrícula', 'href' => '/academico/historico/libro-matricula'],
                ['label' => 'Libro de diplomas', 'href' => '/academico/historico/libro-diplomas'],
                ['label' => 'Editar calificaciones', 'href' => '/academico/calificaciones/planillas'],
                ['label' => 'Editar plan de estudios', 'href' => '/academico/asignacion/plan-estudios'],
                ['label' => 'Antes de Webcolegios', 'href' => '/academico/documentos/antes-webcolegios'],
            ]],
            ['label' => 'Estadísticas', 'children' => [
                ['label' => 'Rendimiento', 'href' => '/academico/estadisticas/rendimiento'],
                ['label' => 'Gráficas', 'href' => '/academico/estadisticas/graficas'],
            ]],
            ['label' => 'Estímulos', 'children' => [
                ['label' => 'Cuadro de honor', 'href' => '/academico/estimulos/cuadro-honor'],
                ['label' => 'Mención de honor', 'href' => '/academico/estimulos/mencion-honor'],
            ]],
            ['label' => 'Evaluación institucional', 'children' => [
                ['label' => 'Configurar'], ['label' => 'Diligenciar'], ['label' => 'Consultar resultados'],
            ]],
        ],
    ],
    [
        'label' => 'Administrativo',
        'items' => [
            ['label' => 'Directivos', 'children' => [
                ['label' => 'Hoja de vida', 'href' => '/administrativo/personal/directivos'],
                ['label' => 'Seguimiento', 'href' => '/administrativo/personal/directivos'],
            ]],
            ['label' => 'Administrativos', 'children' => [
                ['label' => 'Hoja de vida', 'href' => '/administrativo/personal/administrativos'],
                ['label' => 'Seguimiento', 'href' => '/administrativo/personal/administrativos'],
            ]],
            ['label' => 'Docentes', 'children' => [
                ['label' => 'Hoja de vida', 'href' => '/administrativo/personal/docentes'],
                ['label' => 'Encuesta'],
                ['label' => 'Seguimiento', 'href' => '/administrativo/personal/docentes'],
                ['label' => 'Restablecer contraseñas', 'href' => '/administrativo/personal/docentes'],
            ]],
            ['label' => 'Estudiante', 'children' => [
                ['label' => 'Matrícula año actual', 'href' => '/administrativo/estudiante/matricula/actual'],
                ['label' => 'Reubicar', 'href' => '/administrativo/estudiante/reubicar'],
                ['label' => 'Listar', 'href' => '/administrativo/estudiante/listar'],
                ['label' => 'Centros de interés', 'href' => '/administrativo/estudiante/centros-interes'],
                ['label' => 'Información general', 'href' => '/administrativo/estudiante/listar'],
                ['label' => 'Claves de acceso', 'href' => '/administrativo/estudiante/claves-acceso'],
                ['label' => 'Control de acceso', 'href' => '/administrativo/estudiante/control-acceso'],
                ['label' => 'Matrícula próximo año', 'href' => '/administrativo/estudiante/matricula/proximo'],
                ['label' => 'Acudientes', 'href' => '/administrativo/estudiante/acudientes'],
            ]],
            ['label' => 'Constancia', 'children' => [
                ['label' => 'De estudio', 'href' => '/administrativo/constancia/estudio'],
                ['label' => 'De desempeño', 'href' => '/administrativo/constancia/desempeno'],
                ['label' => 'De servicio social', 'href' => '/administrativo/constancia/servicio-social'],
                ['label' => 'Laboral', 'href' => '/administrativo/constancia/laboral'],
            ]],
            ['label' => 'Certificado de estudios', 'children' => [
                ['label' => 'Por estudiante', 'href' => '/administrativo/certificado/por-estudiante'],
                ['label' => 'Por grupo', 'href' => '/administrativo/certificado/por-grupo'],
                ['label' => 'De validación', 'href' => '/administrativo/certificado/de-validacion'],
            ]],
            ['label' => 'Graduados', 'children' => [
                ['label' => 'Diploma', 'href' => '/administrativo/graduados/diploma'],
                ['label' => 'Acta de grado', 'href' => '/administrativo/graduados/acta'],
                ['label' => 'Tarjeta de invitación', 'href' => '/administrativo/graduados/invitacion'],
            ]],
            ['label' => 'Listas', 'children' => [
                ['label' => 'Planilla de calificaciones', 'href' => '/administrativo/certificado/por-grupo'],
                ['label' => 'Control de asistencia', 'href' => '/administrativo/listas/control-asistencia'],
                ['label' => 'De uso general', 'href' => '/administrativo/listas/uso-general'],
                ['label' => 'Asistencia a capacitación', 'href' => '/administrativo/listas/asistencia-capacitacion'],
                ['label' => 'Cumpleañeros', 'href' => '/administrativo/listas/cumpleaneros'],
            ]],
            ['label' => 'Estadísticas', 'children' => [
                ['label' => 'Archivo plano'], ['label' => 'Totalizar'], ['label' => 'DANE'],
                ['label' => 'Grupos especiales'], ['label' => 'Clasificación por edades'],
                ['label' => 'Egresados'], ['label' => 'Visitas a la plataforma'],
            ]],
            ['label' => 'Directorios', 'children' => [
                ['label' => 'Administrativos', 'href' => '/administrativo/personal/administrativos'],
                ['label' => 'Docentes', 'href' => '/administrativo/personal/docentes'],
                ['label' => 'Estudiantes', 'href' => '/administrativo/estudiante/listar'],
            ]],
            ['label' => 'Permisos de acceso', 'href' => '/administrativo/permisos-modulo', 'permiso' => 'permisos-modulo'],
            ['label' => 'SIMPADE', 'children' => [
                ['label' => 'Configuración'], ['label' => 'Editar'], ['label' => 'Descargue'],
            ]],
        ],
    ],
    [
        'label' => 'Financiero',
        'permiso' => 'financiero',
        'items' => [
            ['label' => 'Ingresos', 'children' => [
                ['label' => 'Configuración inicial', 'href' => '/financiero/ingresos/configuracion'],
                ['label' => 'Becados', 'href' => '/financiero/ingresos/becados'],
                ['label' => 'Generar recibos', 'href' => '/financiero/ingresos/recibos'],
                ['label' => 'Registrar pagos', 'href' => '/financiero/ingresos/recibos'],
                ['label' => 'Retirados', 'href' => '/financiero/ingresos/retirados'],
                ['label' => 'Consultas', 'href' => '/financiero/ingresos/consultas'],
                ['label' => 'Notificaciones'],
                ['label' => 'Histórico', 'href' => '/financiero/ingresos/historico'],
            ]],
            ['label' => 'Egresos', 'children' => [
                ['label' => 'Configuración inicial', 'href' => '/financiero/egresos/configuracion'],
                ['label' => 'Compras', 'children' => [
                    ['label' => 'Requisición', 'href' => '/financiero/egresos/requisiciones'],
                    ['label' => 'Proveedores', 'href' => '/financiero/egresos/proveedores'],
                    ['label' => 'Orden de compras', 'href' => '/financiero/egresos/ordenes'],
                    ['label' => 'Control', 'href' => '/financiero/egresos/ordenes'],
                    ['label' => 'Devoluciones', 'href' => '/financiero/egresos/devoluciones'],
                ]],
                ['label' => 'Nómina', 'href' => '/financiero/egresos/nomina'],
                ['label' => 'Caja menor', 'href' => '/financiero/egresos/caja-menor'],
                ['label' => 'Presupuesto de gastos', 'href' => '/financiero/egresos/presupuesto'],
                ['label' => 'Consultas', 'href' => '/financiero/egresos/consultas'],
                ['label' => 'Histórico', 'href' => '/financiero/egresos/historico'],
            ]],
            ['label' => 'General / Contable', 'children' => [
                ['label' => 'Tesorería', 'href' => '/financiero/contable/tesoreria'],
                ['label' => 'Presupuesto general', 'href' => '/financiero/contable/presupuesto-general'],
                ['label' => 'Interfaz contable', 'href' => '/financiero/contable/interfaz-contable'],
                ['label' => 'Reportes financieros', 'href' => '/financiero/contable/reportes'],
            ]],
        ],
    ],
    [
        'label' => 'Comportamiento',
        'items' => [
            ['label' => 'Citación del acudiente', 'href' => '/comportamiento/citaciones'],
            ['label' => 'Control de ingreso/salida', 'href' => '/comportamiento/ingreso-salida'],
            ['label' => 'Inasistencia de docentes', 'children' => [
                ['label' => 'Registrar', 'href' => '/comportamiento/inasistencias-docentes'],
                ['label' => 'Consolidado', 'href' => '/comportamiento/inasistencias-docentes'],
            ]],
            ['label' => 'Inasistencia de estudiantes', 'children' => [
                ['label' => 'Registrar', 'href' => '/comportamiento/inasistencias-estudiantes'],
                ['label' => 'Justificación', 'href' => '/comportamiento/inasistencias-estudiantes'],
                ['label' => 'Consolidado', 'href' => '/comportamiento/inasistencias-estudiantes'],
            ]],
            ['label' => 'Retardos', 'href' => '/comportamiento/retardos'],
            ['label' => 'Solicitud de permiso', 'children' => [
                ['label' => 'Directivos', 'href' => '/comportamiento/permisos/Directivo'],
                ['label' => 'Administrativos', 'href' => '/comportamiento/permisos/Administrativo'],
                ['label' => 'Docentes', 'href' => '/comportamiento/permisos/Docente'],
                ['label' => 'Estudiantes', 'href' => '/comportamiento/permisos/Estudiante'],
                ['label' => 'Salida pedagógica', 'href' => '/comportamiento/salidas-pedagogicas'],
            ]],
            ['label' => 'Disciplina', 'children' => [
                ['label' => 'Registrar', 'href' => '/comportamiento/disciplina'],
                ['label' => 'Consolidado', 'href' => '/comportamiento/disciplina'],
                ['label' => 'Listado de faltas', 'href' => '/comportamiento/disciplina'],
                ['label' => 'Medidas pedagógicas', 'href' => '/comportamiento/disciplina'],
                ['label' => 'Formatos'],
                ['label' => 'Observaciones del titular', 'href' => '/comportamiento/disciplina'],
                ['label' => 'Observador del alumno', 'href' => '/comportamiento/disciplina/observador'],
                ['label' => 'Observaciones', 'href' => '/comportamiento/disciplina'],
            ]],
            ['label' => 'Remisiones', 'href' => '/comportamiento/remisiones'],
            ['label' => 'Orientación escolar', 'children' => [
                ['label' => 'Registro de sesiones', 'href' => '/comportamiento/orientacion/sesiones'],
                ['label' => 'Agenda/remisiones atendidas', 'href' => '/comportamiento/orientacion/agenda'],
            ]],
            ['label' => 'Enfermería', 'href' => '/comportamiento/enfermeria'],
            ['label' => 'Organización del aula', 'href' => '/comportamiento/organizacion-aula'],
            ['label' => 'Comité de convivencia', 'href' => '/comportamiento/actas/comite-convivencia'],
            ['label' => 'Diario de campo', 'href' => '/comportamiento/diario-campo'],
        ],
    ],
    [
        'label' => 'S.G.C.',
        'items' => [
            ['label' => 'Caracterización', 'children' => [
                ['label' => 'Directiva', 'href' => '/academico/documentos/caracterizacion-directiva'],
                ['label' => 'Académica', 'href' => '/academico/documentos/caracterizacion-academica'],
                ['label' => 'Administrativa', 'href' => '/academico/documentos/caracterizacion-administrativa'],
                ['label' => 'De la comunidad', 'href' => '/academico/documentos/caracterizacion-comunidad'],
            ]],
            ['label' => 'Manual de calidad', 'children' => [
                ['label' => 'Información institucional', 'href' => '/academico/documentos/manual-info-institucional'],
                ['label' => 'Sistema de gestión de calidad', 'href' => '/academico/documentos/manual-sgc'],
                ['label' => 'Gestión de procesos', 'href' => '/academico/documentos/manual-gestion-procesos'],
                ['label' => 'Desarrollo del sistema', 'href' => '/academico/documentos/manual-desarrollo-sistema'],
                ['label' => 'Responsabilidad de la dirección', 'href' => '/academico/documentos/manual-responsabilidad-direccion'],
                ['label' => 'Gestión de recursos', 'href' => '/academico/documentos/manual-gestion-recursos'],
                ['label' => 'Realización del producto', 'href' => '/academico/documentos/manual-realizacion-producto'],
                ['label' => 'Medición, análisis y mejora', 'href' => '/academico/documentos/manual-medicion-analisis'],
            ]],
            ['label' => 'Información documental', 'children' => [
                ['label' => 'Conservada', 'href' => '/academico/documentos/informacion-conservada'],
                ['label' => 'Mantenida', 'href' => '/academico/documentos/informacion-mantenida'],
            ]],
            ['label' => 'Matriz', 'children' => [
                ['label' => 'De comunicación', 'href' => '/academico/documentos/matriz-comunicacion'],
                ['label' => 'De partes interesadas', 'href' => '/academico/documentos/matriz-partes-interesadas'],
                ['label' => 'De planificación de objetivos', 'href' => '/academico/documentos/matriz-planificacion-objetivos'],
            ]],
            ['label' => 'Auditoría', 'children' => [
                ['label' => 'Acta de apertura/cierre', 'href' => '/comportamiento/actas/auditoria'],
                ['label' => 'Programa de auditoría', 'href' => '/academico/documentos/auditoria-programa'],
                ['label' => 'Plan de auditoría', 'href' => '/academico/documentos/auditoria-plan'],
                ['label' => 'Lista de verificación', 'href' => '/academico/documentos/auditoria-lista-verificacion'],
                ['label' => 'Informe de auditoría', 'href' => '/academico/documentos/auditoria-informe'],
                ['label' => 'Evaluación de auditores', 'href' => '/academico/documentos/auditoria-evaluacion-auditores'],
                ['label' => 'Evaluación auditoría interna', 'href' => '/academico/documentos/auditoria-evaluacion-interna'],
            ]],
            ['label' => 'Encuestas'],
            ['label' => 'Buzón de sugerencias', 'href' => '/sgc/sugerencias'],
            ['label' => 'Riesgo / oportunidad', 'children' => [
                ['label' => 'Contexto estratégico', 'href' => '/academico/documentos/riesgo-contexto-estrategico'],
                ['label' => 'Mapa de riesgo y oportunidad', 'href' => '/sgc/riesgos'],
            ]],
            ['label' => 'Formación / capacitación', 'children' => [
                ['label' => 'Encuesta de necesidades'],
                ['label' => 'Programa', 'href' => '/academico/documentos/formacion-programa'],
                ['label' => 'Lista de asistencia', 'href' => '/administrativo/listas/asistencia-capacitacion'],
                ['label' => 'Evaluación'],
                ['label' => 'Verificación', 'href' => '/academico/documentos/formacion-verificacion'],
            ]],
            ['label' => 'Acciones', 'href' => '/sgc/acciones'],
            ['label' => 'Formatos varios', 'href' => '/academico/documentos/formatos-varios'],
        ],
    ],
    [
        'label' => 'Varios',
        'items' => [
            ['label' => 'Elección del personero', 'href' => '/varios/elecciones/personero'],
            ['label' => 'Elección del contralor', 'href' => '/varios/elecciones/contralor'],
            ['label' => 'Elección representante docente', 'href' => '/varios/elecciones/representante-docente'],
            ['label' => 'Elección representante estudiante', 'href' => '/varios/elecciones/representante-estudiante'],
            ['label' => 'Consejo directivo', 'href' => '/comportamiento/actas/consejo-directivo'],
            ['label' => 'Consejo académico', 'href' => '/comportamiento/actas/consejo-academico'],
            ['label' => 'Comité de alimentación escolar', 'href' => '/comportamiento/actas/comite-alimentacion'],
            ['label' => 'Web institucional', 'children' => [
                ['label' => 'Galería de fotos', 'href' => '/academico/documentos/web-galeria-fotos'],
                ['label' => 'Mensaje de la página principal', 'href' => '/varios/mensaje-principal'],
                ['label' => 'Imágenes de la página principal', 'href' => '/academico/documentos/web-imagenes-principal'],
                ['label' => 'Circulares', 'href' => '/academico/documentos/web-circulares'],
                ['label' => 'Normatividad', 'href' => '/academico/documentos/web-normatividad'],
                ['label' => 'Licitaciones e informes', 'href' => '/academico/documentos/web-licitaciones-informes'],
                ['label' => 'Planeación', 'href' => '/academico/documentos/web-planeacion'],
                ['label' => 'Presupuesto', 'href' => '/academico/documentos/web-presupuesto'],
            ]],
            ['label' => 'Carnet', 'children' => [
                ['label' => 'Mi carnet digital', 'href' => '/varios/carnet/mio'],
                ['label' => 'Directivos/administrativos', 'href' => '/varios/carnet/personal'],
                ['label' => 'Docentes', 'href' => '/varios/carnet/docentes'],
                ['label' => 'Estudiantes', 'href' => '/varios/carnet/estudiantes'],
            ]],
            ['label' => 'Paz y salvo institucional', 'children' => [
                ['label' => 'Direc/adminis/docentes', 'href' => '/varios/paz-salvo/personal'],
                ['label' => 'Estudiantes', 'href' => '/varios/paz-salvo/estudiantes'],
            ]],
            ['label' => 'Recepción'],
            ['label' => 'Mensajes de texto'],
            ['label' => 'Notificaciones push'],
            ['label' => 'Correos institucionales'],
        ],
    ],
];

// Menú del rol Docente. Ver docente.md para el borrador completo y las decisiones de alcance.
$docente = [
    [
        'label' => 'Mi horario',
        'items' => [
            ['label' => 'Ver mi horario', 'href' => '/docente/horario'],
        ],
    ],
    [
        'label' => 'Planeación',
        'items' => [
            ['label' => 'Plan de aula', 'href' => '/academico/documentos/plan-aula'],
            ['label' => 'Guías/talleres', 'href' => '/academico/documentos/guias-talleres'],
            ['label' => 'Calendario académico', 'href' => '/academico/planeacion/calendario'],
            ['label' => 'Cronograma de actividades', 'href' => '/academico/planeacion/cronograma'],
            ['label' => 'Agenda de compromisos', 'href' => '/academico/recursos/compromisos'],
        ],
    ],
    [
        'label' => 'Calificaciones',
        'items' => [
            ['label' => 'Consultar/registrar planillas', 'href' => '/academico/calificaciones/planillas'],
            ['label' => 'Observaciones académicas', 'href' => '/academico/calificaciones/planillas'],
            ['label' => 'Ver boletines', 'href' => '/academico/calificaciones/boletines/preinforme'],
            ['label' => 'Observaciones del boletín (director de grupo)', 'href' => '/academico/calificaciones/boletines/observaciones'],
        ],
    ],
    [
        'label' => 'Seguimiento',
        'items' => [
            ['label' => 'Desempeños/DBA', 'href' => '/academico/desempenos/editar'],
            ['label' => 'Seguimiento académico', 'href' => '/academico/seguimiento/general'],
            ['label' => 'Faltas académicas', 'href' => '/academico/seguimiento/falta-academica'],
            ['label' => 'Diario de campo', 'href' => '/comportamiento/diario-campo'],
        ],
    ],
    [
        'label' => 'Comportamiento',
        'items' => [
            ['label' => 'Inasistencia de estudiantes', 'href' => '/comportamiento/inasistencias-estudiantes'],
            ['label' => 'Retardos', 'href' => '/comportamiento/retardos'],
            ['label' => 'Disciplina', 'href' => '/comportamiento/disciplina'],
            ['label' => 'Remisiones', 'href' => '/comportamiento/remisiones'],
            ['label' => 'Solicitud de permiso', 'href' => '/comportamiento/permisos/Docente'],
            ['label' => 'Organización del aula', 'href' => '/comportamiento/organizacion-aula'],
        ],
    ],
    [
        'label' => 'Recursos',
        'items' => [
            ['label' => 'Videoconferencia', 'href' => '/academico/recursos/videoconferencias'],
            ['label' => 'Sitios sugeridos', 'href' => '/academico/recursos/sitios-sugeridos'],
        ],
    ],
    [
        'label' => 'Mi información',
        'items' => [
            ['label' => 'Mi hoja de vida', 'href' => '/docente/perfil'],
            ['label' => 'Mi carnet digital', 'href' => '/varios/carnet/mio'],
        ],
    ],
];

// Menú del rol Estudiante. Ver estudiante.md para el borrador completo y las decisiones de alcance.
$estudiante = [
    [
        'label' => 'Mi información académica',
        'items' => [
            ['label' => 'Mi horario', 'href' => '/estudiante/horario'],
            ['label' => 'Mis calificaciones', 'href' => '/estudiante/calificaciones'],
            ['label' => 'Mis desempeños/DBA', 'href' => '/estudiante/desempenos'],
        ],
    ],
    [
        'label' => 'Recursos y planeación',
        'items' => [
            ['label' => 'Recursos (guías, videoconferencias, sitios)', 'href' => '/estudiante/recursos'],
            ['label' => 'Calendario, cronograma y compromisos', 'href' => '/estudiante/planeacion'],
        ],
    ],
    [
        'label' => 'Mi comportamiento',
        'items' => [
            ['label' => 'Inasistencias, retardos, disciplina y citaciones', 'href' => '/estudiante/comportamiento'],
            ['label' => 'Solicitud de permiso', 'href' => '/estudiante/permisos'],
        ],
    ],
    [
        'label' => 'Mi cuenta y documentos',
        'items' => [
            ['label' => 'Mi cuenta y documentos', 'href' => '/estudiante/perfil'],
        ],
    ],
];

// Menú del rol Acudiente. Ver acudiente.md para el borrador completo y las decisiones de alcance.
$acudiente = [
    [
        'label' => 'Información académica',
        'items' => [
            ['label' => 'Horario', 'href' => '/acudiente/horario'],
            ['label' => 'Calificaciones', 'href' => '/acudiente/calificaciones'],
            ['label' => 'Desempeños/DBA', 'href' => '/acudiente/desempenos'],
        ],
    ],
    [
        'label' => 'Comportamiento y seguimiento',
        'items' => [
            ['label' => 'Inasistencias, retardos, disciplina, citaciones y seguimiento', 'href' => '/acudiente/comportamiento'],
            ['label' => 'Solicitud de permiso', 'href' => '/acudiente/permisos'],
        ],
    ],
    [
        'label' => 'Documentos y estado de cuenta',
        'items' => [
            ['label' => 'Documentos y estado de cuenta', 'href' => '/acudiente/perfil'],
        ],
    ],
];

return [
    'directivo' => $administracion,
    'administrativo' => $administracion,
    'docente' => $docente,
    'acudiente' => $acudiente,
    'estudiante' => $estudiante,

    // Menú de cuenta, común a todos los roles (se muestra en el dropdown del avatar).
    'account' => [
        ['label' => 'Buzón de mensajes', 'href' => '/cuenta/buzon-mensajes'],
        ['label' => 'Cambiar clave', 'href' => '/cuenta/clave'],
        ['label' => 'Cambiar foto', 'href' => '/cuenta/foto'],
        ['label' => 'Lista de reportes', 'href' => '/cuenta/reportes'],
        ['label' => 'Lista de videotutoriales', 'href' => '/cuenta/videotutoriales'],
        ['label' => 'Manual del usuario', 'href' => '/cuenta/manual-usuario'],
        ['label' => 'Sesiones de capacitación', 'href' => '/cuenta/capacitaciones'],
        ['label' => 'Contáctenos', 'href' => '/cuenta/contactenos'],
        ['label' => 'Términos y condiciones', 'href' => '/cuenta/terminos'],
        ['label' => 'Estado de cuenta', 'href' => '/cuenta/estado-cuenta'],
    ],
];
