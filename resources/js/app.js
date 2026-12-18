function initCarousel(root) {
    const slides = root.querySelectorAll('[data-carousel-slide]');
    const prevBtn = root.querySelector('[data-carousel-prev]');
    const nextBtn = root.querySelector('[data-carousel-next]');
    let index = 0;
    let timer = null;

    function show(newIndex) {
        index = (newIndex + slides.length) % slides.length;
        slides.forEach((slide, i) => {
            slide.classList.toggle('hidden', i !== index);
        });
    }

    function restartAutoplay() {
        if (timer) clearInterval(timer);
        timer = setInterval(() => show(index + 1), 6000);
    }

    prevBtn?.addEventListener('click', () => {
        show(index - 1);
        restartAutoplay();
    });

    nextBtn?.addEventListener('click', () => {
        show(index + 1);
        restartAutoplay();
    });

    show(0);
    restartAutoplay();
}

document.querySelectorAll('[data-carousel]').forEach(initCarousel);

document.querySelectorAll('[data-toggle-password]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.togglePassword);
        if (!input) return;
        input.type = input.type === 'password' ? 'text' : 'password';
    });
});

// Menús desplegables basados en <details>: cerrar hermanos y submenús al abrir uno nuevo.
document.querySelectorAll('[data-menu], [data-submenu]').forEach((details) => {
    details.addEventListener('toggle', () => {
        if (!details.open) return;

        const siblings = details.parentElement.querySelectorAll(':scope > [data-menu], :scope > [data-submenu]');
        siblings.forEach((sibling) => {
            if (sibling !== details) sibling.open = false;
        });

        details.querySelectorAll('[data-submenu]').forEach((nested) => {
            nested.open = false;
        });
    });
});

document.addEventListener('click', (event) => {
    document.querySelectorAll('[data-menu][open]').forEach((menu) => {
        if (!menu.contains(event.target)) {
            menu.open = false;
            menu.querySelectorAll('[data-submenu]').forEach((nested) => { nested.open = false; });
        }
    });
});

// Modo claro / oscuro. El tema inicial lo aplica partials/tema.blade.php en el <head>;
// aquí solo se maneja el botón (x-tema-toggle) y los cambios de preferencia del sistema.
function temaOscuroActivo() {
    return document.documentElement.classList.contains('dark');
}

function actualizarBotonesTema() {
    const etiqueta = temaOscuroActivo() ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro';
    document.querySelectorAll('[data-tema-toggle]').forEach((boton) => {
        boton.title = etiqueta;
        boton.setAttribute('aria-label', etiqueta);
    });
}

document.querySelectorAll('[data-tema-toggle]').forEach((boton) => {
    boton.addEventListener('click', () => {
        const oscuro = !temaOscuroActivo();
        document.documentElement.classList.toggle('dark', oscuro);
        try {
            localStorage.setItem('tema', oscuro ? 'oscuro' : 'claro');
        } catch (e) {
            // Sin localStorage (modo privado estricto): el cambio dura solo en esta página.
        }
        actualizarBotonesTema();
    });
});

// Si el usuario nunca eligió un tema, seguir el del sistema operativo cuando cambie.
window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (event) => {
    let elegido = null;
    try {
        elegido = localStorage.getItem('tema');
    } catch (e) {}
    if (elegido) return;
    document.documentElement.classList.toggle('dark', event.matches);
    actualizarBotonesTema();
});

actualizarBotonesTema();

