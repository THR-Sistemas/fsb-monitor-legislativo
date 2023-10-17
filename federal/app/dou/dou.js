import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import * as forms from '../../core/templates/gaidodev/js/forms.js';

const update = () => {
  switch (location.hash) {
    case '#novo':
      document.querySelector('#t-novo').classList.add('show');
      document.querySelector('#termos').focus();
      break;
    default:
      document.querySelector('#t-novo').classList.remove('show');
  }
};

const douGet = async () => {
  try {
    const res = await fetch('dou-get.php' + location.search);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    const ctn = document.querySelector('#resultado');
    r.forEach(c => {
      const div = document.createElement('div');
      div.className = 'cruzamento';
      div.dataset.id = c.id;

      //language=html
      div.innerHTML = `
          <div class="termos"></div>
          <div class="acoes">
              <a href="" class="button edit"></a>
              <button class="delete"></button>
          </div>
          <div class="info">
              <div class="criacao"></div>
          </div>
      `;

      div.querySelector('.delete').addEventListener('click', exclui);
      const termos = div.querySelector('.termos');
      div.querySelector('.criacao').textContent = c.criacao.substr(0, 19).replace('T', ' ');
      if (c.termos) {
        c.termos.forEach(t => {
          const termo = document.createElement('div');
          termo.className = 'termo';
          termo.dataset.termo = t.termo;
          termo.dataset.ocorr = t.ocorr;
          termo.textContent = t.termo;
          if (t.ocorr > 0) {
            termo.classList.add('found');
          }
          termos.append(termo);
        });
      }
      div.querySelector('.edit').href = `cruzamento.php?id=${c.id}`;
      ctn.append(div);
    });
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const cria = async () => {
  try {
    alerta.abre('Criando...');
    const r = await forms.post(f, 'cruza.php');
    history.back();
    window.location = 'cruzamento.php?id=' + r.id;
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const exclui = async ev => {
  try {
    const cruz = ev.currentTarget.parentNode.parentNode;
    const res = await fetch('exclui-cruzamento.php?id=' + cruz.dataset.id);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
    }
    cruz.remove();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const f = document.querySelector('form');
forms.registra(f);
document.querySelector('#b-cria').addEventListener('click', cria);
window.addEventListener('popstate', update);

update();
douGet().then();