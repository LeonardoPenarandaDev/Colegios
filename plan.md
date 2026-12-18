# Estructura de la aplicación — Sistema de Gestión Educativa

> Documento vivo para ir mapeando módulos, funcionalidades y mejoras a medida que avanzamos.
> Referencia original: sistema tipo WebColegios (colegio "Paz sin Fronteras").

**Leyenda de estado:** `[ ]` pendiente de definir · `[x]` definido/documentado · `[~]` en desarrollo · `[✓]` completado

---

## Roles de usuario

Confirmados desde el selector "Tipo de usuario" del login de referencia:

- [ ] Directivo
- [~] Administrativo — menú completo mapeado (ver sección "Rol: Administrador/Directivo", pendiente confirmar qué ve cada uno)
- [ ] Docente
- [ ] Estudiante
- [ ] Acudiente

> Nota: cada rol tiene su propio árbol de menús/permisos. Todo lo capturado hasta ahora (menús Académico, Administrativo, Comportamiento, S.G.C., Varios) probablemente se reparte entre **Directivo** (acceso total) y **Administrativo** (subconjunto operativo) — falta confirmar el corte exacto entre ambos. El layout general, el login y el menú Cuenta son comunes a todos los roles, aunque su contenido puede variar según quién esté logueado. Financiero se maneja como módulo aparte, independiente de los roles.

---

## Común a todos los roles

### Login

> Diseño propio (no replica el look de WebColegios): card centrada tipo glassmorphism sobre fondo oscuro con blobs de color, en vez del panel dividido azul de la referencia.

- [✓] Logo/branding del sistema (placeholder "CE" + nombre) — falta poder configurar el logo real del colegio
- [✓] Ticker de avisos institucionales rotativo (reemplaza el carrusel de banners de imágenes de la referencia)
- [✓] Formulario: usuario, contraseña (con mostrar/ocultar) — sin selector de tipo de usuario; se quitó el selector de rol ("Tipo de usuario") que existía antes: el sistema ahora identifica el rol automáticamente a partir de la cuenta (`username` es único en toda la tabla `users` sin importar el rol), en vez de pedirle al usuario que lo elija
- [✓] Recuperar contraseña: flujo completo (solicitar enlace por correo → restablecer → redirige al login) usando el broker de contraseñas de Laravel
- [~] Dock inferior de accesos rápidos (estadísticas/mensajes/ayuda) — solo visual, sin funcionalidad real todavía (esos módulos no existen aún)
- [ ] Botón "Instalar App" (PWA)
- [ ] Frase/cita institucional en pie del panel de login
- [ ] Logo real del colegio configurable (hoy es un placeholder fijo)

### Layout general

> Menú de navegación implementado como mega-menú de hasta 4 niveles (`config/menus.php`, componentes recursivos `<x-top-menu>`/`<x-menu-item>` con `<details>`, sin JS de librería). Solo Directivo/Administrativo tienen menú cargado; Docente/Estudiante/Acudiente muestran el layout sin barra de navegación hasta que se mapeen sus menús.

- [✓] Header institucional — logo y nombre reales del colegio (`ColegioDato::actual()`, inyectado a `layouts.app` vía un View Composer en `AppServiceProvider`), año lectivo desde `anio_lectivo_actual` (antes usaba el reloj del servidor), y todo el bloque es un enlace al dashboard (antes había que borrar la URL a mano para volver)
- [✓] Barra de navegación principal con menús desplegables (Académico, Administrativo, Financiero, Comportamiento, S.G.C., Varios)
- [✓] Menú móvil/tablet (&lt;1024px) — antes la barra de navegación completa se ocultaba por debajo de `lg:` sin ningún reemplazo, dejando al usuario sin forma de navegar en el celular. Se agregó un botón de hamburguesa con un panel desplegable en acordeón (`x-mobile-menu-item`, posicionamiento estático apilado en vez del flyout absoluto de escritorio) que reutiliza la misma `config/menus.php` y el mismo filtrado por permiso
- [✓] Ícono de notificaciones (campana) — muestra los mensajes sin leer (contador + últimos 5); aún no incluye otros tipos de notificación
- [✓] Botonera flotante lateral derecha (estadísticas, mensajes, otro) — solo visual, sin funcionalidad real
- [✓] Botón flotante de WhatsApp — falta configurar el número real
- [✓] **Modo claro / oscuro** (2026-12-18) — botón ☀️/🌙 en el header y en las pantallas de ingreso (`x-tema-toggle`). Sin elección, sigue el tema del sistema operativo; la elección se guarda en `localStorage('tema')`. Implementado sin tocar las vistas: `resources/css/tema-oscuro.css` reasigna las variables de la paleta de Tailwind bajo `html.dark` (grises con escala propia, acentos invertidos, degradados intensos conservan su color), y `partials/tema` aplica la clase en el `<head>` antes de pintar. Solo en pantalla: los layouts imprimibles y la impresión siempre quedan en claro. Para ajustes puntuales existe la variante `dark:`. Recuperar/restablecer contraseña se pasaron al mismo diseño claro del login (partials `auth.partials.fondo`/`identidad`)
- [✓] Footer — correo, teléfono y sitio web reales del colegio (antes eran datos de ejemplo fijos); redes sociales (Facebook/Instagram) siguen sin URL real configurable
- [✓] Vista "Inicio" / Dashboard con:
  - [✓] Tarjeta "Perfil de usuario" (iniciales, nombre, rol, código QR de acceso generado con el username)
  - [✓] Tarjeta "Novedades y recursos" (carrusel de avisos) — antes eran 3 avisos fijos escritos en el Blade; ahora es un modelo real `Aviso` (título, mensaje, color, orden, activo)
  - [✓] Accesos rápidos — antes eran 3 enlaces fijos con `href="#"`; ahora es un modelo real `AccesoRapido` (ícono, etiqueta, href, orden, activo), enlazados a pantallas reales (Calendario académico, Circulares, Buzón de mensajes)
  - [✓] **Modo edición del dashboard** — botón "Activar modo edición" (`?editar=1`), visible solo para Directivo/Administrativo (`User::puedeEditarDashboard()`, gate real en cada controlador, no solo UI oculta). En modo edición, Avisos y Accesos rápidos se muestran como formularios inline (editar/eliminar cada uno + agregar nuevo); fuera de modo edición se ven igual que antes (carrusel / lista de enlaces). "Resumen de actividad" queda fuera del modo edición a propósito, ya que está pensado para mostrar datos reales de agenda/mensajería una vez existan, no texto editado a mano
  - [✓] **Banner informativo** (imagen, no texto) — modelo singleton `BannerInformativo` (imagen subida por un diseñador, enlace opcional al hacer clic, texto alternativo para accesibilidad, activo/inactivo). Se ve en el dashboard para cualquier rol mientras esté activo; se edita/sube/reemplaza/elimina desde el mismo modo edición (solo Directivo/Administrativo)
  - [✓] Tarjeta "Resumen de actividad" (agenda próxima, mensajes recientes, año lectivo) — "Mensajes recientes" ya muestra los últimos mensajes reales; "Próxima agenda" sigue vacía
