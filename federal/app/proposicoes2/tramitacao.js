import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import * as forms from '../../core/templates/gaidodev/js/forms.js';
import * as texto from '../../core/templates/gaidodev/js/texto.js';
import { MonEditor } from '../../core/templates/gaidodev/js/mon-editor.js';
import { topo } from '../../core/templates/gaidodev/js/gaidodev.js';

const update = () => {

  switch (location.hash) {
    case '#comissoes':
      telaComissoes.classList.add('show');
      telaRelatores.classList.remove('show');
      telaDescricoes.classList.remove('show');

      searchComissao.value = '';
      setTimeout(() => {
        searchComissao.focus();
        document.documentElement.scrollTop = 0;
      }, 0);
      break;
    case '#relatores':
      telaComissoes.classList.remove('show');
      telaRelatores.classList.add('show');
      telaDescricoes.classList.remove('show');

      searchRelator.value = '';
      setTimeout(() => {
        searchRelator.focus();
        document.documentElement.scrollTop = 0;
      }, 0);
      break;
    case '#descricoes':
      telaComissoes.classList.remove('show');
      telaRelatores.classList.remove('show');
      telaDescricoes.classList.add('show');
      loadDescricoesFrequentes().then();
      topo();
      break;
    default:
      telaComissoes.classList.remove('show');
      telaRelatores.classList.remove('show');
      telaDescricoes.classList.remove('show');
      if (document.querySelector('#codigo').value != '0' || !loadState()) {
        document.querySelector('#b-ultimo-preenchimento').classList.add('oculto');
      } else {
        document.querySelector('#b-ultimo-preenchimento').classList.remove('oculto');
      }
  }

  if (document.querySelector('#cod-comissao').value == '') {
    document.querySelector('#c-comissao').classList.remove('sel');
    document.querySelector('#c-comissao .controle > span').textContent = '';
  } else {
    document.querySelector('#c-comissao').classList.add('sel');
    document.querySelector('#c-comissao .controle > span').textContent = document.querySelector('#nome-comissao').value;
  }

  if (document.querySelector('#cod-relator').value == '') {
    document.querySelector('#c-relator').classList.remove('sel');
    document.querySelector('#c-relator .controle > span').textContent = '';
  } else {
    document.querySelector('#c-relator').classList.add('sel');
    document.querySelector('#c-relator .controle > span').textContent = document.querySelector('#nome-relator').value;
  }
};

const removeComissao = () => {
  document.querySelector('#cod-comissao').value = '';
  document.querySelector('#nome-comissao').value = '';
  update();
};

const removeRelator = () => {
  document.querySelector('#cod-relator').value = '';
  document.querySelector('#nome-relator').value = '';
  update();
};

const teclaComissao = () => {
  clearTimeout(timer);
  timer = setTimeout(pesquisaComissao, 500);
};

const teclaRelator = () => {
  clearTimeout(timer);
  timer = setTimeout(pesquisaRelator, 500);
};

