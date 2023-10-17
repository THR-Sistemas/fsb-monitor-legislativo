import * as forms from '../../core/templates/gaidodev/js/forms.js';
import * as alerta from '../../core/templates/gaidodev/js/alerta.js';

const buscaCep = async ev => {
  const cep = ev.currentTarget;
  if (!cep.value) {
    document.getElementById('endereco').value = '';
    document.getElementById('bairro').value = '';
    document.getElementById('uf').value = '';
    document.getElementById('cidade').value = '';
    return;
  }
  setTimeout(async () => {
    if (!forms.valido(cep)) return;
    try {
      alerta.abre('Buscando CEP...');
      const res = await fetch(`../../core/api/cep.php?cep=${cep.value}`);
      const r = await res.json();
      alerta.fecha();
      document.getElementById('endereco').value = r.logradouro;
      document.getElementById('bairro').value = r.bairro;
      document.getElementById('uf').value = r.uf;
      document.getElementById('cidade').value = r.localidade;
    } catch (e) {
      document.getElementById('endereco').value = '';
      document.getElementById('bairro').value = '';
      document.getElementById('uf').value = '';
      document.getElementById('cidade').value = '';
      alerta.abre('CEP não encontrado', 10, 'OK');
    }
  }, 0);
};
const salva = async () => {
  try {
    if (forms.reportaInvalidos(f)) {
      alerta.abre('Corrija o formulário.', 10, 'OK');
      return;
    }
    alerta.abre('Salvando...');
    await forms.post(f, 'salva.php');
    alerta.abre('Salvo.');
    setTimeout(() => {
      location.href = 'index.php';
    }, 1000);

  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const f = document.querySelector('form');

document.getElementById('cep').addEventListener('blur', buscaCep);
document.getElementById('cep').addEventListener('keydown', async ev => {
  if (ev.key != 'Enter') return;
  ev.preventDefault();
  await buscaCep(ev);
});
document.querySelector('button.primario').addEventListener('click', salva);
forms.registra(f);