import '../../../core/templates/gaidodev/js/alerta.js';

const toggleMenuMob = () => {
  document.querySelector('body').classList.toggle('open');
};

document.querySelector('#sandwich').addEventListener('click', toggleMenuMob);

window.addEventListener('resize', () => {
  document.querySelector('body').classList.remove('open');
});