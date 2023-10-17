import * as alerta from '../../core/templates/gaidodev/js/alerta.js';
import * as texto from '../../core/templates/gaidodev/js/texto.js';

const update = () => {
  if (document.querySelector('#todas').value == '1') {
    document.querySelector('button.todas').textContent = 'Abertas';
  } else {
    document.querySelector('button.todas').textContent = 'Todas';
  }
};

const lista = async () => {
  try {
    const res = await fetch('lista.php?todas=' + document.querySelector('#todas').value);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    if (r.length == 0) {

      //language=html
      document.querySelector('#resultado').innerHTML = `
          <p class="mensagem">Sem novidades.</p>
      `;
      return;
    }
    //language=html
    document.querySelector('#resultado').innerHTML = `
        <table class="cards mob">
            <thead>
            <tr>
                <th>Data</th>
                <th>Comissão</th>
                <th>Pauta</th>
                <th>Ata</th>
                <th>Resultado</th>
                <th></th>
            </tr>
            </thead>
            <tbody></tbody>
        </table>
    `;
    const t = document.querySelector('#resultado tbody');
    r.forEach(l => {
      const tr = document.createElement('tr');
      tr.dataset.id = l.id;
      if (l.arquivada) {
        tr.classList.add('arquivada');
      }
      //language=html
      tr.innerHTML = `
          <td data-th="Data" class="data"></td>
          <td data-th="Comissão" class="comissao"></td>
          <td data-th="Pauta" class="pauta"></td>
          <td data-th="Ata" class="ata"></td>
          <td data-th="Resultado" class="resultado"></td>
          <td class="acoes">
              <button class="archive" title="Arquivar"></button>
          </td>
      `;

      tr.querySelector('.data').textContent = texto.dataHora(l.data);
      tr.querySelector('.comissao').textContent = l.comissao;
      if (l.pauta) {
        //language=html
        tr.querySelector('.pauta').innerHTML = `
            <a class="button open-in-new" href="${l.pauta}" target="_blank"></a>
        `;
      }
      if (l.ata) {
        //language=html
        tr.querySelector('.ata').innerHTML = `
            <a class="button open-in-new" href="${l.ata}" target="_blank"></a>
        `;
      }
      if (l.resultado) {
        //language=html
        tr.querySelector('.resultado').innerHTML = `
            <a class="button open-in-new" href="${l.resultado}" target="_blank"></a>
        `;
      }

      tr.querySelector('.archive').addEventListener('click', arquiva);

      t.append(tr);
    });
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const toggleTodas = () => {
  document.querySelector('#todas').value = document.querySelector('#todas').value == '1' ? '0' : '1';
  update();
  lista().then();
};

const arquiva = async ev => {
  try {
    const tr = ev.currentTarget.parentNode.parentNode;
    tr.remove();
    const n = document.querySelectorAll('#resultado tbody tr').length;
    if (n == 0) {
      //language=html
      document.querySelector('#resultado').innerHTML = `
          <p class="mensagem">Sem novidades.</p>
      `;
    }
    const res = await fetch('arquiva.php?id=' + tr.dataset.id);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

document.querySelector('button.todas').addEventListener('click', toggleTodas);

update();
lista().then();