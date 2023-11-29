import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import './tabs.js';

const exclui = async ev => {
  try {
    const tr = ev.currentTarget.parentNode.parentNode;
    const body = new URLSearchParams({
      codigo: tr.dataset.codigo,
    });
    alerta.abre('Excluindo...');
    const res = await fetch('exclui-tramitacao.php', {method: 'POST', body});
    const r = await res.json();
    if(r.erro){
      alerta.abre(r.mensagem, 10, 'OK')
      return;
    }
    alerta.fecha();
    tr.remove();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }

};

const registra = () => {
  document.querySelectorAll('.delete').forEach(b => {
    b.addEventListener('click', exclui);
  });
};

registra();