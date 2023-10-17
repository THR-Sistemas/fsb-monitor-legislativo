import * as alerta from '../../../core/templates/gaidodev/js/alerta.js';
import * as texto from '../../../core/templates/gaidodev/js/texto.js';

const pesquisa = async () => {
  try {
    if (!search.value) {
      document.querySelector('#resultado').innerHTML = '';
      return;
    }
    const oldValue = search.value;
    const res = await fetch('pesquisa.php?search=' + search.value);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    if (search.value != oldValue) {
      return;
    }
    if (r.length == 0) {

      //language=html
      document.querySelector('#resultado').innerHTML = `
          <p>Nenhum resultado.</p>
      `;

      return;
    }

    //language=html
    document.querySelector('#resultado').innerHTML = `
        <p class="registros"></p>
        <table class="cards mob">
            <thead>
            <tr>
                <th>Nome</th>
                <th>Partido</th>
                <th>UF</th>
                <th>Município</th>
                <th>Poder</th>
                <th></th>
            </tr>
            </thead>
            <tbody></tbody>
        </table>
    `;

    document.querySelector('#resultado p').textContent = texto.resultados(r.length);
    const t = document.querySelector('#resultado tbody');
    r.forEach(l => {
      const tr = document.createElement('tr');
      tr.dataset.codigo = l.codigo;

      //language=html
      tr.innerHTML = `
          <td class="nome" data-th="Nome"><a></a></td>
          <td class="partido" data-th="Partido"></td>
          <td class="uf" data-th="UF"></td>
          <td class="municipio" data-th="Município"></td>
          <td class="poder" data-th="Poder"></td>
          <td class="acoes">
              <a class="button edit"></a>
              <button class="delete"></button>
          </td>
      `;

      tr.querySelector('.nome a').textContent = l.nome_usado;
      tr.querySelector('.nome a').href = `autor.php?codigo=${l.codigo}`;
      tr.querySelector('.partido').textContent = l.partido;
      tr.querySelector('.uf').textContent = l.uf;
      tr.querySelector('.municipio').textContent = l.municipio;
      tr.querySelector('.poder').textContent = l.poder;
      tr.querySelector('.edit').href = `autor.php?codigo=${l.codigo}`;
      tr.querySelector('.delete').addEventListener('click', exclui);
      t.append(tr);
    });

  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const digitaPesquisa = () => {
  clearTimeout(timer);
  timer = setTimeout(pesquisa, 500);
};

const exclui = async ev => {
  try {
    const tr = ev.currentTarget.parentNode.parentNode;
    const res = await fetch(`exclui.php?codigo=${tr.dataset.codigo}`);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    tr.remove();
    const linhas = document.querySelectorAll('#resultado tbody tr').length;
    document.querySelector('#resultado p').textContent = texto.resultados(linhas);
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const search = document.querySelector('input[type=search]');
let timer;

search.addEventListener('input', digitaPesquisa);

setTimeout(() => {
  console.log(search.value);
  if (search.value) {
    pesquisa().then();
  }
}, 0);