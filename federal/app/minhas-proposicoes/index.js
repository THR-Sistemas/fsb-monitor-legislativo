import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import * as modal from '../../core/templates/gaidodev/js/modal.js';
import {updateChecks} from '../../core/templates/gaidodev/js/gaidodev.js';
import * as texto from '../../core/templates/gaidodev/js/texto.js';

const update = () => {
  const filter = document.querySelector('button.filter');
  if (document.querySelector('input[name="tema[]"]:checked')) {
    filter.classList.add('filtered');
    return;
  }
  if (document.querySelector('input[name="uf"]:checked').value != '') {
    filter.classList.add('filtered');
    return;
  }
  if (document.querySelector('input[name="status"]:checked').value != '') {
    filter.classList.add('filtered');
    return;
  }
  filter.classList.remove('filtered');
};

const registraEContaTudo = () => {
  let count = 0;
  document.querySelectorAll('input[name="uf"]').forEach(el => {
    el.addEventListener('click', selecionaUf);
    if (el.value == '') return;
    count += parseInt(el.dataset.count);
  });
  document.querySelector('#sp-tudo').textContent = `TUDO (${count})`;
};

const registraEContaTudo2 = () => {
  let count = 0;
  document.querySelectorAll('input[name="municipio"]').forEach(el => {
    if (el.value == '') return;
    count += parseInt(el.dataset.count);
  });
  document.querySelector('#sp-tudo-municipio').textContent = `TUDO (${count})`;
};

const selecionaUf = async ev => {
  try {
    const el = ev.currentTarget;
    const ctn = document.querySelector('#m-filter .municipios');
    const res = await fetch('municipios.php?uf=' + el.value);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    if (el.value == '') {
      ctn.innerHTML = ``;
      return;
    }

    //language=html
    ctn.innerHTML = `
        <label>
            <input type="radio" name="municipio" value="" checked>
            <span id="sp-tudo-municipio"></span>
        </label>
    `;
    r.forEach(l => {
      const label = document.createElement('label');

      //language=html
      label.innerHTML = `
          <input type="radio" name="municipio" value="" data-count="">
          <span></span>
      `;

      label.querySelector('span').textContent = `${l.municipio} (${l.count})`;
      label.querySelector('input').value = l.municipio;
      label.querySelector('input').dataset.count = l.count;
      ctn.append(label);
    });
    registraEContaTudo2();
    if (data.municipio) {
      if (document.querySelector(`input[name="municipio"][value="${data.municipio}"]`)) {
        document.querySelector(`input[name="municipio"][value="${data.municipio}"]`).click();
      }
    }
    if (!document.querySelector('#m-filter').classList.contains('aberto')) {
      find().then();
    }
    updateChecks();
    update();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const find = async () => {
  try {
    const ctn = document.querySelector('#proposicoes');
    ctn.innerHTML = '<div class="carregando"></div>';
    clearTimeout(timer);
    const search = document.querySelector('input[type=search]').value;
    const status = document.querySelector('input[name="status"]:checked').value;
    const temas = [...document.querySelectorAll('input[name="tema[]"]:checked')].map(el => el.value).toString();
    const uf = document.querySelector('input[name="uf"]:checked').value;
    const municipio = document.querySelector('input[name="municipio"]:checked')?.value ?? '';
    const ts = (new Date()).getTime().toString();
    const data = {search, status, temas, uf, municipio, ts};
    const pars = new URLSearchParams(data);
    localStorage.setItem('minhas-proposicoes', JSON.stringify(data));
    document.querySelector('a.button.download').href = 'excel.php?' + pars.toString();
    const res = await fetch('find.php?' + pars.toString());
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    const recentes = pars.get('search') == '' &&
        pars.get('status') == '' &&
        pars.get('temas') == '' &&
        pars.get('uf') == '' &&
        pars.get('municipio') == '';
    ctn.innerHTML = '<p class="mensagem"></p>';
    if (recentes) {
      let mensagem;

      switch (r.length) {
        case 0:
          mensagem = `${texto.resultados(r.length)} recente`;
          break;
        case 1:
          mensagem = `${texto.resultados(r.length)} recente`;
          break;
        default:
          mensagem = `${texto.resultados(r.length)} recentes`;
      }
      ctn.querySelector('.mensagem').textContent = mensagem;
    } else {
      ctn.querySelector('.mensagem').textContent = texto.resultados(r.length);
    }

    r.forEach(l => {
      const a = document.createElement('a');
      a.className = 'proposicao';
      if (l.novidade == 1) {
        a.classList.add('novidade');
      }
      if (['arquivado', 'norma'].includes(l.status)) {
        a.classList.add('arquivado-norma');
      }
      a.href = 'proposicao.php?codigo=' + l.codigo;

      let localidade = l.uf;
      if (l.municipio) {
        localidade += ' - ' + l.municipio;
      }

      //language=html
      a.innerHTML = `
          <div class="novidade">NOVIDADE!</div>
          <div class="identificacao"></div>
          <span class="temas"></span>
          <div class="ementa"></div>
          <div class="since">1 hora</div>
      `;

      a.querySelector('.identificacao').textContent = `${l.tipo} ${l.numero}/${l.ano} ${localidade}`;
      a.querySelector('.ementa').innerHTML = l.ementa;
      a.querySelector('.since').textContent = `${texto.since(new Date(l.notificacao))}`;

      const temas = a.querySelector('.temas');
      l.temas.forEach(t => {
        const span = document.createElement('span');
        span.className = 'tema';
        span.textContent = t;
        temas.append(span);
      });
      ctn.append(a);
    });
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const aplicaFiltro = () => {
  modal.fecha();
  find().then();
  update();
};

const limpaFiltro = () => {
  document.querySelector('input[type=search]').value = '';
  document.querySelectorAll('input[name="tema[]"]').forEach(el => {
    el.checked = false;
  });
  document.querySelector('input[name="uf"]').click();
  updateChecks();
  modal.fecha();
  setTimeout(() => {
    aplicaFiltro();
  }, 100);
};

const teclaSearch = () => {
  clearTimeout(timer);
  timer = setTimeout(find, 500);
};

let timer;
const ttl = 300000;

document.querySelector('input[type=search]').addEventListener('input', teclaSearch);
document.querySelector('button.filter').addEventListener('click', () => {
  modal.abre('m-filter');
});
document.querySelector('#b-cancela-filtro').addEventListener('click', limpaFiltro);
document.querySelector('#b-aplica-filtro').addEventListener('click', aplicaFiltro);
document.querySelector('#b-recentes').addEventListener('click', limpaFiltro);

registraEContaTudo();

let data = {};
const item = localStorage.getItem('minhas-proposicoes');
if (item) {
  data = JSON.parse(item);
  const delta = (new Date()).getTime() - data.ts;
  if (delta < ttl) {
    document.querySelector('input[type=search]').value = data.search;
    const temas = data.temas.split(',');
    document.querySelectorAll('input[name="tema[]"]').forEach(el => {
      if (temas.includes(el.value)) {
        el.checked = true;
      }
    });
    document.querySelector(`input[name="status"][value="${data.status}"]`).click();
    if (data.uf) {
      document.querySelector(`input[name="uf"][value="${data.uf}"]`).click();
    } else {
      find().then();
    }
    updateChecks();
  } else {
    find().then();
  }
} else {
  find().then();
}

update();