- [✓] Menú "Cuenta" implementado como dropdown del avatar (en vez de ítem de la barra principal), incluye cerrar sesión funcional

### Menú: Cuenta

> Vive como dropdown del avatar en el header (ver "Layout general"), no como pestaña de la barra principal.

- [✓] Cambiar clave — funcional: valida la contraseña actual, actualiza y permite volver a iniciar sesión con la nueva
- [✓] Cambiar foto — funcional: sube la imagen a `storage/app/public/avatars`, se ve en el header y en la tarjeta de perfil del dashboard
- [✓] Buzón de mensajes (2026-12-18) — mensajería interna real: Recibidos / Enviados / Redactar / ver conversación y responder, adjunto opcional (disco privado, descarga con verificación de permiso), eliminar (solo para quien elimina), marcar como no leído, búsqueda. Modelos `Mensaje` (con `hilo_id` para conversaciones) y `MensajeDestinatario` (leído/eliminado por destinatario). Reglas de a quién se puede escribir en `App\Services\DestinatariosMensajes`, validadas en el servidor: Directivo/Administrativo → cualquiera + envíos masivos (todos los docentes, todo el personal, estudiantes o acudientes de un grupo); Docente → personal + estudiantes/acudientes de sus grupos (+ masivo a sus grupos); Estudiante → sus docentes, su director de grupo y directivos/administrativos; Acudiente → docentes/directores de los grupos de sus hijos y directivos/administrativos. Estudiantes y acudientes no se escriben entre sí. Las respuestas van solo al remitente (en un masivo, nadie ve las respuestas de los demás) y los destinatarios no ven a los otros destinatarios (copia oculta). La campana del header muestra los no leídos con contador, el botón flotante ✉️ abre el buzón y el dashboard lista los mensajes recientes. Tests: `tests/Feature/MensajeriaTest.php`. **Pendiente**: aviso por correo/SMS de mensajes nuevos (requiere proveedor externo)
- [✓] Lista de reportes (2026-12-18) — `/cuenta/reportes`: catálogo en `config/reportes.php` de las consultas, listados y documentos imprimibles que ya existen (Académico, Estudiantes/certificados/constancias, Listas y directorios, Comportamiento, Financiero y "Mis reportes" para docente/estudiante/acudiente), cada uno con roles, permiso de módulo opcional (Financiero) y formatos (en pantalla / imprimible / CSV). `Account\ReporteController` filtra por rol y `puedeAcceder`; la vista agrupa en tarjetas con buscador (ignora tildes) y filtro por formato. Directivo ve 49, administrativo sin Financiero 42, docente 9, estudiante 6, acudiente 6. `tests/Feature/ReportesTest.php` verifica que cada enlace del catálogo apunte a una ruta real (no "Próximamente") cuyo middleware `rol` deje entrar a los roles listados, y que Financiero exija el permiso. Al agregar un reporte nuevo basta con sumarlo al config
- [~] Lista de videotutoriales — página "Próximamente"
- [~] Manual del usuario — página "Próximamente"
- [~] Sesiones de capacitación — página "Próximamente"
- [~] Contáctenos — página "Próximamente"
- [~] Términos y condiciones — página "Próximamente"
- [~] Estado de cuenta — página "Próximamente" (depende del módulo Financiero)

---

## Rol: Administrativo / Directivo

> Menús y submenús mapeados desde la referencia de WebColegios. Falta confirmar qué parte ve solo Directivo vs. solo Administrativo (probablemente Directivo ve todo esto + aprobaciones/indicadores exclusivos).

### Menú: Académico

- [✓] Colegio — CRUD funcional completo (primera parte real de Académico, base de la que depende el resto)
  - [✓] Datos generales (formulario singleton: nombre, resolución, dirección, teléfono, correo, sitio web, año lectivo, logo)
  - [✓] Sede (CRUD: nombre, dirección, teléfono, sede principal)
  - [✓] Jornadas (CRUD: nombre, hora inicio/fin)
  - [✓] Especialidades (CRUD simple)
  - [✓] Grados (CRUD: nombre, nivel, orden)
  - [✓] Cursos = oferta de un grado en una sede/jornada para un año lectivo (CRUD con validación de combinación única)
  - [✓] Grupos = sección concreta dentro de un curso, ej. 601/602 (CRUD con docente director opcional y validación de nombre único por curso)
  - [✓] Áreas (CRUD simple)
- [✓] Asignación — CRUD funcional completo
  - [✓] Plan de estudios (horas/semana por grado+área, con validación de combinación única)
  - [✓] Por docente / Por curso (misma pantalla de asignaciones docente↔área↔grupo, con pestañas para agrupar por una u otra)
  - [✓] Titulares (asignar docente director por grupo — reutiliza `Grupo.director_id` ya creado en Colegio)
  - [✓] Jefe de área (asignar docente jefe por área — nuevo campo `Area.jefe_id`)
  - [✓] Horario (día/hora por asignación, con validación de choque de horario para el mismo grupo o el mismo docente)
- [✓] Documentos — repositorio genérico (subir/ver/eliminar archivo + título + descripción), un modelo `Documento` con categoría
  - [✓] P.E.I.
  - [✓] S.I.E.E.
  - [✓] Manual de convivencia
  - [✓] Planes de área (vinculado a un Área)
  - [✓] Proyectos
  - [✓] Plan de aula (vinculado a una Asignación docente↔área↔grupo)
  - [✓] P.I.A.R. — nuevo modelo `Piar` (estudiante, diagnóstico, ajustes razonables, responsable, fecha, documento adjunto opcional); desbloqueado ahora que existe el módulo Estudiante
- [✓] Recursos
  - [✓] Agenda de compromisos (título, descripción, fecha, responsable, grupo, estado Pendiente/Cumplido)
  - [✓] Guías/talleres (reutiliza el repositorio de Documentos, vinculado a una Asignación)
  - [ ] Foros — "próximamente"; es un sistema de discusión con hilos/respuestas, feature grande aparte
  - [ ] Wiki/EVA — "próximamente"; equivale a un mini-LMS completo, feature grande aparte
  - [ ] Pruebas online — "próximamente"; motor de cuestionarios (preguntas, opciones, calificación), feature grande aparte
  - [✓] Videoconferencia (título, fecha/hora, enlace, asignación opcional)
  - [✓] Sitios sugeridos (título, URL, descripción, área opcional)
