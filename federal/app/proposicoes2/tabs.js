import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import { backOrClose } from '../../core/templates/gaidodev/js/gaidodev.js';

const create = () => {
  const tabs = document.createElement('div');
  tabs.id = 'tabs';

  //language=html
  tabs.innerHTML = `
      <button class="description" title="Capa"></button>
      <button class="history" title="Tramitações"></button>
      <button class="train" title="Despacho"></button>
      <button class="cable" title="Apensados"></button>
      <button class="person person-light" title="Clientes"></button>
      <a class="button public" title="Visualização externa"></a>
      <button class="delete" title="Excluir"></button>
  `;

  const header = document.querySelector('main > header');
  header.insertAdjacentElement('afterend', tabs);
  tabs.querySelector('.description').addEventListener('click', ev => vai(ev, 'capa'));
  tabs.querySelector('.history').addEventListener('click', ev => vai(ev, 'tramitacoes'));
  tabs.querySelector('.train').addEventListener('click', ev => vai(ev, 'comissoes-futuras'));
  tabs.querySelector('.cable').addEventListener('click', ev => vai(ev, 'apensados'));
  tabs.querySelector('.person').addEventListener('click', ev => vai(ev, 'clientes'));
  tabs.querySelector('.public').href = `../minhas-proposicoes/proposicao.php?codigo=${codigo}`;
  tabs.querySelector('.delete').addEventListener('click', exclui);
  temClientes().then(tem => {
    if (tem) {
      document.querySelector('#tabs .person').classList.remove('person-light');
    }
  });
};

const vai = (ev, funcionalidade) => {
  if (ev.ctrlKey) {
    window.open(`${funcionalidade}.php?codigo=${codigo}`);
    return;
  }
  history.replaceState(null, null, `${funcionalidade}.php?codigo=${codigo}`);
  location.reload();
};

const exclui = async () => {
  try {
    const body = new URLSearchParams({ codigo });
    const res = await fetch('exclui.php', { method: 'post', body });
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    backOrClose();
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const temClientes = async () => {
  const res = await fetch('tem-clientes.php?codigo=' + codigo);
  const r = await res.json();
  if (r.erro) {
    return false;
  }
  return r.tem;
};

const codigo = new URLSearchParams(location.search).get('codigo');
create();