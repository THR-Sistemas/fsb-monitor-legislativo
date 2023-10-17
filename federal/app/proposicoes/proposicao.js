import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import * as forms from '../../core/templates/gaidodev/js/forms.js';

const update = () => {
  const prioridade = parseInt(document.querySelector('#prioridade').value);
  document.querySelectorAll('#c-prioridade .stars .star').forEach((b, i) => {
    b.classList.toggle('star-bright', i < prioridade);
  });
};

const salva = async () => {
  try {
    if (forms.reportaInvalidos(f)) return;
    await forms.post(f, 'salva.php');
    window.history.back();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

document.querySelectorAll('#c-prioridade .stars .star').forEach(b => {
  b.addEventListener('click', ev => {
    document.querySelector('#prioridade').value = b.dataset.prioridade;
    update();
  });
});

const f = document.querySelector('form');
forms.registra(f);
document.querySelector('button.primario').addEventListener('click', salva);
update();