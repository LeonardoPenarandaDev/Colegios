# Genera los 3 manuales en HTML (luego print.js los convierte a PDF).
import os, html

HERE = os.path.dirname(os.path.abspath(__file__))
FECHA = "Diciembre de 2026"
COLEGIO = "Institución Educativa Emunah"

CSS = """
@page { size: Letter; margin: 18mm 18mm 20mm 18mm; }
* { box-sizing: border-box; }
body { font-family: 'Segoe UI', Calibri, Arial, sans-serif; color: #1e293b; font-size: 10.5pt; line-height: 1.5; margin: 0; }
.cover { height: 238mm; display: flex; flex-direction: column; justify-content: space-between; page-break-after: always;
  background: linear-gradient(135deg, #c026d3 0%, #6366f1 100%); color: #fff; margin: -18mm -18mm 0 -18mm; padding: 30mm 22mm 22mm; }
.cover .kicker { font-size: 11pt; letter-spacing: .18em; text-transform: uppercase; opacity: .85; }
.cover h1 { font-size: 34pt; line-height: 1.1; margin: 10mm 0 6mm; font-weight: 700; }
.cover .sub { font-size: 14pt; opacity: .95; max-width: 140mm; }
.cover .meta { font-size: 10.5pt; opacity: .9; border-top: 1px solid rgba(255,255,255,.5); padding-top: 5mm; }
.toc { page-break-after: always; }
.toc h2 { border: none; }
.toc ol { padding-left: 6mm; font-size: 11.5pt; } .toc li { margin: 2.2mm 0; }
.toc li a { color: #1e293b; text-decoration: none; }
h2 { font-size: 17pt; color: #4338ca; border-bottom: 2px solid #e0e7ff; padding-bottom: 2mm; margin: 0 0 4mm; page-break-before: always; }
h2.first { page-break-before: avoid; }
h3 { font-size: 12.5pt; color: #0f172a; margin: 6mm 0 2mm; page-break-after: avoid; }
h4 { font-size: 11pt; color: #334155; margin: 4mm 0 1mm; page-break-after: avoid; }
p { margin: 1.5mm 0 2.5mm; }
.ruta { display: inline-block; background: #eef2ff; color: #3730a3; border-radius: 4px; padding: 0 2mm; font-weight: 600; font-size: 9.5pt; }
ol.pasos { counter-reset: paso; list-style: none; padding-left: 0; margin: 2mm 0 3mm; }
ol.pasos > li { counter-increment: paso; position: relative; padding-left: 9mm; margin: 1.6mm 0; page-break-inside: avoid; }
ol.pasos > li::before { content: counter(paso); position: absolute; left: 0; top: .2mm; width: 6mm; height: 6mm; border-radius: 50%;
  background: #6366f1; color: #fff; font-size: 8.5pt; font-weight: 700; text-align: center; line-height: 6mm; }
ul { margin: 1.5mm 0 3mm; padding-left: 6mm; } ul li { margin: .8mm 0; }
.nota, .aviso, .tip { border-radius: 6px; padding: 3mm 4mm; margin: 3mm 0; page-break-inside: avoid; font-size: 10pt; }
.nota { background: #eff6ff; border-left: 4px solid #3b82f6; }
.tip { background: #ecfdf5; border-left: 4px solid #10b981; }
.aviso { background: #fff7ed; border-left: 4px solid #f97316; }
.nota b:first-child, .aviso b:first-child, .tip b:first-child { display: block; margin-bottom: .5mm; }
figure { margin: 3mm 0 4mm; page-break-inside: avoid; text-align: center; }
figure img { max-width: 100%; max-height: 105mm; border: 1px solid #cbd5e1; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
figcaption { font-size: 8.5pt; color: #64748b; margin-top: 1mm; font-style: italic; }
table { width: 100%; border-collapse: collapse; margin: 2mm 0 4mm; font-size: 9.5pt; page-break-inside: auto; }
th { background: #eef2ff; color: #3730a3; text-align: left; padding: 1.8mm 2.5mm; font-weight: 600; }
td { border-bottom: 1px solid #e2e8f0; padding: 1.6mm 2.5mm; vertical-align: top; }
tr { page-break-inside: avoid; } thead { display: table-header-group; } thead tr { page-break-after: avoid; }
table { page-break-before: auto; } h3 + table, p + table { margin-top: 2mm; }
code { font-family: Consolas, monospace; background: #f1f5f9; padding: 0 1mm; border-radius: 3px; font-size: 9.5pt; }
.faq dt { font-weight: 700; margin-top: 3mm; color: #0f172a; page-break-after: avoid; }
.faq dd { margin: 1mm 0 0 0; }
"""

def ruta(*partes):
    return '<span class="ruta">' + " › ".join(partes) + "</span>"

def fig(img, cap):
    return f'<figure><img src="img/{img}.png"><figcaption>{cap}</figcaption></figure>'

def pasos(*items):
    return '<ol class="pasos">' + "".join(f"<li>{i}</li>" for i in items) + "</ol>"

def lista(*items):
    return "<ul>" + "".join(f"<li>{i}</li>" for i in items) + "</ul>"

def nota(t, titulo="Importante"):
    return f'<div class="nota"><b>{titulo}</b>{t}</div>'

def tip(t, titulo="Consejo"):
    return f'<div class="tip"><b>{titulo}</b>{t}</div>'

def aviso(t, titulo="Atención"):
    return f'<div class="aviso"><b>{titulo}</b>{t}</div>'

def tabla(cab, filas):
    h = "<table><thead><tr>" + "".join(f"<th>{c}</th>" for c in cab) + "</tr></thead><tbody>"
    for f in filas:
        h += "<tr>" + "".join(f"<td>{c}</td>" for c in f) + "</tr>"
    return h + "</tbody></table>"

def faq(*pares):
    return '<dl class="faq">' + "".join(f"<dt>{q}</dt><dd>{a}</dd>" for q, a in pares) + "</dl>"

def documento(titulo, subtitulo, publico, secciones, nombre):
    toc = "".join(f'<li><a href="#s{i}">{t}</a></li>' for i, (t, _) in enumerate(secciones, 1))
    cuerpo = ""
    for i, (t, contenido) in enumerate(secciones, 1):
        cls = ' class="first"' if i == 1 else ""
        cuerpo += f'<h2 id="s{i}"{cls}>{i}. {t}</h2>\n{contenido}\n'
    doc = f"""<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>{html.escape(titulo)}</title><style>{CSS}</style></head><body>
<section class="cover">
  <div><div class="kicker">{COLEGIO} · Sistema de gestión educativa</div>
  <h1>{titulo}</h1><div class="sub">{subtitulo}</div></div>
  <div class="meta">Dirigido a: {publico}<br>Versión 1.0 · {FECHA}</div>
</section>
<section class="toc"><h2>Contenido</h2><ol>{toc}</ol></section>
{cuerpo}
</body></html>"""
    with open(os.path.join(HERE, nombre), "w", encoding="utf-8") as f:
        f.write(doc)

# ---------------------------------------------------------------- comunes
def ingreso(prefijo, usuario_ej, rol_txt):
    return f"""
<p>El sistema se usa desde cualquier navegador (Chrome, Edge, Firefox) en computador, tableta o celular. No requiere instalar nada.</p>
{pasos("Abra la dirección del sistema que le entregó la institución.",
       f"Escriba su <b>usuario</b>. {usuario_ej}",
       "Escriba su <b>contraseña</b>. Puede pulsar el ícono del ojo para verla mientras la escribe.",
       f"Pulse <b>Ingresar a la plataforma</b>. El sistema reconoce automáticamente que usted es {rol_txt}; no tiene que elegir ningún tipo de usuario.")}
{fig("login", "Pantalla de ingreso al sistema")}
<h3>¿Olvidó su contraseña?</h3>
<p>En la pantalla de ingreso pulse <b>¿Olvidaste tu contraseña?</b>, escriba el correo que tiene registrado en la institución y siga el enlace que le llegará por correo para crear una nueva. Si no tiene correo registrado, pida en Secretaría que le restablezcan la contraseña.</p>
{nota("Cuando reciba una contraseña temporal, cámbiela la primera vez que entre (vea la sección <i>Mi cuenta</i>). No comparta su contraseña con nadie.", "Seguridad")}
"""

