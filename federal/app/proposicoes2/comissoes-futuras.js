import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import './tabs.js';

const registra = () => {
  document.querySelectorAll('button.check').forEach(b => {
    b.addEventListener('click', marca);
  });
  document.querySelectorAll('button.arrow-up').forEach(b => {
    b.addEventListener('click', up);
  });
  document.querySelectorAll('button.arrow-down').forEach(b => {
    b.addEventListener('click', down);
  });
};

const marca = ev => {
  const b = ev.currentTarget;
  const tr = b.parentNode.parentNode;
  if (b.classList.contains('checked')) {
    b.classList.remove('checked');
    tr.classList.remove('checked');
  } else {
    b.classList.add('checked');
    tr.classList.add('checked');
  }
  update();
  save().then();
};

const update = () => {
  const checkeds = document.querySelectorAll('tr.checked');
  const firtNotChecked = document.querySelector('tr:not(.checked)');
  if (!firtNotChecked || !checkeds.length) return;
  checkeds.forEach(tr => {
    t.insertBefore(tr, firtNotChecked);
  });
};

const save = async () => {
  try {
    const cods = [...document.querySelectorAll('tr.checked')].map(tr => tr.dataset.codigo);
    const body = new URLSearchParams({
      cod: document.querySelector('#cod-proposicao').value,
      cods,
    });
    const res = await fetch('salva-comissoes-futuras.php', { method: 'POST', body });
    await res.json();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const up = ev => {
  const tr = ev.currentTarget.parentNode.parentNode;
  const previous = tr.previousElementSibling;
  t.insertBefore(tr, previous);
  save().then();
};

const down = ev => {
  const tr = ev.currentTarget.parentNode.parentNode;
  const next = tr.nextElementSibling.nextElementSibling;
  t.insertBefore(tr, next);
  save().then();
};

const t = document.querySelector('table tbody');

registra();
update();