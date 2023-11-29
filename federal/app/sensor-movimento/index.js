import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import * as modal from '../../core/templates/gaidodev/js/modal.js';

const lista = async () => {
  try {
    clearTimeout(timer);
    resultado.innerHTML = '';
    const res = await fetch('lista.php');
    const r = await res.json();
    if (!r.length) {
      resultado.innerHTML = '<div class="mensagem">Sem novidades</div>';
      return;
    }

    //language=html
    resultado.innerHTML = `
        <table class="cards mob">
            <thead>
            <tr>
                <th>Número</th>
                <th>Ano</th>
                <th>Abrangência</th>
                <th>Prioridade</th>
                <th></th>
            </tr>
            </thead>
            <tbody></tbody>
        </table>
    `;

    const t = resultado.querySelector('tbody');
    r.forEach(p => {
      const tr = document.createElement('tr');
      tr.dataset.id = p.proposicao.id;
      tr.dataset.link = p.proposicao.link;

      //language=html
      tr.innerHTML = `
          <td class="numero"></td>
          <td class="ano"></td>
          <td class="abrangencia"></td>
          <td class="prioridade">
              <div class="stars"></div>
          </td>
          <td class="acoes">
              <a target="_blank" class="button view"></a>
              <a href="../proposicoes/proposicao.php?id=${p.proposicao.id}" class="button edit"></a>
              <button class="clean"></button>
          </td>
      `;

      tr.querySelector('.numero').textContent = p.proposicao.numero;
      tr.querySelector('.ano').textContent = p.proposicao.ano;
      tr.querySelector('.abrangencia').textContent = p.proposicao.abrangencia;
      for (let i = 0; i < p.proposicao.prioridade; i++) {
        tr.querySelector('.stars').insertAdjacentHTML('beforeend', '<div class="star"></div>');
      }
      tr.querySelector('.view').href = p.proposicao.link;
      tr.querySelector('.view').addEventListener('click', marcaLida);
      tr.querySelector('.clean').addEventListener('click', limpar);
      t.append(tr);
    });
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  } finally {
    timer = setTimeout(lista, DELAY);
  }
};

const marcaLida = async ev => {
  try {
    const l = ev.currentTarget.parentNode.parentNode;
    const body = new URLSearchParams({
      id: l.dataset.id,
    });
    const res = await fetch('marca-lida.php', {
      method: 'POST',
      body,
    });
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    l.remove();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const limpar = ev => {
  link = new URL(ev.currentTarget.parentNode.parentNode.dataset.link).hostname;
  document.querySelector('#sp-host').textContent = link;
  modal.abre('m-clean');
};

const reboot = async () => {
  try {
    modal.fecha();
    const body = new URLSearchParams({link});
    const res = await fetch('reboot.php', {method: 'POST', body});
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    lista().then();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const DELAY = 60000;
const resultado = document.querySelector('#resultado');
let timer;

document.querySelector('#b-reboot').addEventListener('click', reboot);
document.querySelector('#b-cancelar').addEventListener('click', () => modal.fecha());

lista().then();

let link;