def cuenta(prefijo):
    return f"""
<p>Al pulsar su nombre o su foto (arriba a la derecha) se abre el menú de su cuenta:</p>
{tabla(["Opción", "Para qué sirve"], [
    ["Buzón de mensajes", "Mensajes internos: recibidos, enviados y redactar (vea la sección <i>Mensajes</i>)."],
    ["Cambiar clave", "Escriba su contraseña actual y la nueva dos veces. Al guardar, la próxima vez entrará con la nueva."],
    ["Cambiar foto", "Suba una foto (JPG o PNG). Se verá en la parte superior, en su tarjeta de inicio y en su carnet."],
    ["Lista de reportes", "Reúne en una sola página todas las consultas, listados y documentos imprimibles a los que usted tiene acceso, agrupados por tema. Escriba en el buscador (por ejemplo <i>certificado</i>, <i>asistencia</i> o <i>notas</i>) o filtre por formato: <b>En pantalla</b>, <b>Imprimible</b> o <b>CSV / Excel</b>. Cada tarjeta lo lleva directo a la pantalla del reporte."],
    ["Cerrar sesión", "Salga siempre al terminar, sobre todo en computadores compartidos."],
])}
{fig(prefijo + "-clave", "Cambio de contraseña") if prefijo == "adm" else ""}
<h3>Modo claro y modo oscuro</h3>
<p>El botón de la luna 🌙 (o del sol ☀️), en la barra superior junto a la campana, cambia la apariencia entre <b>modo claro</b> y <b>modo oscuro</b>. Si nunca lo pulsa, el sistema usa el mismo modo que tenga configurado su computador o celular. Los documentos para imprimir siempre salen en claro.</p>
<p>Las demás opciones de ese menú (videotutoriales, manual del usuario, capacitaciones, contáctenos, términos) aún aparecen como <b>“Próximamente”</b>.</p>
"""


def mensajes(a_quien, masivo=""):
    return f"""
<p>El sistema tiene un buzón de mensajes interno para comunicarse dentro de la institución. Se abre desde {ruta("Cuenta", "Buzón de mensajes")} (menú de su nombre), con el botón ✉️ de la derecha o desde <i>Mensajes recientes</i> en el inicio.</p>
<h3>Saber si tiene mensajes nuevos</h3>
<p>La <b>campana 🔔</b> de la barra superior muestra un número con los mensajes sin leer; al pulsarla verá quién le escribió y el asunto. En el buzón, los mensajes sin leer aparecen resaltados con un punto de color.</p>
<h3>Escribir un mensaje</h3>
{pasos("En el buzón pulse <b>Redactar</b>.",
       "En <b>Para</b>, escriba en el buscador un nombre, grupo o área y marque a las personas. Las elegidas aparecen arriba; pulse la ✕ de cada una para quitarla.",
       "Escriba el <b>asunto</b> y el <b>mensaje</b>. Si quiere, adjunte un archivo (máximo 10 MB).",
       "Pulse <b>Enviar</b>.")}
<p><b>¿A quién puede escribir?</b> {a_quien}</p>
{masivo}
<h3>Leer y responder</h3>
{lista("Al abrir un mensaje se ve la conversación completa, con las respuestas en orden.",
       "Escriba en el recuadro de abajo y pulse <b>Responder</b>: la respuesta le llega a quien le escribió.",
       "En sus mensajes enviados verá si ya fueron leídos (<i>✓✓ Leído</i>), o cuántos destinatarios los leyeron en un envío a varias personas.",
       "<b>Eliminar</b> quita el mensaje solo de su buzón; los demás lo siguen viendo.",
       "<b>Marcar como no leído</b> lo deja pendiente para revisarlo después.")}
{nota("Cuando un mensaje se envía a varias personas, cada destinatario no ve los nombres de los demás, y si responde, solo le llega a quien lo envió.", "Privacidad")}
"""

# ======================================================= MANUAL ADMINISTRATIVO
adm = []
adm.append(("Introducción", f"""
<p>Este manual explica, paso a paso, cómo usar el sistema de gestión educativa de la {COLEGIO} desde los perfiles <b>Directivo</b> y <b>Administrativo</b>. Estos perfiles administran toda la información del colegio: estructura académica, personal, estudiantes, notas, boletines, comportamiento, documentos oficiales y finanzas.</p>
<h3>Perfiles del sistema</h3>
{tabla(["Perfil", "Qué hace en el sistema"], [
    ["<b>Directivo</b>", "Acceso total a todos los menús, incluido Financiero. Es el único que puede otorgar o quitar permisos a otros usuarios."],
    ["<b>Administrativo</b>", "Mismo menú que el Directivo para la operación diaria. El menú <b>Financiero</b> solo le aparece si un Directivo le otorgó ese permiso."],
    ["Docente", "Registra notas de sus propias asignaciones, comportamiento, planeación y seguimiento. Tiene su propio manual."],
    ["Estudiante", "Consulta su horario, notas, comportamiento, recursos y estado de cuenta. Tiene su propio manual."],
    ["Acudiente", "Consulta la misma información de los estudiantes a su cargo. Comparte el manual de estudiantes."],
])}
<h3>Cómo está organizado el menú</h3>
{tabla(["Menú", "Contenido"], [
    ["Académico", "Datos del colegio, asignación de docentes y horarios, documentos institucionales, recursos, planeación, desempeños, seguimiento, calificaciones, boletines, actas, histórico, estadísticas y estímulos."],
    ["Administrativo", "Hojas de vida del personal, estudiantes y matrículas, acudientes, constancias, certificados, graduados, listas, directorios y permisos de acceso."],
    ["Financiero", "Ingresos (cobros, becas, recibos, pagos), egresos (compras, nómina, caja menor) y contabilidad general."],
    ["Comportamiento", "Asistencia, retardos, permisos, disciplina, citaciones, remisiones, orientación, enfermería y actas de convivencia."],
    ["S.G.C.", "Sistema de gestión de calidad: caracterizaciones, manual de calidad, auditorías, sugerencias, riesgos y acciones de mejora."],
    ["Varios", "Elecciones escolares, consejos, web institucional, carnets y paz y salvo."],
])}
{tip("Si es la primera vez que configura el sistema para un año lectivo, siga el orden de las secciones 3 a 6 de este manual: primero la estructura del colegio, luego el personal, después los estudiantes y por último las calificaciones.", "Orden recomendado")}
"""))

adm.append(("Primeros pasos", ingreso("adm", "Para el personal, el usuario es normalmente su número de documento.", "Directivo o Administrativo") + f"""
<h3>La pantalla de inicio</h3>
{fig("adm-dashboard", "Pantalla de inicio del Directivo")}
{lista("<b>Barra superior:</b> nombre y escudo del colegio (pulse ahí para volver siempre al inicio), año lectivo vigente, menús principales, campana de notificaciones y su cuenta.",
       "<b>Banner informativo:</b> imagen destacada que ven todos los usuarios al entrar.",
       "<b>Perfil de usuario:</b> su nombre, rol y un código QR personal.",
       "<b>Novedades y recursos:</b> avisos institucionales en carrusel.",
       "<b>Accesos rápidos:</b> enlaces directos a las pantallas más usadas.",
       "<b>Resumen de actividad:</b> próximos eventos y mensajes.")}
<h3>Personalizar la pantalla de inicio (modo edición)</h3>
<p>Solo Directivos y Administrativos pueden modificar lo que todos ven al entrar.</p>
{pasos("En el inicio pulse <b>Activar modo edición</b>.",
       "<b>Avisos:</b> edite el título, el mensaje, el color o el orden de cada aviso; elimínelo o agregue uno nuevo al final.",
       "<b>Accesos rápidos:</b> cambie el ícono, el texto y el enlace de cada acceso, o agregue nuevos.",
       "<b>Banner:</b> suba o reemplace la imagen, agregue un enlace opcional (a dónde lleva al hacer clic) y un texto alternativo. Puede desactivarlo sin borrarlo.",
       "Al terminar, salga del modo edición para ver el resultado tal como lo verán los demás.")}
<h3>Uso desde el celular</h3>
<p>En pantallas pequeñas el menú se reemplaza por un botón de tres rayas (☰) en la parte superior. Al pulsarlo se despliegan los mismos menús en forma de lista.</p>
<h3>Mi cuenta</h3>{cuenta("adm")}
"""))

