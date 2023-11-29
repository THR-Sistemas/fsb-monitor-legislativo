import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import * as forms from '../../core/templates/gaidodev/js/forms.js';
import {MonEditor} from '../../core/templates/gaidodev/js/mon-editor.js';
import './tabs.js';

const update = () => {
  switch (location.hash) {
    case '#municipios':
      f.classList.add('oculto');
      document.querySelector('#municipios').classList.add('show');
      document.querySelector('#t-autores').classList.remove('show');
      document.querySelector('#search-municipio').value = '';
      setTimeout(() => {
        document.querySelector('#search-municipio').focus();
        document.documentElement.scrollTop = 0;
        document.querySelector('#resultado-municipios').innerHTML = '';
      }, 100);
      break;
    case '#autores':
      f.classList.add('oculto');
      document.querySelector('#municipios').classList.remove('show');
      document.querySelector('#t-autores').classList.add('show');
      document.querySelector('#search-autor').value = '';
      setTimeout(() => {
        document.querySelector('#search-autor').focus();
        document.documentElement.scrollTop = 0;
        document.querySelector('#resultado-autores').innerHTML = '';
      }, 100);
      break;
    default:
      f.classList.remove('oculto');
      document.querySelector('#municipios').classList.remove('show');
      document.querySelector('#t-autores').classList.remove('show');
  }
  if (document.querySelector('#municipio').value) {
    document.querySelector('#c-municipio .close').classList.remove('oculto');
  } else {
    document.querySelector('#c-municipio .close').classList.add('oculto');
  }
  document.querySelector('#c-municipio .controle span').textContent = document.querySelector('#municipio').value;
  updateChecks();
  const codigo = document.querySelector('#codigo').value;
  updateAutores();
  if (document.querySelector('#link').value) {
    document.querySelector('#c-link .open-in-new').classList.remove('oculto');
  } else {
    document.querySelector('#c-link .open-in-new').classList.add('oculto');
  }
  document.querySelector('#c-link .open-in-new').href = document.querySelector('#link').value;
};

const updateChecks = () => {
  const ctnSeg = document.querySelector('.segmentos .selected');
  ctnSeg.innerHTML = '';
  document.querySelectorAll('.segmentos input:checked').forEach(c => {
    const span = document.createElement('span');
    span.textContent = c.dataset.nome;
    ctnSeg.append(span);
  });

  const ctnAsu = document.querySelector('.assuntos .selected');
  ctnAsu.innerHTML = '';
  document.querySelectorAll('.assuntos input:checked').forEach(c => {
    const span = document.createElement('span');
    span.textContent = c.dataset.nome;
    ctnAsu.append(span);
  });

};

const removeMuncipio = () => {
  document.querySelector('#municipio').value = '';
  update();
};

const teclaMunicipio = () => {
  clearTimeout(timer);
  timer = setTimeout(pesquisaMunicipio, 500);
};

