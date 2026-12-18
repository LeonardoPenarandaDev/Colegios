# Fuente de los manuales de usuario

Genera los 3 PDF de `manuales/`: administrativos, docentes, y estudiantes y acudientes.

## Requisitos

- Laragon encendido, con el sitio disponible en `http://colegios.test` y las cuentas de prueba de `usuarios-prueba.md`.
- Node.js y Python 3.
- La primera vez: `npm install`. Los scripts usan el Chromium de Playwright que ya está instalado en
  `%LOCALAPPDATA%\ms-playwright\chromium-1243`. Si esa versión no existe, cambia la ruta `executablePath`
  en `shots.js` y `print.js`, o instala uno nuevo con `npx playwright install chromium`.

## Pasos (desde esta carpeta)

```sh
node shots.js        # 1. Toma de nuevo las capturas de pantalla y las guarda en img/ (solo lectura, no modifica datos)
python build.py      # 2. Arma los 3 manuales en HTML (el texto se edita en este archivo)
node print.js        # 3. Convierte los HTML a PDF y los guarda en manuales/
```

- **Si solo cambiaste texto:** corre los pasos 2 y 3.
- **Si cambiaron las pantallas de la app:** corre los 3 pasos.
- **Para capturar un solo rol:** `node shots.js 10001001` (usa el usuario de ese rol: `directivo`, `10001001`, `20001001` o `30001008`).