adm.append(("Configuración del colegio", f"""
<p>Antes de matricular estudiantes o registrar notas, el colegio debe tener definida su estructura. Todo esto está en {ruta("Académico", "Colegio")}.</p>
<h3>Datos generales</h3>
<p>{ruta("Académico", "Colegio", "Datos generales")}: nombre oficial, resolución de aprobación, dirección, teléfono, correo, sitio web, <b>año lectivo actual</b>, <b>logo</b> y <b>calificación mínima de aprobación</b> (escala 0.0 a 5.0).</p>
{fig("adm-datos-generales", "Datos generales del colegio")}
{nota("Estos datos aparecen en el encabezado del sistema, el pie de página y en <b>todos los documentos imprimibles</b> (boletines, constancias, certificados, carnets, actas). Revíselos con cuidado. El año lectivo que defina aquí es el que el sistema usa por defecto en todas las pantallas.")}
<h3>Estructura académica</h3>
<p>Cada pantalla de {ruta("Académico", "Colegio")} funciona igual: un formulario arriba para <b>agregar</b> y una tabla abajo con los botones <b>Editar</b> y <b>Eliminar</b>. Complételas en este orden:</p>
{tabla(["Pantalla", "Qué registra", "Ejemplo"], [
    ["Sede", "Cada sede física, con dirección y teléfono. Marque cuál es la principal.", "Sede principal"],
    ["Jornadas", "Jornadas con su hora de inicio y fin.", "Mañana, 7:00 a 12:30"],
    ["Especialidades", "Modalidades o énfasis, si el colegio los tiene.", "Académica, Técnica"],
    ["Grados", "Grados con su nivel y orden.", "Sexto (Básica secundaria)"],
    ["Cursos", "La oferta de un grado en una sede y jornada para un año lectivo. No se puede repetir la misma combinación.", "Sexto · Sede principal · Mañana · 2026"],
    ["Grupos", "La sección concreta dentro de un curso, con su director de grupo opcional.", "601, 602"],
    ["Áreas", "Las áreas o asignaturas que se evalúan.", "Matemáticas, Español"],
])}
{fig("adm-grupos", "Grupos del colegio")}
<h3>Asignación académica</h3>
<p>En {ruta("Académico", "Asignación")} se define quién enseña qué, dónde y cuándo:</p>
{tabla(["Pantalla", "Uso"], [
    ["Plan de estudios", "Horas semanales de cada área por grado."],
    ["Por docente / Por curso", "Asigna un <b>docente</b> a un <b>área</b> en un <b>grupo</b>. Es la pantalla más importante: de ella depende qué planillas ve cada docente. Las dos pestañas muestran la misma información agrupada de forma distinta."],
    ["Titulares", "Docente director de cada grupo."],
    ["Jefe de área", "Docente responsable de cada área."],
    ["Horario", "Día y hora de cada asignación."],
])}
{fig("adm-asignaciones", "Asignaciones agrupadas por docente")}
{nota("Al guardar un bloque del horario, el sistema verifica que el mismo grupo ni el mismo docente tengan ya otra clase a esa hora, y avisa si hay un cruce.", "Validación de cruces de horario")}
{fig("adm-horarios", "Horario de clases")}
"""))

adm.append(("Personal: directivos, administrativos y docentes", f"""
<p>Se maneja desde {ruta("Administrativo", "Directivos")}, {ruta("Administrativo", "Administrativos")} y {ruta("Administrativo", "Docentes")}. Las tres pantallas funcionan igual, cada una filtrada por su tipo de personal.</p>
{fig("adm-personal-docentes", "Hojas de vida de docentes")}
<h3>Registrar a una persona nueva</h3>
{pasos("Entre a la pantalla del tipo de personal correspondiente y pulse para agregar.",
       "Llene la hoja de vida. Está dividida en secciones que se despliegan: <b>datos personales</b>, <b>datos laborales</b> (sede, cargo, decreto, escalafón, área, jornada, tipo de vinculación, EPS…), <b>datos académicos</b> por nivel (primaria a doctorado), otros estudios, contactos de emergencia y permisos especiales de publicación web.",
       "En <b>contraseña</b> puede escribir la contraseña inicial que desee. Si la deja vacía, el sistema genera una temporal y se la muestra en pantalla: anótela y entréguesela a la persona.",
       "Guarde. El sistema crea automáticamente la cuenta de ingreso: el <b>usuario es el número de documento</b>.")}
<h3>Otras acciones</h3>
{lista("<b>🖨 Imprimir hoja de vida:</b> genera la hoja de vida en formato carta para imprimir o guardar como PDF.",
       "<b>Seguimiento:</b> bitácora de anotaciones con fecha sobre cada persona. El sistema registra quién escribió cada anotación.",
       "<b>Restablecer contraseñas</b> (solo docentes): genera una contraseña temporal nueva cuando un docente olvida la suya.",
       f"<b>Directorios</b> ({ruta('Administrativo', 'Directorios')}): acceso rápido a estas mismas listas.")}
{nota("Los docentes ven su hoja de vida en modo <b>solo lectura</b>. Si necesitan corregir un dato, deben pedirlo a un Administrativo.")}
"""))

adm.append(("Estudiantes, matrículas y acudientes", f"""
<h3>Ficha del estudiante</h3>
<p>{ruta("Administrativo", "Estudiante", "Listar")} (también <i>Información general</i>) muestra todos los estudiantes, con un buscador por nombre o documento.</p>
{fig("adm-estudiantes-listar", "Listado de estudiantes")}
{pasos("Pulse para agregar un estudiante nuevo.",
       "Llene los datos básicos: tipo y número de documento (no se puede repetir), nombres, apellidos, fecha de nacimiento.",
       "Despliegue las secciones adicionales, que siguen el formulario oficial de matrícula (SIMAT): identificación, nacimiento, residencia y contacto, salud (RH, EPS, SISBEN), condiciones especiales (discapacidad, etnia, víctima del conflicto) y beneficios (transporte, restaurante, repitente, institución de procedencia).",
       "Guarde.")}
<h3>Matricular</h3>
<p>{ruta("Administrativo", "Estudiante", "Matrícula año actual")} (o <i>Matrícula próximo año</i> para prematricular):</p>
{pasos("Seleccione el estudiante y el grupo.", "Guarde. La matrícula queda en estado <b>Activo</b>.",
       "Cuando corresponda, cambie el estado a <b>Retirado</b>, <b>Graduado</b> o <b>Trasladado</b>.")}
{fig("adm-matricula", "Matrícula del año actual")}
{nota("Solo los estudiantes con matrícula activa en un grupo aparecen en las planillas de notas, los boletines, la asistencia y en su propio horario.")}
<p><b>Reubicar</b> ({ruta("Administrativo", "Estudiante", "Reubicar")}): cambia a un estudiante de grupo dentro del mismo año, sin crear una matrícula nueva.</p>
<h3>Claves de acceso del estudiante</h3>
<p>{ruta("Administrativo", "Estudiante", "Claves de acceso")}: para que un estudiante pueda entrar al sistema.</p>
{pasos("Busque al estudiante y pulse <b>Crear acceso</b>.",
       "Escriba la contraseña inicial o déjela vacía para que el sistema genere una temporal.",
       "Entregue al estudiante su usuario (<b>su número de documento</b>) y la contraseña.",
       "Si la olvida, use <b>Restablecer contraseña</b> en la misma pantalla.")}
{fig("adm-claves-acceso", "Claves de acceso de estudiantes")}
<p><b>Control de acceso</b> ({ruta("Administrativo", "Estudiante", "Control de acceso")}): activa o bloquea el ingreso de un estudiante sin borrar su cuenta ni su información. Un estudiante bloqueado no puede iniciar sesión.</p>
<h3>Acudientes</h3>
<p>{ruta("Administrativo", "Estudiante", "Acudientes")} muestra cada estudiante con sus acudientes vinculados.</p>
{fig("adm-acudientes", "Acudientes vinculados a cada estudiante")}
{pasos("En el estudiante, pulse <b>+ Agregar acudiente</b>.",
       "<b>Si el acudiente es nuevo:</b> llene su nombre, documento, parentesco (Padre, Madre, Hermano(a), Abuelo(a), Tío(a), Tutor legal, Otro), teléfonos, dirección, nivel educativo y ocupación. Pulse <b>Crear y vincular</b>. Su usuario será su número de documento.",
       "<b>Si el acudiente ya tiene cuenta</b> (por ejemplo, tiene otro hijo en el colegio): use la opción <b>Vincular</b> e indique su usuario o documento. Así un mismo acudiente ve a todos sus hijos con una sola cuenta.",
       "Para corregir sus datos o el parentesco, despliegue el panel del acudiente y pulse <b>Guardar datos del acudiente</b>.",
       "<b>Desvincular</b> quita el acceso del acudiente a ese estudiante (no borra la cuenta). <b>Restablecer contraseña</b> le genera una nueva.")}
{nota("Un acudiente solo puede ver la información de los estudiantes que tenga vinculados aquí. Si un acudiente dice que no ve a su hijo, revise esta pantalla.")}
<p><b>Centros de interés:</b> catálogo de actividades extracurriculares (por ahora solo el listado).</p>
"""))

