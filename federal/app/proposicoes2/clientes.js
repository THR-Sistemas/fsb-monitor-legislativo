import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import './tabs.js';

const toggle = async ev => {
  try {
    const b = ev.currentTarget;
    const tr = b.parentNode.parentNode;
    const bAssociar = tr.querySelector('.b-associar');
    const bTempoReal = tr.querySelector('.b-tempo-real');
    b.classList.toggle('checked');
    if (!bAssociar.classList.contains('checked')) {
      bTempoReal.classList.remove('checked');
    }
    const body = new URLSearchParams({
      cod_proposicao: document.querySelector('#codigo').value,
      cod_cliente: tr.dataset.codigo,
      associar: bAssociar.classList.contains('checked'),
      tempo_real: bTempoReal.classList.contains('checked'),
    });
    const res = await fetch('associa-dissocia-cliente.php', {method: 'POST', body});
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }

  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const notifica = async () => {
  try {
    const body = new URLSearchParams({
      codigo: document.querySelector('#codigo').value,
    });
    alerta.abre('Notificando... Aguarde.');
    const res = await fetch('notifica.php', {method: 'post', body});
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    alerta.abre('Notificações enviadas!', 5, 'OK');
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

document.querySelectorAll('table .check').forEach(b => {
  b.addEventListener('click', toggle);
});
document.querySelector('#b-notifica').addEventListener('click', notifica);