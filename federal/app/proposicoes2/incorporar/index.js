import * as alerta from '../../../core/templates/gaidodev/js/alerta.js';
import * as texto from '../../../core/templates/gaidodev/js/texto.js';
import { updateChecks } from '../../../core/templates/gaidodev/js/gaidodev.js';
import * as modal from '../../../core/templates/gaidodev/js/modal.js';

const update = () => {
  if (document.querySelector('#search').value) {
    document.querySelector('#data').classList.add('oculto');
  } else {
    document.querySelector('#data').classList.remove('oculto');
  }
};

const mudaData = () => {
  const data = document.querySelector('#data').value;
  if (!data) return;
  load().then();
};

const mudaDescartados = () => {
  load().then();
  modal.fecha();
};

const saveState = () => {
  const data = document.querySelector('#data').value;
  const state = {
    search: document.querySelector('#search').value,
    data: data,
    incluir_descartados: document.querySelector('#incluir-descartados').checked,
    scroll: document.documentElement.scrollTop,
    ts: (new Date()).getTime(),
  };
  localStorage.setItem('proposicoes-novidades', JSON.stringify(state));
};

const loadState = async () => {
  const item = localStorage.getItem('proposicoes-novidades');
  if (!item) return;
  const state = JSON.parse(item);
  const delta = (new Date()).getTime() - state.ts;
  if (delta > TTL) return;
  return state;
};