adm.append(("Calificaciones y boletines", f"""
<h3>Paso 1 — Crear y habilitar los períodos</h3>
<p>{ruta("Académico", "Calificaciones", "Habilitar")}: cree los períodos del año (nombre, año lectivo, orden, fechas).</p>
{fig("adm-periodos", "Períodos académicos con sus dos interruptores")}
<p>Cada período tiene dos interruptores independientes:</p>
{tabla(["Interruptor", "Efecto"], [
    ["<b>Notas</b>", "Si está habilitado, los docentes pueden registrar y modificar notas de ese período. Desactívelo para cerrar el período."],
    ["<b>Boletines</b>", "Si está habilitado, se pueden generar e imprimir los boletines oficiales de ese período."],
])}
<h3>Paso 2 — Registro de notas (planillas)</h3>
<p>{ruta("Académico", "Calificaciones", "Consultar planillas")}: seleccione una asignación (área · grupo · docente) y un período. Aparecen todos los estudiantes matriculados en el grupo.</p>
{fig("adm-planillas", "Planilla de calificaciones")}
{lista("Las notas van de <b>0.0 a 5.0</b>.",
       "Las notas por debajo de la calificación mínima de aprobación se resaltan en rojo.",
       "La columna <b>Observación</b> corresponde a las <i>observaciones académicas</i>; aparecen en el boletín.",
       "Pulse <b>Guardar planilla</b> al terminar.")}
{tip("Normalmente cada docente registra sus notas. Los Directivos y Administrativos pueden ver y corregir cualquier planilla, también de años anteriores (<i>Histórico › Editar calificaciones</i>). Si el período está cerrado, reábralo primero en <i>Habilitar</i>.")}
<h3>Paso 3 — Revisar y generar boletines</h3>
{tabla(["Pantalla", "Uso"], [
    [ruta("Boletines", "Preinforme"), "Tabla de todo el grupo (estudiantes × áreas) para revisar antes de oficializar. Siempre disponible."],
    [ruta("Boletines", "Generar boletines"), "Lista los estudiantes del grupo con un botón <b>Imprimir boletín</b> para cada uno. Solo funciona si el período tiene <i>Boletines</i> habilitado."],
    [ruta("Boletines", "Consolidados"), "Promedio de cada área sumando todos los períodos del año."],
])}
{fig("adm-boletines-generar", "Generar boletines: un botón por estudiante")}
{fig("adm-boletin-individual", "Boletín individual listo para imprimir o guardar como PDF")}
<p>El boletín individual incluye el membrete del colegio, los datos del estudiante, la nota y el docente de cada área, las observaciones, el promedio general y espacios de firma. Pulse <b>Imprimir / Guardar como PDF</b>.</p>
{nota("Los estudiantes y acudientes <b>no</b> pueden ver ni imprimir el boletín oficial; solo consultan sus notas en una tabla sencilla. El boletín oficial lo entrega la institución.")}
<h3>Histórico, estadísticas y estímulos</h3>
{tabla(["Pantalla", "Uso"], [
    ["Histórico › Libro final / Consolidado", "Consolidados de cualquier año lectivo anterior."],
    ["Histórico › Rendimiento final", "Promedios y aprobación por área para el año completo."],
    ["Histórico › Libro de matrícula", "Listado imprimible de matrículas por grupo y año."],
    ["Histórico › Libro de diplomas", "Registro imprimible de todos los graduados."],
    ["Histórico › Antes de Webcolegios", "Archivo para subir registros anteriores a este sistema."],
    ["Estadísticas › Rendimiento", "Promedio, aprobados, reprobados y porcentaje de aprobación por área, por grupo y período."],
    ["Estadísticas › Gráficas", "Las mismas cifras en gráficas de barras."],
    ["Estímulos › Cuadro de honor", "Los 3 mejores promedios del grupo en el período."],
    ["Estímulos › Mención de honor", "Todos los estudiantes con promedio superior a 4.5."],
])}
{fig("adm-graficas", "Estadísticas en gráficas")}
"""))

adm.append(("Gestión académica", f"""
<h3>Documentos institucionales</h3>
<p>{ruta("Académico", "Documentos")}: repositorio de archivos para el P.E.I., S.I.E.E., Manual de convivencia, Planes de área (por área), Proyectos y Plan de aula (por asignación). En cada uno: escriba un título y una descripción, adjunte el archivo y pulse subir. Desde la tabla se puede ver, descargar o eliminar.</p>
{fig("adm-documentos-pei", "Repositorio de documentos (ejemplo: P.E.I.)")}
<p><b>P.I.A.R.</b> ({ruta("Académico", "Documentos", "P.I.A.R.")}): planes individuales de ajustes razonables para estudiantes con necesidades especiales: estudiante, diagnóstico, ajustes, responsable, fecha y documento adjunto opcional.</p>
<h3>Recursos</h3>
{tabla(["Recurso", "Qué se registra"], [
    ["Agenda de compromisos", "Título, descripción, fecha, responsable, grupo y estado (Pendiente / Cumplido)."],
    ["Guías/talleres", "Archivos para los estudiantes, vinculados a una asignación (área y grupo)."],
    ["Videoconferencia", "Título, fecha y hora, enlace a la reunión y asignación opcional."],
    ["Sitios sugeridos", "Enlaces web recomendados, con área opcional."],
])}
<p>Los estudiantes ven las guías, videoconferencias y compromisos de <b>su propio grupo</b>, y los sitios sugeridos.</p>
<h3>Planeación</h3>
<p>{ruta("Académico", "Planeación")}: <b>Calendario académico</b> y <b>Cronograma de actividades</b> (título, descripción, fecha de inicio y fin, responsable). Todos los usuarios los pueden consultar; solo el personal los modifica.</p>
{fig("adm-calendario", "Calendario académico")}
<h3>Desempeños / D.B.A.</h3>
<p><b>Editar:</b> banco de desempeños por área, grado, período y nivel. <b>Seguimiento:</b> tabla que muestra cuántos desempeños hay registrados por área y grado, útil para detectar vacíos.</p>
<h3>Seguimiento académico</h3>
<p><b>Registrar</b> anotaciones generales sobre el proceso de un estudiante y <b>Faltas académicas</b>, ambas con fecha y descripción. Los acudientes ven el seguimiento de sus hijos.</p>
<h3>Actas</h3>
<p>{ruta("Académico", "Actas")}: comisión de evaluación, compromiso académico, nivelación y reuniones varias. Las de convivencia, consejos y auditoría funcionan igual. Cada acta registra fecha, <b>asistentes (un nombre por línea)</b>, desarrollo y compromisos. El botón <b>🖨 Imprimir / PDF</b> genera el acta con membrete y una línea de firma por cada asistente.</p>
"""))

adm.append(("Documentos oficiales e impresos", f"""
<p>Todos los documentos se generan con el membrete real del colegio. Al abrirlos, pulse <b>Imprimir / Guardar como PDF</b>: se abre la ventana de impresión del navegador, donde puede elegir la impresora o la opción <i>Guardar como PDF</i>.</p>
{tabla(["Documento", "Ubicación", "Detalle"], [
    ["Constancias", "Administrativo › Constancia", "De estudio, de desempeño, de servicio social y laboral."],
    ["Certificado de estudios", "Administrativo › Certificado de estudios", "Por estudiante (historial completo), por grupo, o de validación."],
    ["Diploma", "Administrativo › Graduados › Diploma", "Individual por graduado."],
    ["Acta de grado", "Administrativo › Graduados › Acta de grado", "Lista de graduados del año."],
    ["Tarjeta de invitación", "Administrativo › Graduados", "Con fecha, hora y lugar de la ceremonia."],
    ["Listas", "Administrativo › Listas", "Control de asistencia en blanco por grupo, lista de uso general, asistencia a capacitación y cumpleañeros del mes."],
    ["Carnets", "Varios › Carnet", "Para directivos/administrativos, docentes y estudiantes, con foto y código QR."],
    ["Paz y salvo", "Varios › Paz y salvo institucional", "Para personal y para estudiantes."],
    ["Observador del alumno", "Comportamiento › Disciplina", "Historial completo de faltas de un estudiante."],
    ["Citación al acudiente", "Comportamiento › Citación del acudiente", "Documento de citación con membrete."],
])}
{fig("adm-constancia", "Selección del estudiante para una constancia de estudio")}
{aviso("Las constancias, certificados y paz y salvo los <b>vende la institución</b>. Por eso los estudiantes y acudientes no pueden generarlos desde su cuenta: deben solicitarlos en Secretaría, donde se generan desde estas pantallas.", "Documentos con costo")}
{fig("adm-carnet-estudiantes", "Carnet de estudiantes")}
"""))

