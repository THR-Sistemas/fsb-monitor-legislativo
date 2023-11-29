import * as alerta from '../../../core/templates/gaidodev/js/alerta.js';

const update = () => {
  document.querySelector('#b-intervalo').textContent = periodos.get(document.querySelector('#intervalo').value).label;
  const selTile = document.querySelector('#resultado .tile.sel');
  const download = document.querySelector('a.button.download');
  if (selTile) {
    download.classList.add('show');
    const pars = new URLSearchParams({
      intervalo: document.querySelector('#intervalo').value,
      relatorio: selTile.dataset.tipo,
    });
    download.href = 'download.php?' + pars.toString();
  } else {
    download.classList.remove('show');
  }
};

const saveState = () => {
  const state = {
    intervalo: document.querySelector('#intervalo').value,
    ts: (new Date()).getTime(),
  };
  localStorage.setItem(keyLocal, JSON.stringify(state));
};

const readState = () => {
  const item = localStorage.getItem(keyLocal);
  if (!item) return;
  const state = JSON.parse(item);
  const delta = (new Date()).getTime() - state.ts;
  if (delta > ttl) return;
  return state;
};

const rendState = () => {
  const state = readState();
  if (!state) return;
  document.querySelector('#intervalo').value = state.intervalo;
};

const load = async () => {
  try {
    document.querySelector('#resultado').innerHTML = `<div class="carregando"></div>`;
    const pars = new URLSearchParams({
      intervalo: document.querySelector('#intervalo').value,
    });
    const res = await fetch('load.php?' + pars.toString());
    const r = await res.json();
    if (pars.get('intervalo') != document.querySelector('#intervalo').value) return;
    if (r.erro) {
      document.querySelector('#resultado').innerHTML = ``;
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    relatorios = r;

    //language=html
    document.querySelector('#resultado').innerHTML = `
        <div class="tiles">
            <div class="tile shadow" data-tipo="apresentados">
                <div class="quantidade" id="qtde-apresentados">0</div>
                <div class="relatorio">Apresentados</div>
            </div>
            <div class="tile shadow" data-tipo="sancionados">
                <div class="quantidade" id="qtde-sancionados">0</div>
                <div class="relatorio">Sancionados</div>
            </div>
            <div class="tile shadow" data-tipo="vetados">
                <div class="quantidade" id="qtde-vetados">0</div>
                <div class="relatorio">Vetados</div>
            </div>
            <div class="tile shadow" data-tipo="arquivados">
                <div class="quantidade" id="qtde-arquivados">0</div>
                <div class="relatorio">Arquivados</div>
            </div>
            <div class="tile shadow" data-tipo="novos">
                <div class="quantidade" id="qtde-novos">0</div>
                <div class="relatorio">Novos</div>
            </div>
            <div class="tile shadow" data-tipo="tramitados">
                <div class="quantidade" id="qtde-tramitados">0</div>
                <div class="relatorio">Tramitados</div>
            </div>
        </div>
    `;
    document.querySelector('#qtde-apresentados').textContent = r.apresentados.length;
    document.querySelector('#qtde-sancionados').textContent = r.sancionados.length;
    document.querySelector('#qtde-vetados').textContent = r.vetados.length;
    document.querySelector('#qtde-arquivados').textContent = r.arquivados.length;
    document.querySelector('#qtde-novos').textContent = r.novos.length;
    document.querySelector('#qtde-tramitados').textContent = r.tramitados.length;
    document.querySelectorAll('#resultado .tile').forEach(div => {
      div.addEventListener('click', selecionaTile);
    });
  } catch (e) {
    document.querySelector('#resultado').innerHTML = ``;
    alerta.abre(e, 10, 'OK');
  }
  update();
};

const drill = async () => {

};

const mudaIntervalo = () => {
  const next = periodos.get(document.querySelector('#intervalo').value).next;
  document.querySelector('#intervalo').value = next;
  saveState();
  update();
  load().then();
};

const selecionaTile = ev => {
  const currentSel = document.querySelector('#resultado .tile.sel');
  if (currentSel) currentSel.classList.remove('sel');
  const div = ev.currentTarget;
  div.classList.add('sel');
  const t = document.querySelector('#drill tbody');
  t.innerHTML = '';
  relatorios[div.dataset.tipo].forEach(l => {
    const tr = document.createElement('tr');

    //language=html
    tr.innerHTML = `
        <td class="projeto">
            <a class="link" target="_blank"></a>
        </td>
        <td class="origem"></td>
        <td class="ementa-temas">
            <div class="temas"></div>
            <div class="ementa"></div>
        </td>
        <td class="acoes">
            <a target="_blank" class="button open-in-new"></a>
        </td>
    `;
    l.temas.forEach(tema => {
      const span = document.createElement('span');
      span.textContent = tema;
      tr.querySelector('.temas').append(span);
    });
    tr.querySelectorAll('.link, .open-in-new').forEach(a => {
      if (admin) {
        a.href = `../../proposicoes2/tramitacoes.php?codigo=${l.codigo}`;
      } else {
        a.href = `../../minhas-proposicoes/proposicao.php?codigo=${l.codigo}`;
      }
    });
    let localidade = `${l.municipio}-${l.uf}`;
    if (!l.municipio) {
      localidade = l.uf;
    }
    tr.querySelector('.projeto a').textContent = `${l.tipo} ${l.numero}/${l.ano}`;
    tr.querySelector('.origem').textContent = localidade;
    tr.querySelector('.ementa').textContent = l.ementa;
    t.append(tr);
  });
  setTimeout(() => {
    document.documentElement.scrollTop = 0;
  }, 0);
  update();
};

const keyLocal = 'relatorio-quantitativos';
const ttl = 300000;
const periodos = new Map([
  ['15d', {label: '15 dias', next: '30d'}],
  ['30d', {label: '30 dias', next: '60d'}],
  ['60d', {label: '60 dias', next: '180d'}],
  ['180d', {label: '6 meses', next: '1a'}],
  ['1a', {label: '1 ano', next: '15d'}],
]);
let relatorios;

document.querySelector('#b-intervalo').addEventListener('click', mudaIntervalo);
window.addEventListener('popstate', update);

rendState();
update();
load().then();