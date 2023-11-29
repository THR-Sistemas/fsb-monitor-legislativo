import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import * as texto from '../../core/templates/gaidodev/js/texto.js';
import * as modal from '../../core/templates/gaidodev/js/modal.js';
import {updateChecks} from '../../core/templates/gaidodev/js/gaidodev.js';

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

const teclaSearch = () => {
  clearTimeout(timer);
  timer = setTimeout(lista, 500);
};

const lista = async () => {
  try {
    const ctn = document.querySelector('#proposicoes');
    ctn.innerHTML = '<div class="carregando"></div>';
    clearTimeout(timer);
    const search = document.querySelector('input[type=search]').value;
    const status = document.querySelector('input[name="status"]:checked').value;
    const uf = document.querySelector('input[name="uf"]:checked').value;
    const municipio = document.querySelector('input[name="municipio"]:checked')?.value ?? '';
    const ts = (new Date()).getTime().toString();
    const data = {search, status, uf, municipio, ts};
    const pars = new URLSearchParams(data);
    localStorage.setItem('todas-proposicoes', JSON.stringify(data));
    const res = await fetch('lista.php?' + pars.toString());
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    ctn.innerHTML = '<p class="mensagem"></p>';
    ctn.querySelector('.mensagem').textContent = texto.resultados(r.length);
    if (!r.length) {
      if (document.querySelector('input[type=search]').value == '') {
        ctn.querySelector('.mensagem').textContent = 'Informe um texto de pesquisa';
      } else {
        ctn.querySelector('.mensagem').textContent = 'Nenhum resultado encontrado';
      }
    }
    r.forEach(l => {
      const a = document.createElement('a');
      a.className = 'proposicao';
      // if (['arquivado', 'norma'].includes(l.status)) {
      //   a.classList.add('arquivado-norma');
      // }
      a.href = '../minhas-proposicoes/proposicao.php?codigo=' + l.codigo;

      let localidade = l.uf;
      if (l.municipio) {
        localidade += ' - ' + l.municipio;
      }

      //language=html
      a.innerHTML = `
          <div class="identificacao"></div>
          <span class="temas"></span>
          <div class="ementa"></div>
          <div class="since">1 hora</div>
      `;

      a.querySelector('.identificacao').textContent = `${l.tipo} ${l.numero}/${l.ano} ${localidade}`;
      a.querySelector('.ementa').innerHTML = l.ementa;
      a.querySelector('.since').textContent = `${texto.since(new Date(l.notificacao))}`;

      ctn.append(a);
    });

  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const saveState = () => {

};

const loadState = () => {

};

const filtrar = () => {
  modal.abre('m-filter');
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
      lista().then();
    }
    updateChecks();
    update();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const aplicaFiltro = () => {
  modal.fecha();
  lista().then();
  update();
};

const limpaFiltro = () => {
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

const ttl = 300000;
let timer;
let data = {};

document.querySelector('input[type=search]').addEventListener('input', teclaSearch);
document.querySelector('button.filter').addEventListener('click', filtrar);
document.querySelector('#b-cancela-filtro').addEventListener('click', limpaFiltro);
document.querySelector('#b-aplica-filtro').addEventListener('click', aplicaFiltro);

registraEContaTudo();

const item = localStorage.getItem('todas-proposicoes');
if (item) {
  data = JSON.parse(item);
  const delta = (new Date()).getTime() - data.ts;
  if (delta < ttl) {
    document.querySelector('input[type=search]').value = data.search;
    document.querySelector(`input[name="status"][value="${data.status}"]`).click();
    if (data.uf) {
      document.querySelector(`input[name="uf"][value="${data.uf}"]`).click();
    } else {
      lista().then();
    }
    updateChecks();
  } else {
    lista().then();
  }
} else {
  lista().then();
}

update();