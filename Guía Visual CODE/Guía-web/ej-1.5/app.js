const btn = document.getElementById('btn-buscar');
const input = document.getElementById('input-nombre');
const resultado = document.getElementById('resultado');

btn.addEventListener('click', () => buscarPokemon(input.value.trim().toLowerCase()));

// También permite buscar con Enter
input.addEventListener('keydown', (e) => {
  if (e.key === 'Enter') buscarPokemon(input.value.trim().toLowerCase());
});

async function buscarPokemon(nombre) {
  if (!nombre) return;

  resultado.innerHTML = '<p class="mensaje">Cargando…</p>';

  try {
    const resp = await fetch(`https://pokeapi.co/api/v2/pokemon/${nombre}`);

    if (!resp.ok) {
      throw new Error('No se encontró ese Pokémon');
    }

    const data = await resp.json();
    mostrar(data);
  } catch (err) {
    resultado.innerHTML = `<p class="mensaje error">❌ ${err.message}</p>`;
  }
}

function mostrar(p) {
  const img = p.sprites.other['official-artwork'].front_default;
  const tipos = p.types
    .map(t => `<span class="tipo tipo-${t.type.name}">${t.type.name}</span>`)
    .join('');

  const stats = p.stats.reduce((acc, s) => ({ ...acc, [s.stat.name]: s.base_stat }), {});

  resultado.innerHTML = `
    <article class="poke-card">
      <div class="poke-img"><img src="${img}" alt="${p.name}"></div>
      <div>
        <div class="poke-nombre">${p.name}</div>
        <div class="poke-tipos">${tipos}</div>
        <div class="poke-stats">
          <div><span class="lbl">HP:</span> <strong>${stats.hp}</strong></div>
          <div><span class="lbl">ATK:</span> <strong>${stats.attack}</strong></div>
          <div><span class="lbl">DEF:</span> <strong>${stats.defense}</strong></div>
          <div><span class="lbl">SPD:</span> <strong>${stats.speed}</strong></div>
          <div><span class="lbl">Peso:</span> <strong>${p.weight / 10} kg</strong></div>
          <div><span class="lbl">Altura:</span> <strong>${p.height / 10} m</strong></div>
        </div>
      </div>
    </article>`;
}
