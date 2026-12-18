# Plan del rol: Estudiante

> Documento vivo, hermano de `plan.md`, `docente.md` y `acudiente.md`, dedicado solo al menú del rol
> **Estudiante**. El menú de este archivo ya está construido y probado con Playwright (ver detalle abajo),
> avanzando sobre los supuestos razonables listados en "Preguntas abiertas" — el usuario aún no confirmó ni
> corrigió el alcance con capturas de pantalla reales, así que sigue siendo un borrador funcional, no un
> menú validado por el usuario.

**Leyenda de estado:** `[ ]` pendiente de definir/confirmar · `[x]` definido/documentado · `[~]` en desarrollo · `[✓]` completado

---

## Contexto

- El rol `Estudiante` ya existe en `App\Enums\UserRole`; `config/menus.php` ahora tiene una entrada real
  `'estudiante' => $estudiante` (antes estaba vacía).
- Todo se resuelve a partir de `Estudiante::where('user_id', auth()->id())` — si una cuenta con rol
  Estudiante no tiene un `Estudiante` vinculado (caso del usuario demo `estudiante`/`password`, que nunca
  se vinculó a una ficha real), cada pantalla nueva devuelve 404 con un mensaje claro en vez de fallar
  silenciosamente. Para probar el rol de verdad hace falta un estudiante con matrícula y clave de acceso
  reales (creado y probado con datos de prueba desechables, ver Playwright abajo).

---

## Menú construido: Estudiante

### Mi información académica

- [✓] Mi horario — nuevo `Estudiante\AcademicoController@horario`, reutiliza `Asignacion`+`Horario` filtrado
  por el grupo de la matrícula vigente
- [✓] Mis calificaciones — nuevo `Estudiante\AcademicoController@calificaciones`, reutiliza
  `App\Support\ReporteNotas` (la misma lógica que ya usan Boletines/Estadísticas), calculando el reporte
  completo del grupo y quedándose solo con la fila del propio estudiante — sin nueva lógica de cálculo de
  notas
- [✓] Consolidado del año — mismo controlador/vista, con `promedioPorArea: true` sobre todos los períodos.
  Nota: esta pantalla propia (`/estudiante/calificaciones`) es distinta del boletín oficial imprimible de
  `BoletinController`, que está bloqueado para este rol (ver más abajo) — aquí el estudiante solo consulta
  su nota en una tabla simple, sin el formato de documento institucional
- [✓] Mis desempeños/D.B.A. — nuevo `Estudiante\AcademicoController@desempenos`, filtrado por el
  área+grado de la matrícula vigente, solo lectura

### Recursos y planeación

- [✓] Recursos (guías/talleres, plan de aula, videoconferencias, sitios sugeridos) — nuevo
  `Estudiante\RecursoController`, todo de solo lectura y acotado a las asignaciones del grupo propio
  (sitios sugeridos incluye también los de alcance general, sin área asociada)
- [✓] Calendario, cronograma y agenda de compromisos — nuevo `Estudiante\PlaneacionController`, calendario y
  cronograma son de alcance institucional (no se acotan, ya eran compartidos por diseño); la agenda de
  compromisos sí se acota al grupo propio

### Mi comportamiento

- [✓] Inasistencias, retardos, disciplina y citaciones — nuevo `Estudiante\ComportamientoController`, una
  sola pantalla con las 4 secciones, todo filtrado por `estudiante_id` propio, **solo lectura** (un
  estudiante no puede registrar su propio comportamiento, eso lo hace el personal)
- [✓] Solicitud de permiso — nuevo `Estudiante\PermisoController`, el único lugar donde el estudiante
  **escribe** datos: crea sus propias solicitudes (`tipo_solicitante = Estudiante`, filtradas por
  `registrado_por_id` = su propio usuario) y ve el estado de las que ya envió

### Mi cuenta y documentos

- [✓] Mi carnet digital — se corrigió `CarnetController::mio()` (el ajuste que `estudiante.md` señalaba como
  pendiente): ahora detecta el rol Estudiante, resuelve su `Estudiante` vinculado y renderiza la vista de
  carnet de estudiante (con grado/grupo) en vez de la vista genérica de `User`
- [x] Constancias / certificados / paz y salvo — **decisión del usuario (2026-09-07): bloqueados a propósito.**
  Estos documentos los vende la institución, así que un estudiante no puede autogenerarlos gratis — debe
  tramitarlos en Secretaría. `ConstanciaController`, `CertificadoEstudioController` y
  `PazSalvoController::seleccionarEstudiantes` ahora devuelven 403 para el rol Estudiante (antes se había
  construido lo contrario: autoseleccionar su propio id sin selector — se revirtió). El enlace se quitó del
  hub "Mi cuenta y documentos", que ahora solo deja el carnet y muestra un aviso de "solicítalo en Secretaría"
- [✓] Mi estado de cuenta — nuevo, dentro de `Estudiante\PerfilController`: lista sus propios `Recibo`/`Pago`
  (Financiero), sin exponer el resto del menú Financiero
- [✓] Estado de cuenta de matrícula y pensiones desde **app_pagos** (2026-11-18) — `App\Services\PagosApiClient`
  consulta la API de app_pagos por `numero_documento` (identificador compartido entre ambas apps) y la vista
  `shared/estado-cuenta-pagos` lo muestra arriba de los recibos internos (renombrados "Otros cobros de la
  institución"). Igual para Acudiente con el hijo seleccionado. Requiere `PAGOS_API_URL` y `PAGOS_API_KEY`
  en `.env`; detalle en `app_pagos/DOCUMENTACION_APLICACION.md`, sección 13

### Común a todos los roles (ya construido, revisar en `plan.md`)

- [x] Login, layout general, menú Cuenta — igual que Directivo/Administrativo, sin cambios pendientes
      específicos de Estudiante

---

## Preguntas abiertas para el usuario (resueltas por decisión propia, sin confirmar)

1. ¿Ve su P.I.A.R.? **No se expuso** — sigue sin aparecer en el menú de Estudiante.
2. ¿Ve comportamiento de compañeros o solo lo propio? **Resuelto**: estrictamente lo propio, con filtro real
   por `estudiante_id` en el controlador (no solo en la vista).
3. ¿Tiene acceso a Financiero? **Resuelto, acotado**: sí, pero solo su propio estado de cuenta (lectura),
   sin el resto del menú Financiero (Ingresos/Egresos/Contable siguen sin aparecer).
4. ¿Puede imprimir sus propios documentos o pasa por Secretaría? **Resuelto (2026-09-07), corregido**: pasa
   por Secretaría — la institución vende esos documentos, así que el estudiante no puede autogenerarlos.
   Tampoco puede ver/generar boletines (`BoletinController` completo bloqueado para este rol: preinforme,
   generar, imprimir individual y consolidados), ni crear/eliminar eventos del calendario académico
   (`EventoAcademicoController::store/destroy` bloqueados; la vista de solo lectura sigue disponible). El
   carnet digital sigue siendo la única excepción que el estudiante puede generar él mismo.
5. ¿Falta algo (tareas, mensajería, biblioteca)? Sigue abierto — no se construyó nada de esto por no existir
   ya una base de datos/lógica reutilizable para ello.

> Próximo paso sugerido: el usuario prueba el rol con un estudiante real matriculado y con clave de acceso
> (el usuario demo `estudiante`/`password` no tiene ficha vinculada todavía — habría que crearla desde
> Administrativo &gt; Estudiante si se quiere probar con esa cuenta) y confirma o corrige el alcance.
