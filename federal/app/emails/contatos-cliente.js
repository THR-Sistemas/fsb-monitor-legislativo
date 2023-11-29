import * as alerta from '../../core/templates/gaidodev/js/alerta.js';

const toggleAtivo = async ev => {
  try {
    const b = ev.currentTarget;
    const tr = b.parentNode.parentNode;
    b.classList.toggle('checked');
    const ativo = b.classList.contains('checked') ? '1' : '0';
    const body = new URLSearchParams({
      codigo: tr.dataset.codigo,
      ativo,
    });
    const res = await fetch('toggle-contato.php', {method: 'post', body});
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    console.log(r);
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const exclui = async ev => {
  try {
    const b = ev.currentTarget;
    const tr = b.parentNode.parentNode;
    const body = new URLSearchParams({
      codigo: tr.dataset.codigo,
    });
    const res = await fetch('exclui-contato.php', {method: 'post', body});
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

document.querySelectorAll('table button.check').forEach(b => {
  b.addEventListener('click', toggleAtivo);
});

document.querySelectorAll('table button.delete').forEach(b => {
  b.addEventListener('click', exclui);
});