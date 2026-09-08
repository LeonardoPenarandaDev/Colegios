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