- [✓] Planeación — un modelo `EventoAcademico` con categoría, mismo patrón que Documentos
  - [✓] Calendario académico (título, descripción, fecha inicio/fin, responsable)
  - [✓] Cronograma de actividades (misma estructura, categoría separada)
- [✓] Desempeños/DBA — nuevo modelo `Desempeno` (área + grado + período + nivel + descripción)
  - [✓] Editar (CRUD del banco de desempeños/D.B.A.)
  - [✓] Seguimiento (tabla de cobertura: cuántos desempeños hay registrados por área × grado en el año lectivo actual)
- [✓] Seguimiento — nuevo modelo `SeguimientoAcademico` (estudiante, tipo, fecha, descripción), un controlador genérico por tipo igual al patrón de Permisos
  - [✓] Registrar (tipo "General")
  - [✓] Faltas académicas (mismo modelo, tipo "Falta académica")
  - [ ] Configurar formatos — 🚧 Próximamente (sin especificación clara, igual que Comportamiento &gt; Disciplina &gt; Formatos)
  - [ ] Imprimir formatos — 🚧 Próximamente (misma razón)
- [✓] Calificaciones — se agregó el concepto de `Periodo` (académico, por año lectivo) que no existía; base de la que dependerán Boletines/Estímulos/Estadísticas/Histórico
  - [✓] Habilitar (crear períodos y activar/desactivar si aceptan registro de notas)
  - [✓] Consultar planillas (seleccionar asignación + período, ver/registrar notas de todos los matriculados, resalta en rojo las notas bajo la mínima)
  - [✓] Observaciones académicas (mismo formulario de planillas, campo de observación por estudiante)
  - [ ] Control — "próximamente" (auditoría de quién registró qué, sin especificación clara aún)
  - [ ] Extemporáneos — "próximamente" (registro de notas fuera de plazo, sin especificación clara aún)
  - [✓] Calificación mínima (campo `nota_minima_aprobacion` en Datos generales del colegio, escala 0.0–5.0)
- [✓] Boletines — tabla estudiante × área con promedio, calculada en vivo desde Calificaciones
  - [✓] Preinforme (vista libre, sin restricción, para revisar antes de oficializar)
  - [✓] Habilitar (segundo interruptor en la pantalla de períodos, junto al de notas: "boletines habilitados" por período)
  - [✓] Generar boletines (2026-12-18) — PDF real con dompdf (`barryvdh/laravel-dompdf`), **un PDF por grupo y período** (un boletín por estudiante activo, por apellido) o uno individual. Bloqueado hasta que el período tenga boletines habilitados. La pantalla muestra antes de generar: notas faltantes por área/docente, áreas sin desempeños en el catálogo y cuántos estudiantes tienen comportamiento/observación. Datos en `App\Support\GeneradorBoletin`: notas P1…Pn hasta el período elegido (los siguientes vacíos), acumulado = promedio simple de los períodos con nota (en el último período del año se llama Definitiva + columna "Desempeño final" + resultado del año), nivel con `App\Support\EscalaValoracion` (Decreto 1290: Superior ≥4.6, Alto ≥4.0, Básico ≥ nota mínima, Bajo), desempeños del catálogo por área+grado+período+nivel obtenido, I.H. del plan de estudios, observación de la calificación, asistencia/retardos/anotaciones solo dentro de `fecha_inicio`–`fecha_fin` del período (sin fechas → no se muestra asistencia), puesto y promedios contra todo el grupo. Disciplina sale solo como conteo por tipo de falta (el detalle queda en el observador). Docente: solo PDF individual de grupos donde tiene asignación. Modelo de referencia: `boletin-modelo-periodo.pdf` en la raíz
  - [✓] Comportamiento y observaciones (2026-12-18) — tabla nueva `boletin_observaciones` (matrícula × período: nota de comportamiento 0–5 + observación del director de grupo). La registran Directivo/Administrativo o el docente que es director (`grupos.director_id`) de ese grupo; vaciar ambos campos borra el registro
  - [ ] Firmas escaneadas de titular/rector en el PDF — pendiente; hoy salen líneas de firma en blanco
  - Nota: el sello de hora del PDF se muestra en hora de Bogotá, pero `config/app.php` sigue en UTC para toda la app
  - **Bloqueado por completo para Estudiante/Acudiente** (decisión del usuario, 2026-09-07): las 4 acciones de `BoletinController` (preinforme, generar, imprimir individual, consolidados) devuelven 403 para esos dos roles — su única forma de ver notas es la pantalla propia de solo consulta (`/estudiante/calificaciones`, `/acudiente/calificaciones`), sin el formato de documento oficial
  - [✓] Consolidados (promedio por área a través de todos los períodos del año lectivo de un grupo)
- [✓] Actas — reutiliza el modelo genérico `Acta` (4 categorías nuevas)
  - **2026-09-07**: todas las categorías de Acta (comité de convivencia, auditoría, consejo directivo,
    consejo académico, comité de alimentación, comisión de evaluación, compromiso académico, nivelación,
    reuniones varias) ahora tienen botón "🖨 Imprimir / PDF" (`comportamiento.actas.imprimir`), vista nueva
    `comportamiento/acta-imprimir.blade.php` sobre `layouts.imprimible` (mismo patrón sin librería de PDF —
    "Guardar como PDF" del navegador): membrete completo del colegio, título/categoría/fecha, tabla de
    asistentes con una línea de firma por cada uno (el campo "Asistentes" ahora se captura un nombre por
    línea para generarlas), desarrollo y compromisos. Probado con Playwright: 3 asistentes → 3 líneas de firma.
  - [✓] Comisión de evaluación
  - [✓] Compromiso académico
  - [✓] Nivelación
  - [✓] Reuniones varias
- [✓] Histórico
  - [✓] Libro final — reutiliza la pantalla de Boletines &gt; Consolidados (ya soporta seleccionar cualquier año lectivo histórico)
  - [✓] Consolidado — misma pantalla que Libro final
  - [✓] Rendimiento final — nuevo `HistoricoController@rendimientoFinal`, igual a Estadísticas &gt; Rendimiento pero agregado sobre todos los períodos de un año lectivo completo
  - [✓] Libro de matrícula — nuevo, listado imprimible de matrículas por grupo + año lectivo (nombre, documento, fecha, estado)
  - [✓] Libro de diplomas — nuevo, registro imprimible de todos los graduados históricos (todas las promociones)
  - [✓] Editar calificaciones — reutiliza Calificaciones &gt; Consultar planillas (ya permite elegir cualquier período, incluidos los de años anteriores; un período cerrado debe reabrirse en Habilitar antes de editar)
  - [✓] Editar plan de estudios — reutiliza Asignación &gt; Plan de estudios (no está segmentado por año lectivo)
  - [✓] Antes de Webcolegios — nueva categoría de `DocumentoController` para archivar registros previos a este sistema
