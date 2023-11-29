import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import * as texto from '../../core/templates/gaidodev/js/texto.js';
import {loadState, saveState, updateChecks} from '../../core/templates/gaidodev/js/gaidodev.js';

const load = async () => {
  try {
    //language=html
    document.querySelector('#resultado').innerHTML = `
        <div class="carregando"></div>
    `;
    const res = await fetch('load.php?ordem=' + document.querySelector('#ordem').value);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    data = r.map(p => {
      p.indice = texto.indice(`${p.numero} ${p.ano} ${p.abrangencia} ${p.tipo}`);
      return p;
    });
    render();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const exclui = async ev => {
  try {
    const tr = ev.currentTarget.parentNode.parentNode;
    const body = new URLSearchParams({
      id: tr.dataset.id,
    });
    const res = await fetch('exclui.php', {method: 'POST', body});
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    data = data.filter(p => {
      return p.id != tr.dataset.id;
    });
    render();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const render = () => {
  const termos = texto.termosIndice(txt.value);
  const filtered = data.filter(p => {
    if (termos.length == 0) return true;
    return texto.contemTermos(p.indice, termos);
  });
  if (!filtered.length) {

    //language=html
    document.querySelector('#resultado').innerHTML = `
        <div class="mensagem">
            Nenhum resultado.
        </div>
    `;

    return;
  }

  //language=html
  document.querySelector('#resultado').innerHTML = `
      <div class="mensagem"></div>
      <table class="cards mob">
          <thead>
          <tr>
              <th>Número</th>
              <th>Abrangência</th>
              <th>Prioridade</th>
              <th>Mudança</th>
              <th>Coleta</th>
              <th>Criação</th>
              <th>Ações</th>
          </tr>
          </thead>
          <tbody></tbody>
      </table>
  `;
  if (filtered.length == 1) {
    document.querySelector('#resultado .mensagem').textContent = 'Um resultado';
  } else {
    document.querySelector('#resultado .mensagem').textContent = `${filtered.length} resultados`;
  }
  const t = document.querySelector('#resultado tbody');
  filtered.forEach(p => {
    const tr = document.createElement('tr');
    tr.dataset.id = p.id;
    tr.dataset.prioridade = p.prioridade;

    //language=html
    tr.innerHTML = `
        <td class="numero" data-th="Número"></td>
        <td class="abrangencia" data-th="Abrangência"></td>
        <td data-th="Prioridade">
            <div class="stars">
                <button class="star" data-prioridade="1"></button>
                <button class="star" data-prioridade="2"></button>
                <button class="star" data-prioridade="3"></button>
            </div>
        </td>
        <td class="mudanca" data-th="Mudança"></td>
        <td class="coleta" data-th="Coleta"></td>
        <td class="criacao" data-th="Criação"></td>
        <td class="acoes">
            <a class="button open-in-new" target="_blank"></a>
            <a class="button edit"></a>
            <button class="delete"></button>
        </td>
    `;
    tr.querySelector('.numero').textContent = `${p.tipo} ${p.numero} / ${p.ano}`;
    tr.querySelector('.abrangencia').textContent = p.abrangencia;
    tr.querySelectorAll('.stars .star').forEach(b => {
      b.addEventListener('click', async ev => {
        savePriority(b).then(() => {
          const tr = b.parentNode.parentNode.parentNode;
          tr.dataset.prioridade = b.dataset.prioridade;
          updateLine(tr);
        }).catch(e => {
          alerta.abre(e, 10, 'OK');
        });
      });
    });
    tr.querySelector('.mudanca').textContent = texto.dataHora(p.ultimaMudanca).substring(0, 16);
    tr.querySelector('.coleta').textContent = texto.dataHora(p.ultimaColeta).substring(0, 16);
    tr.querySelector('.criacao').textContent = texto.dataHora(p.criacao).substring(0, 16);
    tr.querySelector('.open-in-new').href = p.link;
    tr.querySelector('.edit').href = `proposicao.php?id=${p.id}`;
    tr.querySelector('.edit').addEventListener('click', save);
    tr.querySelector('.delete').addEventListener('click', exclui);
    t.append(tr);
    updateLine(tr);
  });
};

const save = () => {
  saveState('proposicoes', {
    scroll: document.documentElement.scrollTop,
    txt: txt.value,
    ordem: document.querySelector('#ordem').value,
  });
};

const savePriority = async b => {
  const tr = b.parentNode.parentNode.parentNode;
  const body = new URLSearchParams({
    id: tr.dataset.id,
    prioridade: b.dataset.prioridade,
  });
  const res = await fetch('salva-prioridade.php', {method: 'post', body});
  const r = await res.json();
  if (r.erro) {
    throw r.mensagem;
  }
};

const updateLine = tr => {
  const prioridade = parseInt(tr.dataset.prioridade);
  tr.querySelectorAll('.stars .star').forEach((b, i) => {
    b.classList.toggle('star-bright', i < prioridade);
  });
};

const tune = () => {
  location.hash = '#tune';
};

const mudaOrdem = ev => {
  const b = ev.currentTarget;
  document.querySelector('#ordem').value = b.value;
  save();
  history.back();
  load().then();
};

const update = () => {
  const ordem = document.querySelector('#ordem').value;
  document.querySelector(`input[name="ordem"][value="${ordem}"]`).checked = true;
  updateChecks();
};

const ls = () => {
  const state = loadState('proposicoes', TTL);
  document.querySelector('#ordem').value = state?.ordem ?? defaultOrdem;
  update();
  return state;
};

const txt = document.querySelector('#txt');
txt.addEventListener('input', render);
document.querySelector('a.novo').addEventListener('click', save);
document.querySelector('button.tune').addEventListener('click', tune);

document.querySelectorAll('input[name="ordem"]').forEach(b => {
  b.addEventListener('click', ev => {
    mudaOrdem(ev);
  });
});

const TTL = 24 * 60 * 60 * 1000;
const defaultOrdem = 'mudanca-decrescente';
let data;

if (location.hash) {
  history.back();
}

const state = ls();
load().then(() => {
  if (!state) return;
  document.documentElement.scrollTop = state.scroll;
  txt.value = state.txt;
  if (txt.value) {
    render();
  }
});