import * as modal from '../../core/templates/gaidodev/js/modal.js';
import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import * as gd from '../../core/templates/gaidodev/js/gaidodev.js';

const semAcentos = s => s.normalize('NFD').replace(/[\u0300-\u036f]/g, '');

const filtra = ev => {
  if (txt.value || codConta.value || perfil.value) {
    document.querySelector('button.filter').classList.add('filtered');
  } else {
    document.querySelector('button.filter').classList.remove('filtered');
  }
  const termos = txt.value.split(' ').map(p => semAcentos(p.toLocaleLowerCase().trim())).filter(p => p);
  linhas.forEach(l => {
    if (perfil.value && l.dataset.perfil != perfil.value) {
      l.classList.add('oculta');
      salvaOpcoes(ev);
      return;
    }
    if (codConta.value && l.dataset.codConta != codConta.value) {
      l.classList.add('oculta');
      salvaOpcoes(ev);
      return;
    }
    for (let p of termos) {
      if (!semAcentos(l.dataset.indice.toLocaleLowerCase()).includes(p)) {
        l.classList.add('oculta');
        salvaOpcoes(ev);
        return;
      }
    }
    l.classList.remove('oculta');
    salvaOpcoes(ev);
  });
};

const salvaOpcoes = ev => {
  if (!ev) return;
  const opcoes = {
    txt: txt.value,
    codConta: codConta.value,
    perfil: perfil.value,
  };
  window.localStorage.setItem('usuarios-filtro', JSON.stringify(opcoes));
};

const excluir = ev => {
  linha = ev.currentTarget.parentNode.parentNode;
  document.getElementById('sp-nome').textContent = linha.dataset.nome;
  modal.abre('m-excluir');
};

const exclui = async () => {
  try {
    modal.fecha();
    const res = await fetch(`exclui.php?codigo=${linha.dataset.codigo}`);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    linha.parentNode.removeChild(linha);
    alerta.abre('Excluído.', 2);
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const compartilhar = ev => {
  linha = ev.currentTarget.parentNode.parentNode;
  document.getElementById('share-nome').textContent = linha.dataset.nome;
  modal.abre('m-share');
};

const compartilhaEmail = async () => {
  try {
    modal.fecha();
    alerta.abre('Enviando...');
    const pars = new URLSearchParams();
    pars.set('codigo', linha.dataset.codigo);
    pars.set('tipo', 'email');
    const res = await fetch('share.php?' + pars);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    alerta.abre('Enviado', 2);
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const compartilhaWhats = async () => {
  try {
    modal.fecha();
    const pars = new URLSearchParams();
    pars.set('codigo', linha.dataset.codigo);
    pars.set('tipo', 'whats');
    const res = await fetch('share.php?' + pars);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    const text = 'Olá, ' + linha.dataset.nome + '. Acesse o aplicativo clicando no link ' +
      window.SITE + 'app/index.php?token=' + r.token;
    const pars2 = new URLSearchParams();
    pars2.set('phone', '55' + linha.dataset.celular);
    pars2.set('text', text);
    const url = 'https://api.whatsapp.com/send?' + pars2;
    window.open(url);
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const filtrar = () => {
  modal.abre('filtro');
};

const aplicaFiltro = ev => {
  modal.fecha();
  filtra(ev);
};

const syncFiltro = () => {
  if (codConta.value) {
    document.querySelector(`#filtro .conta a[data-value="${codConta.value}"]`).classList.add('sel');
  }
  if (perfil.value) {
    document.querySelector(`#filtro .perfil a[data-value="${perfil.value}"]`).classList.add('sel');
  }
};

const opta = ev => {
  const curr = ev.currentTarget;
  const last = curr.parentNode.querySelector('.sel');
  if (!last) {
    curr.classList.add('sel');
  } else if (curr == last) {
    curr.classList.remove('sel');
  } else {
    last.classList.remove('sel');
    curr.classList.add('sel');
  }
  const oCodConta = document.querySelector('#filtro .conta a.sel');
  const oPerfil = document.querySelector('#filtro .perfil a.sel');
  codConta.value = oCodConta ? oCodConta.dataset.value : '';
  perfil.value = oPerfil ? oPerfil.dataset.value : '';
};

const txt = document.getElementById('txt');
const codConta = document.getElementById('cod-conta');
const perfil = document.getElementById('perfil');
const linhas = document.querySelectorAll('#resultado tbody tr');
const pesquisa = document.getElementById('pesquisa');
let linha;

txt.addEventListener('input', filtra);
codConta.addEventListener('change', filtra);
perfil.addEventListener('change', filtra);
document.querySelectorAll('main button.delete').forEach(b => {
  b.addEventListener('click', excluir);
});
document.getElementById('b-exclui').addEventListener('click', exclui);
document.getElementById('b-cancela-exclusao').addEventListener('click', () => {
  modal.fecha();
});
document.querySelectorAll('main button.share').forEach(b => {
  b.addEventListener('click', compartilhar);
});
document.getElementById('b-mais').addEventListener('click', () => {
  gd.show(document.querySelector('#m-share .mais'));
});
document.getElementById('b-email').addEventListener('click', compartilhaEmail);
document.getElementById('b-whats').addEventListener('click', compartilhaWhats);
document.getElementById('b-filtrar').addEventListener('click', filtrar);
document.querySelector('#filtro button:not(.link)').addEventListener('click', aplicaFiltro);
document.querySelectorAll('#filtro .grupo a').forEach(a => {
  a.addEventListener('click', opta);
});
window.addEventListener('scroll', () => {
  if (document.documentElement.scrollTop < 10) {
    pesquisa.classList.remove('scroll');
  } else {
    pesquisa.classList.add('scroll');
  }
});

if (PERFIL != 'master') {
  document.getElementById('cod-conta').classList.add('oculto');
  document.querySelector('label[for="cod-conta"]').classList.add('oculto');
  document.querySelector('table').classList.add('no-master');
  document.querySelector('.opcoes h2').classList.add('oculto');
  document.querySelector('.opcoes .grupo.conta').classList.add('oculto');
}
txt.focus();
const opts = JSON.parse(window.localStorage.getItem('usuarios-filtro'));
if (opts) {
  txt.value = opts.txt;
  codConta.value = opts.codConta;
  perfil.value = opts.perfil;
}
syncFiltro();
filtra();