- [✓] Estadísticas (calculado en vivo desde Calificaciones, misma lógica de reporte que Boletines vía `App\Support\ReporteNotas`)
  - [✓] Rendimiento (tarjetas resumen + tabla por área: promedio, aprobados/reprobados, % aprobación)
  - [✓] Gráficas (barras de promedio y de aprobación por área, con la paleta validada del skill de dataviz para aprobados/reprobados)
- [✓] Estímulos
  - [✓] Cuadro de honor (los 3 mejores promedios del grupo en el período)
  - [✓] Mención de honor (todos los que superan 4.5, umbral configurable en código)
- [ ] Evaluación institucional — 🚧 Próximamente (motor de encuestas/formularios, misma familia grande que Encuestas de S.G.C. y Pruebas online de Recursos)
  - [ ] Configurar
  - [ ] Diligenciar
  - [ ] Consultar resultados

### Menú: Administrativo

- [✓] Permisos de acceso — nuevo, no viene de las capturas originales. Sistema general de permisos por
      módulo: tabla `permisos_modulo` (usuario + módulo + quién lo otorgó), pensado para poder agregar más
      módulos a futuro además de `financiero` (el único que existe hoy). Solo Directivo puede otorgar/revocar
      (gate real en el controlador, no solo ocultar el menú); un Administrativo sin el permiso ni ve el menú
      Financiero ni puede acceder por URL directa (probado: devuelve 403). Directivo siempre tiene acceso
      completo a todo módulo sin necesidad de que se le otorgue nada (`User::puedeAcceder()` lo bypassa por
      rol). Reemplaza la idea de crear un rol "Tesorero" aparte (ver `tesorero.md`, que queda obsoleto por
      esta decisión) — en vez de un rol de login nuevo, cualquier Administrativo puede recibir acceso a
      Financiero sin exponerle el resto del menú.
- [✓] Directivos — módulo `HojaVida` genérico compartido con Administrativos/Docentes, parametrizado por rol; crea la cuenta de login (usuario=documento) al registrar a alguien nuevo. **Contraseña opcional al crear** (2026-09-07): el formulario tiene un campo de contraseña; si se deja en blanco, el sistema genera una temporal como antes, si se llena, esa es la contraseña final (sin generar una temporal)
  - [✓] Hoja de vida — **ampliada a formulario completo (2026-09-07)**, a partir de un ejemplo de referencia
    (estilo WebColegios) que el usuario compartió. Ahora cubre, en secciones colapsables dentro del mismo
    formulario: Datos personales (documento, código docente, lugar de expedición/nacimiento, género, tipo de
    sangre, dirección/barrio, teléfono/celular, email institucional), Datos laborales (sede, cargo, decreto de
    nombramiento/traslado, escalafón, nivel de enseñanza, área, jornada, horario extendido, carácter,
    asignatura, horario de atención, turnos de disciplina, jefe de área, fecha de ingreso, experiencia,
    tipo de vinculación, EPS), Datos académicos (tabla por nivel primaria→doctorado con título/institución/año,
    guardada como JSON en `hoja_vidas.datos_academicos`; máximo nivel alcanzado; otros estudios formales),
    Otros estudios (formación/capacitación/habilidades), Entorno personal de aprendizaje (blog/micromundo),
    2 Contactos de emergencia, y Permisos especiales de publicación web (galería de fotos, mensaje principal,
    imágenes iniciales, circulares, licitaciones, proyectos, PEI-SIE, gobierno escolar, plan de aula PDF —
    por ahora son solo campos booleanos informativos en `hoja_vidas`, no están conectados a un gate de acceso
    real en otras pantallas). Migración additiva `2026_09_07_150000_add_campos_completos_to_hoja_vidas_table`
    (nunca `migrate:fresh`). Nueva vista imprimible A4 en `administrativo.personal.hoja-vida` (extiende
    `layouts.imprimible`, botón "🖨 Imprimir hoja de vida" tanto en la fila de la tabla como al editar).
    La pantalla de solo-lectura del propio Docente (`docente/perfil.blade.php`) también se amplió con las
    secciones laboral/académica/contactos de emergencia. Probado con Playwright: guardado, persistencia al
    recargar, e impresión, para los 3 roles (Directivo/Administrativo/Docente comparten la misma pantalla).
  - [✓] Seguimiento (bitácora de notas con fecha, por persona, registra quién la escribió)
- [✓] Administrativos — misma pantalla que Directivos, filtrada por rol
  - [✓] Hoja de vida
  - [✓] Seguimiento
- [✓] Docentes — misma pantalla, filtrada por rol
  - [✓] Hoja de vida
  - [ ] Encuesta — "próximamente"; requeriría un motor de encuestas genérico, sin especificación clara aún
  - [✓] Seguimiento
  - [✓] Restablecer contraseñas (único de los 3 roles con este botón, como pide el menú)
- [✓] Estudiante — módulo `Estudiante` (ficha) + `Matricula` (historial por año lectivo), desbloquea el resto de Académico que dependía de tener estudiantes reales
  - [✓] Listar / Información general (misma pantalla: ficha del estudiante con búsqueda por nombre/documento, validación de documento único)
    - **2026-09-07**: ficha ampliada con (casi) todo lo que solicita el formulario de matrícula oficial (SIMAT),
      a pedido del usuario. Migración additiva `2026_09_07_160000_add_campos_simat_to_estudiantes_table`
      agrega, en secciones colapsables del mismo formulario: Identificación (fecha de expedición del
      documento), Nacimiento (país/departamento/municipio), Residencia y contacto (zona urbana/rural,
      departamento/municipio de residencia, estrato, email), Salud (RH, régimen de salud, EPS, nivel de
      SISBEN), Condiciones especiales (discapacidad, talento excepcional, pertenencia étnica + comunidad,
      víctima del conflicto armado) y Beneficios/trayectoria (transporte y restaurante escolar, internado,
      repitente, institución de procedencia, con quién vive). Departamento/municipio quedaron como texto
      libre (no se construyó el catálogo oficial DIVIPOLA de ~1100 municipios de Colombia, ya que este
      sistema no reporta directamente a la plataforma SIMAT del Ministerio, solo replica los mismos campos
      para tenerlos a mano). Probado con Playwright: guardado y persistencia de todos los campos nuevos.
  - [✓] Matrícula año actual / Matrícula próximo año (misma pantalla con categoría por año; matricula en un grupo, cambia estado Activo/Retirado/Graduado/Trasladado)
  - [✓] Reubicar (cambiar el grupo de la matrícula vigente del año actual)
  - [✓] Claves de acceso (crea la cuenta de login del estudiante con usuario=documento y contraseña temporal, o restablece la contraseña). **Contraseña opcional al crear** (2026-09-07): igual que en Personal, se puede elegir la contraseña en vez de recibir una temporal
  - [✓] Acudientes (crear cuenta de acudiente vinculada, usuario=documento) — misma opción de contraseña elegida al crear
    - **2026-09-07**: se agregó el modelo `DatosAcudiente` (1:1 con `User`, igual patrón que `HojaVida` para el
      personal): tipo/número de documento, teléfono, celular, dirección, nivel educativo, ocupación — los
      datos socioeconómicos del acudiente que también pide SIMAT. Se capturan al crear la cuenta nueva, y se
      pueden editar después desde la misma pantalla de Acudientes (cada acudiente vinculado tiene un panel
      desplegable con un formulario de datos + el parentesco, ahora restringido a una lista fija — Padre,
      Madre, Hermano(a), Abuelo(a), Tío(a), Tutor legal, Otro — en vez de texto libre). Nuevas rutas
      `acudientes.actualizar-datos` y `acudientes.actualizar-parentesco`. Probado con Playwright: creación,
      edición inline y persistencia.
  - [✓] Control de acceso (activar/desactivar el login del estudiante — nuevo campo `active` en `users`, respetado por el login)
  - [✓] Centros de interés (catálogo simple; falta la pantalla de asignación estudiante↔centro, el pivote ya existe en BD)
