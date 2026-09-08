# Plan del rol: Tesorero

> **Superado — no se construirá un rol "Tesorero" separado.** El usuario resolvió la pregunta abierta #1 de
> este documento: en vez de un rol de login nuevo, se implementó un sistema general de permisos por módulo
> (`permisos_modulo`), donde Directivo puede otorgarle acceso al módulo Financiero a cualquier cuenta
> Administrativo puntual, sin exponerle el resto del menú. Ver `plan.md`, sección "Menú: Administrativo >
> Permisos de acceso", para el detalle de lo construido y probado. Este archivo queda como registro histórico
> de la discusión, no como trabajo pendiente.

> Documento vivo, hermano de `plan.md`, `docente.md`, `estudiante.md` y `acudiente.md`, dedicado solo al
> menú del rol **Tesorero**. Nada de este archivo está confirmado por el usuario todavía — es una propuesta
> inicial basada en que el módulo Financiero ya existe casi completo y un Tesorero es su usuario natural.
> Falta que el usuario confirme o corrija esta estructura, idealmente con capturas de pantalla del menú real
> de Tesorero si existen en la referencia de WebColegios.

**Leyenda de estado:** `[ ]` pendiente de definir/confirmar · `[x]` definido/documentado · `[✓]` completado

---

## ⚠️ Bloqueo previo: el rol Tesorero no existe todavía en el sistema

A diferencia de Docente/Estudiante/Acudiente (que ya son casos de `App\Enums\UserRole` y ya aparecen en el
selector "Tipo de usuario" del login, solo les falta menú), **Tesorero no existe en ningún lado del código
todavía**. Antes de construir el menú de este rol hace falta un paso previo, puramente técnico:

1. Agregar `case Tesorero = 'tesorero'` (+ su `label()`) en `App\Enums\UserRole`.
2. Agregar la píldora "Tesorero" al selector de tipo de usuario del login.
3. Agregar la clave `'tesorero' => [...]` en `config/menus.php` (hoy solo existen `directivo`,
   `administrativo`, `docente`, `estudiante`, `acudiente`).
4. Decidir si Tesorero necesita su propio flujo de creación de cuenta (¿lo crea Directivo desde
   Administrativo &gt; Personal, igual que Docentes/Administrativos?) o si es simplemente un directivo/
   administrativo con permisos acotados a Financiero.

> Nota: `plan.md` dice explícitamente que "Financiero se maneja como módulo aparte, independiente de los
> roles" — hoy cualquier Directivo/Administrativo ya ve el menú Financiero completo. Si se crea el rol
> Tesorero, hay que decidir si Directivo/Administrativo **dejan** de ver Financiero (para que sea exclusivo
> del Tesorero) o si lo siguen viendo también. Esta decisión afecta a `config/menus.php` de los tres roles,
> no solo al nuevo.

---

## Contexto

- Todo lo que necesitaría este rol ya está construido y probado end-to-end para Directivo/Administrativo:
  el módulo **Financiero** completo (`Ingresos`, `Egresos`, `General/Contable` — ver `plan.md`, sección
  "Módulo: Financiero"). No habría que crear modelos ni controladores nuevos, solo exponer las rutas ya
  existentes bajo la clave `tesorero` de `config/menus.php`.
- Por eso este plan es mucho más corto que `docente.md`/`estudiante.md`/`acudiente.md`: no hay reutilización
  parcial ni "modo solo lectura acotado a lo propio" que inventar — es prácticamente el mismo menú Financiero
  que ya ve Directivo/Administrativo, tal cual.

---

## Menú propuesto: Tesorero

### Ingresos

- [ ] Configuración inicial (`/financiero/ingresos/configuracion`)
- [ ] Becados (`/financiero/ingresos/becados`)
- [ ] Generar recibos / Registrar pagos (`/financiero/ingresos/recibos`)
- [ ] Retirados (`/financiero/ingresos/retirados`)
- [ ] Consultas (`/financiero/ingresos/consultas`)
- [ ] Histórico (`/financiero/ingresos/historico`)
- [ ] Notificaciones — sigue como 🚧 Próximamente igual que para Directivo/Administrativo (requiere
      proveedor externo de SMS/correo)

### Egresos

- [ ] Configuración inicial (`/financiero/egresos/configuracion`)
- [ ] Compras: Requisición / Proveedores / Orden de compras / Control / Devoluciones
- [ ] Nómina (`/financiero/egresos/nomina`)
- [ ] Caja menor (`/financiero/egresos/caja-menor`)
- [ ] Presupuesto de gastos (`/financiero/egresos/presupuesto`)
- [ ] Consultas / Histórico

### General / Contable

- [ ] Tesorería (`/financiero/contable/tesoreria`)
- [ ] Presupuesto general (`/financiero/contable/presupuesto-general`)
- [ ] Interfaz contable (`/financiero/contable/interfaz-contable`)
- [ ] Reportes financieros (`/financiero/contable/reportes`)

### ¿Algo más allá de Financiero?

- [ ] ¿El Tesorero necesita ver Directorios (lista de estudiantes/personal) para poder generar recibos sin
      depender de Administrativo? Hoy `Recibo`/`Nomina` ya traen sus propios selectores de estudiante/
      empleado, así que probablemente no hace falta exponerle todo el menú Administrativo — a confirmar.
- [ ] ¿Necesita el menú Cuenta con "Estado de cuenta" o eso es para el usuario final (estudiante/acudiente),
      no para quien administra la cartera?

---

## Preguntas abiertas para el usuario

1. ¿Confirmas que quieres un rol `Tesorero` nuevo (con su propia cuenta de login), o te referías a que
   Directivo/Administrativo necesitan una etiqueta/permiso interno de "tesorero" sin ser un rol de login
   aparte?
2. Si es un rol nuevo: ¿Directivo/Administrativo deben perder acceso a Financiero una vez exista Tesorero, o
   lo siguen viendo los tres?
3. ¿El Tesorero ve *todo* Financiero (Ingresos + Egresos + Contable) o solo una parte (por ejemplo, alguien
   que solo cobra pensiones vs. alguien que solo maneja Egresos/Nómina)?
4. ¿Quién puede crear la cuenta de un Tesorero? (¿Directivo, desde Personal, igual que Administrativos y
   Docentes?)
5. ¿Falta algo específico de Tesorero que no esté ya cubierto por el módulo Financiero actual?

> Próximo paso sugerido: el usuario confirma si el rol Tesorero es realmente un rol de login nuevo (bloqueo
> técnico de arriba) y responde las preguntas de alcance. Una vez decidido, el trabajo real es corto: agregar
> el `case` al enum, la píldora al login, y una entrada `'tesorero' => [...]` en `config/menus.php` que
> apunte a las rutas de Financiero que ya existen y ya están probadas.
