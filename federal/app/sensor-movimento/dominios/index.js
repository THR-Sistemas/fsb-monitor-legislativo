import * as alerta from '../../../core/templates/gaidodev/js/alerta.js';
import * as texto from '../../../core/templates/gaidodev/js/texto.js';

const update = () => {
  switch (location.hash) {
    case '#dominio':
      document.querySelector('#principal').classList.remove('show');
      document.querySelector('#dominio').classList.add('show');
      break;
    default:
      document.querySelector('#principal').classList.add('show');
      document.querySelector('#dominio').classList.remove('show');
  }
};

const lista = async () => {
  try {

    //language=html
    document.querySelector('#resultado').innerHTML = '<div class="carregando"></div>';

    const res = await fetch('lista.php');
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }

    //language=html
    document.querySelector('#resultado').innerHTML = `
        <table class="cards mob">
            <thead>
            <tr>
                <th>Domínio</th>
                <th>Proposições</th>
                <th>Última coleta</th>
                <th></th>
            </tr>
            </thead>
            <tbody></tbody>
        </table>
    `;

    const t = document.querySelector('#resultado tbody');
    r.forEach(l => {
      if (l.proposicoes == 0) {
        return;
      }
      const tr = document.createElement('tr');
      tr.dataset.dominio = l.hostname;

      //language=html
      tr.innerHTML = `
          <td class="dominio" data-th="Domínio"></td>
          <td class="proposicoes num" data-th="Proposições"></td>
          <td class="ultima-coleta" data-th="Última coleta"></td>
          <td class="acoes">
              <button class="view"></button>
          </td>
      `;

      const last = new Date(l.last);
      tr.querySelector('.dominio').textContent = l.hostname;
      tr.querySelector('.proposicoes').textContent = l.proposicoes;
      tr.querySelector('.ultima-coleta').textContent = texto.since(last);
      tr.querySelector('.view').addEventListener('click', showDominio);
      t.append(tr);
    });
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const showDominio = async ev => {
  try {
    const dominio = ev.currentTarget.parentNode.parentNode.dataset.dominio;
    document.querySelector('#dominio .banner').textContent = `Últimas coletas de ${dominio}`;
    location.hash = '#dominio';
    const ctn = document.querySelector('#dominio .resultado');
    ctn.innerHTML = '<div class="carregando"></div>';
    const res = await fetch('coletas-ultimas.php?dominio=' + dominio);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }

    //language=html
    ctn.innerHTML = `
        <table class="cards mob">
            <thead>
            <tr>
                <th>Proposição</th>
                <th>Última coleta</th>
                <th></th>
            </tr>
            </thead>
            <tbody></tbody>
        </table>
    `;

    const t = ctn.querySelector('tbody');

    r.forEach(l => {
      const tr = document.createElement('tr');

      //language=html
      tr.innerHTML = `
          <td class="proposicao"></td>
          <td class="last"></td>
          <td class="acoes">
              <a href="" target="_blank" class="button open-in-new"></a>
          </td>
      `;

      const last = new Date(l.data);
      const proposicao =
          `${l.proposicao.tipo} ${l.proposicao.numero} / ${l.proposicao.ano} ${l.proposicao.abrangencia}`;
      tr.querySelector('.proposicao').textContent = proposicao;
      tr.querySelector('.last').textContent = texto.since(last);
      tr.querySelector('.open-in-new').href = l.link;
      t.append(tr);
    });

  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

window.addEventListener('popstate', update);

if (location.hash) {
  history.back();
}

update();
lista().then();