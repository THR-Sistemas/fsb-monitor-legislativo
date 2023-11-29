import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import * as forms from '../../core/templates/gaidodev/js/forms.js';

const salva = async () => {
  try {
    if (forms.reportaInvalidos(f)) return;
    const r = forms.post(f, 'salva-contatos.php');
    alerta.abre('Salvo.');
    setTimeout(() => {
      history.back();
    }, 1000);
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const f = document.querySelector('form');

forms.registra(f);
document.querySelector('button.primario').addEventListener('click', salva);