adm.append(("Comportamiento y convivencia", f"""
{tabla(["Pantalla", "Uso"], [
    ["Citación del acudiente", "Registra la citación (estudiante, motivo, fecha) con estado Pendiente / Atendida e imprime el documento de citación."],
    ["Control de ingreso/salida", "Hora de entrada y salida diaria de cada estudiante. Se puede filtrar por fecha."],
    ["Inasistencia de docentes", "Docente, fecha, motivo y si fue justificada. Incluye el consolidado."],
    ["Inasistencia de estudiantes", "Registre estudiante y fecha. Desde la misma tabla se marca la <b>justificación</b> con el botón <i>Justificar</i>."],
    ["Retardos", "Estudiante, fecha, hora de llegada y observación."],
    ["Solicitud de permiso", "Permisos de directivos, administrativos, docentes y estudiantes, con estado Pendiente / Aprobado / Rechazado. Aquí llegan las solicitudes que hacen estudiantes y acudientes desde su cuenta, para aprobarlas o rechazarlas."],
    ["Salida pedagógica", "Salidas grupales: grupo, destino, docente responsable y estado."],
    ["Disciplina", "Faltas Leve / Grave / Gravísima con descripción y medida pedagógica. Las vistas de consolidado, listado de faltas, medidas y observaciones muestran los mismos registros. Incluye el <b>Observador del alumno</b> imprimible."],
    ["Remisiones", "Remisión de un estudiante (por ejemplo, a orientación) con motivo y estado."],
    ["Orientación escolar", "Registro de sesiones y agenda de remisiones pendientes y atendidas."],
    ["Enfermería", "Atenciones: motivo, atención brindada y si se envió a casa."],
    ["Organización del aula", "Puesto asignado a cada estudiante dentro de su grupo."],
    ["Comité de convivencia", "Actas del comité, imprimibles con firmas."],
    ["Diario de campo", "Notas de los docentes por grupo. Cada docente ve solo las suyas."],
])}
{fig("adm-inasistencias", "Inasistencia de estudiantes, con justificación en la misma tabla")}
{fig("adm-disciplina", "Registro de disciplina")}
{nota("Las inasistencias, retardos, faltas disciplinarias y citaciones que registre aquí las ven el estudiante y su acudiente desde sus cuentas, en modo de solo lectura.")}
"""))

adm.append(("Financiero", f"""
{nota("El menú Financiero lo ve siempre el Directivo. Un Administrativo solo lo ve si un Directivo le dio el permiso en <i>Administrativo › Permisos de acceso</i> (vea la sección 12).", "Acceso")}
<h3>Ingresos: preparar los cobros</h3>
{pasos(f"{ruta('Financiero','Ingresos','Configuración inicial')}: cree los <b>conceptos de cobro</b> con nombre, periodicidad (Único, Mensual, Anual) y valor. Ejemplo: <i>Pensión mensual, $180.000</i>.",
       f"{ruta('Financiero','Ingresos','Becados')}: registre las becas (estudiante, porcentaje de descuento, motivo). El descuento se aplica <b>automáticamente</b> en los recibos nuevos mientras la beca esté activa.")}
<h3>Generar recibos y registrar pagos</h3>
<p>{ruta("Financiero", "Ingresos", "Generar recibos")}:</p>
{pasos("Seleccione el <b>estudiante</b> y el <b>concepto</b>.",
       "Revise el año lectivo, escriba una <b>referencia</b> (por ejemplo, el mes) y las fechas de emisión y vencimiento.",
       "Pulse <b>Generar recibo</b>. Aparece en la tabla como <b>Pendiente</b>.",
       "Cuando el acudiente pague, en la fila del recibo indique fecha, valor, método (Efectivo, Transferencia, Tarjeta, Otro), quién realizó el pago y una observación opcional. Pulse <b>Pagar</b>.",
       "Cuando la suma de los pagos alcanza el valor del recibo, pasa a <b>Pagado</b>. Se admiten abonos parciales.")}
{fig("adm-recibos", "Recibos generados y registro de pagos")}
<p><b>Comprobante de pago:</b> después de registrar un pago, o con <b>🖨 Imprimir recibo</b> en cualquier recibo pagado, se abre un comprobante diseñado para <b>impresora térmica de 80 mm</b>, con el membrete del colegio, el estudiante, el concepto, el valor, el método, quién pagó y quién recibió.</p>
{fig("adm-comprobante", "Comprobante de pago para impresora térmica de 80 mm")}
{tabla(["Otras pantallas de ingresos", "Uso"], [
    ["Retirados", "Cartera pendiente de estudiantes con matrícula retirada."],
    ["Consultas", "Estado de cuenta completo de un estudiante: todos sus recibos y pagos."],
    ["Histórico", "Recibos de un año lectivo con el total facturado frente al recaudado."],
])}
<h3>Egresos</h3>
{tabla(["Pantalla", "Uso"], [
    ["Configuración inicial", "Categorías de gasto (sirven también como centros de costo)."],
    ["Compras › Requisición", "Solicitudes de compra con valor estimado y estado (Pendiente, Aprobada, Rechazada)."],
    ["Compras › Proveedores", "Nombre, NIT, teléfono, dirección y contacto."],
    ["Compras › Orden de compras / Control", "Orden ligada a un proveedor, una categoría y (opcional) una requisición. Estado Pendiente, Recibida o Anulada."],
    ["Compras › Devoluciones", "Devoluciones sobre órdenes ya recibidas."],
    ["Nómina", "Empleado, mes, salario base, deducciones y neto, con estado Pendiente o Pagada."],
    ["Caja menor", "Entradas y salidas con el saldo calculado al instante."],
    ["Presupuesto de gastos", "Valor presupuestado por categoría y año, comparado con lo ejecutado."],
    ["Consultas / Histórico", "Órdenes por proveedor y libro cronológico de compras, nómina y caja menor."],
])}
<h3>General / Contable</h3>
{tabla(["Pantalla", "Uso"], [
    ["Tesorería", "Flujo de caja mes a mes: ingresos recaudados frente a egresos pagados, con saldo acumulado."],
    ["Presupuesto general", "Total de ingresos frente a egresos del año, con el balance."],
    ["Interfaz contable", "Descarga un archivo CSV con todos los movimientos del año para importarlo en el software contable."],
    ["Reportes financieros", "Estado de resultados: ingresos por concepto, egresos por categoría y resultado neto."],
])}
{fig("adm-tesoreria", "Tesorería: flujo de caja mensual")}
<p>Los estudiantes y acudientes ven su propio <b>estado de cuenta</b> (recibos y pagos) desde su cuenta, sin acceso al resto del módulo.</p>
"""))

adm.append(("S.G.C. y Varios", f"""
<h3>S.G.C. — Sistema de gestión de calidad</h3>
<p>La mayoría de pantallas de este menú son <b>repositorios de documentos</b> (subir, ver y eliminar archivos): caracterizaciones, manual de calidad, información documental, matrices, programa y plan de auditoría, listas de verificación, informes, contexto estratégico, programa de formación y formatos varios.</p>
{tabla(["Pantalla con registro propio", "Uso"], [
    ["Auditoría › Acta de apertura/cierre", "Actas imprimibles con firmas de los asistentes."],
    ["Buzón de sugerencias", "Sugerencias, quejas o felicitaciones (pueden ser anónimas), con estado y respuesta."],
    ["Mapa de riesgo y oportunidad", "Tipo, proceso, impacto, probabilidad, acción de mitigación y estado."],
    ["Acciones", "Acciones correctivas, preventivas o de mejora: hallazgo, responsable, fecha de compromiso y estado."],
    ["Formación › Lista de asistencia", "Planilla imprimible de asistencia a capacitaciones."],
])}
<h3>Varios</h3>
{tabla(["Pantalla", "Uso"], [
    ["Elecciones (personero, contralor, representantes)", "Una elección por año: registre los candidatos y sume votos con el botón <b>+1 voto</b>. El conteo se ve en tiempo real."],
    ["Consejo directivo / académico, Comité de alimentación", "Actas imprimibles con firmas."],
    ["Web institucional", "Galería de fotos, mensaje e imágenes de la página principal, circulares, normatividad, licitaciones, planeación y presupuesto."],
    ["Carnet", "Mi carnet digital y carnets del personal y estudiantes."],
    ["Paz y salvo institucional", "Certificados imprimibles para personal y estudiantes."],
])}
{fig("adm-elecciones", "Elección del personero")}
"""))

