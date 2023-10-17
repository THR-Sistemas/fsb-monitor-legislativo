import * as forms from '../../core/templates/gaidodev/js/forms.js';
import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import { reloadCache } from '../../core/templates/gaidodev/js/gaidodev.js';

const entra = async () => {
  if (forms.reportaInvalidos(f)) return;
  try {
    alerta.abre('Entrando...');
    await forms.post(f, 'entra.php');
    await reloadCache();
    location.href = url;
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const pars = new URLSearchParams(location.search);
const url = pars.get('url') || '../index.php';
const f = document.querySelector('form');
forms.registra(f);
document.getElementById('b-entrar').addEventListener('click', entra);

reloadCache().then();