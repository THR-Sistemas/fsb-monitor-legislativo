import * as texto from '../../core/templates/gaidodev/js/texto.js';
import * as alerta from '../../core/templates/gaidodev/js/alerta.js';

const inicia = () => {
  const usados = new Set();
  document.querySelectorAll('#artigos .termos .termo').forEach(t => {
    usados.add(t.dataset.termo);
  });
  document.querySelectorAll('#termos label:not([id])').forEach(l => {
    const check = l.querySelector('input');
    if (!usados.has(check.value)) {
      l.remove();
    }
  });
  const artigos = document.querySelectorAll('#artigos .artigo');
  artigos.forEach(a => {
    a.termos = [...a.querySelectorAll('.termos .termo')].map(t => t.dataset.termo);
  });
};

const update = () => {
  const artigos = document.querySelectorAll('#artigos .artigo');
  if (document.querySelector('#marcados').checked) {
    document.querySelectorAll('#termos label:not([id]), #l-usar-termos, #termos .sep').forEach(l => {
      l.classList.add('oculto');
    });
    artigos.forEach(a => {
      if (a.dataset.incluido == '1') {
        a.classList.remove('oculto');
      } else {
        a.classList.add('oculto');
      }
    });
  } else {
    document.querySelectorAll('#termos label:not([id]), #l-usar-termos, #termos .sep').forEach(l => {
      l.classList.remove('oculto');
    });
    if (document.querySelector('#usar-termos').checked) {
      document.querySelectorAll('#termos label:not([id]), #termos .sep').forEach(l => {
        l.classList.remove('oculto');
      });
    } else {
      document.querySelectorAll('#termos label:not([id]), #termos .sep').forEach(l => {
        l.classList.add('oculto');
      });
    }
    const termosMarcados = [...document.querySelectorAll('#termos label:not([id]) input:checked')].
      map(check => check.value);
    if (document.querySelector('#usar-termos').checked) {
      if (termosMarcados.length == 0) {
        artigos.forEach(a => {
          if (a.termos.length > 0) {
            a.classList.remove('oculto');
          } else {
            a.classList.add('oculto');
          }
        });
      } else {
        artigos.forEach(a => {
          let achou = false;
          for (const t of a.termos) {
            if (termosMarcados.includes(t)) {
              a.classList.remove('oculto');
              achou = true;
              break;
            }
          }
          if (!achou) {
            a.classList.add('oculto');
          }
        });
      }
    } else {
      artigos.forEach(a => {
        a.classList.remove('oculto');
      });
    }
  }
  document.querySelector('.count').textContent =
    texto.resultados(document.querySelectorAll('#artigos .artigo:not(.oculto)').length);
  document.documentElement.scrollTop = 0;
};

const inclui = async ev => {
  try {
    const art = ev.currentTarget.parentNode.parentNode;
    let incluido;
    let field;
    if (art.dataset.incluido == '1') {
      incluido = false;
      field = '';
    } else {
      incluido = true;
      field = '1';
    }
    const body = new URLSearchParams({
      idc: document.querySelector('#idc').value,
      idr: art.dataset.id,
      incluido,
    });
    const res = await fetch('inclui-res.php', { method: 'POST', body });
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    art.dataset.incluido = field;
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

document.querySelectorAll('#termos input').forEach(check => {
  check.addEventListener('click', update);
});
document.querySelectorAll('#artigos button.check').forEach(b => {
  b.addEventListener('click', inclui);
});

inicia();
update();

if (document.querySelector('#artigos .artigo[data-incluido="1"]')) {
  document.querySelector('#marcados').click();
}


