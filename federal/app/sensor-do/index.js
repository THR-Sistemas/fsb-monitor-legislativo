import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import * as forms from '../../core/templates/gaidodev/js/forms.js';
import * as txt from '../../core/templates/gaidodev/js/texto.js';

const lista = async () => {
  try {
    clearTimeout(timer);
    const res = await fetch('pesquisas.php');
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    t.innerHTML = '';
    r.forEach(l => {
      const tr = document.createElement('tr');
      tr.dataset.id = l.id;

      //language=html
      tr.innerHTML = `
          <td class="datas"></td>
          <td class="termos">
              <div></div>
          </td>
          <td class="progresso">
              <div class="razao">178/178</div>
              <div class="barra">
                  <div style="width: 50%"></div>
              </div>
          </td>
          <td class="acoes">
              <a class="button view"></a>
              <button class="delete"></button>
          </td>
      `;

      if (l.data_ini == l.data_fim) {
        tr.querySelector('.datas').textContent = txt.data(l.data_ini.substr(0, 10));
      } else {
        tr.querySelector('.datas').textContent =
          `${txt.data(l.data_ini.substr(0, 10))} - ${txt.data(l.data_fim.substr(0, 10))}`;
      }
      l.termos.forEach(t => {
        const span = document.createElement('span');
        span.textContent = t;
        tr.querySelector('.termos div').append(span);
      });
      const a = l.cruzamentos_concluidos;
      const b = l.cruzamentos_concluidos + l.cruzamentos_nao_concluidos;
      const p = 100 * a / b;
      tr.querySelector('.razao').textContent = `${a}/${b}`;
      tr.querySelector('.barra > div').style.width = `${p}%`;
      tr.querySelector('.view').href = `pesquisa.php?id=${l.id}`;
      tr.querySelector('.delete').addEventListener('click', exclui);
      t.append(tr);
    });
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  } finally {
    timer = setTimeout(lista, 15000);
  }
};

const update = () => {
  if (location.hash == '#nova') {
    document.querySelector('#resultado').classList.add('oculto');
    document.querySelector('#form').classList.remove('oculto');
  } else {
    document.querySelector('#resultado').classList.remove('oculto');
    document.querySelector('#form').classList.add('oculto');
  }
};

const cria = async () => {
  try {
    if (forms.reportaInvalidos(f)) return;
    alerta.abre('Criando...');
    const r = await forms.post(f, 'cria-pesquisa.php');
    alerta.fecha();
    history.back();
    lista().then();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const tecla = ev => {
  if (ev.key != 'Enter' || !ev.ctrlKey) return;
  ev.preventDefault();
  cria().then();
};

const exclui = async ev => {
  try {
    const tr = ev.currentTarget.parentNode.parentNode;
    const res = await fetch(`exclui-pesquisa.php?id=${tr.dataset.id}`);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    tr.remove();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const t = document.querySelector('#resultado tbody');
const f = document.querySelector('form');
let timer;

forms.registra(f);
document.querySelector('#b-salvar').addEventListener('click', cria);
document.querySelector('#termos').addEventListener('keydown', tecla);

window.addEventListener('popstate', update);

update();
lista().then();