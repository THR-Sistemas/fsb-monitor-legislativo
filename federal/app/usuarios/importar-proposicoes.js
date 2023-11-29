import * as alerta from '../../core/templates/gaidodev/js/alerta.js';

const importa = async ev => {
  try {
    if (importando) {
      return;
    }
    const codUsuarioOrigem = ev.currentTarget.parentNode.parentNode.dataset.codigo;
    const body = new URLSearchParams({
      cod_usuario_origem: codUsuarioOrigem,
      cod_usuario_destino: document.querySelector('#codigo').value,
    });
    importando = true;
    alerta.abre('Importando... Aguarde.');
    const res = await fetch('importa-proposicoes.php', {method: 'post', body});
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    console.log(r);
    importando = false;
    alerta.abre('Importação concluída!');
    setTimeout(()=>{
      history.go(-2);
    }, 1500)
  } catch (e) {
    importando = false;
    alerta.abre(e, 10, 'OK');
  }
};

let importando = false;

document.querySelectorAll('main button.flat').forEach(b => {
  b.addEventListener('click', importa);
});