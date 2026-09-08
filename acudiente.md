# Plan del rol: Acudiente / Padre de familia

> Documento vivo, hermano de `plan.md`, `docente.md` y `estudiante.md`, dedicado solo al menú del rol
> **Acudiente**. El menú de este archivo ya está construido y probado con Playwright (ver detalle abajo),
> incluyendo el bloqueo previo que tenía este rol (el vínculo Acudiente↔Estudiante, que no existía). Se
> avanzó sobre supuestos razonables sin confirmación del usuario, así que sigue siendo un borrador
> funcional, no un menú validado.

**Leyenda de estado:** `[ ]` pendiente de definir/confirmar · `[x]` definido/documentado · `[~]` en desarrollo · `[✓]` completado

---

## ✅ Bloqueo previo resuelto: vínculo Acudiente ↔ Estudiante

Se implementó la **opción 1** que este documento planteaba: una tabla pivote `acudientes_estudiantes`
(`acudiente_user_id` + `estudiante_id` + `parentesco` opcional), vía `User::estudiantesACargo()` /
`Estudiante::acudientesUsuarios()` (relaciones `belongsToMany`). Soporta el caso real de hermanos: una
misma cuenta de acudiente puede estar vinculada a varios estudiantes, y un estudiante puede tener más de
un acudiente con cuenta.

Se construyó también la pantalla de administración que hacía falta: **Administrativo &gt; Estudiante &gt;
Acudientes** (`Administrativo\Estudiante\AcudienteController`), donde Directivo/Administrativo pueden:

- Crear una cuenta de acudiente nueva para un estudiante (usuario = documento, contraseña temporal, igual
  patrón que "Claves de acceso" de estudiantes)
- Vincular una cuenta de acudiente **ya existente** a otro estudiante (el caso de hermanos — se busca por
  usuario/documento)
- Desvincular un acudiente de un estudiante puntual
- Restablecer la contraseña de un acudiente

---

## Menú construido: Acudiente

### Selector de hijo(s) a cargo

- [✓] Cuando el acudiente tiene más de un estudiante vinculado, un selector (`?hijo=`) aparece en cada
  pantalla (`resources/views/acudiente/_selector-hijo.blade.php`, incluido en todas las vistas del rol) —
  con un solo hijo, el selector no se muestra y simplemente se usa ese
- [✓] La resolución de "cuál hijo" es un trait compartido (`Acudiente\ResuelveHijoSeleccionado`) que
  **valida contra la base de datos** que el hijo pedido realmente esté a cargo del acudiente autenticado —
  no es solo un dropdown de UI, un `?hijo=999` que no le pertenezca no filtra nada ajeno (probado)

### Información académica

- [✓] Horario, Calificaciones (+ Consolidado del año), Desempeños/D.B.A. — nuevo `Acudiente\AcademicoController`,
  misma lógica que `Estudiante\AcademicoController` pero resolviendo el estudiante vía el selector de hijo
  en vez de `user_id` propio
- [x] Boletín oficial imprimible y Calendario académico (crear/eliminar) — igual que en Estudiante, un
  Acudiente tampoco tiene acceso a `BoletinController` (403 en las 4 acciones) ni puede crear/eliminar
  eventos del calendario académico (solo lectura, sin formulario ni botones de editar/eliminar)

### Comportamiento y seguimiento

- [✓] Inasistencias, retardos, disciplina, citaciones y seguimiento académico — nuevo
  `Acudiente\ComportamientoController`, una sola pantalla con las 5 secciones, solo lectura, filtrado por
  el hijo seleccionado
- [✓] Solicitud de permiso — nuevo `Acudiente\PermisoController`; el acudiente autoriza/solicita a nombre
  del hijo seleccionado (`nombre_solicitante` = nombre del hijo, `registrado_por_id` = el acudiente)

### Documentos y estado de cuenta

- [✓] Carnet del hijo seleccionado — reutiliza `CarnetController::seleccionarEstudiantes`, validando que el
  `?estudiante=` de la URL pertenezca a uno de sus propios hijos (vía `estudiantesACargo()`)
- [x] Constancias, Certificado, Paz y salvo — **decisión del usuario (2026-09-07): bloqueados a propósito.**
  Al igual que para Estudiante, estos documentos los vende la institución, así que un acudiente tampoco
  puede autogenerarlos gratis — debe tramitarlos en Secretaría. `ConstanciaController`,
  `CertificadoEstudioController` y `PazSalvoController::seleccionarEstudiantes` devuelven 403 para el rol
  Acudiente (antes se había construido lo contrario: autoseleccionar el hijo sin selector — se revirtió).
  El hub "Documentos y estado de cuenta" ahora solo deja el carnet y muestra un aviso de "solicítalo en
  Secretaría"
- [✓] Estado de cuenta — nuevo, dentro de `Acudiente\PerfilController`: recibos/pagos del hijo seleccionado

### Común a todos los roles (ya construido, revisar en `plan.md`)

- [x] Login, layout general, menú Cuenta — igual que Directivo/Administrativo, sin cambios pendientes
      específicos de Acudiente

---

## Preguntas abiertas para el usuario (resueltas por decisión propia, sin confirmar)

1. ¿Cómo modelar el vínculo? **Resuelto**: pivote muchos-a-muchos, con pantalla de administración.
2. ¿Ve el P.I.A.R. del hijo? **No se expuso** — igual que en Estudiante, sigue sin aparecer en el menú.
3. ¿Puede pagar en línea o solo consultar? **Resuelto, acotado**: solo consulta de su estado de cuenta;
   no se integró ninguna pasarela de pago (no existe en el resto de la app tampoco).
4. ¿Ve comportamiento de todo el colegio o solo de sus hijos? **Resuelto**: estrictamente sus hijos, con
   filtro real por `estudiante_id` (no solo en la vista).
5. ¿Falta algo (autorización de salidas, mensajería, agendar citas)? Sigue abierto.

> Próximo paso sugerido: el usuario prueba el flujo completo — crear un acudiente desde Administrativo &gt;
> Estudiante &gt; Acudientes, iniciar sesión con esa cuenta, y confirmar o corregir el alcance. El caso de
> hermanos (un acudiente con &gt;1 hijo, usando "Vincular cuenta existente") ya está probado end-to-end.
