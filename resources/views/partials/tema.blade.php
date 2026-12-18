{{--
    Aplica el tema (claro/oscuro) antes de que se pinte la página, para evitar un destello blanco.
    Va en el <head> de las páginas de pantalla (layouts.app y pantallas de ingreso); NO se incluye en los
    layouts imprimibles, que siempre se muestran en claro.
    Preferencia: localStorage 'tema' = 'claro' | 'oscuro'; sin elección, se sigue la del sistema operativo.
--}}
<script>
    (function () {
        var tema = null;
        try { tema = localStorage.getItem('tema'); } catch (e) {}
        var oscuro = tema ? tema === 'oscuro' : window.matchMedia('(prefers-color-scheme: dark)').matches;
        document.documentElement.classList.toggle('dark', oscuro);
    })();
</script>
