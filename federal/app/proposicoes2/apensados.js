import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import './tabs.js';

const registra = () => {
  document.querySelectorAll('table button.close').forEach(b => {
    b.addEventListener('click', remove);
  });
};

const remove = async ev => {
  try {
    const tr = ev.currentTarget.parentNode.parentNode;
    const body = new URLSearchParams({
      cod_a: document.querySelector('#codigo').value,
      cod_b: tr.dataset.codigo,
    });
    const res = await fetch('remove-apensado.php', { method: 'POST', body });
    const r = await res.json();
    if(r.erro){
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    tr.remove();

  } catch (e) {

  }
};

registra();