const load = async () => {
  try {
    saveState();
    document.querySelector('#resultado').innerHTML = '<div class="carregando"></div>';
    const data = document.querySelector('#data').value;
    const pars = new URLSearchParams({
      search: document.querySelector('#search').value,
      data: data,
      descartados: document.querySelector('#incluir-descartados').checked,
    });
    const res = await fetch('load.php?' + pars.toString());
    const parsAfter = new URLSearchParams({
      search: document.querySelector('#search').value,
      data: data,
      descartados: document.querySelector('#incluir-descartados').checked,
    });
    if (
      pars.get('search') != parsAfter.get('search') ||
      pars.get('data') != parsAfter.get('data') ||
      pars.get('descartados') != parsAfter.get('descartados')
    ) {
      return;
    }
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      document.querySelector('#resultado').innerHTML = '<p class="mensagem"></p>';
      document.querySelector('#resultado p').textContent = r.mensagem;
      return;
    }
    if (data != document.querySelector('#data').value) {
      return;
    }

    //language=html
    document.querySelector('#resultado').innerHTML = `
        <div class="atualizacoes">
            <h2>Atualizações</h2>
            <div></div>
        </div>
        <div class="novos">
            <h2>Novos</h2>
            <div></div>
        </div>
    `;

    const ctnAtualizacoes = document.querySelector('#resultado .atualizacoes > div');
    r.atualizacoes.forEach(p => {
      const div = document.createElement('div');
      div.dataset.id = p.id;
      div.dataset.p = JSON.stringify(p);

      //language=html
      div.innerHTML = `
          <div class="identificacao"></div>
          <div class="ementa"></div>
          <div class="movimento"></div>
          <div class="acoes">
              <a class="button view" target="_blank"></a>
              <button class="close"></button>
          </div>
      `;

      if (p.municipio) {
        div.querySelector('.identificacao').textContent = `${p.tipo} ${p.numero}/${p.ano} ${p.uf} - ${p.municipio}`;
      } else {
        div.querySelector('.identificacao').textContent = `${p.tipo} ${p.numero}/${p.ano} ${p.uf}`;
      }
      div.querySelector('.ementa').textContent = p.ementa;

      p.movimento.forEach(m => {

        const divm = document.createElement('div');
        divm.dataset.m = JSON.stringify(m);
        divm.dataset.codProposicao = p.cod_proposicao;

        //language=html
        divm.innerHTML = `
            <div class="data"></div>
            <div class="descricao"></div>
            <div class="acoes">
                <button class="add"></button>
            </div>
        `;

        divm.querySelector('.data').textContent = texto.data(m.data_tramitacao);
        divm.querySelector('.descricao').textContent = m.descricao;
        divm.querySelector('.add').addEventListener('click', addTramitacao);
        div.querySelector('.movimento').append(divm);
      });

      div.querySelector('.view').href = `../tramitacoes.php?codigo=${p.cod_proposicao}`;
      div.querySelector('.close').addEventListener('click', descarta);
      ctnAtualizacoes.append(div);
    });

    const ctnNovos = document.querySelector('#resultado .novos > div');
    r.novos.forEach(p => {
      const div = document.createElement('div');
      div.dataset.id = p.id;
      div.dataset.p = JSON.stringify(p);

      //language=html
      div.innerHTML = `
          <div class="identificacao"></div>
          <div class="ementa"></div>
          <div class="clientes"></div>
          <div class="termos"></div>
          <div class="acoes">
              <a class="button view oculto" target="_blank"></a>
              <button class="add"></button>
              <button class="close"></button>
          </div>
      `;

      if (p.municipio) {
        div.querySelector('.identificacao').textContent = `${p.tipo} ${p.numero}/${p.ano} ${p.uf} - ${p.municipio}`;
      } else {
        div.querySelector('.identificacao').textContent = `${p.tipo} ${p.numero}/${p.ano} ${p.uf}`;
      }
      p.pesquisa.clientes.forEach(cliente => {
        const span = document.createElement('span');
        span.textContent = cliente;
        div.querySelector('.clientes').append(span);
      });
      p.pesquisa.termos.forEach(termos => {
        const span = document.createElement('span');
        span.textContent = termos;
        div.querySelector('.termos').append(span);
      });
      div.querySelector('.ementa').textContent = p.ementa;
      div.querySelector('.add').addEventListener('click', add);
      div.querySelector('.close').addEventListener('click', descarta);
      ctnNovos.append(div);
    });
    const state = await loadState();
    if (!state) return;
    document.documentElement.scrollTop = state.scroll;
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const descarta = async ev => {
  try {
    const div = ev.currentTarget.parentNode.parentNode;
    const body = new URLSearchParams({
      id: div.dataset.id,
    });
    const res = await fetch('descarta.php', { method: 'post', body });
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    div.remove();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const add = async ev => {
  try {
    const div = ev.currentTarget.parentNode.parentNode;
    const body = new URLSearchParams({
      p: div.dataset.p,
    });
    alerta.abre('Incorporando...');
    const res = await fetch('add.php', { method: 'post', body });
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    div.querySelector('.add').classList.add('oculto');
    div.querySelector('.view').classList.remove('oculto');
    div.querySelector('.view').href = '../clientes.php?codigo=' + r.id;
    alerta.fecha();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const addTramitacao = async ev => {
  try {
    const div = ev.currentTarget.parentNode.parentNode;
    const body = new URLSearchParams({
      cod_proposicao: div.dataset.codProposicao,
      m: div.dataset.m,
    });
    const res = await fetch('add-tramitacao.php', { method: 'post', body });
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    div.remove();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const opcoesPesquisa = () => {
  modal.abre('opcoes-pesquisa');
};

const inputSearch = () => {
  update();
  clearTimeout(timer);
  timer = setTimeout(load, 750);
};

const TTL = 300000;
let timer;

document.querySelector('#data').addEventListener('change', mudaData);
document.querySelector('#incluir-descartados').addEventListener('click', mudaDescartados);
document.querySelector('#b-opcoes-pesquisa').addEventListener('click', opcoesPesquisa);
document.querySelector('#search').addEventListener('input', inputSearch);

loadState().then(state => {
  update();
  if (!state) return;
  document.querySelector('#data').value = state.data;
  document.querySelector('#incluir-descartados').checked = state.incluir_descartados;
  document.querySelector('#search').value = state.search;
  updateChecks();
  update();
}).then(load);