- [✓] Constancia, Certificado de estudios y Graduados — documentos imprimibles con membrete real del colegio (logo/nombre/resolución/dirección desde Datos generales). Sin librería de PDF: se usa una vista optimizada para impresión (`layouts.imprimible`) con botón "Imprimir/Guardar como PDF" que usa `window.print()` del navegador — consistente con el resto del proyecto (sin dependencias nuevas)
  - [✓] Constancia: De estudio / De desempeño / De servicio social / Laboral (mismo patrón de categoría con texto legal distinto por tipo)
  - [✓] Certificado de estudios: Por estudiante (historial completo por año), Por grupo (tabla imprimible de todo un grupo), De validación (mismo historial con redacción para validación externa)
  - [✓] Graduados: Diploma (individual), Acta de grado (lista de graduados del año), Tarjeta de invitación (con fecha/hora/lugar capturados en un formulario simple)
- [✓] Listas
  - [✓] Planilla de calificaciones (reutiliza Certificado de estudios > Por grupo)
  - [✓] Control de asistencia (planilla imprimible en blanco por grupo/fecha: Presente/Ausente/Observación)
  - [✓] De uso general (misma planilla imprimible, columnas en blanco genéricas)
  - [✓] Asistencia a capacitación (misma planilla pero para Directivos/Administrativos/Docentes, con tema y fecha)
  - [✓] Cumpleañeros (reporte real filtrable por mes, estudiantes y personal con `fecha_nacimiento`)
- [x] Estadísticas
  - [ ] Archivo plano
  - [ ] Totalizar
  - [ ] DANE
  - [ ] Grupos especiales
  - [ ] Clasificación por edades
  - [ ] Egresados
  - [ ] Visitas a la plataforma
- [✓] Directorios — reutiliza las mismas pantallas ya construidas, sin duplicar código
  - [✓] Administrativos (misma pantalla que Administrativo > Administrativos)
  - [✓] Docentes (misma pantalla que Administrativo > Docentes)
  - [✓] Estudiantes (misma pantalla que Administrativo > Estudiante > Listar)
- [x] SIMPADE
  - [ ] Configuración
  - [ ] Editar
  - [ ] Descargue

### Menú: Comportamiento

> Menú completo.

- [✓] Citación del acudiente (registro + estado pendiente/atendida + documento imprimible con membrete)
- [✓] Control de ingreso/salida (registro diario de hora entrada/salida por estudiante, filtrable por fecha)
- [✓] Inasistencia de docentes
  - [✓] Registrar (docente, fecha, motivo, justificada)
  - [✓] Consolidado (misma pantalla, lista completa)
- [✓] Inasistencia de estudiantes
  - [✓] Registrar
  - [✓] Justificación (inline en la misma tabla)
  - [✓] Consolidado (misma pantalla)
- [✓] Retardos (estudiante, fecha, hora de llegada, observación)
- [✓] Solicitud de permiso — un modelo `Permiso` con tipo de solicitante, más `SalidaPedagogica` aparte por ser grupal (no individual)
  - [✓] Directivos / Administrativos / Docentes / Estudiantes (misma pantalla parametrizada por tipo, con estado Pendiente/Aprobado/Rechazado)
  - [✓] Salida pedagógica (grupo, destino, docente responsable, estado)
- [✓] Disciplina
  - [✓] Registrar (tipo de falta Leve/Grave/Gravísima, descripcque falta delión, medida pedagógica, registrado por)
  - [✓] Consolidado / Listado de faltas / Medidas pedagógicas / Observaciones del titular / Observaciones (misma pantalla, distintas vistas de los mismos datos)
  - [ ] Formatos — "próximamente"
  - [✓] Observador del alumno (documento imprimible con el historial completo de faltas de un estudiante)
- [✓] Remisiones (estudiante, motivo, remitido por, atendida/pendiente)
- [✓] Orientación escolar
  - [✓] Registro de sesiones
  - [✓] Agenda/remisiones atendidas (reutiliza Remisiones: lista pendientes + marcar atendida + histórico)
- [✓] Enfermería (estudiante, fecha, motivo, atención brindada, remitido a casa)
- [✓] Organización del aula (puesto por estudiante dentro de un grupo — nuevo campo `puesto` en `Matricula`)
- [✓] Comité de convivencia — usa el nuevo modelo genérico `Acta` (categoría + asistentes + desarrollo + compromisos), reutilizable para Académico > Actas y Varios > Consejos cuando se construyan
- [✓] Diario de campo (docente, grupo, fecha, contenido — cada docente ve solo sus propias entradas)

### Menú: S.G.C. (Sistema de Gestión de Calidad)

- [✓] Caracterización — categorías de `DocumentoController` (subida/descarga de archivos, reutiliza `academico.documentos.*`)
  - [✓] Directiva
  - [✓] Académica
  - [✓] Administrativa
  - [✓] De la comunidad
- [✓] Manual de calidad — categorías de `DocumentoController`
  - [✓] Información institucional
  - [✓] Sistema de gestión de calidad
  - [✓] Gestión de procesos
  - [✓] Desarrollo del sistema
  - [✓] Responsabilidad de la dirección
  - [✓] Gestión de recursos
  - [✓] Realización del producto
  - [✓] Medición, análisis y mejora
- [✓] Información documental — categorías de `DocumentoController`
  - [✓] Conservada
  - [✓] Mantenida
