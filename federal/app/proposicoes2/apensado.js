import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import * as texto from '../../core/templates/gaidodev/js/texto.js';

const tecla = () => {
  clearTimeout(timer);
  timer = setTimeout(pesquisa, 500);
};

const pesquisa = async () => {
  try {
    const pars = new URLSearchParams({
      texto: search.value,
      codigo: document.querySelector('#codigo').value,
    });
    const res = await fetch('pesquisar-apensar.php?' + pars.toString());
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }

    //language=html
    resultado.innerHTML = `
        <p class="mensagem"></p>
        <table class="cards mob">
            <tbody></tbody>
        </table>
    `;

    const t = resultado.querySelector('tbody');
    resultado.querySelector('.mensagem').textContent = texto.resultados(r.length);
    r.forEach(l => {
      const tr = document.createElement('tr');
      tr.dataset.codigo = l.codigo;

      //language=html
      tr.innerHTML = `
          <td class="projeto"></td>
          <td class="origem"></td>
          <td class="ementa"><div></div></td>
          <td class="acoes">
              <button class="flat apensar">Apensar</button>
              <span>Apensada!</span>
          </td>
      `;

      tr.querySelector('.projeto').textContent = `${l.tipo} ${l.numero}/${l.ano}`;
      tr.querySelector('.origem').textContent = [l.municipio, l.uf].filter(el => el != null).join('-');
      tr.querySelector('.ementa div').textContent = l.ementa;
      tr.querySelector('button.apensar').addEventListener('click', apensa);
      t.append(tr);
    });
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const apensa = async ev => {
  try {
    const tr = ev.currentTarget.parentNode.parentNode;
    const body = new URLSearchParams({
      cod_a: document.querySelector('#codigo').value,
      cod_b: tr.dataset.codigo,
    });
    const res = await fetch('insere-apensado.php', { method: 'POST', body });
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    tr.classList.add('apensado');
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const search = document.querySelector('input[type=search]');
const resultado = document.querySelector('#resultado');
let timer;
search.addEventListener('input', tecla);

pesquisa().then();