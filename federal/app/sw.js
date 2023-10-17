const version = 'v68';

const URLs = [
  'index.php',
  'index.css',
  'index.js',

  'entrar/criar.php',
  'entrar/criar.css',
  'entrar/criar.js',
  'entrar/esqueci.php',
  'entrar/esqueci.css',
  'entrar/esqueci.js',
  'entrar/index.php',
  'entrar/index.css',
  'entrar/index.js',

  'extra/index.php',
  'extra/index.css',
  'extra/peso/index.php',
  'extra/peso/index.css',
  'extra/peso/index.js',
  'extra/nubank/index.php',
  'extra/nubank/index.js',
  'extra/emprestimos/index.php',
  'extra/emprestimos/index.css',
  'extra/emprestimos/index.js',
  'extra/emprestimos/emprestimo.php',
  'extra/emprestimos/emprestimo.css',
  'extra/emprestimos/emprestimo.js',
  'extra/suggest/index.php',
  'extra/suggest/index.css',
  'extra/suggest/index.js',
  'extra/service-worker/index.php',
  'extra/service-worker/index.css',
  'extra/service-worker/index.js',

  'sobre/index.php',
  'sobre/index.css',
  'sobre/gaido.php',
  'sobre/gaido.css',

  'usuarios/conta-usuario.php',
  'usuarios/conta-usuario.css',
];

const cacheia = () => {
  caches.open(version).then((cache) => {
    return cache.addAll(URLs);
  });
};

self.addEventListener('install', ev => {
  ev.waitUntil(
    cacheia(),
  );
});

self.addEventListener('fetch', ev => {
  ev.respondWith(
    caches.match(ev.request).then((resp) => {
      return resp || fetch(ev.request).then(response => response);
    }),
  );
});

self.addEventListener('activate', (event) => {
  const cacheKeeplist = [version];
  event.waitUntil(
    caches.keys().then((keyList) => {
      return Promise.all(keyList.map((key) => {
        if (cacheKeeplist.indexOf(key) === -1) {
          return caches.delete(key);
        }
      }));
    }),
  );
});

self.addEventListener('message', ev => {
  switch (ev.data) {
    case 'reload':
      ev.waitUntil(
        caches.keys().then((keyList) => {
          return Promise.all(keyList.map((key) => {
            return caches.delete(key);
          }));
        }).then(cacheia),
      );
      break;
    case 'clear':
      ev.waitUntil(
        caches.keys().then((keyList) => {
          return Promise.all(keyList.map((key) => {
            return caches.delete(key);
          }));
        }).then(),
      );
      break;
  }
});