const pesquisaComissao = async () => {
  try {
    const resultado = document.querySelector('#comissoes .resultado');
    resultado.innerHTML = '';
    const pars = new URLSearchParams({
      search: searchComissao.value,
    });
    const res = await fetch('../cadastros/comissoes/lista.php?' + pars);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }

    //language=html
    resultado.innerHTML = `
        <p class="mensagem"></p>
        <table class="cards mob">
            <thead>
            <tr>
                <th>UF</th>
                <th>Município</th>
                <th>Sigla</th>
                <th>Nome</th>
                <th></th>
            </tr>
            </thead>
            <tbody></tbody>
        </table>
        <div class="botoes">
            <a href="../cadastros/comissoes/comissao.php?tramitacao=1" class="button">Cadastrar comissão</a>
        </div>
    `;

    resultado.querySelector('p.mensagem').textContent = texto.resultados(r.length);
    if (r.length == 0) {
      resultado.querySelector('table').classList.add('oculto');
    }
    const t = resultado.querySelector('tbody');
    r.forEach(l => {
      const tr = document.createElement('tr');
      tr.dataset.codigo = l.codigo;
      tr.dataset.nome = l.nome;

      //language=html
      tr.innerHTML = `
          <td class="uf" data-th="UF"></td>
          <td class="municipio" data-th="Município"></td>
          <td class="sigla" data-th="Sigla"></td>
          <td class="nome" data-th="Nome"></td>
          <td class="acoes">
              <button class="check"></button>
          </td>
      `;

      tr.querySelector('.uf').textContent = l.uf;
      tr.querySelector('.municipio').textContent = l.municipio;
      tr.querySelector('.sigla').textContent = l.sigla;
      tr.querySelector('.nome').textContent = l.nome;
      tr.querySelector('.check').addEventListener('click', selecionaComissao);
      t.append(tr);
    });
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const pesquisaRelator = async () => {
  try {
    const resultado = document.querySelector('#relatores .resultado');
    resultado.innerHTML = '';
    const pars = new URLSearchParams({
      search: searchRelator.value,
    });
    const res = await fetch('../cadastros/autores/pesquisa.php?' + pars);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }

    //language=html
    resultado.innerHTML = `
        <p class="mensagem"></p>
        <table class="cards mob">
            <thead>
            <tr>
                <th>Nome</th>
                <th>Partido</th>
                <th>UF</th>
                <th>Município</th>
                <th></th>
            </tr>
            </thead>
            <tbody></tbody>
        </table>
        <div class="botoes">
            <a href="../cadastros/autores/autor.php?tramitacao=1" class="button">Cadastrar relator</a>
        </div>
    `;

    resultado.querySelector('p.mensagem').textContent = texto.resultados(r.length);
    if (r.length == 0) {
      resultado.querySelector('table').classList.add('oculto');
    }
    const t = resultado.querySelector('tbody');
    r.forEach(l => {
      const tr = document.createElement('tr');
      tr.dataset.codigo = l.codigo;
      tr.dataset.nome = l.nome;

      //language=html
      tr.innerHTML = `
          <td class="nome" data-th="Nome"></td>
          <td class="partido" data-th="Partido"></td>
          <td class="uf" data-th="UF"></td>
          <td class="municipio" data-th="Município"></td>
          <td class="acoes">
              <button class="check"></button>
          </td>
      `;

      tr.querySelector('.nome').textContent = l.nome_usado;
      tr.querySelector('.partido').textContent = l.partido;
      tr.querySelector('.uf').textContent = l.uf;
      tr.querySelector('.municipio').textContent = l.municipio;
      tr.querySelector('.check').addEventListener('click', selecionaRelator);

      t.append(tr);
    });

  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const selecionaComissao = ev => {
  const tr = ev.currentTarget.parentNode.parentNode;
  document.querySelector('#cod-comissao').value = tr.dataset.codigo;
  document.querySelector('#nome-comissao').value = tr.dataset.nome;
  history.back();
};

const selecionaRelator = ev => {
  const tr = ev.currentTarget.parentNode.parentNode;
  document.querySelector('#cod-relator').value = tr.dataset.codigo;
  document.querySelector('#nome-relator').value = tr.dataset.nome;
  history.back();
};

const saveForm = () => {
  const data = {
    'data-tramitacao': document.querySelector('#data-tramitacao').value,
    'data-movimento': document.querySelector('#data-movimento').value,
    'cod-comissao': document.querySelector('#cod-comissao').value,
    'nome-comissao': document.querySelector('#nome-comissao').value,
    'cod-relator': document.querySelector('#cod-relator').value,
    'nome-relator': document.querySelector('#nome-relator').value,
    'cod-tipo-movimento': document.querySelector('#cod-tipo-movimento').value,
    'descricao': document.querySelector('#descricao').value,
    'integra': document.querySelector('#integra').value,
    'ts': (new Date()).getTime(),
  };
  localStorage.setItem('form-tramitacao', JSON.stringify(data));
};

const loadForm = data => {
  document.querySelector('#data-tramitacao').value = data['data-tramitacao'];
  document.querySelector('#data-movimento').value = data['data-movimento'];
  document.querySelector('#cod-comissao').value = data['cod-comissao'];
  document.querySelector('#nome-comissao').value = data['nome-comissao'];
  document.querySelector('#cod-relator').value = data['cod-relator'];
  document.querySelector('#nome-relator').value = data['nome-relator'];
  document.querySelector('#cod-tipo-movimento').value = data['cod-tipo-movimento'];
  document.querySelector('#descricao').value = data['descricao'];
  document.querySelector('#integra').value = data['integra'];
  forms.autoHeight(document.querySelector('#integra'));
  // editor = new Editor(document.querySelector('#editor'), document.querySelector('#descricao'));
  editor.updateFromValue();
  update();
};

const ultimoPreenchimento = () => {
  let data = loadState();
  if (!data) return;
  loadForm(data);
  // editor = new Editor(document.querySelector('#editor'), document.querySelector('#descricao'));
  editor.updateFromValue();
};

const loadState = () => {
  if (document.querySelector('#codigo').value != '0') return;
  const item = localStorage.getItem('form-tramitacao');
  if (!item) return;
  const data = JSON.parse(item);
  const delta = (new Date()).getTime() - data.ts;
  if (delta > ttl) return;
  return data;
};

const deleteForm = () => {
  localStorage.removeItem('form-tramitacao');
};

const salva = async () => {
  try {
    if (forms.reportaInvalidos(f)) return;
    document.querySelector('#notifica').value = '0';
    alerta.abre('Salvando...');
    await forms.post(f, 'salva-tramitacao.php');
    saveForm();
    history.back();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const salvaNotifica = async () => {
  try {
    if (forms.reportaInvalidos(f)) return;
    document.querySelector('#notifica').value = '1';
    alerta.abre('Salvando...');
    await forms.post(f, 'salva-tramitacao.php');
    saveForm();
    history.back();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const ultimaTramitacao = async () => {
  try {
    const res = await fetch('ultima-tramitacao.php?cod-proposicao=' + document.querySelector('#cod-proposicao').value);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.erro);
      return;
    }
    if (!r['data-tramitacao']) return;
    loadForm(r);
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const loadDescricoesFrequentes = async () => {
  const pars = new URLSearchParams({
    uf: document.querySelector('#uf').value,
    municipio: document.querySelector('#municipio').value,
  });
  document.querySelector('#descricoes .resultado').innerHTML = '<div class="carregando"></div>';
  const res = await fetch('descricoes-frequentes.php?' + pars.toString());
  const r = await res.json();
  if (r.erro) {
    alerta.abre(r.mensagem, 10, 'OK');
    return;
  }

  //language=html
  document.querySelector('#descricoes .resultado').innerHTML = `
      <table class="cards">
          <tbody></tbody>
      </table>
  `;

  const t = document.querySelector('#descricoes tbody');
  r.forEach(l => {
    const tr = document.createElement('tr');
    tr.dataset.descricao = l.descricao;
    tr.dataset.f = l.f;

    //language=html
    tr.innerHTML = `
        <td class="descricao"></td>
        <td class="num f"></td>
    `;

    tr.querySelector('.descricao').textContent = l.descricao;
    tr.querySelector('.f').textContent = l.f;
    tr.addEventListener('click', selecionaDescricao);
    t.append(tr);
  });

};

const selecionaDescricao = ev => {
  const tr = ev.currentTarget;
  document.querySelector('#descricao').value = tr.dataset.descricao;
  // editor = new Editor(document.querySelector('#editor'), document.querySelector('#descricao'));
  editor.updateFromValue();
  history.back();
};

const f = document.querySelector('form');
const telaComissoes = document.querySelector('#comissoes');
const searchComissao = document.querySelector('#search-comissao');
const telaRelatores = document.querySelector('#relatores');
const searchRelator = document.querySelector('#search-relator');
const telaDescricoes = document.querySelector('#descricoes');
let timer;
const ttl = 8 * 60 * 60 * 1000;

forms.registra(f);
document.querySelector('#c-comissao .close').addEventListener('click', removeComissao);
searchComissao.addEventListener('input', teclaComissao);
document.querySelector('#c-relator .close').addEventListener('click', removeRelator);
searchRelator.addEventListener('input', teclaRelator);
document.querySelector('#descricao').addEventListener('input', forms.autoHeight);
document.querySelector('#integra').addEventListener('input', forms.autoHeight);
document.querySelector('#b-salva-notifica').addEventListener('click', salvaNotifica);
document.querySelector('#b-salva').addEventListener('click', salva);
document.querySelector('#b-ultimo-preenchimento').addEventListener('click', ultimoPreenchimento);
window.addEventListener('popstate', update);

let editor = new MonEditor(document.querySelector('#editor'), document.querySelector('#descricao'));
if (localStorage.getItem('comissao-cadastrada')) {
  const data = JSON.parse(localStorage.getItem('comissao-cadastrada'));
  document.querySelector('#cod-comissao').value = data.codigo;
  document.querySelector('#nome-comissao').value = data.nome;
  localStorage.removeItem('comissao-cadastrada');
}
if (localStorage.getItem('autor-cadastrado')) {
  const data = JSON.parse(localStorage.getItem('autor-cadastrado'));
  document.querySelector('#cod-relator').value = data.codigo;
  document.querySelector('#nome-relator').value = data.nome;
  localStorage.removeItem('autor-cadastrado');
}
forms.autoHeight(document.querySelector('#descricao'));
forms.autoHeight(document.querySelector('#integra'));
if (document.querySelector('#codigo').value == '0') {
  ultimaTramitacao().then(update);
} else {
  update();
}