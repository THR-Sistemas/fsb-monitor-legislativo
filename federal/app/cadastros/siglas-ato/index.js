import * as alerta from '../../../core/templates/gaidodev/js/alerta.js';
import * as texto from '../../../core/templates/gaidodev/js/texto.js';

const lista = async () => {
  try {
    const pars = new URLSearchParams({
      search: document.querySelector('#search').value,
    });

    //language=html
    document.querySelector('#resultado').innerHTML = `
        <div class="carregando"></div>
    `;

    const res = await fetch('lista.php?' + pars.toString());
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    if (document.querySelector('#search').value != pars.get('search')) return;

    //language=html
    document.querySelector('#resultado').innerHTML = `
        <div class="registros"></div>
        <table class="cards mob">
            <tbody></tbody>
        </table>
    `;

    document.querySelector('#resultado .registros').textContent = texto.resultados(r.length);

    const t = document.querySelector('#resultado tbody');
    r.forEach(l => {
      const tr = document.createElement('tr');
      tr.dataset.codigo = l.codigo;

      //language=html
      tr.innerHTML = `
          <td class="nome"><a></a></td>
          <td class="sigla"></td>
          <td class="uf"></td>
          <td class="municipio"></td>
          <td class="acoes">
              <a class="button edit"></a>
              <button class="delete"></button>
          </td>
      `;

      tr.querySelector('.nome a').textContent = l.nome;
      tr.querySelector('.nome a').href = 'sigla-ato.php?codigo=' + l.codigo;
      tr.querySelector('.sigla').textContent = l.sigla;
      tr.querySelector('.uf').textContent = l.uf;
      tr.querySelector('.municipio').textContent = l.municipio;
      tr.querySelector('.edit').href = 'sigla-ato.php?codigo=' + l.codigo;
      tr.querySelector('.delete').addEventListener('click', exclui);
      t.append(tr);
    });
    const state = loadState();
    if (state) {
      document.documentElement.scrollTop = state.scroll;
    }
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const saveState = () => {
  const state = {
    search: document.querySelector('#search').value,
    scroll: document.documentElement.scrollTop,
    ts: (new Date()).getTime(),
  };
  localStorage.setItem('siglas-ato', JSON.stringify(state));
};

const loadState = () => {
  const item = localStorage.getItem('siglas-ato');
  if (!item) return;
  const state = JSON.parse(item);
  const delta = (new Date()).getTime() - state.ts;
  if (delta > ttl) return;
  return state;
};

const tecla = () => {
  clearTimeout(timer);
  timer = setTimeout(lista, 250);
};

const exclui = async ev => {
  try {
    const tr = ev.currentTarget.parentNode.parentNode;
    const body = new URLSearchParams({
      codigo: tr.dataset.codigo,
    });
    const res = await fetch('exclui.php', { method: 'post', body });
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    tr.remove();
    const n = document.querySelectorAll('#resultado tbody tr').length;
    document.querySelector('#resultado .registros').textContent = texto.resultados(n);
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const ttl = 300000;
let timer;

document.querySelector('#search').addEventListener('keydown', tecla);
window.addEventListener('unload', saveState);

const state = loadState();
if (state) {
  document.querySelector('#search').value = state.search;
}
lista().then();