adm.append(("Permisos de acceso", f"""
<p>{ruta("Administrativo", "Permisos de acceso")} permite dar a un usuario Administrativo acceso a módulos restringidos, sin darle acceso total. Hoy el módulo restringido es <b>Financiero</b> (por ejemplo, para la persona de tesorería).</p>
{fig("adm-permisos-modulo", "Permisos de acceso por módulo")}
{pasos("Entre como <b>Directivo</b> (es el único perfil que puede otorgar o quitar permisos).",
       "Ubique al usuario Administrativo en la lista.", "Pulse la etiqueta <b>Financiero</b> en su fila: queda en verde, lo que significa que el permiso está otorgado. El sistema registra quién lo otorgó.",
       "Para quitarlo, pulse de nuevo la etiqueta (queda en gris). El menú Financiero desaparece para ese usuario, y aunque intente entrar escribiendo la dirección, el sistema se lo impide.")}
"""))

adm.append(("Mensajes", mensajes(
    "A cualquier usuario del sistema: personal, docentes, estudiantes y acudientes.",
    nota("Además de personas, en <b>Envío masivo</b> puede elegir <i>Todos los docentes</i>, <i>Todo el personal</i>, o los <i>Estudiantes</i> o <i>Acudientes</i> de cualquier grupo. Útil para circulares, citaciones a reuniones de padres o avisos a un curso.", "Envío masivo"))))

adm.append(("Funciones en construcción", f"""
<p>Algunas opciones del menú aparecen pero muestran una página <b>“Próximamente”</b>. Todavía no están disponibles:</p>
{tabla(["Menú", "Opciones aún no disponibles"], [
    ["Académico", "Foros, Wiki/EVA, Pruebas online, Configurar/Imprimir formatos de seguimiento, Control y Extemporáneos de calificaciones, Evaluación institucional."],
    ["Administrativo", "Encuesta docente, Estadísticas (archivo plano, DANE, edades, egresados, visitas), SIMPADE."],
    ["Financiero", "Notificaciones de cobro."],
    ["Comportamiento", "Formatos de disciplina."],
    ["S.G.C.", "Encuestas, encuesta de necesidades y evaluación de formación."],
    ["Varios", "Recepción, mensajes de texto, notificaciones push, correos institucionales."],
    ["Cuenta", "Videotutoriales, manual, capacitaciones, contáctenos, términos y condiciones."],
])}
"""))

adm.append(("Preguntas frecuentes", faq(
    ("Un estudiante dice que no puede entrar.", "Revise en <i>Estudiante › Claves de acceso</i> que tenga acceso creado (si no, pulse <b>Crear acceso</b>), y en <i>Control de acceso</i> que no esté bloqueado. Si olvidó la contraseña, use <b>Restablecer contraseña</b>. Recuerde que su usuario es su número de documento."),
    ("Un docente no ve un grupo en su planilla.", "Falta la asignación. Créela en <i>Académico › Asignación › Por docente</i> (docente + área + grupo)."),
    ("Un docente no puede guardar notas.", "El período está cerrado. Habilite <b>Notas</b> en <i>Calificaciones › Habilitar</i>."),
    ("Un estudiante no aparece en la planilla o en los boletines.", "No tiene matrícula activa en ese grupo. Revise <i>Estudiante › Matrícula año actual</i>."),
    ("No me deja generar boletines.", "El período no tiene <b>Boletines</b> habilitado. Actívelo en <i>Calificaciones › Habilitar</i>. Mientras tanto puede revisar con el <i>Preinforme</i>."),
    ("Un acudiente no ve a su hijo.", "Vincúlelo en <i>Estudiante › Acudientes</i>. Si tiene varios hijos, use <b>Vincular</b> con su cuenta existente en vez de crearle otra."),
    ("Un Administrativo no ve el menú Financiero.", "Un Directivo debe otorgarle el permiso en <i>Administrativo › Permisos de acceso</i>."),
    ("¿Cómo saco un documento en PDF?", "En cualquier documento imprimible pulse <b>Imprimir / Guardar como PDF</b> y, en la ventana de impresión, elija como destino <i>Guardar como PDF</i>."),
    ("Un estudiante pide una constancia o certificado desde su cuenta.", "No es posible: esos documentos tienen costo y se generan en Secretaría desde <i>Administrativo › Constancia / Certificado de estudios</i>."),
)))

documento("Manual de usuario<br>Directivos y Administrativos",
          "Guía completa para administrar el colegio: estructura académica, personal, estudiantes, calificaciones, boletines, comportamiento, documentos y finanzas.",
          "Directivos, coordinadores, secretaría y personal administrativo", adm, "manual-administrativos.html")

# ============================================================= MANUAL DOCENTE
doc = []
doc.append(("Introducción", f"""
<p>Este manual explica cómo usar el sistema de gestión educativa de la {COLEGIO} con el perfil <b>Docente</b>. Desde su cuenta usted puede:</p>
{lista("Consultar su horario y sus asignaciones.", "Registrar las notas y observaciones de sus estudiantes.",
       "Consultar el preinforme de boletines de sus grupos.", "Subir planes de aula y guías o talleres para sus estudiantes.",
       "Registrar inasistencias, retardos, faltas disciplinarias y remisiones.", "Llevar el seguimiento académico, los desempeños y su diario de campo.",
       "Publicar videoconferencias y sitios web sugeridos.", "Consultar su hoja de vida y su carnet digital.")}
<h3>Su menú</h3>
{tabla(["Menú", "Contenido"], [
    ["Mi horario", "Sus asignaciones y su horario semanal."],
    ["Planeación", "Plan de aula, guías/talleres, calendario académico, cronograma y agenda de compromisos."],
    ["Calificaciones", "Planillas de notas, observaciones académicas y consulta de boletines."],
    ["Seguimiento", "Desempeños/DBA, seguimiento académico, faltas académicas y diario de campo."],
    ["Comportamiento", "Inasistencias, retardos, disciplina, remisiones, solicitud de permiso y organización del aula."],
    ["Recursos", "Videoconferencias y sitios sugeridos."],
    ["Mi información", "Su hoja de vida y su carnet digital."],
])}
"""))

doc.append(("Ingreso y pantalla de inicio", ingreso("doc", "Su usuario es su <b>número de documento</b>; la contraseña inicial se la entrega Secretaría.", "Docente") + f"""
<h3>Pantalla de inicio</h3>
{fig("doc-dashboard", "Pantalla de inicio del docente")}
<p>En el inicio verá su perfil con un código QR personal, los avisos institucionales y los accesos rápidos. Pulse el nombre del colegio (arriba a la izquierda) para volver siempre a esta pantalla. En el celular, los menús se abren con el botón ☰.</p>
<h3>Mi cuenta</h3>{cuenta("doc")}
"""))

doc.append(("Mi horario", f"""
<p>{ruta("Mi horario", "Ver mi horario")} muestra:</p>
{lista("<b>Mis asignaciones:</b> cada área que dicta y en qué grupo.", "<b>Horario semanal:</b> sus clases organizadas por día, con la hora, el área y el grupo.")}
{fig("doc-horario", "Mi horario")}
{nota("Si falta una asignación o el horario no es correcto, solicite la corrección a Coordinación. Las asignaciones y horarios los define la parte administrativa.")}
"""))

doc.append(("Registrar calificaciones", f"""
<h3>Registrar notas en la planilla</h3>
{pasos(f"Entre a {ruta('Calificaciones', 'Consultar/registrar planillas')}.",
       "En <b>Asignación</b> elija el área y el grupo. Solo aparecen sus propias asignaciones.",
       "En <b>Período</b> elija el período que va a calificar.",
       "Aparecen todos los estudiantes matriculados en el grupo. Escriba la nota de cada uno, de <b>0.0 a 5.0</b> (use coma o punto para los decimales).",
       "Si lo desea, escriba una <b>observación</b> para cada estudiante. Esta observación aparece en su boletín.",
       "Pulse <b>Guardar planilla</b>.")}
{fig("doc-planillas", "Planilla de calificaciones")}
{lista("Las notas por debajo de la mínima de aprobación se marcan en rojo, para identificarlas rápidamente.",
       "Puede volver a la planilla y corregir notas mientras el período esté abierto.")}
{aviso("Solo se pueden registrar notas en períodos <b>habilitados</b>. Cuando Coordinación cierra un período, ya no se pueden modificar las notas. Si necesita hacer una corrección después del cierre, solicítela a Coordinación.", "Períodos cerrados")}
<h3>Consultar boletines</h3>
<p>{ruta("Calificaciones", "Ver boletines")} muestra el <b>preinforme</b>: una tabla con las notas de todas las áreas de un grupo (de los grupos donde usted dicta clase). Sirve para revisar antes de que Coordinación genere los boletines oficiales.</p>
{fig("doc-preinforme", "Preinforme de un grupo")}
{nota("Los boletines oficiales los genera e imprime Coordinación o Secretaría; el perfil Docente solo puede consultarlos.")}
"""))