- [✓] Matriz — categorías de `DocumentoController`
  - [✓] De comunicación
  - [✓] De partes interesadas
  - [✓] De planificación de objetivos
- [✓] Auditoría
  - [✓] Acta de apertura/cierre — reutiliza el modelo genérico `Acta` (categoría `auditoria`)
  - [✓] Programa de auditoría — `DocumentoController`
  - [✓] Plan de auditoría — `DocumentoController`
  - [✓] Lista de verificación — `DocumentoController`
  - [✓] Informe de auditoría — `DocumentoController`
  - [✓] Evaluación de auditores — `DocumentoController`
  - [✓] Evaluación auditoría interna — `DocumentoController`
- [ ] Encuestas — 🚧 Próximamente (motor de encuestas es una funcionalidad grande independiente)
- [✓] Buzón de sugerencias — nuevo modelo `Sugerencia` (tipo, nombre opcional/anónimo, descripción, estado, respuesta editable en línea)
- [✓] Riesgo / oportunidad
  - [✓] Contexto estratégico — `DocumentoController`
  - [✓] Mapa de riesgo y oportunidad — nuevo modelo `RiesgoOportunidad` (tipo, proceso, impacto/probabilidad con niveles de género correcto, mitigación, estado)
- [✓] Formación / capacitación
  - [ ] Encuesta de necesidades — 🚧 Próximamente (parte de la familia de encuestas)
  - [✓] Programa — `DocumentoController`
  - [✓] Lista de asistencia — reutiliza `/administrativo/listas/asistencia-capacitacion` ya construido en Administrativo
  - [ ] Evaluación — 🚧 Próximamente (parte de la familia de encuestas)
  - [✓] Verificación — `DocumentoController`
- [✓] Acciones — nuevo modelo `AccionMejora` (correctiva/preventiva/mejora, hallazgo, responsable, fecha compromiso, estado)
- [✓] Formatos varios — `DocumentoController`

### Menú: Varios

- [✓] Elección del personero — nuevos modelos `Eleccion` + `Candidato` (una elección por tipo+año lectivo, candidatos con conteo de votos, botón "+1 voto")
- [✓] Elección del contralor — mismo `EleccionController` genérico por `{tipo}`
- [✓] Elección representante docente — ídem
- [✓] Elección representante estudiante — ídem
- [✓] Consejo directivo — reutiliza el modelo genérico `Acta` (categoría `consejo-directivo`)
- [✓] Consejo académico — `Acta` (categoría `consejo-academico`)
- [✓] Comité de alimentación escolar — `Acta` (categoría `comite-alimentacion`)
- [✓] Web institucional
  - [✓] Galería de fotos — `DocumentoController`
  - [✓] Mensaje de la página principal — nuevo modelo singleton `MensajePrincipal` (título + mensaje editable)
  - [✓] Imágenes de la página principal — `DocumentoController`
  - [✓] Circulares — `DocumentoController`
  - [✓] Normatividad — `DocumentoController`
  - [✓] Licitaciones e informes — `DocumentoController`
  - [✓] Planeación — `DocumentoController`
  - [✓] Presupuesto — `DocumentoController`
- [✓] Carnet — imprimible reutilizando `layouts/imprimible`, foto/iniciales, y el mismo patrón de QR (`api.qrserver.com`) usado en el dashboard
  - [✓] Mi carnet digital — carnet del usuario autenticado, sin selector
  - [✓] Directivos/administrativos — selector + carnet
  - [✓] Docentes — selector + carnet
  - [✓] Estudiantes — selector + carnet
- [✓] Paz y salvo institucional — certificado imprimible simple (sin modelo de deudas real, ya que no existe un sistema de cartera/biblioteca que rastrear)
  - [✓] Direc/adminis/docentes
  - [✓] Estudiantes
- [ ] Recepción — 🚧 Próximamente (significado nunca confirmado por el usuario)
- [ ] Mensajes de texto — 🚧 Próximamente (requiere credenciales de un proveedor SMS externo)
- [ ] Notificaciones push — 🚧 Próximamente (requiere proveedor push externo)
- [ ] Correos institucionales — 🚧 Próximamente (requiere proveedor de correo externo)

---

## Módulo: Financiero (independiente, no atado a un solo rol)

> Se manejará como módulo aparte, con sus propios permisos de acceso a definir junto con los roles.
> Cubre tanto los ingresos (pagos de estudiantes) como los egresos (gastos del colegio), para administrar la parte financiera completa de la institución.

### Ingresos

- [✓] Configuración inicial — nuevo modelo `ConceptoCobro` (nombre, periodicidad Único/Mensual/Anual, valor, activo/inactivo); no se implementaron "planes de pago" como entidad aparte, solo el concepto base
- [✓] Becados — nuevo modelo `Beca` (estudiante, % de descuento, motivo, activa/inactiva); el descuento se aplica automáticamente al generar un recibo si el estudiante tiene una beca activa
- [✓] Generar recibos — nuevo modelo `Recibo` (estudiante + concepto + año lectivo + referencia opcional + valor base/descuento/valor final calculado + fechas de emisión/vencimiento + estado)
- [✓] Registrar pagos — modelo `Pago` (fecha, monto, método: Efectivo/Transferencia/Tarjeta/Otro, quién lo registró, **quién realizó el pago** y **observación**, agregados a pedido); el recibo pasa a "Pagado" automáticamente cuando la suma de sus pagos alcanza el valor final
  - [✓] **Comprobante de pago para impresora térmica de 80 mm** — nueva vista/layout dedicados (`layouts.imprimible-termica`, `@page { size: 80mm auto }`, fuente monoespaciada, separadores punteados) con membrete completo del colegio (logo, nombre, resolución, dirección, teléfono/correo), datos del estudiante y el concepto, valor pagado, método, quién realizó el pago, observación (si la hay) y quién lo recibió. Se accede desde un aviso justo después de registrar el pago, o con "🖨 Imprimir recibo" en cualquier recibo ya pagado
- [✓] Retirados — cartera pendiente filtrada a estudiantes cuya matrícula esté en estado Retirado
- [✓] Consultas — estado de cuenta completo por estudiante (todos sus recibos + pagos)
- [ ] Notificaciones — 🚧 Próximamente (requiere proveedor externo de SMS/correo, misma razón que Varios &gt; Mensajes de texto/Correos)
- [✓] Histórico — recibos de un año lectivo con totales de facturado vs. recaudado

### Egresos

