function trocar_senha(botao) {
  if (formulario.estaOculto(document.getElementById('senha'))) {
    formulario.mostra(document.getElementById('senha'));
    formulario.mostra(document.getElementById('senha2'));
    botao.innerHTML = 'Manter senha';
  } else {
    formulario.oculta(document.getElementById('senha'));
    formulario.oculta(document.getElementById('senha2'));
    botao.innerHTML = 'Trocar senha';
    document.getElementById('senha').value = '';
    document.getElementById('senha2').value = '';
    formulario.semErro(document.getElementById('senha'));
    formulario.semErro(document.getElementById('senha2'));
  }
}

function salva() {
  try {
    var f = document.getElementById('formulario');
    formulario.valida(f);
    var s = document.getElementById('senha');
    var s2 = document.getElementById('senha2');
    if (s.value != s2.value) {
      formulario.comErro(s, 'Senhas não coincidem.');
      formulario.comErro(s2, 'Senhas não coincidem.');
      throw 'Senhas não coincidem.';
    } else {
      formulario.semErro(s);
      formulario.semErro(s2);
    }
    alerta.fecha();
    ajax('salva.php', f, function(json) {
      try {
        var r = JSON.parse(json);
        if (r.erro) {
          throw r.mensagem;
        }
        alerta.sucesso('Salvo.', 2);
        document.getElementById('sp-alteracao').innerHTML = 'agora';
      } catch (e) {
        alerta.erro(e, 10);
      }
    }, 'post');
    alerta.info('Salvando...');
  } catch (e) {
    alerta.erro(e, 10);
  }
}