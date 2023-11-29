import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import * as modal from '../../core/templates/gaidodev/js/modal.js';
import * as forms from '../../core/templates/gaidodev/js/forms.js';
import {updateChecks} from '../../core/templates/gaidodev/js/gaidodev.js';

const update = () => {
  if (document.querySelector('#arquivo').value) {
    document.querySelector('#b-enviar-arquivo').classList.add('oculto');
    document.querySelector('#b-baixar-arquivo').classList.remove('oculto');
    document.querySelector('#b-excluir-arquivo').classList.remove('oculto');
    document.querySelector('#b-baixar-arquivo').href = document.querySelector('#arquivo').value;
  } else {
    document.querySelector('#b-enviar-arquivo').classList.remove('oculto');
    document.querySelector('#b-baixar-arquivo').classList.add('oculto');
    document.querySelector('#b-excluir-arquivo').classList.add('oculto');
    document.querySelector('#b-baixar-arquivo').href = '';
  }
};

const editarTemas = async () => {
  try {
    alerta.abre('Carregando...');
    const res = await fetch('temas.php?cod-proposicao=' + document.querySelector('#codigo').value);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    alerta.fecha();
    updateAllThemes(r);
    modal.abre('m-temas');
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const updateAllThemes = r => {
  const ctn = document.querySelector('#m-temas .temas');
  ctn.innerHTML = '';
  const selecionados = new Set(r.temas.map(t => t.codigo));
  r.all_temas.forEach(t => {
    const label = document.createElement('label');

    //language=html
    label.innerHTML = `
        <input type="checkbox" name="tema" value="${t.codigo}" data-tema="">
        <span></span>
    `;

    label.querySelector('span').textContent = t.tema;
    label.querySelector('input').dataset.tema = t.tema;
    label.querySelector('input').checked = selecionados.has(t.codigo);
    label.querySelector('input').addEventListener('click', addRemoveTema);
    ctn.append(label);
  });
};

const addRemoveTema = async ev => {
  try {
    const el = ev.currentTarget;
    const body = new URLSearchParams({
      cod_proposicao: document.querySelector('#codigo').value,
      cod_tema: el.value,
      tema: el.dataset.tema,
      checked: el.checked,
    });
    const res = await fetch('add-remove-tema.php', {method: 'POST', body});
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
    }
    updateThemes();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
    ``;
  }
};

const updateThemes = () => {
  const ctn = document.querySelector('#proposicao .temas .tags');
  ctn.innerHTML = '';
  let count = 0;
  document.querySelectorAll('#m-temas input[name="tema"]:checked').forEach(el => {
    const span = document.createElement('span');
    span.className = 'tema';
    span.dataset.codigo = el.value;
    span.dataset.tema = el.dataset.tema;
    span.textContent = el.dataset.tema;
    ctn.append(span);
    count++;
  });
  document.querySelector('#proposicao .temas p').textContent = 'Tema';
  if (count > 1) {
    document.querySelector('#proposicao .temas p').textContent = 'Temas';
  }
  const b = document.createElement('button');
  b.className = 'edit';
  ctn.append(b);
  ctn.querySelector('button').addEventListener('click', editarTemas);
};

const salvaTema = async () => {
  try {
    const caixa = document.querySelector('#m-temas input[type=text]');
    if (!caixa.value) return;
    const body = new URLSearchParams({
      cod_proposicao: document.querySelector('#codigo').value,
      tema: caixa.value,
    });
    const res = await fetch('create-tema.php', {method: 'post', body});
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    updateAllThemes(r);
    caixa.value = '';
    caixa.focus();
    updateThemes();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const teclaTema = ev => {
  const caixa = ev.currentTarget;
  if (ev.key != 'Enter') {
    return;
  }
  ev.preventDefault();
  salvaTema();
};

const mudaModo = async ev => {
  try {
    const modo = ev.currentTarget.dataset.modo;
    const res = await fetch('salva-modo-visualizacao.php?modo=' + modo);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
    }
    location.reload();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const salvaEdicaoCustomizada = async () => {
  try {
    const body = new URLSearchParams({
      codigo: document.querySelector('#codigo').value,
      impacto: document.querySelector('input[name="impacto"]:checked')?.value,
      descricao_impacto: document.querySelector('#descricao-impacto').value,
      stakeholders: document.querySelector('#stakeholders').value,
      cenario: document.querySelector('#cenario').value,
      observacoes: document.querySelector('#observacoes').value,
      atuacao: document.querySelector('#atuacao').value,
      nota_tecnica: document.querySelector('#nota-tecnica').value,
    });
    const res = await fetch('salva-edicao-customizada.php', {method: 'post', body});
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
    }
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const inputTextarea = ev => {
  forms.autoHeight(ev);
  clearTimeout(timer);
  timer = setTimeout(salvaEdicaoCustomizada, 250);
};

const salvaTempoReal = async () => {
  try {
    const body = new URLSearchParams({
      codigo: document.querySelector('#codigo').value,
      tempo_real: document.querySelector('#tempo-real').checked ? '1' : '0',
    });
    const res = await fetch('salva-tempo-real.php', {method: 'post', body});
    const r = await res.json();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const acompanha = async () => {
  try {
    const body = new URLSearchParams({
      codigo: document.querySelector('#codigo').value,
    });
    const res = await fetch('acompanha.php', {method: 'post', body});
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    location.reload();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const desacompanha = async () => {
  try {
    const body = new URLSearchParams({
      codigo: document.querySelector('#codigo').value,
    });
    const res = await fetch('desacompanha.php', {method: 'post', body});
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    location.reload();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const enviarArquivo = () => {
  document.querySelector('#file').click();
};

const enviaArquivo = async () => {
  try {
    const body = new FormData(document.querySelector('#f-arquivo'));
    alerta.abre('Enviando...');
    const res = await fetch('upload.php', {method: 'post', body});
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    alerta.fecha();
    document.querySelector('#arquivo').value = r.file;
    update();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
    document.querySelector('#file').value = '';
  } finally {
    document.querySelector('#file').value = '';
  }
};

const excluiArquivo = async () => {
  try {
    const body = new URLSearchParams({
      codigo: document.querySelector('#codigo').value,
    });
    const res = await fetch('exclui-arquivo.php', {method: 'post', body});
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    document.querySelector('#arquivo').value = '';
    update();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const showIntegra = ev => {
  const tr = ev.currentTarget.parentNode.parentNode;
  document.querySelector('#integra p').textContent = tr.dataset.integra;
  location.hash = '#integra';
  setTimeout(() => {
    document.querySelector('#integra div').scrollTop = 0;
  }, 25);
};

const f = document.querySelector('form');
let timer;
document.querySelector('.temas button.edit').addEventListener('click', editarTemas);
document.querySelector('#m-temas button.primario').addEventListener('click', () => {
  modal.fecha();
});
document.querySelector('#m-temas button.flat').addEventListener('click', salvaTema);
document.querySelector('#m-temas input[type=text]').addEventListener('keydown', teclaTema);
document.querySelectorAll('[data-modo]').forEach(b => {
  b.addEventListener('click', mudaModo);
});
document.querySelector('#tempo-real').addEventListener('click', salvaTempoReal);
document.querySelector('#b-acompanhar').addEventListener('click', acompanha);
document.querySelector('#b-deixar-acompanhar').addEventListener('click', desacompanha);
document.querySelector('#b-enviar-arquivo').addEventListener('click', enviarArquivo);
document.querySelector('#b-excluir-arquivo').addEventListener('click', excluiArquivo);
document.querySelector('#file').addEventListener('change', enviaArquivo);
document.querySelectorAll('.campo.tramitacoes tr').forEach(tr => {
  if (tr.dataset.integra == '') {
    tr.querySelector('button.article').classList.add('hidden');
  } else {
    tr.querySelector('button.article')?.addEventListener('click', showIntegra);
  }
});

//conjunto de código para desmarcar radios. Cabe até uma classe no framework, hein? RadiosUnchecker, algo assim.
//Note uma função no corpo do evento, que é totalmente específica: salvaEdicaoCustomizada. Portanto será necessário
//algum mecanismo de registro de evento, ou de respeito a ele, postergando e enviando somente depois desse comportamento
//diferente do padrão (que é desmarcar radios). Assim será disparar eventos apenas depois de considerar a possibilidade
//de um radio estar desmarcado.
const clicaRadio = ev => {
  const b = ev.currentTarget;
  if (radios.get(b.name) == b.value) {
    b.checked = false;
    radios.delete(b.name);
    updateChecks();
    salvaEdicaoCustomizada().then();
    return;
  }
  radios.set(b.name, b.value);
  salvaEdicaoCustomizada().then();
};
const radios = new Map();
document.querySelectorAll('input[type=radio]').forEach(b => {
  b.addEventListener('click', clicaRadio);
});
const impacto = document.querySelector('input[name="impacto"]:checked')?.value;
if (impacto) radios.set('impacto', impacto.toString());

const textareas = [
  '#descricao-impacto',
  '#stakeholders',
  '#cenario',
  '#observacoes',
  '#atuacao',
  '#nota-tecnica',
];

textareas.forEach(selector => {
  forms.autoHeight(document.querySelector(selector));
  document.querySelector(selector).addEventListener('input', inputTextarea);
});
update();