import * as alerta from '../../../core/templates/gaidodev/js/alerta.js';
import * as forms from '../../../core/templates/gaidodev/js/forms.js';

const update = () => {
  document.querySelector('#sp-municipio').textContent = document.querySelector('#municipio').value;
  if (document.querySelector('#municipio').value) {
    document.querySelector('#c-municipio .close').classList.remove('oculto');
  } else {
    document.querySelector('#c-municipio .close').classList.add('oculto');
  }
  switch (location.hash) {
    case '#municipios':
      document.querySelector('#municipios').classList.add('show');
      document.querySelector('#search-municipio').value = '';
      document.querySelector('#resultado-municipios').innerHTML = '';
      setTimeout(() => {
        document.querySelector('#search-municipio').focus();
        document.documentElement.scrollTop = 0;
      }, 150);
      break;
    default:
      document.querySelector('#municipios').classList.remove('show');
  }
};

const digitaMunicipio = () => {
  clearTimeout(timer);
  timer = setTimeout(pesquisaMunicipio, 500);
};

const pesquisaMunicipio = async () => {
  try {
    const search = document.querySelector('#search-municipio');
    const resultado = document.querySelector('#resultado-municipios');
    if (!search.value) {
      return;
    }
    const oldValue = search.value;
    const res = await fetch(`../../municipios/find.php?search=${search.value}`);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    if (oldValue != search.value) {
      return;
    }
    if (r.length == 0) {
      //language=html
      resultado.innerHTML = `
          <p>Sem resultados.</p>
      `;
      return;
    }

    //language=html
    resultado.innerHTML = `
        <table>
            <tbody></tbody>
        </table>
    `;

    const t = resultado.querySelector('tbody');
    r.forEach(l => {
      const tr = document.createElement('tr');
      tr.dataset.municipio = l.municipio;
      tr.dataset.uf = l.uf;

      //language=html
      tr.innerHTML = `
          <td class="municipio-uf"></td>
          <td class="acoes">
              <button class="check"></button>
          </td>
      `;

      tr.querySelector('.municipio-uf').textContent = `${l.municipio}/${l.uf}`;
      tr.querySelector('.check').addEventListener('click', selecionaMunicipio);
      t.append(tr);
    });

  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const selecionaMunicipio = ev => {
  const tr = ev.currentTarget.parentNode.parentNode;
  document.querySelector('#municipio').value = tr.dataset.municipio;
  document.querySelector('#uf').value = tr.dataset.uf;
  history.back();
};

const removeMunicipio = () => {
  document.querySelector('#municipio').value = '';
  update();
};

const salva = async () => {
  try {
    if (forms.reportaInvalidos(f)) return;
    alerta.abre('Salvando...');
    const r = await forms.post(f, 'salva.php');
    document.querySelector('#codigo').value = r.id;
    alerta.abre('Salvo.', 2);
    const get = new URLSearchParams(location.search);
    if (get.has('tramitacao')) {
      const data = {
        codigo: document.querySelector('#codigo').value,
        nome: document.querySelector('#nome').value,
      };
      localStorage.setItem('autor-cadastrado', JSON.stringify(data));
      history.go(-2);
    }
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const sincronizaNomes = () => {
  document.querySelector('#nome-parlamentar').value = document.querySelector('#nome').value;
};

const f = document.querySelector('form');
let timer;

forms.registra(f);
window.addEventListener('popstate', update);
document.querySelector('#search-municipio').addEventListener('input', digitaMunicipio);
document.querySelector('#c-municipio .close').addEventListener('click', removeMunicipio);
document.querySelector('#b-salvar').addEventListener('click', salva);
document.querySelector('#nome').addEventListener('input', sincronizaNomes);
update();