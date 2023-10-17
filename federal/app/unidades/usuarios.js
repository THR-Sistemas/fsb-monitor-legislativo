import * as alerta from '../../core/templates/gaidodev/js/alerta.js';

const alterna = async ev => {
  try {
    alerta.abre('Salvando...');
    const b = ev.currentTarget;
    b.classList.toggle('checked');
    const pars = new URLSearchParams(location.search);
    pars.set('cod-usuario', b.parentNode.parentNode.dataset.codigo);
    pars.set('associacao', b.classList.contains('checked') ? '1' : '0');
    const res = await fetch('alterna-associacao.php?' + pars);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    alerta.abre('Salvo', 1.5);
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

document.querySelectorAll('table button.check').forEach(b => {
  b.addEventListener('click', alterna);
});