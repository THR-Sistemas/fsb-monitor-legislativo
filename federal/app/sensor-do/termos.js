import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import * as forms from '../../core/templates/gaidodev/js/forms.js';

const salva = async () => {
  try {
    alerta.abre('Salvando...');
    const r = await forms.post(f, 'salva-termos.php');
    alerta.abre('Salvo.', 2);
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const tecla = ev => {
  if(ev.key != 'Enter' || !ev.ctrlKey) return;
  ev.preventDefault();
  salva().then();
};

const f = document.querySelector('form');

forms.registra(f);
document.querySelector('#b-salvar').addEventListener('click', salva);
document.querySelector('#termos').addEventListener('keydown', tecla);