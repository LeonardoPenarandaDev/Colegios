// Convierte los manuales HTML a PDF (tamaño carta) con número de página.
const { chromium } = require('playwright');
const path = require('path');

(async () => {
  const b = await chromium.launch({ executablePath: process.env.LOCALAPPDATA + '/ms-playwright/chromium-1243/chrome-win64/chrome.exe' });
  const p = await b.newPage();
  for (const n of ['manual-administrativos', 'manual-docentes', 'manual-estudiantes-acudientes']) {
    await p.goto('file:///' + path.join(__dirname, n + '.html').replace(/\\/g, '/'));
    await p.waitForLoadState('networkidle');
    await p.pdf({
      path: path.join(__dirname, '..', n + '.pdf'), format: 'Letter', printBackground: true, preferCSSPageSize: true,
      displayHeaderFooter: true, headerTemplate: '<span></span>',
      footerTemplate: '<div style="font-size:8px;color:#94a3b8;width:100%;padding:0 18mm;display:flex;justify-content:space-between;font-family:Segoe UI"><span>Institución Educativa Emunah · Manual de usuario</span><span><span class="pageNumber"></span> / <span class="totalPages"></span></span></div>',
    });
    console.log('pdf', n);
  }
  await b.close();
})();
