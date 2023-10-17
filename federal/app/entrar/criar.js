import * as forms from '../../core/templates/gaidodev/js/forms.js';
import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import * as gd from '../../core/templates/gaidodev/js/gaidodev.js';

const registra = async () => {
  try {
    if (forms.reportaInvalidos(f)) return;
    await forms.post(f, 'registra.php');
    document.getElementById('p-email').textContent = document.getElementById('email').value;
    gd.hide(document.getElementById('passo1'));
    gd.show(document.getElementById('passo2'));
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const f = document.querySelector('form');

forms.registra(f);
document.querySelector('button.primario').addEventListener('click', registra);