- [✓] Configuración inicial — nuevo modelo `CategoriaGasto` (nombre); "centros de costo" no se implementó como entidad aparte, se usa la categoría de gasto para ese fin
- [✓] Compras
  - [✓] Requisición — nuevo modelo `Requisicion` (solicitante, fecha, descripción, valor estimado, estado Pendiente/Aprobada/Rechazada)
  - [✓] Proveedores — nuevo modelo `Proveedor` (nombre, NIT, teléfono, dirección, contacto, activo/inactivo)
  - [✓] Orden de compras — nuevo modelo `OrdenCompra` (proveedor + categoría + requisición opcional + valor + estado Pendiente/Recibida/Anulada)
  - [✓] Control — misma pantalla que Orden de compras (edición de estado es el control)
  - [✓] Devoluciones — nuevo modelo `Devolucion` ligado a una orden de compra en estado Recibida
- [✓] Nómina — nuevo modelo `Nomina` (empleado, mes/año, salario base, deducciones, neto calculado, estado Pendiente/Pagada)
- [✓] Caja menor — nuevo modelo `CajaMenor` (fecha, concepto, tipo Entrada/Salida, valor); la pantalla calcula el saldo acumulado en vivo
- [✓] Presupuesto de gastos — nuevo modelo `PresupuestoGasto` (categoría + año + valor presupuestado), comparado contra lo ejecutado en órdenes de compra del año
- [✓] Consultas — órdenes de compra filtradas por proveedor
- [✓] Histórico — libro cronológico combinado de compras + nómina pagada + caja menor (salidas) por año, con totales por fuente

### General / Contable (compartido entre ingresos y egresos)

- [✓] Tesorería — flujo de caja mensual (ingresos recaudados vs. egresos pagados) con saldo acumulado; la conciliación bancaria queda fuera de alcance (requeriría una integración bancaria real)
- [✓] Presupuesto general — total de ingresos vs. egresos de un año lectivo con balance
- [✓] Interfaz contable — exportación a CSV (fecha/tipo/detalle/ingreso/egreso) de todos los movimientos de un año, lista para importar en un software contable externo; no se integró con ningún proveedor específico de contabilidad
- [✓] Reportes financieros — estado de resultados: ingresos por concepto, egresos por categoría de gasto, resultado neto

---

## Rol: Docente

> Menú completo construido — ver `docente.md` para el detalle por ítem, las reglas de acceso reales aplicadas
> (no solo ocultar el menú) y las preguntas que quedaron sin responder por el usuario. Fue construido
> avanzando sobre supuestos razonables, no sobre capturas de pantalla confirmadas como el resto de la app —
> sigue siendo un borrador funcional pendiente de validación real.

