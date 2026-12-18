// Toma capturas de pantalla (solo lectura, peticiones GET) de cada rol para los manuales.
const { chromium } = require('playwright');
const fs = require('fs');
const path = require('path');

const BASE = 'http://colegios.test';
const OUT = path.join(__dirname, 'img');
fs.mkdirSync(OUT, { recursive: true });

const plan = {
  directivo: [
    ['dashboard', '/'],
    ['datos-generales', '/academico/colegio/datos-generales'],
    ['grupos', '/academico/colegio/grupos'],
    ['asignaciones', '/academico/asignacion/asignaciones?vista=docente'],
    ['horarios', '/academico/asignacion/horarios'],
    ['personal-docentes', '/administrativo/personal/docentes'],
    ['estudiantes-listar', '/administrativo/estudiante/listar'],
    ['matricula', '/administrativo/estudiante/matricula/actual'],
    ['claves-acceso', '/administrativo/estudiante/claves-acceso'],
    ['acudientes', '/administrativo/estudiante/acudientes'],
    ['periodos', '/academico/calificaciones/periodos'],
    ['planillas', '/academico/calificaciones/planillas', {selects:['asignacion','periodo']}],
    ['boletines-generar', '/academico/calificaciones/boletines/generar', {selects:['grupo','periodo']}],
    ['boletin-individual', '/academico/calificaciones/boletines/generar', {selects:['grupo','periodo'], link:'boletines/imprimir'}],
    ['graficas', '/academico/estadisticas/graficas'],
    ['documentos-pei', '/academico/documentos/pei'],
    ['calendario', '/academico/planeacion/calendario'],
    ['inasistencias', '/comportamiento/inasistencias-estudiantes'],
    ['disciplina', '/comportamiento/disciplina'],
    ['citaciones', '/comportamiento/citaciones'],
    ['recibos', '/financiero/ingresos/recibos'],
    ['comprobante', '/financiero/ingresos/recibos', {link:'/pagos/'}],
    ['consultas-ingresos', '/financiero/ingresos/consultas'],
    ['tesoreria', '/financiero/contable/tesoreria'],
    ['permisos-modulo', '/administrativo/permisos-modulo'],
    ['constancia', '/administrativo/constancia/estudio'],
    ['carnet-estudiantes', '/varios/carnet/estudiantes'],
    ['elecciones', '/varios/elecciones/personero'],
    ['clave', '/cuenta/clave'],
  ],
  '10001001': [
    ['dashboard', '/'],
    ['horario', '/docente/horario'],
    ['planillas', '/academico/calificaciones/planillas', {selects:['asignacion','periodo']}],
    ['preinforme', '/academico/calificaciones/boletines/preinforme', {selects:['grupo','periodo']}],
    ['plan-aula', '/academico/documentos/plan-aula'],
    ['inasistencias', '/comportamiento/inasistencias-estudiantes'],
    ['diario-campo', '/comportamiento/diario-campo'],
    ['perfil', '/docente/perfil'],
  ],
  '20001001': [
    ['dashboard', '/'],
    ['horario', '/estudiante/horario'],
    ['calificaciones', '/estudiante/calificaciones', {selects:['periodo']}],
    ['desempenos', '/estudiante/desempenos'],
    ['recursos', '/estudiante/recursos'],
    ['planeacion', '/estudiante/planeacion'],
    ['comportamiento', '/estudiante/comportamiento'],
    ['permisos', '/estudiante/permisos'],
    ['perfil', '/estudiante/perfil'],
    ['carnet', '/varios/carnet/mio'],
  ],
  '30001008': [
    ['dashboard', '/'],
    ['calificaciones', '/acudiente/calificaciones', {selects:['periodo']}],
    ['comportamiento', '/acudiente/comportamiento'],
    ['permisos', '/acudiente/permisos'],
    ['perfil', '/acudiente/perfil'],
  ],
};

(async () => {
  const browser = await chromium.launch({
    executablePath: process.env.LOCALAPPDATA + '/ms-playwright/chromium-1243/chrome-win64/chrome.exe',
  });
  const only = process.argv[2];

  // Pantalla de login (sin sesión)
  if (!only) {
    const ctx = await browser.newContext({ viewport: { width: 1280, height: 800 } });
    const p = await ctx.newPage();
    await p.goto(BASE + '/login');
    await p.waitForTimeout(800);
    await p.screenshot({ path: path.join(OUT, 'login.png') });
    await ctx.close();
  }

  for (const [user, shots] of Object.entries(plan)) {
    if (only && only !== user) continue;
    const ctx = await browser.newContext({ viewport: { width: 1280, height: 800 } });
    const p = await ctx.newPage();
    await p.goto(BASE + '/login');
    await p.fill('input[name=username]', user);
    await p.fill('input[name=password]', 'password');
    await Promise.all([p.waitForNavigation(), p.click('button[type=submit]')]);
    for (const [name, url, opt = {}] of shots) {
      let resp = await p.goto(BASE + url);
      if (opt.selects) {
        const q = new URL(p.url());
        for (const sel of opt.selects) {
          const v = await p.$eval(`select[name=${sel}]`, el => [...el.options].map(o => o.value).filter(Boolean).pop() ?? '').catch(() => '');
          if (v) q.searchParams.set(sel, v);
        }
        resp = await p.goto(q.toString());
      }
      if (opt.link) {
        const href = await p.$$eval('a', (as, s) => (as.find(a => a.href.includes(s)) || {}).href, opt.link);
        if (href) resp = await p.goto(href); else console.log('  (sin enlace', opt.link, ')');
      }
      await p.addStyleTag({ content: 'a[title*="WhatsApp"]{display:none!important}' });
      await p.waitForTimeout(500);
      const h = await p.evaluate(() => { const f = document.querySelector('footer'); return f ? f.getBoundingClientRect().top + scrollY : document.documentElement.scrollHeight; });
      const file = path.join(OUT, `${user === 'directivo' ? 'adm' : user[0] === '1' ? 'doc' : user[0] === '2' ? 'est' : 'acu'}-${name}.png`);
      await p.screenshot({ path: file, fullPage: true, clip: { x: 0, y: 0, width: 1280, height: Math.max(300, Math.min(h, 1100)) } });
      console.log(resp.status(), user, url, '->', path.basename(file));
    }
    await ctx.close();
  }
  await browser.close();
})();