// Redactar mensaje: buscador de destinatarios, chips de los elegidos y contador.
document.querySelectorAll('[data-redactar]').forEach((form) => {
    const buscar = form.querySelector('[data-buscar]');
    const opciones = [...form.querySelectorAll('[data-opcion]')];
    const categorias = [...form.querySelectorAll('[data-categoria]')];
    const sinResultados = form.querySelector('[data-sin-resultados]');
    const chips = form.querySelector('[data-chips]');
    const chipsVacio = form.querySelector('[data-chips-vacio]');
    const contador = form.querySelector('[data-contador]');
    const casillas = opciones.map((o) => o.querySelector('input[type=checkbox]'));
    const abiertasAntes = new Map(categorias.map((c) => [c, c.open]));

    const normalizar = (t) => t.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();

    buscar?.addEventListener('input', () => {
        const q = normalizar(buscar.value.trim());
        let visibles = 0;
        opciones.forEach((o) => {
            const ok = !q || normalizar(o.dataset.texto).includes(q);
            o.classList.toggle('hidden', !ok);
            if (ok) visibles++;
        });
        categorias.forEach((c) => {
            const hay = c.querySelectorAll('[data-opcion]:not(.hidden)').length > 0;
            c.classList.toggle('hidden', !hay);
            c.open = q ? hay : abiertasAntes.get(c);
        });
        sinResultados?.classList.toggle('hidden', visibles > 0);
    });

    function pintarChips() {
        chips.querySelectorAll('[data-chip]').forEach((c) => c.remove());
        const elegidas = casillas.filter((c) => c.checked);
        elegidas.forEach((casilla) => {
            const chip = document.createElement('button');
            chip.type = 'button';
            chip.dataset.chip = '';
            chip.className = 'inline-flex items-center gap-1 rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700 hover:bg-indigo-100';
            chip.title = 'Quitar';
            chip.textContent = casilla.dataset.etiqueta + ' ✕';
            chip.addEventListener('click', () => {
                casilla.checked = false;
                pintarChips();
            });
            chips.appendChild(chip);
        });
        chipsVacio.classList.toggle('hidden', elegidas.length > 0);
        const personas = elegidas.filter((c) => c.name === 'para[]').length;
        const grupos = elegidas.length - personas;
        const partes = [];
        if (personas) partes.push(personas === 1 ? '1 persona' : `${personas} personas`);
        if (grupos) partes.push(grupos === 1 ? '1 grupo' : `${grupos} grupos`);
        contador.textContent = partes.length ? `Elegidos: ${partes.join(' y ')}` : 'Ningún destinatario elegido';
    }

    casillas.forEach((c) => c.addEventListener('change', pintarChips));
    pintarChips();

    form.addEventListener('submit', (event) => {
        if (!casillas.some((c) => c.checked)) {
            event.preventDefault();
            alert('Elige al menos un destinatario.');
            buscar?.focus();
        }
    });
});

// Lista de reportes: búsqueda y filtro por formato
document.querySelectorAll('[data-reportes]').forEach((contenedor) => {
    const buscar = contenedor.querySelector('[data-reportes-buscar]');
    const botones = contenedor.querySelectorAll('[data-reportes-formato]');
    const contador = contenedor.querySelector('[data-reportes-contador]');
    const vacio = contenedor.querySelector('[data-reportes-vacio]');
    let formato = '';

    const normalizar = (texto) => texto.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');

    const aplicar = () => {
        const palabras = normalizar(buscar?.value ?? '').split(/\s+/).filter(Boolean);
        let visibles = 0;

        contenedor.querySelectorAll('[data-reportes-grupo]').forEach((grupo) => {
            let enGrupo = 0;
            grupo.querySelectorAll('[data-reporte]').forEach((tarjeta) => {
                const coincide = palabras.every((p) => tarjeta.dataset.texto.includes(p))
                    && (!formato || tarjeta.dataset.formatos.split(' ').includes(formato));
                tarjeta.classList.toggle('hidden', !coincide);
                if (coincide) enGrupo++;
            });
            grupo.classList.toggle('hidden', enGrupo === 0);
            visibles += enGrupo;
        });

        if (contador) contador.textContent = visibles;
        vacio?.classList.toggle('hidden', visibles > 0);
    };

    buscar?.addEventListener('input', aplicar);
    botones.forEach((boton) => {
        boton.addEventListener('click', () => {
            formato = boton.dataset.reportesFormato;
            botones.forEach((b) => {
                const activo = b === boton;
                b.classList.toggle('bg-indigo-600', activo);
                b.classList.toggle('text-white', activo);
                b.classList.toggle('bg-slate-100', !activo);
                b.classList.toggle('text-slate-600', !activo);
            });
            aplicar();
        });
    });
});
