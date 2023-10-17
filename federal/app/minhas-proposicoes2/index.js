import {abre} from '../../core/templates/gaidodev/js/alerta.js';
import {updateChecks} from '../../core/templates/gaidodev/js/gaidodev.js';
import {loadState, saveState} from '../../core/templates/gaidodev/js/gaidodev.js';
import {e, resultados} from '../../core/templates/gaidodev/js/texto.js';
import * as texto from '../../core/templates/gaidodev/js/texto.js';

const update = () => {
  document.querySelector('#filtro .resultados').textContent = resultados(dados.length);
  const impactos = new Map([
    [-3, 0],
    [-2, 0],
    [-1, 0],
    [0, 0],
    [1, 0],
    [2, 0],
    [3, 0],
    [4, 0],
  ]);
  const stati = new Map([
    ['arquivado', 0],
    ['tramitacao', 0],
    ['norma', 0],
  ]);
  const temas = new Map([
    ['Sem', 0],
  ]);
  const ufs = new Map();
  const municipios = new Map();
  dados.forEach(p => {
    if (p.impacto === null) {
      impactos.set(4, impactos.get(4) + 1);
    } else {
      impactos.set(p.impacto, impactos.get(p.impacto) + 1);
    }
    stati.set(p.status, stati.get(p.status) + 1);
    if (p.temas != null) {
      p.temas.split('|').forEach(t => {
        if (!temas.has(t)) temas.set(t, 0);
        temas.set(t, temas.get(t) + 1);
      });
    } else {
      temas.set('Sem', temas.get('Sem') + 1);
    }
    if (!ufs.has(p.uf)) ufs.set(p.uf, 0);
    ufs.set(p.uf, ufs.get(p.uf) + 1);
    let municipio = `${p.municipio} - ${p.uf}`;
    if (p.municipio === null) {
      if (['UN', 'CD', 'SF'].includes(p.uf)) {
        municipio = `Federal - ${p.uf}`;
      } else {
        municipio = `Estadual - ${p.uf}`;
      }
    }
    if (!municipios.has(municipio)) municipios.set(municipio, 0);
    municipios.set(municipio, municipios.get(municipio) + 1);
  });
  document.querySelectorAll('#filtro .impacto.checks input').forEach(el => {
    el.parentElement.querySelector('span').textContent = `(${impactos.get(parseInt(el.value))})`;
  });
  document.querySelectorAll('#filtro .status.checks input').forEach(el => {
    el.parentElement.querySelector('span').textContent = `(${stati.get(el.value)})`;
  });
  document.querySelectorAll('#filtro .temas.checks input').forEach(el => {
    el.parentElement.querySelector('span').textContent = `(${temas.get(el.dataset.tema) ?? '0'})`;
    el.parentElement.classList.toggle('hidden', !temas.has(el.dataset.tema));
  });
  document.querySelectorAll('#filtro .ufs.checks input').forEach(el => {
    el.parentElement.querySelector('span').textContent = `(${ufs.get(el.value) ?? '0'})`;
    el.parentElement.classList.toggle('hidden', !ufs.has(el.value));
  });
  document.querySelectorAll('#filtro .municipios.checks input').forEach(el => {
    el.parentElement.querySelector('span').textContent = `(${municipios.get(el.value) ?? '0'})`;
    el.parentElement.classList.toggle('hidden', !municipios.has(el.value));
  });
  if (document.querySelector('#filtro input:checked')) {
    document.querySelector('button.filter').classList.add('filtered');
  } else {
    document.querySelector('button.filter').classList.remove('filtered');
  }
};

const filtrar = () => {
  location.hash = '#filtro';
};

const load = async () => {
  try {
    fillForm();
    document.querySelector('#b-more').classList.add('hidden');
    document.querySelector('#proposicoes').innerHTML = '<div class="carregando"></div>';
    const pars = new URLSearchParams(new FormData(f));
    const res = await fetch('load.php?' + pars.toString());
    const newPars = new URLSearchParams(new FormData(f));
    if (pars.toString() != newPars.toString()) {
      return;
    }
    document.querySelector('a.button.download').href = 'excel.php?' + pars.toString();
    const r = await res.json();
    if (r.erro) {
      abre(r.erro, 10, 'OK');
      return;
    }
    dados = r;
    update();
    document.querySelector('#proposicoes').innerHTML = '';
    document.querySelector('#b-more').classList.remove('hidden');
    document.querySelector('#resultados').textContent = resultados(dados.length);
    index = 0;
    renderPage();
  } catch (e) {
    abre(e, 10, 'OK');
  }
};

const fillForm = () => {
  f.search.value = document.querySelector('input[type=search]').value;
  f.impacto.value = document.querySelector('input[name="impacto"]:checked')?.value || '';
  f.status.value = document.querySelector('input[name="status"]:checked')?.value || '';
  f.temas.value = [...document.querySelectorAll('input[name="tema"]:checked')].map(b => b.value);
  f.uf.value = document.querySelector('input[name="uf"]:checked')?.value || '';
  f.municipio.value = document.querySelector('input[name="municipio"]:checked')?.value || '';
};

const clicaRadio = ev => {
  const b = ev.currentTarget;
  if (radios.get(b.name) == b.value) {
    b.checked = false;
    radios.delete(b.name);
    updateChecks();
    return;
  }
  radios.set(b.name, b.value);
};

