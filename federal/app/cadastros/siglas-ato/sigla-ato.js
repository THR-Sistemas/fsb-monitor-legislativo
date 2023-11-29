import * as alerta from '../../../core/templates/gaidodev/js/alerta.js';
import * as forms from '../../../core/templates/gaidodev/js/forms.js';

const carregaMunicipios = async (uf, municipio) => {
  try {
    const res = await fetch('../../municipios/lista.php?uf=' + uf);
    const r = await res.json();
    if (r.erro) {
      alerta.abre(r.mensagem, 10, 'OK');
      return;
    }

    //language=html
    document.querySelector('#municipio').innerHTML = `
        <option value=""></option>
    `;

    r.forEach(l => {
      const option = document.createElement('option');
      option.textContent = l.municipio;
      option.value = l.municipio;
      document.querySelector('#municipio').append(option);
    });

    if (municipio) {
      document.querySelector('#municipio').value = municipio;
    }
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const mudaUf = () => {
  carregaMunicipios(document.querySelector('#uf').value, null).then();
};

const salva = async () => {
  try {
    if (forms.reportaInvalidos(f)) return;
    const r = await forms.post(f, 'salva.php');
    document.querySelector('#codigo').value = r.id;
    alerta.abre('Salvo', 1.5);
  } catch (e) {
    alerta.abre(e, 10, 'OK');
  }
};

const f = document.querySelector('form');
forms.registra(f);

document.querySelector('#uf').addEventListener('change', mudaUf);
document.querySelector('#b-salvar').addEventListener('click', salva);
carregaMunicipios(UF, MUNICIPIO).then();