doc.append(("Planeación", f"""
<h3>Plan de aula y guías/talleres</h3>
{pasos(f"Entre a {ruta('Planeación', 'Plan de aula')} o {ruta('Planeación', 'Guías/talleres')}.",
       "Escriba un <b>título</b> y una <b>descripción</b>.", "Elija la <b>asignación</b> (área y grupo) a la que corresponde. Solo aparecen las suyas.",
       "Adjunte el archivo (PDF, Word, imagen…) y pulse subir.")}
{fig("doc-plan-aula", "Plan de aula")}
{tip("Las <b>guías y talleres</b> que suba para un grupo las ven los estudiantes de ese grupo en su sección <i>Recursos</i>. Es la forma de compartirles material de clase.")}
<h3>Calendario, cronograma y compromisos</h3>
{lista("<b>Calendario académico</b> y <b>Cronograma de actividades</b>: eventos institucionales con sus fechas y responsables.",
       "<b>Agenda de compromisos</b>: tareas con fecha, responsable y grupo, que se marcan como <i>Pendiente</i> o <i>Cumplido</i>. Los estudiantes del grupo ven los compromisos de su grupo.")}
"""))

doc.append(("Seguimiento", f"""
{tabla(["Pantalla", "Uso"], [
    ["Desempeños/DBA", "Banco de desempeños y Derechos Básicos de Aprendizaje por área, grado, período y nivel. Los estudiantes ven los de su grado."],
    ["Seguimiento académico", "Anotaciones con fecha sobre el proceso de un estudiante. Los acudientes las ven."],
    ["Faltas académicas", "Registro de incumplimientos académicos de un estudiante, con fecha y descripción."],
    ["Diario de campo", "Sus notas personales por grupo y fecha. <b>Solo usted</b> ve sus entradas."],
])}
{fig("doc-diario-campo", "Diario de campo")}
"""))

doc.append(("Comportamiento", f"""
<h3>Registrar una inasistencia</h3>
{pasos(f"Entre a {ruta('Comportamiento', 'Inasistencia de estudiantes')}.",
       "Seleccione el <b>estudiante</b> y la <b>fecha</b>, y guarde.",
       "Si luego el acudiente presenta una excusa, pulse <b>Justificar</b> en la fila de esa inasistencia.")}
{fig("doc-inasistencias", "Inasistencia de estudiantes")}
<h3>Otras pantallas</h3>
{tabla(["Pantalla", "Uso"], [
    ["Retardos", "Estudiante, fecha, hora de llegada y observación."],
    ["Disciplina", "Falta Leve, Grave o Gravísima, con descripción y medida pedagógica aplicada."],
    ["Remisiones", "Remitir a un estudiante (por ejemplo, a orientación escolar) indicando el motivo."],
    ["Solicitud de permiso", "Solicite <b>sus propios permisos</b> (fecha y motivo). Verá si quedaron Pendientes, Aprobados o Rechazados."],
    ["Organización del aula", "Asigne el puesto de cada estudiante dentro del salón."],
])}
{nota("Lo que registre en inasistencias, retardos y disciplina lo pueden consultar el estudiante y su acudiente desde sus cuentas. Escriba descripciones claras y respetuosas.", "Recuerde")}
"""))

doc.append(("Recursos y mi información", f"""
<h3>Recursos</h3>
{lista("<b>Videoconferencia:</b> publique una clase o reunión virtual con título, fecha y hora, el enlace (Meet, Zoom, Teams…) y, si quiere, la asignación. Los estudiantes del grupo la ven en sus recursos.",
       "<b>Sitios sugeridos:</b> comparta enlaces web útiles, opcionalmente asociados a un área.")}
<h3>Mi información</h3>
{lista("<b>Mi hoja de vida:</b> consulte sus datos personales, laborales, académicos y de contacto de emergencia, y su historial de seguimiento.",
       "<b>Mi carnet digital:</b> su carnet institucional con foto y código QR, listo para mostrar o imprimir.")}
{fig("doc-perfil", "Mi hoja de vida")}
{nota("La hoja de vida es de solo lectura. Si un dato está mal o desactualizado, pida la corrección a Secretaría.")}
"""))

doc.append(("Mensajes", mensajes(
    "A directivos, administrativos y demás docentes, y a los estudiantes y acudientes de los grupos donde usted dicta clase o es director de grupo.",
    nota("En <b>Envío masivo</b> aparecen sus grupos: puede escribir de una vez a <i>los estudiantes</i> o a <i>los acudientes</i> de un grupo, por ejemplo para recordar una tarea o citar a reunión.", "Envío masivo"))))

doc.append(("Preguntas frecuentes", faq(
    ("No me aparece un grupo o un área en la planilla.", "Esa asignación no está registrada a su nombre. Pida a Coordinación que la cree."),
    ("No me deja guardar las notas.", "El período está cerrado. Si necesita registrar o corregir notas, solicite a Coordinación que lo habilite."),
    ("Falta un estudiante en la planilla.", "El estudiante no tiene matrícula activa en ese grupo. Infórmelo a Secretaría."),
    ("¿Puedo imprimir los boletines?", "No. El docente consulta el preinforme; los boletines oficiales los generan Coordinación o Secretaría."),
    ("¿Cómo comparto material con mis estudiantes?", "Súbalo en <i>Planeación › Guías/talleres</i> eligiendo la asignación del grupo. Para clases virtuales, use <i>Recursos › Videoconferencia</i>."),
    ("Olvidé mi contraseña.", "Use <i>¿Olvidaste tu contraseña?</i> en la pantalla de ingreso, o pida en Secretaría que se la restablezcan."),
)))

documento("Manual de usuario<br>Docentes",
          "Guía para registrar calificaciones, llevar el seguimiento y el comportamiento de sus estudiantes, y compartir material de clase.",
          "Docentes de la institución", doc, "manual-docentes.html")

# ================================================= MANUAL ESTUDIANTES Y ACUDIENTES
est = []
est.append(("Introducción", f"""
<p>Este manual explica cómo usar el sistema de gestión educativa de la {COLEGIO} desde la cuenta de <b>estudiante</b> y desde la cuenta de <b>acudiente</b> (padre, madre o persona responsable).</p>
{tabla(["Puede hacer", "Estudiante", "Acudiente"], [
    ["Ver el horario de clases", "✔", "✔ (de cada hijo)"],
    ["Ver las calificaciones por período y el promedio del año", "✔", "✔"],
    ["Ver los desempeños/DBA del grado", "✔", "✔"],
    ["Ver guías, talleres, videoconferencias y sitios sugeridos", "✔", "—"],
    ["Ver el calendario académico, el cronograma y los compromisos", "✔", "—"],
    ["Ver inasistencias, retardos, disciplina y citaciones", "✔", "✔"],
    ["Ver el seguimiento académico", "—", "✔"],
    ["Enviar solicitudes de permiso", "✔", "✔"],
    ["Ver el carnet digital", "✔", "✔"],
    ["Consultar el estado de cuenta (matrícula, pensiones y otros cobros)", "✔", "✔"],
])}
{nota("Las cuentas de estudiante y acudiente son de <b>consulta</b>: la información la registran los docentes y la institución. Lo único que se puede enviar desde estas cuentas son las solicitudes de permiso.")}
"""))

est.append(("Ingreso al sistema", ingreso("est", "Su usuario es su <b>número de documento</b> (el del estudiante, o el del acudiente si es la cuenta del acudiente). La contraseña inicial la entrega Secretaría.", "estudiante o acudiente") + f"""
<h3>Pantalla de inicio</h3>
{fig("est-dashboard", "Pantalla de inicio del estudiante")}
<p>En el inicio verá su perfil, los avisos del colegio y los accesos rápidos. Los menús están en la barra superior; en el celular se abren con el botón ☰. Pulse el nombre del colegio para volver siempre al inicio.</p>
<h3>Mi cuenta</h3>{cuenta("est")}
"""))

