import * as modal from '../../core/templates/gaidodev/js/modal.js';
import * as alerta from '../../core/templates/gaidodev/js/alerta.js';

const excluir = ev => {
  l = ev.currentTarget.parentNode.parentNode;
  document.getElementById('sp-nome').textContent = l.dataset.nome;
  modal.abre('m-excluir');
};

const exclui = async () => {
  try {
    modal.fecha();
    alerta.abre('Excluindo...');
    const res = await fetch(`exclui.php?codigo=${l.dataset.codigo}`);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    l.parentNode.removeChild(l);
    alerta.abre('Excluída.', 2);
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

let l;

document.querySelectorAll('table .delete').forEach(b => {
  b.addEventListener('click', excluir);
});

document.querySelector('#m-excluir .link').addEventListener('click', () => modal.fecha());
document.querySelector('#m-excluir .perigo').addEventListener('click', exclui);

if (!document.querySelector('tbody').rows.length) {
  document.querySelector('table').classList.add('oculta');
}