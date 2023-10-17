import * as alerta from '../../../core/templates/gaidodev/js/alerta.js';
import * as texto from '../../../core/templates/gaidodev/js/texto.js';
import { removeAcentos } from '../../../core/templates/gaidodev/js/texto.js';

const novo = () => {
  const tr = document.createElement('tr');
  tr.dataset.codigo = '';

  //language=html
  tr.innerHTML = `
      <td>
          <input type="text" class="nome" placeholder="Nome do tipo">
      </td>
      <td class="acoes">
          <button class="delete"></button>
      </td>
  `;

  document.querySelector('table tbody').append(tr);
  tr.querySelector('.nome').focus();
  registra();
};

const salva = async ev => {
  const tr = ev.currentTarget.parentNode.parentNode;
  try {
    const codigo = tr.dataset.codigo ?? '';
    const nome = tr.querySelector('.nome').value;
    if (nome == '') {
      return;
    }
    const body = new URLSearchParams({ codigo, nome });
    const res = await fetch('salva.php', { method: 'POST', body });
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    tr.dataset.codigo = r.id;
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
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
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }

};

const registra = () => {
  document.querySelectorAll('table tbody input').forEach(el => {
    el.addEventListener('blur', salva);
  });
  document.querySelectorAll('table tbody .delete').forEach(el => {
    el.addEventListener('click', exclui);
  });
};

const filtra = () => {
  const termos = texto.termosIndice(document.querySelector('input[type=search]').value);
  document.querySelectorAll('tr input').forEach(el => {
    const value = texto.removeAcentos(el.value).trim().toLocaleLowerCase();
    if (texto.contemTermos(value, termos)) {
      el.parentNode.parentNode.classList.remove('oculto');
    } else {
      el.parentNode.parentNode.classList.add('oculto');
    }
  });

};

document.querySelector('button.novo').addEventListener('click', novo);
document.querySelector('input[type=search]').addEventListener('input', filtra);

registra();
filtra();