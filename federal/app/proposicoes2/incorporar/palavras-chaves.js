import * as alerta from '../../../core/templates/gaidodev/js/alerta.js';
import { topo } from '../../../core/templates/gaidodev/js/gaidodev.js';

const update = () => {
  switch (location.hash) {
    case '#termos-cliente':
      document.querySelector('#termos-cliente').classList.add('show');
      document.querySelector('table').classList.add('oculto');
      topo();
      break;
    default:
      document.querySelector('#termos-cliente').classList.remove('show');
      document.querySelector('table').classList.remove('oculto');
  }
};

const editarCliente = ev => {
  tr = ev.currentTarget.parentNode.parentNode;
  document.querySelector('#termos-cliente .banner').textContent = `Palavras-chaves de ${tr.dataset.cliente}`;
  document.querySelector('#termos-cliente textarea').value = tr.dataset.termos;
  location.hash = '#termos-cliente';
};

const alterarTermos = () => {
  clearTimeout(timer);
  timer = setTimeout(palavrasChavesSalva, 750);
};

const palavrasChavesSalva = async () => {
  try {
    tr.dataset.termos = document.querySelector('#termos-cliente textarea').value;
    const body = new URLSearchParams({
      cliente: tr.dataset.cliente,
      termos: document.querySelector('#termos-cliente textarea').value,
    });
    const res = await fetch('salva-palavras-chaves.php', { method: 'post', body });
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    console.log('salvo');
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

let tr;
let timer;
document.querySelectorAll('table button.edit').forEach(b => {
  b.addEventListener('click', editarCliente);
});

document.querySelector('#termos-cliente textarea').addEventListener('input', alterarTermos);

window.addEventListener('popstate', update);

if (location.hash) {
  history.back();
}

update();