import * as alerta from '../core/templates/gaidodev/js/alerta.js';
import * as forms from '../core/templates/gaidodev/js/forms.js';

const envia = async () => {
  try {
    if (!f.checkValidity()) return;
    alerta.abre('Enviando...');
    await forms.post(f, 'envia.php');
    alerta.abre('Obrigado pelo contato. Retornaremos em breve.', 5, 'OK');
    document.querySelector('#mensagem').value = '';
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const f = document.querySelector('form');
f.addEventListener('submit', ev => {
  ev.preventDefault();
});

document.querySelector('#b-enviar').addEventListener('click', envia);