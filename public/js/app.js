// Mejora progresiva: si el JS no carga, el formulario igual funciona (sin confirmación)
document.addEventListener('submit', (evento) => {
    const mensaje = evento.target.dataset.confirmar;

    if (mensaje && !confirm(mensaje)) {
        evento.preventDefault();
    }
});

// Botón Imprimir: mejora progresiva (sin JS, se puede usar Ctrl+P)
document.querySelectorAll('[data-imprimir]').forEach((boton) => {
    boton.addEventListener('click', () => window.print());
});
