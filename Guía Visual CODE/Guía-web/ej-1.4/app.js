// Fuente de verdad — todo se deriva de aquí
const materias = [];

// Referencias al DOM
const form = document.getElementById('form-materia');
const tbody = document.getElementById('tbody-materias');
const promedioEl = document.getElementById('promedio');
const estadoEl = document.getElementById('estado');
const resultadoEl = document.getElementById('resultado');
const errorEl = document.getElementById('error');
const submitBtn = form.querySelector('button');
const vacioEl = document.getElementById('vacio');

// 1. Capturar submit y agregar materia
form.addEventListener('submit', (e) => {
  e.preventDefault();
  const data = new FormData(form);
  const nombre = data.get('nombre').trim();
  const nota = parseFloat(data.get('nota'));
  const peso = parseFloat(data.get('peso'));

  agregarMateria(nombre, nota, peso);
  form.reset();
});

// 2. Agregar materia al array (con validación)
function agregarMateria(nombre, nota, peso) {
  if (!nombre || isNaN(nota) || isNaN(peso)) {
    mostrarError('Completa todos los campos correctamente.');
    return;
  }
  if (nota < 0 || nota > 10) {
    mostrarError('La nota debe estar entre 0 y 10.');
    return;
  }

  const sumaPesoActual = materias.reduce((a, m) => a + m.peso, 0);
  if (sumaPesoActual + peso > 100) {
    mostrarError(`La suma de pesos no puede superar 100%. Disponible: ${100 - sumaPesoActual}%.`);
    return;
  }

  ocultarError();
  materias.push({ nombre, nota, peso });
  renderizar();
}

// 3. Eliminar materia
function eliminar(index) {
  materias.splice(index, 1);
  ocultarError();
  renderizar();
}

// 4. Renderizar tabla a partir del array
function renderizar() {
  tbody.innerHTML = materias.map((m, i) => `
    <tr>
      <td>${m.nombre}</td>
      <td>${m.nota.toFixed(1)}</td>
      <td>${m.peso}%</td>
      <td><button class="btn-eliminar" onclick="eliminar(${i})">✕</button></td>
    </tr>`).join('');

  vacioEl.hidden = materias.length > 0;
  actualizarPromedio();
  actualizarEstadoBoton();
}

// 5. Calcular promedio ponderado
function calcularPromedio() {
  if (materias.length === 0) return 0;
  const sumaPeso = materias.reduce((a, m) => a + m.peso, 0);
  const ponderada = materias.reduce((a, m) => a + m.nota * m.peso, 0);
  return sumaPeso === 0 ? 0 : ponderada / sumaPeso;
}

function actualizarPromedio() {
  const prom = calcularPromedio();
  promedioEl.textContent = prom.toFixed(2);

  const aprobado = prom >= 6;
  estadoEl.textContent = aprobado ? '✓ APROBADO' : '✕ REPROBADO';
  resultadoEl.classList.toggle('reprobado', !aprobado && materias.length > 0);
}

function actualizarEstadoBoton() {
  const sumaPeso = materias.reduce((a, m) => a + m.peso, 0);
  submitBtn.disabled = sumaPeso >= 100;
}

function mostrarError(msg) {
  errorEl.textContent = msg;
  errorEl.hidden = false;
}

function ocultarError() {
  errorEl.hidden = true;
}
