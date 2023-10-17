import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import * as texto from '../../core/templates/gaidodev/js/texto.js';

const update = () => {
  switch (location.hash) {
    case '#email':
      document.querySelector('#resultado').classList.add('oculto');
      document.querySelector('#email').classList.add('show');
      break;
    default:
      document.querySelector('#resultado').classList.remove('oculto');
      document.querySelector('#email').classList.remove('show');
      break;
  }
};

const pesquisa = async () => {
  try {
    clearTimeout(timerReload);
    const resultado = document.querySelector('#resultado');
    const pars = new URLSearchParams({
      search: document.querySelector('#search').value,
    });
    const res = await fetch('pesquisa.php?' + pars.toString());
    const r = await res.json();
    if (pars.get('search') != document.querySelector('#search').value) return;
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }

    //language=html
    resultado.innerHTML = `
        <div class="registros"></div>
        <table class="cards mob">
            <tbody></tbody>
        </table>
    `;

    const t = resultado.querySelector('tbody');
    r.forEach(l => {
      const tr = document.createElement('tr');
      tr.dataset.id = l.id;
      tr.dataset.assunto = l.assunto;
      tr.dataset.envio = l.envio;
      tr.dataset.envioShort = l.envioShort;
      tr.dataset.de = l.de;
      tr.dataset.para = l.para.join(', ');
      tr.dataset.reenvios = JSON.stringify(l.reenvios);
      tr.dataset.reenviosLength = l.reenvios.length;

      //language=html
      tr.innerHTML = `
          <td class="envio"></td>
          <td class="assunto"></td>
          <td class="reenvios num"></td>
          <td class="acoes">
              <button class="view"></button>
              <button class="send"></button>
          </td>
      `;

      tr.querySelector('.envio').textContent = l.envioShort;
      tr.querySelector('.assunto').textContent = l.assunto;
      tr.querySelector('.view').addEventListener('click', view);
      tr.querySelector('.send').addEventListener('click', send);
      t.append(tr);
      updateLine(tr);
    });
    timerReload = setTimeout(pesquisa, INTERVALO);
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const inputSearch = () => {
  clearTimeout(timer);
  timer = setTimeout(pesquisa, 750);
};

const updateLine = tr => {
  tr.querySelector('.reenvios').textContent = tr.dataset.reenviosLength;
};

const view = async ev => {
  try {
    tr = ev.currentTarget.parentNode.parentNode;
    document.querySelector('#email .assunto .texto').textContent = tr.dataset.assunto;
    const envios = [tr.dataset.envioShort, ...JSON.parse(tr.dataset.reenvios).map(r => r.envioShort)];
    console.log(envios);
    document.querySelector('#email .envio').textContent = envios.join(', ');
    document.querySelector('#email .para').textContent = tr.dataset.para;
    document.querySelector('#email iframe').classList.add('oculto');
    document.querySelector('#email iframe').contentWindow.location.replace('corpo.php?id=' + tr.dataset.id);
    location.hash = '#email';
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const send = async ev => {
  const tr = ev.currentTarget.parentNode.parentNode;
  try {
    alerta.abre('Enviando...');
    const res = await fetch('reenvia.php?id=' + tr.dataset.id);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    await reload();
    alerta.abre('Enviado!', 2);
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const send2 = async () => {
  try {
    alerta.abre('Enviando...');
    const res = await fetch('reenvia.php?id=' + tr.dataset.id);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    await reload();
    alerta.abre('Enviado!', 2);
    history.back();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const loadIframe = () => {
  document.querySelector('#email iframe').classList.remove('oculto');
};

const clearReload = () => {
  clearTimeout(timerReload);
  timerReload = setTimeout(pesquisa, INTERVALO);
};

const reload = async () => {
  const scroll = document.documentElement.scrollTop;
  console.log(scroll);
  await pesquisa();
  document.documentElement.scrollTop = scroll;
};

const renew = ()=>{
  document.querySelector('#resultado').innerHTML = '<div class="carregando"></div>';
  pesquisa().then();
}

const INTERVALO = 60000;
let timer;
let timerReload;
let tr;
document.querySelector('#search').addEventListener('input', inputSearch);
document.querySelector('button.renew').addEventListener('click', renew);
document.querySelector('#email iframe').addEventListener('load', loadIframe);
document.querySelector('#email .send').addEventListener('click', send2);
window.addEventListener('popstate', update);
window.addEventListener('mousemove', clearReload);
window.addEventListener('keydown', clearReload);

if (location.hash) {
  history.back();
}

update();
pesquisa().then();