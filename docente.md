# Plan del rol: Docente

> Documento vivo, hermano de `plan.md`, dedicado solo al menú del rol **Docente**.
> El menú de este archivo ya está construido y probado con Playwright (ver detalle abajo), pero se hizo
> avanzando sobre los supuestos razonables listados en "Preguntas abiertas" — el usuario aún no confirmó ni
> corrigió el alcance con capturas de pantalla reales, así que sigue siendo un borrador funcional, no un
> menú validado por el usuario.

**Leyenda de estado:** `[ ]` pendiente de definir/confirmar · `[x]` definido/documentado · `[~]` en desarrollo · `[✓]` completado

---

## Contexto

- El rol `Docente` ya existe en `App\Enums\UserRole` y en el selector de login; `config/menus.php` ahora
  tiene una entrada real `'docente' => $docente` (antes estaba vacía).
- Filosofía aplicada: reutilizar los mismos modelos/controladores que ya usa Directivo/Administrativo, pero
  acotando a "lo propio" donde la sensibilidad del dato lo justificaba (notas), y reutilizando las pantallas
  tal cual donde ya eran compartidas por diseño (repositorios de documentos, calendario, actas).

---

## Menú construido: Docente

### Mi horario

- [✓] Ver mi horario — nuevo `Docente\HorarioController` + vista `docente/horario.blade.php`: lista las
  asignaciones propias (área + grupo) y el horario semanal agrupado por día, filtrado por `docente_id` del
  usuario autenticado. No existía nada parecido antes (las pantallas de Horario eran de administración
  global).

### Planeación

- [✓] Plan de aula — reutiliza `Documento` categoría `plan-aula`. El selector de asignación al subir un
  documento ahora se acota a las asignaciones propias cuando el rol es Docente (antes mostraba todas);
  la lista de documentos ya existentes sigue siendo compartida (repositorio común, sin cambios)
- [✓] Guías/talleres — mismo patrón, categoría `guias-talleres`
- [✓] Calendario académico / Cronograma de actividades — reutiliza `EventoAcademico` tal cual (ya era una
  vista compartida de solo consulta más CRUD; no se restringió el CRUD para Docente en este primer corte)
- [✓] Agenda de compromisos — reutiliza `Compromiso` tal cual

### Calificaciones

- [✓] Consultar/registrar planillas — reutiliza `PlanillaController`, **ahora con gate real de servidor**:
  el selector de asignación se acota a las propias, y además el controlador rechaza con 403 si un docente
  intenta ver o guardar notas de una asignación ajena por manipulación directa de la URL/`asignacion_id`
  (probado con Playwright)
- [✓] Observaciones académicas — mismo formulario de planillas
- [✓] Ver boletines — reutiliza `BoletinController` en modo `preinforme` únicamente; el modo `generar`
  (oficializar boletines) devuelve 403 para el rol Docente (probado). El selector de grupo se acota a los
  grupos donde el docente tiene al menos una asignación

### Seguimiento

- [✓] Desempeños/D.B.A. — reutiliza `Desempeno` tal cual (CRUD compartido, sin acotar por área/docente en
  este corte)
- [✓] Seguimiento académico / Faltas académicas — reutiliza `SeguimientoAcademico` tal cual
- [✓] Diario de campo — ya estaba acotado al docente autenticado desde antes; solo se expuso en el menú

### Comportamiento

- [✓] Inasistencia de estudiantes, Retardos, Disciplina, Remisiones, Solicitud de permiso, Organización del
  aula — todas reutilizan los controladores ya construidos para Directivo/Administrativo **sin cambios de
  alcance**: un docente puede ver/registrar comportamiento de cualquier estudiante del colegio, no solo de
  sus propios grupos, y ve el listado completo (no solo lo que él mismo registró). Ver pregunta abierta #3 —
  quedó pendiente de decidir si esto debe acotarse a "solo mis estudiantes/grupos"; se dejó así por ahora
  para no bloquear el resto del menú.

### Recursos

- [✓] Videoconferencia, Sitios sugeridos — reutilizan los controladores existentes tal cual (compartidos,
  sin acotar por asignación en este corte)

### Mi información

- [✓] Mi hoja de vida — nuevo `Docente\PerfilController` + vista `docente/perfil.blade.php`: muestra la
  hoja de vida propia y el historial de seguimiento propio, **solo lectura** (si necesita corregirse, debe
  pasar por Administrativo)
  - **2026-09-07**: `HojaVida` se amplió a un formulario completo estilo WebColegios (a pedido del
    usuario, sobre un ejemplo de referencia): datos personales (código docente, lugar de expedición/nacimiento,
    género, tipo de sangre, barrio, celular, email institucional), datos laborales (sede, decretos, escalafón,
    nivel de enseñanza, área, jornada, carácter, horario de atención, turnos de disciplina, jefe de área,
    experiencia, tipo de vinculación, EPS), datos académicos por nivel (primaria→doctorado, columna JSON
    `datos_academicos`), otros estudios (formación/capacitación/habilidades), entorno personal de aprendizaje
    (blog), 2 contactos de emergencia, y "permisos especiales" de publicación web (galería, mensaje principal,
    circulares, etc. — booleans informativos en `hoja_vidas`, aún sin gate funcional en otras pantallas).
    El formulario de captura (`administrativo/personal/index.blade.php`, compartido por Directivo/Administrativo/
    Docente) y una vista imprimible nueva (`administrativo.personal.hoja-vida`, botón "🖨 Imprimir hoja de vida")
    se actualizaron igual para los tres roles. La vista de solo-lectura del propio Docente (`docente/perfil.blade.php`)
    se amplió con las secciones nuevas más relevantes (laboral, académico, contactos de emergencia).
- [✓] Mi carnet digital — reutiliza `/varios/carnet/mio` tal cual, ya funcionaba para cualquier `User`

### Común a todos los roles (ya construido, revisar en `plan.md`)

- [x] Login, layout general, menú Cuenta — igual que Directivo/Administrativo, sin cambios pendientes
      específicos de Docente

---

## Preguntas abiertas para el usuario (siguen sin responder)

1. ~~¿Un docente debe poder ver/editar planillas de todas las asignaciones o solo las suyas?~~ **Resuelto
   por decisión propia**: solo las suyas, con gate real de servidor (no solo el menú).
2. ~~¿Puede un docente generar boletines o solo consultarlos?~~ **Resuelto por decisión propia**: solo
   consultarlos (`generar` devuelve 403 para Docente).
3. ¿Ve el comportamiento de todos los estudiantes del colegio o solo el de sus propios grupos/asignaturas?
   **Sigue sin resolver** — hoy ve y puede registrar comportamiento de cualquier estudiante, no solo los
   suyos. Acotar esto requeriría agregar un filtro "estudiantes de mis grupos" a 4-5 controladores
   (Inasistencia, Retardo, Disciplina, Remisión) más su respectivo selector de estudiante.
4. ¿Tiene acceso a Financiero (por ejemplo, ver si un estudiante suyo está en mora)? **No se dio acceso** —
   el menú Financiero no aparece para Docente.
5. ¿Falta algún ítem exclusivo de Docente que no esté en ningún menú de Directivo/Administrativo (por
   ejemplo, un libro de calificaciones propio, mensajería con acudientes, etc.)? Sigue abierto.

> Próximo paso sugerido: el usuario prueba el rol Docente con el usuario demo (`docente` / `password`) y
> confirma o corrige el alcance — en particular la pregunta #3, que es la que más impacto tiene si se
> necesita una restricción más estricta.
