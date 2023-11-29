import * as alerta from '../../../core/templates/gaidodev/js/alerta.js';
import * as texto from '../../../core/templates/gaidodev/js/texto.js';

const lista = async () => {
  try {
    resultado.innerHTML = `<div class="carregando"></div>`;
    const pars = new URLSearchParams({
      search: inputSearch.value,
    });
    const res = await fetch('lista.php?' + pars);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }

    //language=html
    resultado.innerHTML = `
        <p class="mensagem"></p>
        <table class="cards mob">
            <thead>
            <tr>
                <th>UF</th>
                <th>Município</th>
                <th>Nome</th>
                <th>Sigla</th>
                <th></th>
            </tr>
            </thead>
            <tbody></tbody>
        </table>
    `;

    const t = resultado.querySelector('tbody');
    r.forEach(l => {
      const tr = document.createElement('tr');
      tr.dataset.codigo = l.codigo;

      //language=html
      tr.innerHTML = `
          <td class="uf">1</td>
          <td class="municipio">2</td>
          <td class="nome">3</td>
          <td class="sigla">4</td>
          <td class="acoes">
              <a href="" class="button edit"></a>
              <button class="delete"></button>
          </td>
      `;

      tr.querySelector('.uf').textContent = l.uf;
      tr.querySelector('.municipio').textContent = l.municipio;
      tr.querySelector('.nome').textContent = l.nome;
      tr.querySelector('.sigla').textContent = l.sigla;
      tr.querySelector('.edit').href = 'comissao.php?codigo=' + l.codigo;
      tr.querySelector('.delete').addEventListener('click', exclui);
      t.append(tr);
    });

    update();

  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const listar = () => {
  clearTimeout(timer);
  timer = setTimeout(lista, 500);
};

const exclui = async ev => {
  try {
    const tr = ev.currentTarget.parentNode.parentNode;
    const res = await fetch('exclui.php?codigo=' + tr.dataset.codigo);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    tr.remove();
    update();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const update = () => {
  const n = document.querySelectorAll('table tbody tr').length;
  const table = document.querySelector('table');
  resultado.querySelector('.mensagem').textContent = texto.resultados(n);
  if (n) {
    table.classList.remove('oculto');
  } else {
    table.classList.add('oculto');
  }
};

let timer;

const inputSearch = document.querySelector('input[type=search]');
const resultado = document.querySelector('#resultado');
inputSearch.addEventListener('input', listar);
lista().then();