const clicaFiltro = ev => {
  load().then(ss);
  document.querySelector('#b-filtra').focus();
};

const inputSearch = () => {
  clearTimeout(timer);
  timer = setTimeout(() => {
    load().then(ss);
  }, 750);
};

const ss = () => {
  saveState('minhas-proposicoes2', {
    search: f.search.value,
    impacto: f.impacto.value,
    status: f.status.value,
    temas: f.temas.value,
    uf: f.uf.value,
    municipio: f.municipio.value,
    index: index,
    scrollTop: document.documentElement.scrollTop,
  });
};

const ls = () => {
  const state = loadState('minhas-proposicoes2', 1000 * 60 * 15);
  if (!state) return;
  document.querySelector('input[type=search]').value = state.search;
  if (state.impacto != '') {
    document.querySelector(`input[name="impacto"][value="${state.impacto}"]`).checked = true;
    radios.set('impacto', state.impacto);
  }
  if (state.status != '') {
    document.querySelector(`input[name="status"][value="${state.status}"]`).checked = true;
    radios.set('status', state.status);
  }
  const temas = state.temas.split(',').filter(t => t != '');
  temas.forEach(t => {
    document.querySelector(`input[name="tema"][value="${t}"]`).checked = true;
  });
  if (state.uf != '') {
    document.querySelector(`input[name="uf"][value="${state.uf}"]`).checked = true;
    radios.set('uf', state.uf);
  }
  if (state.municipio != '') {
    document.querySelector(`input[name="municipio"][value="${state.municipio}"]`).checked = true;
    radios.set('municipio', state.municipio);
  }
  updateChecks();
};

const limpa = () => {
  document.querySelector('input[type=search]').value = '';
  document.querySelectorAll('#filtro :is(input[type=checkbox], input[type=radio])').forEach(b => {
    b.checked = false;
  });
  updateChecks();
  fillForm();
  ss();
  load().then();
};

const renderPage = () => {
  const ctn = document.querySelector('#proposicoes');
  let i = 0;
  while (i < PAGE_SIZE && index < dados.length) {
    const l = dados[index];
    const a = document.createElement('a');
    a.addEventListener('click', ev => {
      ss();
    });
    a.className = 'proposicao';
    if (l.novidade == 1) {
      a.classList.add('novidade');
      console.log('novidade!');
    }
    if (l.status == 'arquivado') {
      a.classList.add('arquivado');
    } else if (l.status == 'norma') {
      a.classList.add('norma');
    }
    a.href = '../minhas-proposicoes/proposicao.php?codigo=' + l.codigo;
    let localidade = l.uf;
    if (l.municipio) {
      localidade += ' - ' + l.municipio;
    }
    //language=html
    a.innerHTML = `
        <div class="novidade">NOVIDADE!</div>
        <div class="identificacao"></div>
        <span class="temas"></span>
        <div class="ementa"></div>
        <div class="since">1 hora</div>
        <div class="status">${e(l.status_h)}</div>

    `;
    a.querySelector('.identificacao').textContent = `${l.tipo} ${l.numero}/${l.ano} ${localidade}`;
    a.querySelector('.ementa').innerHTML = l.ementa;
    a.querySelector('.since').textContent = `${texto.since(new Date(l.notificacao))}`;

    const temas = a.querySelector('.temas');

    if (l.impacto != null) {
      const span = document.createElement('span');
      span.className = 'tema impacto';
      if (l.impacto < 0) {
        span.classList.add('negativo');
      }
      span.textContent = l.impacto;
      temas.append(span);
    }

    if (l.temas != null) {
      l.temas = l.temas.split('|');
      l.temas.forEach(t => {
        const span = document.createElement('span');
        span.className = 'tema';
        span.textContent = t.toString();
        temas.append(span);
      });
    }
    ctn.append(a);
    i++;
    index++;
  }
  if (index == dados.length) {
    document.querySelector('#b-more').classList.add('hidden');
  }
};

const initialPosition = () => {
  const state = loadState('minhas-proposicoes2', 1000 * 60 * 15);
  if (!state) return;
  let con = 0;
  while (index < state.index) {
    con++;
    if (con == MAX_PAGES) {
      throw 'MAX_PAGES REACHED';
    }
    renderPage();
  }
  setTimeout(() => {
    document.documentElement.scrollTop = state.scrollTop;
  }, 100);
};

const filtra = () => {
  history.back();
  setTimeout(() => {
    document.documentElement.scrollTop = 0;
  }, 25);
};

document.querySelector('button.filter').addEventListener('click', filtrar);

if (location.hash) {
  history.back();
}

const f = document.querySelector('form');
const radios = new Map();
let timer;
let index = 0;
const PAGE_SIZE = 100;
const MAX_PAGES = 500;

/**
 * @type {Array.<Object>}
 */
let dados;

document.querySelectorAll('input[type=radio]').forEach(b => {
  b.addEventListener('click', clicaRadio);
});

document.querySelectorAll('input[type=radio],input[type=checkbox]').forEach(b => {
  b.addEventListener('click', clicaFiltro);
});

document.querySelector('input[type=search]').addEventListener('input', inputSearch);

document.querySelector('#b-limpa').addEventListener('click', limpa);

document.querySelector('#b-filtra').addEventListener('click', filtra);

document.querySelector('#b-more').addEventListener('click', renderPage);

ls();

load().then(initialPosition);