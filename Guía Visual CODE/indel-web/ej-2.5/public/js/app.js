// Buscador en vivo: filtra las filas ya cargadas, sin recargar la página
const buscador = document.getElementById('buscador');

if (buscador) {
    buscador.addEventListener('input', () => {
        const texto = buscador.value.trim().toLowerCase();
        const filas = document.querySelectorAll('.fila-apunte');

        filas.forEach((fila) => {
            const titulo = fila.querySelector('strong').textContent.toLowerCase();
            fila.style.display = titulo.includes(texto) ? 'flex' : 'none';
        });
    });
}

// Contador de caracteres en el textarea de contenido
const contenido = document.getElementById('contenido');
const contador = document.getElementById('contador');

if (contenido && contador) {
    const actualizarContador = () => {
        contador.textContent = `${contenido.value.length} caracteres`;
    };
    actualizarContador();
    contenido.addEventListener('input', actualizarContador);
}

// Confirmación antes de borrar un apunte desde la lista
function confirmarBorrado(id) {
    if (confirm('¿Eliminar este apunte para siempre?')) {
        window.location.href = `index.php?accion=eliminar-apunte&id=${id}`;
    }
}