est.append(("Estudiantes: información académica", f"""
<h3>Mi horario</h3>
<p>{ruta("Mi información académica", "Mi horario")}: sus clases de la semana, con el área, la hora y el docente, según el grupo en que está matriculado.</p>
{fig("est-horario", "Mi horario")}
<h3>Mis calificaciones</h3>
{pasos(f"Entre a {ruta('Mi información académica', 'Mis calificaciones')}.",
       "En <b>Período</b> elija el período que quiere consultar: verá la nota de cada área y su promedio.",
       "Más abajo, el <b>Consolidado del año</b> muestra el promedio de cada área sumando todos los períodos y su promedio general.")}
{fig("est-calificaciones", "Mis calificaciones y consolidado del año")}
{nota("Esta pantalla es para consultar sus notas. El <b>boletín oficial</b> impreso lo entrega la institución al final de cada período.")}
<h3>Mis desempeños / DBA</h3>
<p>{ruta("Mi información académica", "Mis desempeños/DBA")}: lo que se espera que aprenda en cada área de su grado, organizado por período.</p>
{fig("est-desempenos", "Mis desempeños/DBA")}
"""))

est.append(("Estudiantes: recursos y planeación", f"""
<h3>Recursos</h3>
<p>{ruta("Recursos y planeación", "Recursos")} reúne el material que publican sus docentes para <b>su grupo</b>:</p>
{lista("<b>Guías y talleres</b> y <b>planes de aula</b>: archivos para descargar.",
       "<b>Videoconferencias:</b> clases o reuniones virtuales, con fecha, hora y el enlace para unirse.",
       "<b>Sitios sugeridos:</b> páginas web recomendadas.")}
{fig("est-recursos", "Recursos de mi grupo")}
<h3>Calendario, cronograma y compromisos</h3>
<p>{ruta("Recursos y planeación", "Calendario, cronograma y compromisos")}: los eventos del colegio (calendario académico y cronograma de actividades) y la agenda de compromisos de su grupo.</p>
{fig("est-planeacion", "Calendario, cronograma y compromisos")}
"""))

est.append(("Estudiantes: comportamiento y permisos", f"""
<h3>Mi comportamiento</h3>
<p>{ruta("Mi comportamiento", "Inasistencias, retardos, disciplina y citaciones")}: en una sola pantalla verá sus inasistencias (y si están justificadas), sus retardos, las anotaciones disciplinarias y las citaciones a su acudiente.</p>
{fig("est-comportamiento", "Mi comportamiento")}
{tip("Si una inasistencia aparece como no justificada y usted tenía una excusa, entréguela al colegio para que la justifiquen.")}
<h3>Solicitar un permiso</h3>
{pasos(f"Entre a {ruta('Mi comportamiento', 'Solicitud de permiso')}.",
       "Escriba la <b>fecha de inicio</b> y, si el permiso es de varios días, la <b>fecha de fin</b>.",
       "Escriba el <b>motivo</b>.", "Envíe la solicitud.",
       "En la misma pantalla verá el estado de sus solicitudes: <b>Pendiente</b>, <b>Aprobado</b> o <b>Rechazado</b>.")}
{fig("est-permisos", "Solicitud de permiso")}
"""))

est.append(("Estudiantes: mi cuenta y documentos", f"""
<p>{ruta("Mi cuenta y documentos")} reúne:</p>
{lista("<b>Mi carnet digital:</b> su carnet con foto, grado, grupo y código QR. Puede mostrarlo en el celular o imprimirlo.",
       "<b>Estado de cuenta — matrícula y pensiones:</b> sus cobros y pagos de matrícula y pensión.",
       "<b>Otros cobros de la institución:</b> otros recibos, con el valor, lo pagado y su estado (Pendiente o Pagado).")}
{fig("est-perfil", "Mi cuenta y documentos")}
{fig("est-carnet", "Carnet digital del estudiante")}
{aviso("Las constancias de estudio, certificados y paz y salvo <b>no se generan desde su cuenta</b>: tienen un costo y se solicitan directamente en <b>Secretaría</b>.", "Constancias y certificados")}
"""))

est.append(("Acudientes: uso de la cuenta", f"""
<p>La cuenta de acudiente muestra la información de los estudiantes que tiene a su cargo. Su menú tiene tres partes:</p>
{tabla(["Menú", "Contenido"], [
    ["Información académica", "Horario, calificaciones (por período y consolidado del año) y desempeños/DBA."],
    ["Comportamiento y seguimiento", "Inasistencias, retardos, disciplina, citaciones y seguimiento académico; y solicitud de permiso."],
    ["Documentos y estado de cuenta", "Carnet del estudiante y estado de cuenta."],
])}
{fig("acu-dashboard", "Inicio de la cuenta de acudiente")}
<h3>Si tiene más de un hijo en el colegio</h3>
<p>Con una sola cuenta puede ver a todos sus hijos. En la parte superior de cada pantalla aparece el selector <b>Viendo a</b>: elija el nombre del hijo cuya información quiere ver. Si tiene un solo hijo, el selector no aparece.</p>
{fig("acu-calificaciones", "Calificaciones, con el selector “Viendo a” para elegir el hijo")}
{nota("Si un hijo suyo no aparece en el selector, solicite en Secretaría que lo vinculen a su cuenta. No necesita una cuenta distinta por cada hijo.")}
<h3>Comportamiento y seguimiento</h3>
<p>Muestra las inasistencias, retardos, anotaciones disciplinarias y citaciones del estudiante, además del <b>seguimiento académico</b> que registran los docentes.</p>
{fig("acu-comportamiento", "Comportamiento y seguimiento del estudiante")}
<h3>Solicitar un permiso para su hijo</h3>
{pasos(f"Entre a {ruta('Comportamiento y seguimiento', 'Solicitud de permiso')} y, si tiene varios hijos, elija al estudiante en <b>Viendo a</b>.",
       "Escriba la fecha de inicio, la fecha de fin (opcional) y el motivo.",
       "Envíe la solicitud y consulte su estado en la misma pantalla.")}
{fig("acu-permisos", "Solicitud de permiso del acudiente")}
<h3>Documentos y estado de cuenta</h3>
<p>Consulte el carnet digital del estudiante y su estado de cuenta: matrícula, pensiones y otros cobros, con lo pagado y lo pendiente.</p>
{fig("acu-perfil", "Documentos y estado de cuenta")}
{aviso("Los pagos se realizan en la institución o por los medios que esta indique; el sistema permite <b>consultar</b> el estado de cuenta, no pagar en línea. Las constancias, certificados y paz y salvo se solicitan en Secretaría.", "Pagos y documentos")}
"""))

est.append(("Mensajes", mensajes(
    "<b>Estudiantes:</b> a sus docentes, al director de su grupo y a directivos y administrativos (por ejemplo, Secretaría). <b>Acudientes:</b> a los docentes y directores de grupo de sus hijos, y a directivos y administrativos. Los estudiantes y acudientes no pueden escribirse entre sí.")))

est.append(("Preguntas frecuentes", faq(
    ("¿Cuál es mi usuario?", "Su número de documento de identidad (sin puntos ni espacios)."),
    ("Olvidé mi contraseña.", "Use <i>¿Olvidaste tu contraseña?</i> en la pantalla de ingreso si tiene correo registrado; si no, pida en Secretaría que le restablezcan la contraseña."),
    ("No puedo entrar aunque la contraseña es correcta.", "Es posible que su acceso esté desactivado. Comuníquese con Secretaría."),
    ("Una nota no aparece o parece incorrecta.", "Las notas las registra cada docente; puede que aún no las haya publicado. Si cree que hay un error, consúltelo con el docente del área."),
    ("¿Dónde descargo el boletín?", "El boletín oficial lo entrega la institución. En su cuenta puede consultar las notas en cualquier momento."),
    ("Necesito una constancia de estudio o un certificado.", "Solicítelos en Secretaría; no se generan desde la cuenta."),
    ("Soy acudiente y no veo a uno de mis hijos.", "Pida en Secretaría que lo vinculen a su cuenta."),
    ("Las pantallas no muestran datos.", "La cuenta debe estar vinculada a un estudiante con matrícula activa. Si ve un mensaje de que no hay información, comuníquese con Secretaría."),
)))

documento("Manual de usuario<br>Estudiantes y Acudientes",
          "Guía para consultar horario, calificaciones, comportamiento, recursos de clase, permisos y estado de cuenta.",
          "Estudiantes, padres de familia y acudientes", est, "manual-estudiantes-acudientes.html")
print("ok")
