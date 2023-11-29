import * as alerta from '../../../core/templates/gaidodev/js/alerta.js';

const novo = () => {
  const tr = document.createElement('tr');
  tr.dataset.codigo = '';

  //language=html
  tr.innerHTML = `
      <td>
          <input type="text" class="nome" placeholder="Nome do tipo">
      </td>
      <td>
          <input type="text" class="sigla" placeholder="Sigla">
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
    const sigla = tr.querySelector('.sigla').value;
    if (nome == '' || sigla == '') {
      return;
    }
    const body = new URLSearchParams({ codigo, nome, sigla });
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

document.querySelector('button.novo').addEventListener('click', novo);

registra();