- [✓] Mi horario — nuevo, propio de este rol (`Docente\HorarioController`)
- [✓] Planeación (Plan de aula, Guías/talleres, Calendario, Cronograma, Agenda de compromisos) — reutiliza pantallas existentes
- [✓] Calificaciones (planillas + boletines) — reutiliza `PlanillaController`/`BoletinController`, con gate real de servidor acotando a las asignaciones/grupos propios y bloqueando "generar boletines" (403) para este rol
- [✓] Seguimiento (Desempeños/DBA, Seguimiento académico, Diario de campo) — reutiliza pantallas existentes
- [✓] Comportamiento (Inasistencias, Retardos, Disciplina, Remisiones, Permisos, Organización del aula) — reutiliza pantallas existentes **sin acotar a los propios grupos** (pregunta abierta #3 de `docente.md`, sin resolver)
- [✓] Recursos (Videoconferencia, Sitios sugeridos) — reutiliza pantallas existentes
- [✓] Mi información — nuevo, propio de este rol (`Docente\PerfilController`, solo lectura de hoja de vida y seguimiento propios) + Mi carnet digital (reutiliza `/varios/carnet/mio`)
- [ ] Financiero — sin acceso, por decisión propia (no confirmada por el usuario)

---

## Rol: Estudiante

> Menú completo construido — ver `estudiante.md` para el detalle por ítem, las reglas de acceso reales
> aplicadas y las preguntas que quedaron sin responder por el usuario. Construido sobre supuestos razonables,
> no sobre capturas de pantalla confirmadas — sigue siendo un borrador funcional pendiente de validación real.
> El usuario demo `estudiante`/`password` no tiene una ficha de `Estudiante` vinculada todavía, así que hoy
> no muestra datos reales — se probó con un estudiante de prueba creado y luego eliminado.

- [✓] Mi información académica (Mi horario, Mis calificaciones, Consolidado del año, Mis desempeños/DBA) — nuevo `Estudiante\AcademicoController`, reutiliza `ReporteNotas` (misma lógica que Boletines/Estadísticas) filtrando la fila propia
- [✓] Recursos y planeación (guías/talleres, videoconferencias, sitios sugeridos, calendario, cronograma, agenda de compromisos) — nuevo `Estudiante\RecursoController` + `Estudiante\PlaneacionController`, todo de solo lectura y acotado al grupo propio donde aplica
- [✓] Mi comportamiento (inasistencias, retardos, disciplina, citaciones) — nuevo `Estudiante\ComportamientoController`, solo lectura, filtrado por `estudiante_id` propio
- [✓] Solicitud de permiso — nuevo `Estudiante\PermisoController`; único lugar donde el estudiante escribe datos (sus propias solicitudes)
- [✓] Mi cuenta y documentos — nuevo `Estudiante\PerfilController`: hub con Mi carnet digital (se corrigió `CarnetController::mio()` para mostrar el carnet de estudiante en vez del genérico de `User`), Constancias/Certificado/Paz y salvo (auto-seleccionados, sin buscador) y Mi estado de cuenta (Financiero, acotado a sus propios recibos/pagos)
- [x] ~~Autogenerar Constancias/Certificado/Paz y salvo propios~~ — **revertido por decisión del usuario (2026-09-07)**: esos documentos los vende la institución, así que un estudiante no puede generarlos gratis por su cuenta; `ConstanciaController`, `CertificadoEstudioController` y `PazSalvoController::seleccionarEstudiantes` devuelven 403 para el rol Estudiante, y el enlace se quitó del hub "Mi cuenta y documentos" (solo queda el carnet + un aviso de "solicítalo en Secretaría"). Tampoco puede crear/eliminar eventos del calendario académico (`EventoAcademicoController::store/destroy` bloqueados; la vista de solo lectura sigue disponible)
- [ ] P.I.A.R., mensajería, tareas/entregas, biblioteca — no expuesto/construido, preguntas abiertas en `estudiante.md`

---

## Rol: Acudiente / Padre de familia

> Menú completo construido — ver `acudiente.md` para el detalle por ítem y las preguntas que quedaron sin
> responder por el usuario. Este rol tenía un bloqueo previo distinto a los demás (no existía ningún vínculo
> de datos entre una cuenta Acudiente y sus estudiantes a cargo) — se resolvió con una tabla pivote
> `acudientes_estudiantes` y una pantalla nueva de administración. Construido sobre supuestos razonables,
> no sobre capturas de pantalla confirmadas — sigue siendo un borrador funcional pendiente de validación real.

- [✓] Vínculo Acudiente↔Estudiante — nueva tabla pivote `acudientes_estudiantes` (soporta hermanos: un acudiente con varios hijos, un estudiante con varios acudientes) + nueva pantalla **Administrativo &gt; Estudiante &gt; Acudientes** para crear/vincular/desvincular/restablecer contraseña
- [✓] Selector de hijo(s) a cargo — aparece automáticamente cuando el acudiente tiene más de un estudiante vinculado; la selección se valida contra la base de datos (`Acudiente\ResuelveHijoSeleccionado`), no es solo un dropdown de UI
- [✓] Información académica (Horario, Calificaciones, Consolidado, Desempeños/DBA) — nuevo `Acudiente\AcademicoController`, misma lógica que el de Estudiante pero resolviendo el estudiante vía el hijo seleccionado
- [✓] Comportamiento y seguimiento (Inasistencias, Retardos, Disciplina, Citaciones, Seguimiento académico, Solicitud de permiso) — nuevo `Acudiente\ComportamientoController` + `Acudiente\PermisoController`
- [✓] Documentos y estado de cuenta (Carnet + Estado de cuenta) — carnet reutiliza `CarnetController::seleccionarEstudiantes` con validación de pertenencia; Constancias/Certificado/Paz y salvo **se bloquearon por decisión del usuario (2026-09-07)** (esos documentos los vende la institución, se tramitan en Secretaría), igual que para Estudiante — el hub ya no muestra esos enlaces
- [✓] Boletín oficial imprimible y Calendario académico (crear/eliminar) — bloqueados igual que para Estudiante (403 en `BoletinController`; solo lectura en el calendario, sin crear/eliminar)
- [✓] Seguridad real verificada: un acudiente no puede ver documentos ni datos de un estudiante que no esté vinculado a su cuenta, aunque manipule el `?estudiante=`/`?hijo=` de la URL — probado explícitamente, incluyendo el caso de dos hermanos con la misma cuenta
- [ ] P.I.A.R., mensajería, autorización de salidas pedagógicas, agendar citas — no expuesto/construido, preguntas abiertas en `acudiente.md`

---

## Ideas de mejora (a completar)

- [~] UX/UI: modernizar diseño visual (paleta de colores, tipografía, componentes) — se corrigió el header (logo/nombre/año lectivo reales + enlace al dashboard) y el footer (contacto real); la paleta/tipografía/componentes en sí no se han rediseñado
- [~] Responsive / versión móvil — se resolvió el hueco más grave: por debajo de 1024px la barra de navegación completa desaparecía sin ningún reemplazo, dejando el sistema imposible de navegar en celular. Ahora hay un menú de hamburguesa con acordeón que cubre el mismo árbol de menús. Falta revisar el resto de pantallas (tablas anchas, formularios de muchas columnas) en anchos pequeños
- [ ] Accesibilidad
- [ ] Rendimiento y carga de datos
- [ ] Notificaciones en tiempo real
- [ ] Reorganización de menús (¿son demasiados niveles?)
- [ ] Otros:

---

## Decisiones técnicas (a completar)

- [x] Backend: Laravel 13 (PHP 8.3, MySQL vía Laragon)
- [x] Frontend: Blade + Tailwind CSS 4 + JS nativo para interactividad simple (carrusel, mostrar/ocultar contraseña). Vue.js se evaluará si alguna pantalla necesita interactividad más compleja (ej. planillas de calificaciones editables)
- [x] Autenticación: login propio (sin Breeze/Fortify), solo usuario + contraseña — el rol se resuelve automáticamente desde la cuenta, sin selector (sin captcha)
- [✓] Control de acceso por rol (2026-12-18) — antes casi todas las rutas solo pedían estar logueado (un estudiante o acudiente podía entrar escribiendo la URL a listados de estudiantes, planillas de notas, claves de acceso o datos del colegio). Ahora el middleware `rol` (`App\Http\Middleware\VerificarRol`, ej. `->middleware('rol:directivo,administrativo')`) protege cada grupo de `routes/web.php` siguiendo el menú de cada rol: Directivo/Administrativo → todo lo del personal (Financiero y Permisos de acceso siguen además con `modulo:`); Docente → solo lo que usa su menú (planillas, seguimiento, desempeños, planeación, recursos, comportamiento del aula) más la consulta de P.E.I./S.I.E.E./Manual de convivencia/Planes de área/Proyectos sin poder subir; Estudiante/Acudiente → solo su portal, Cuenta y el carné. Reglas finas en controladores: el docente solo radica y ve **sus** solicitudes de permiso (no aprueba ni elimina) y en Plan de aula / Guías-talleres solo sube o elimina en **sus** asignaciones. Tests: `tests/Feature/AccesoPorRolTest.php`; verificado en el navegador que cada rol abre el 100% de su menú y queda bloqueado (403) fuera de él
- [ ] Hosting / infraestructura
- [ ] Integraciones externas (pagos, SMS, correo, WhatsApp)

---

## Próximos pasos

> Todo ítem de menú sin pantalla propia cae automáticamente en una página "🚧 Próximamente" (`route('coming-soon', ['titulo' => ...])`), así que el nav completo es clickeable aunque falte construir la mayoría de Académico, Administrativo, Comportamiento, S.G.C. y Varios.

- [✓] Construir el resto de Académico — completo salvo Foros/Wiki/Pruebas online/Evaluación institucional (familia de encuestas, 🚧 Próximamente)
- [✓] Terminar de mapear el rol Administrador — completo: Directivo/Administrativo/S.G.C./Varios ya tienen pantalla en cada ítem salvo la familia de encuestas y los canales externos (SMS/push/correo) y "Recepción" (significado nunca confirmado)
- [✓] Construir el módulo Financiero (Ingresos + Egresos + General/Contable) — completo salvo Notificaciones de cartera (🚧 Próximamente, requiere proveedor externo de SMS/correo)
- [✓] Mapear los roles: Rector/Directivo, Docente, Estudiante, Acudiente — los cuatro tienen menú completo construido y probado (Directivo comparte el de Administrativo; Docente/Estudiante/Acudiente tienen el suyo propio, ver `docente.md`/`estudiante.md`/`acudiente.md`). Todo se construyó sobre supuestos razonables documentados en cada archivo, no sobre capturas de pantalla confirmadas por el usuario — sigue pendiente que el usuario pruebe cada rol y corrija el alcance donde no coincida con lo que realmente necesita
- [ ] Priorizar qué módulos son críticos (MVP) vs. cuáles pueden esperar
- [ ] Diseñar wireframes de las pantallas más importantes
