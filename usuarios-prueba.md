# Usuarios de prueba

> Documento vivo con todas las cuentas de prueba disponibles para iniciar sesión y probar cada rol.
> Se generaron con `database/seeders/DemoDataSeeder.php` (más las 5 cuentas originales de demostración).
> Para regenerar o completar este set de datos: `php artisan db:seed --class=DemoDataSeeder` (es idempotente,
> no duplica lo que ya existe).

**Contraseña de todas las cuentas: `password`**

**Inicio de sesión:** ya no se pide "Tipo de usuario" — solo usuario y contraseña; el sistema detecta el rol automáticamente.

---

## 🧑‍💼 Directivo / Administrativo

| Usuario | Nombre | Rol |
|---|---|---|
| `directivo` | Leonardo Peñaranda | Directivo (acceso total) |
| `administrativo` | Administrativo Demo | Administrativo |

---

## 👩‍🏫 Docentes

| Usuario | Nombre | Área que dicta |
|---|---|---|
| `docente` | Docente Demo | Sociales |
| `10001001` | Ana Martínez | Matemáticas |
| `10001002` | Carlos Rodríguez | Español |
| `10001003` | Laura Gómez | Ciencias Naturales |
| `10001004` | Jorge Pérez | Inglés |

Cada docente dicta su área en los 3 grupos (601, 701, 801). Útil para probar **Mi horario**, **Planillas** (debe ver solo sus propias asignaciones) y **Comportamiento**.

---

## 🎓 Estudiantes

| Usuario | Nombre | Grupo |
|---|---|---|
| `estudiante` | Estudiante Demo | *(sin ficha vinculada — no muestra datos reales)* |
| `20001001` | Mariana López | 601 |
| `20001002` | Santiago Herrera | 601 |
| `20001003` | Isabella Ríos | 601 |
| `20001004` | Samuel Castro | 701 |
| `20001005` | Valentina Ortiz | 701 |
| `20001006` | Emiliano Ramírez | 701 |
| `20001007` | Camila Suárez | 801 |
| `20001008` | Nicolás Vargas | 801 |
| `20001009` | Antonia Vargas | 801 |

Todos tienen matrícula activa 2026, notas registradas en las 5 áreas para Período 1 y Período 2, y un recibo de pensión (ver Financiero). Usa cualquiera de `20001001`–`20001009` para probar el rol Estudiante con datos reales.

---

## 👪 Acudientes

| Usuario | Hijo(s) a cargo |
|---|---|
| `acudiente` | *(sin estudiantes vinculados — no muestra datos reales)* |
| `30001001` | Mariana López |
| `30001002` | Santiago Herrera |
| `30001003` | Isabella Ríos |
| `30001004` | Samuel Castro |
| `30001005` | Valentina Ortiz |
| `30001006` | Emiliano Ramírez |
| `30001007` | Camila Suárez |
| `30001008` | **Nicolás Vargas y Antonia Vargas** (hermanos) |

Usa **`30001008`** específicamente para probar el selector "¿de cuál hijo?" (aparece automáticamente porque tiene más de un estudiante a cargo).

---

## Qué más ya tiene datos cargados

- **Financiero:** concepto "Pensión mensual" ($180.000), un recibo por estudiante (algunos ya pagados, otros pendientes) — prueba **Financiero &gt; Ingresos &gt; Recibos** y el comprobante de pago térmico de 80mm.
- **Comportamiento:** algunos estudiantes tienen retardos o inasistencias justificadas de muestra.
- **Dashboard:** 2 avisos de ejemplo y 2 accesos rápidos ya configurados.
- **Períodos:** Período 1 y Período 2 del año 2026, ambos abiertos y con boletines habilitados — prueba **Generar boletines** (ahora imprime uno individual por estudiante).

## Notas

- Las cuentas `estudiante` y `acudiente` (las 2 originales, sin número) **no tienen ficha vinculada** — sirven para probar que el sistema responde con un mensaje claro (404) en vez de fallar, no para ver datos reales.
- Todo este set se puede volver a generar o completar corriendo el seeder de nuevo; no borra nada existente.