const pesquisaMunicipio = async () => {
  try {
    const search = document.querySelector('#search-municipio');
    const resultado = document.querySelector('#resultado-municipios');
    if (!search.value) {
      return;
    }
    const oldValue = search.value;
    const res = await fetch(`../municipios/find.php?search=${search.value}`);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    if (oldValue != search.value) {
      return;
    }
    if (r.length == 0) {
      //language=html
      resultado.innerHTML = `
          <p class="mensagem">Sem resultados.</p>
      `;
      return;
    }

    //language=html
    resultado.innerHTML = `
        <table>
            <tbody></tbody>
        </table>
    `;

    const t = resultado.querySelector('tbody');
    r.forEach(l => {
      const tr = document.createElement('tr');
      tr.dataset.municipio = l.municipio;
      tr.dataset.uf = l.uf;

      //language=html
      tr.innerHTML = `
          <td class="municipio-uf"></td>
          <td class="acoes">
              <button class="check"></button>
          </td>
      `;

      tr.querySelector('.municipio-uf').textContent = `${l.municipio}/${l.uf}`;
      tr.querySelector('.check').addEventListener('click', selecionaMunicipio);
      t.append(tr);
    });

  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const selecionaMunicipio = ev => {
  const tr = ev.currentTarget.parentNode.parentNode;
  document.querySelector('#municipio').value = tr.dataset.municipio;
  document.querySelector('#uf').value = tr.dataset.uf;
  history.back();
};

const teclaAutor = () => {
  clearTimeout(timer);
  timer = setTimeout(pesquisaAutor, 500);
};

const pesquisaAutor = async () => {
  try {
    const resultado = document.querySelector('#resultado-autores');
    if (!document.querySelector('#search-autor').value) {
      resultado.innerHTML = '';
      document.documentElement.scrollTop = 0;
      return;
    }
    const pars = new URLSearchParams({
      search: document.querySelector('#search-autor').value,
    });
    const res = await fetch('../cadastros/autores/pesquisa.php?' + pars);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem);
      return;
    }
    if (!r.length) {

      //language=html
      resultado.innerHTML = `
          <p class="mensagem">Nenhum resultado.</p>
      `;
      document.documentElement.scrollTop = 0;

      return;
    }

    //language=html
    resultado.innerHTML = `
        <p class="mensagem"></p>
        <table>
            <tbody></tbody>
        </table>
    `;
    document.documentElement.scrollTop = 0;
    resultado.querySelector('p.mensagem').textContent = `${r.length} resultado${r.length > 1 ? 's' : ''}.`;
    const t = resultado.querySelector('tbody');
    r.forEach(a => {
      const tr = document.createElement('tr');
      tr.dataset.codigo = a.codigo;
      tr.dataset.nome = a.nome;
      tr.dataset.partido = a.partido;
      tr.dataset.uf = a.uf;

      //language=html
      tr.innerHTML = `
          <td class="nome"></td>
          <td class="partido"></td>
          <td class="uf"></td>
          <td class="municipio"></td>
          <td class="acao">
              <button class="check"></button>
          </td>
      `;

      tr.querySelector('.nome').textContent = a.nome;
      tr.querySelector('.partido').textContent = a.partido;
      tr.querySelector('.uf').textContent = a.uf;
      tr.querySelector('.municipio').textContent = a.municipio;
      tr.querySelector('.check').addEventListener('click', selecionaAutor);
      t.append(tr);
    });
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const selecionaAutor = ev => {
  const tr = ev.currentTarget.parentNode.parentNode;

  //language=html
  document.querySelector('#resultado-autores').innerHTML = `
      <p class="mensagem">Adicionado.</p>
  `;
  document.querySelector('#search-autor').value = '';
  addAutor(tr.dataset.codigo, tr.dataset.nome, tr.dataset.partido, tr.dataset.uf);
  setTimeout(() => {
    document.querySelector('#search-autor').focus();
    document.documentElement.scrollTop = 0;
  }, 100);
};

const addAutor = (codigo, nome, partido, uf) => {
  console.log('addAutor:', partido, uf);
  setAutores.add(codigo.toString());
  const ctn = document.querySelector('#c-autores .autores');
  const div = document.createElement('div');
  div.dataset.codigo = codigo;
  div.dataset.nome = nome;
  div.dataset.partido = partido;
  div.dataset.uf = uf;
  div.className = 'autor';
  //language=html
  div.innerHTML = `
      <span></span>
      <button class="close"></button>
  `;
  if (partido && uf) {
    div.querySelector('span').textContent = `${nome} - ${partido}/${uf}`;
  } else {
    div.querySelector('span').textContent = nome;
  }
  div.querySelector('.close').addEventListener('click', removeAutor);
  ctn.append(div);
  updateAutores();
};

const removeAutor = ev => {
  const div = ev.currentTarget.parentNode;
  div.remove();
  updateAutores();
};

const updateAutores = () => {
  const cods = [...document.querySelectorAll('.controle .autores > div')].map(div => div.dataset.codigo).join(',');
  document.querySelector('#autores').value = cods.trim();
};

const editaAssuntos = ev => {
  const b = ev.currentTarget;
  document.querySelector('.assuntos .all.checks').classList.toggle('oculto');
  document.querySelector('.assuntos .selected').classList.toggle('oculto');
  if (document.querySelector('.assuntos .all.checks').classList.contains('oculto')) {
    b.textContent = 'Editar';
  } else {
    b.textContent = 'Pronto';
  }
};

const editaSegmentos = ev => {
  const b = ev.currentTarget;
  document.querySelector('.segmentos .all.checks').classList.toggle('oculto');
  document.querySelector('.segmentos .selected').classList.toggle('oculto');
  if (document.querySelector('.segmentos .all.checks').classList.contains('oculto')) {
    b.textContent = 'Editar';
  } else {
    b.textContent = 'Pronto';
  }
};

const salva = async () => {
  try {
    if (forms.reportaInvalidos(f)) return;
    alerta.abre('Salvando...');
    const r = await forms.post(f, 'salva.php');
    alerta.abre('Salvo.', 1.5);
    history.replaceState(null, null, '?codigo=' + r.id);
    location.reload();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const mudaData = () => {
  document.querySelector('#data-diario').value = document.querySelector('#data').value;
};

const listaAutores = async codigo => {
  try {
    if (codigo == '0') {
      return;
    }
    const res = await fetch('autores.php?codigo=' + codigo);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    document.querySelector('#c-autores .autores').innerHTML = '';
    r.forEach(a => {
      addAutor(a.codigo, a.nome, a.partido, a.uf);
    });
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const setAutores = new Set();
const f = document.querySelector('form');
let timer;
forms.registra(f);

document.querySelector('#c-municipio .close').addEventListener('click', removeMuncipio);
document.querySelector('#search-municipio').addEventListener('input', teclaMunicipio);
document.querySelector('#ementa').addEventListener('input', forms.autoHeight);
document.querySelector('#integra').addEventListener('input', forms.autoHeight);
document.querySelector('#explicacao').addEventListener('input', forms.autoHeight);
forms.autoHeight(document.querySelector('#ementa'));
forms.autoHeight(document.querySelector('#integra'));
forms.autoHeight(document.querySelector('#explicacao'));
document.querySelector('#search-autor').addEventListener('input', teclaAutor);
document.querySelector('#b-editar-assuntos').addEventListener('click', editaAssuntos);
document.querySelector('#b-editar-segmentos').addEventListener('click', editaSegmentos);
window.addEventListener('popstate', update);
document.querySelectorAll('input[name="segmento[]"], input[name="assunto[]"]').forEach(c => {
  c.addEventListener('click', update);
});
document.querySelector('#b-salvar').addEventListener('click', salva);
document.querySelector('#data').addEventListener('change', mudaData);
document.querySelector('#link').addEventListener('change', update);
update();
listaAutores(document.querySelector('#codigo').value).then(updateAutores);
const editorEmenta = new MonEditor(document.querySelector('#editor-ementa'), document.querySelector('#ementa'));
const editorIntegra = new MonEditor(document.querySelector('#editor-integra'), document.querySelector('#integra'));
const editorExpl = new MonEditor(document.querySelector('#editor-explicacao'), document.querySelector('#explicacao'));