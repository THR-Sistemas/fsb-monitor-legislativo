import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import * as forms from '../../core/templates/gaidodev/js/forms.js';
import { MonEditor } from '../../core/templates/gaidodev/js/mon-editor.js';
import './tabs.js';
import { topo, updateChecks as uc } from '../../core/templates/gaidodev/js/gaidodev.js';

const update = () => {
  switch (location.hash) {
    case '#municipios':
      f.classList.add('oculto');
      document.querySelector('#municipios').classList.add('show');
      document.querySelector('#siglas').classList.remove('show');
      document.querySelector('#search-municipio').value = '';
      topo().then(() => {
        document.querySelector('#search-municipio').focus();
      });
      break;
    case '#siglas':
      f.classList.add('oculto');
      document.querySelector('#municipios').classList.remove('show');
      document.querySelector('#siglas').classList.add('show');
      document.querySelector('#search-sigla').value = '';
      topo().then(() => {
        document.querySelector('#search-sigla').focus();
      });
      break;
    default:
      f.classList.remove('oculto');
      document.querySelector('#municipios').classList.remove('show');
      document.querySelector('#siglas').classList.remove('show');
  }
  if (document.querySelector('#municipio').value) {
    document.querySelector('#c-municipio .close').classList.remove('oculto');
  } else {
    document.querySelector('#c-municipio .close').classList.add('oculto');
  }
  document.querySelector('#c-municipio .controle span').textContent = document.querySelector('#municipio').value;

  if (document.querySelector('#sigla').value) {
    document.querySelector('#c-sigla .close').classList.remove('oculto');
  } else {
    document.querySelector('#c-sigla .close').classList.add('oculto');
  }
  document.querySelector('#c-sigla .controle span').textContent = document.querySelector('#sigla').value;

  updateChecks();
  const codigo = document.querySelector('#codigo').value;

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

const teclaSigla = () => {
  clearTimeout(timer);
  timer = setTimeout(pesquisaSigla, 500);
};

const pesquisaSigla = async () => {
  try {
    const search = document.querySelector('#search-sigla');
    const resultado = document.querySelector('#resultado-siglas');
    if (!search.value) {
      return;
    }
    const oldValue = search.value;
    const res = await fetch(`../cadastros/siglas-ato/lista.php?search=${search.value}`);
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
      tr.dataset.codigo = l.codigo;
      tr.dataset.nome = l.nome;
      tr.dataset.sigla = l.sigla;
      tr.dataset.uf = l.uf;
      tr.dataset.municipip = l.municipio;

      //language=html
      tr.innerHTML = `
          <td class="nome"></td>
          <td class="sigla"></td>
          <td class="uf"></td>
          <td class="municipio"></td>
          <div class="acoes">
              <button class="check"></button>
          </div>
      `;

      tr.querySelector('.nome').textContent = l.nome;
      tr.querySelector('.sigla').textContent = l.sigla;
      tr.querySelector('.uf').textContent = l.uf;
      tr.querySelector('.municipio').textContent = l.municipio;
      tr.querySelector('.check').addEventListener('click', selecionaSigla);

      t.append(tr);

    });
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const selecionaSigla = ev => {
  const tr = ev.currentTarget.parentNode.parentNode;
  document.querySelector('#sigla').value = tr.dataset.sigla;
  history.back();
};

const removeSigla = () => {
  document.querySelector('#sigla').value = '';
  update();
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
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    alerta.abre('Salvo.', 1.5);
    history.replaceState(null, null, '?codigo=' + r.id);
    location.reload();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const salvarNotificar = () => {
  document.querySelector('#notifica').value = '1';
  salva().then();
};

const salvar = () => {
  document.querySelector('#notifica').value = '0';
  salva().then();
};

const mudaData = () => {
  document.querySelector('#data-diario').value = document.querySelector('#data').value;
};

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
document.querySelector('#search-sigla').addEventListener('input', teclaSigla);
window.addEventListener('popstate', update);
document.querySelector('#link').addEventListener('change', update);
document.querySelector('#data').addEventListener('change', mudaData);
document.querySelector('#c-sigla .close').addEventListener('click', removeSigla);
document.querySelector('#b-editar-assuntos').addEventListener('click', editaAssuntos);
document.querySelector('#b-editar-segmentos').addEventListener('click', editaSegmentos);
document.querySelectorAll('input[name="segmento[]"], input[name="assunto[]"]').forEach(c => {
  c.addEventListener('click', update);
});
document.querySelector('#b-salvar-notificar').addEventListener('click', salvarNotificar);
document.querySelector('#b-salvar').addEventListener('click', salvar);
update();
const editorEmenta = new MonEditor(document.querySelector('#editor-ementa'), document.querySelector('#ementa'));
const editorIntegra = new MonEditor(document.querySelector('#editor-integra'), document.querySelector('#integra'));
const editorExpl = new MonEditor(document.querySelector('#editor-explicacao'), document.querySelector('#explicacao'));