import * as alerta from '../../core/templates/gaidodev/js/alerta.js';

const acompanha = async () => {
  try {
    const body = new URLSearchParams({
      codigo: document.querySelector('#codigo').value,
    });
    const res = await fetch('acompanha.php', {method: 'post', body});
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    location.reload();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const salvaTempoReal = async () => {
  try {
    const body = new URLSearchParams({
      codigo: document.querySelector('#codigo').value,
      tempo_real: document.querySelector('#tempo-real').checked ? '1' : '0',
    });
    const res = await fetch('salva-tempo-real.php', {method: 'post', body});
    const r = await res.json();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const targetsBlank = () => {
  document.querySelectorAll('#ato a').forEach(a => {
    a.target = '_blank';
  });
};

document.querySelector('#tempo-real').addEventListener('click', salvaTempoReal);
document.querySelector('#b-acompanhar').addEventListener('click', acompanha);
targetsBlank();