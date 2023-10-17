import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import * as texto from '../../core/templates/gaidodev/js/texto.js';

const lista = async () => {
  try {
    const resultado = document.querySelector('#resultado');
    resultado.innerHTML = '<div class="carregando"></div>';
    const pars = new URLSearchParams({
      texto: search.value,
    });
    const res = await fetch('lista.php?' + pars.toString());
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    if (pars.get('texto') != search.value) {
      return;
    }

    //language=html
    resultado.innerHTML = `
        <p class="aviso"></p>
        <table class="cards mob">
            <tbody></tbody>
        </table>
    `;

    resultado.querySelector('.aviso').textContent = texto.resultados(r.length) + '.';
    const t = resultado.querySelector('tbody');
    r.forEach(l => {
      const tr = document.createElement('tr');
      if (['arquivado', 'norma'].includes(l.status)) {
        tr.classList.add('arquivado-norma');
      }
      tr.dataset.codigo = l.codigo;

      //language=html
      tr.innerHTML = `
          <td class="projeto">
              <a href="tramitacoes.php?codigo=${l.codigo}"></a>
          </td>
          <td class="origem"></td>
          <td class="ementa">
              <div></div>
          </td>
          <td class="acoes">
              <a href="capa.php?codigo=${l.codigo}" class="button description" title="Capa"></a>
              <a href="tramitacoes.php?codigo=${l.codigo}" class="button history" title="Tramitações"></a>
              <a href="comissoes-futuras.php?codigo=${l.codigo}" class="button train" title="Despacho"></a>
              <a href="apensados.php?codigo=${l.codigo}" class="button cable" title="Apensados"></a>
              <a href="clientes.php?codigo=${l.codigo}" class="button person" title="Clientes"></a>
              <a href="../minhas-proposicoes/proposicao.php?codigo=${l.codigo}"
                 class="button public"
                 title="Visualização externa"></a>
              <button class="delete" title="Excluir"></button>
          </td>
      `;

      tr.querySelector('.projeto a').textContent = `${l.tipo} ${l.numero}/${l.ano}`;
      tr.querySelector('.projeto a').addEventListener('click', saveState);
      tr.querySelector('.origem').textContent = [l.municipio, l.uf].filter(el => el != null).join('-');
      tr.querySelector('.ementa div').textContent = l.ementa;
      tr.querySelector('.description').addEventListener('click', saveState);
      tr.querySelector('.history').addEventListener('click', saveState);
      tr.querySelector('.delete').addEventListener('click', exclui);
      if (l.tem_clientes == 0) {
        tr.querySelector('.person').classList.add('person-light');
      }
      t.append(tr);
    });
    document.documentElement.scrollTop = loadState()?.['scroll'] ?? 0;
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const teclaSearch = () => {
  clearTimeout(timer);
  timer = setTimeout(lista, 500);
};

const exclui = async ev => {
  try {
    const tr = ev.currentTarget.parentNode.parentNode;
    const body = new URLSearchParams({
      codigo: tr.dataset.codigo,
    });
    const res = await fetch('exclui.php', { method: 'POST', body });
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    tr.remove();
    const rows = document.querySelector('table tbody').rows.length;
    document.querySelector('#resultado .aviso').textContent = texto.resultados(rows);
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const saveState = ev => {
  const data = {
    search: document.querySelector('input[type=search]').value,
    scroll: document.documentElement.scrollTop,
    ts: (new Date()).getTime(),
  };
  localStorage.setItem('proposicoes2', JSON.stringify(data));
};

const loadState = () => {
  const item = localStorage.getItem('proposicoes2');
  if (!item) return undefined;
  const data = JSON.parse(item);
  const delta = (new Date()).getTime() - data.ts;
  if (delta > TTL) return undefined;
  return data;
};

const search = document.querySelector('input[type=search]');
let timer;
const TTL = 5 * 60 * 1000;

search.addEventListener('input', teclaSearch);
search.value = loadState()?.['search'] ?? '';
lista().then();