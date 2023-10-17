import './menu.js';
import './botoes.js';
import './forms.js';
import './alerta.js';
import './modal.js';
import './tabelas.js';
import './tabs.js';
import './tooltips.js';
import './tela.js';
import './../../../../app/app.js';

document.body.classList.remove('oculto');
const touch = 'ontouchstart' in window;
if (touch) {
  document.body.classList.add('touch');
}
if (window.TEMA_PROFINANC) {
  document.body.classList.add('profinanc');
}
if (navigator.userAgent.includes('iPhone')) {
  document.body.classList.add('iphone');
}

const loading = document.getElementById('loading');

const loadingVisivel = ev => {
  if (ev.ctrlKey) return;
  loading.classList.add('visivel');
  setTimeout(() => {
    loading.classList.remove('visivel');
  }, 30000);
};

const registraLoading = () => {
  document.querySelectorAll(
      'a[href]:not([target="_blank"]):not([href="#"], [href="javascript:void(0)"]):not([download])',
  ).forEach(a => {
    if (a.href.includes('#')) return;
    a.addEventListener('click', loadingVisivel);
  });
};

const observa = () => {
  observer.observe(document.body, {attributes: true, childList: true, subtree: true});
};

const registraUpdateChecks = () => {
  document.querySelectorAll('.checks input[type=checkbox], .checks input[type=radio]').forEach(check => {
    check.addEventListener('change', updateChecks);
  });
};

const observer = new MutationObserver(() => {
  registraLoading();
  document.querySelectorAll('input[type="number"]').forEach(el => {
    el.addEventListener('keydown', previneVirgulas);
  });
  observer.disconnect();
  if (document.querySelector('.checks')) {
    registraUpdateChecks();
  }
  observa();
  document.querySelectorAll('input[type="search"]').forEach(el => {
    el.addEventListener('keydown', escSearch);
  });
  registraThemeToggles();
});
observa();
registraLoading();

const temScroll = () => {
  const tamanho = touch ? 56 : 1;
  const delta = document.documentElement.scrollHeight - document.documentElement.clientHeight;
  if (delta > tamanho) {
    document.body.classList.add('scroll');
    return;
  }
  if (document.body.classList.contains('scroll')) {
    document.body.classList.remove('scroll');
  }
};

setInterval(temScroll, 1000);

/**
 *
 * @param {Element} el
 */
const show = el => {
  el.classList.remove('oculto', 'oculta');
};

/**
 *
 * @param {Element | Node} el
 */
const hide = el => {
  el.classList.add('oculto');
};

const load = () => {
  loading.classList.add('visivel');
};

const carregando = `<div class="carregando"></div>`;

const loadHide = () => {
  loading.classList.remove('visivel');
};

const location = url => {
  load();
  window.location.href = url;
};

const getSw = () => {
  const ls = window.localStorage.getItem('sw');
  if (ls) {
    return ls === 'true';
  }
  return window.SW;
};

const sw = () => {

  function handleServiceWorkerActive(registration) {
    if (registration.active) {
      const serviceWorker = registration.active;
      serviceWorker.postMessage('clear');
    }
    return registration;
  }

  if ('serviceWorker' in navigator && navigator.userAgent.includes('Chrome')) {
    if (getSw()) {
      navigator.serviceWorker.register(window.SITE + 'app/sw.js').then();
    } else {
      /**
       * @param {ServiceWorkerRegistration[]}
       */
      navigator.serviceWorker.getRegistrations().then(function(registrations) {
        let teve = false;
        for (let registration of registrations) {
          registration.unregister().then();
          teve = true;
        }
        if (teve) {
          document.location.reload();
        }
      });
    }
  }
};

const reloadCache = async () => {
  // if ('serviceWorker' in navigator && navigator.userAgent.includes('Chrome')) {
  //   navigator.serviceWorker.register(window.SITE + 'app/sw.js').then(registration => {
  //     if (registration.active) {
  //       const serviceWorker = registration.active;
  //       serviceWorker.postMessage('reload');
  //     }
  //   }).then();
  // }
};

const versao = () => {
  if (!getSw()) return;
  fetch(window.SITE + 'core/versao.php').then(res => res.json()).then(r => {
    const versao = localStorage.getItem('versao');
    localStorage.setItem('versao', r);
    if (versao != r) reloadCache().then();
  });
};

const share = async (title, text, url) => {
  if ('share' in navigator) {
    let sharedData = {title, text};
    if (url) {
      sharedData.url = url;
    }
    navigator.share(sharedData);
  } else {
    const url = 'https://api.whatsapp.com/send?text=' + encodeURIComponent(`${title} - ${text}`);
    window.open(url);
  }
};

// versao();
// sw();

const isStandalone = () => {
  return window.matchMedia('(display-mode: standalone)').matches;
};

const previneVirgulas = ev => {
  if (ev.key == ',') {
    ev.preventDefault();
  }
};

const updateChecks = () => {
  document.querySelectorAll('.checks input[type=checkbox], .checks input[type=radio]').forEach(check => {
    const label = check.parentNode;
    if (check.checked) {
      label.classList.add('sel');
    } else {
      label.classList.remove('sel');
    }
  });
};

registraUpdateChecks();
updateChecks();

const backOrClose = () => {
  if (history.length > 1) {
    window.history.back();
    return;
  }
  window.close();
};

const topo = async () => {
  return new Promise(resolve => {
    setTimeout(() => {
      document.documentElement.scrollTop = 0;
      resolve();
    }, 0);
  });
};

const sleep = async timeout => {
  return new Promise(resolve => {
    setTimeout(() => {
      resolve();
    }, timeout);
  });
};

const saveState = (key, state) => {
  state.ts = (new Date()).getTime();
  localStorage.setItem(key, JSON.stringify(state));
};

const loadState = (key, ttl) => {
  const item = localStorage.getItem(key);
  if (!item) return;
  const state = JSON.parse(item);
  const delta = (new Date()).getTime() - state.ts;
  if (ttl && delta > ttl) return;
  return state;
};

const deleState = key => {
  localStorage.removeItem(key);
};

const escSearch = ev => {
  if (ev.key != 'Escape') return;
  const input = ev.currentTarget;
  if (input.value != '') return;
  ev.preventDefault();
  history.back();
};

const toggleTheme = () => {
  document.body.classList.toggle('dark');
  window.localStorage.setItem('tema-dark', document.body.classList.contains('dark').toString());
};

const registraThemeToggles = () => {
  document.querySelectorAll('button.theme').forEach(b => {
    b.addEventListener('click', toggleTheme);
  });
};

registraThemeToggles();

const isTouch = () => {
  return 'ontouchstart' in window || navigator.maxTouchPoints > 0;
};

export {
  show,
  hide,
  load,
  carregando,
  loadHide,
  location,
  reloadCache,
  getSw,
  share,
  isStandalone,
  updateChecks,
  backOrClose,
  topo,
  sleep,
  saveState,
  loadState,
  deleState,
  isTouch,
};