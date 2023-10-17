import * as alerta from '../../core/templates/gaidodev/js/alerta.js';

const lista = async () => {
  try {
    const res = await fetch('lista.php');
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }
    const ctn = document.querySelector('#dous');
    r.forEach(l => {
      const dou = document.createElement('div');
      dou.className = 'dou';

      //language=html
      dou.innerHTML = `
          <div class="data"></div>
          <div class="secoes"></div>
      `;

      l.secoes.forEach(s => {
        const a = document.createElement('a');
        a.className = 'secao';
        a.href = `dou.php?data=${l.data.substr(0, 10)}&secao=${s.secao}`;

        //language=html
        a.innerHTML = `
            <div class="seca"></div>
            <div class="arts"></div>
            <div class="cruz"></div>
        `;

        a.querySelector('.seca').textContent = s.secao;
        a.querySelector('.arts').textContent = s.arts;
        a.querySelector('.cruz').textContent = s.cruz;
        if (s.cruz == 0) {
          a.querySelector('.cruz').classList.add('oculto');
        }
        dou.querySelector('.secoes').append(a);
      });

      dou.querySelector('.data').textContent = l.dia;
      ctn.append(dou);
    });
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

lista().then();