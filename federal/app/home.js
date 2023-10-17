const changeImage = ev => {
  clearTimeout(timer);
  let a;
  if (ev.type == 'click') {
    a = ev.currentTarget;
  } else {
    a = document.querySelector('#carousel-controls a.sel');
  }
  document.querySelector(`#${a.dataset.id}`).scrollIntoView();
  const sel = document.querySelector('#carousel-controls a.sel');
  sel.classList.remove('sel');
  a.classList.add('sel');
  let pSel = document.querySelector('#carousel-texts p.show');
  pSel.classList.remove('show');
  pSel = document.querySelector(`#carousel-texts p.${a.dataset.id}`);
  pSel.classList.add('show');
  timer = setTimeout(next, delay);
};

const next = () => {
  const sel = document.querySelector('#carousel-controls a.sel');
  const nxt = sel.nextSibling.nextSibling;
  if (nxt) {
    nxt.click();
    return;
  }
  document.querySelector('#carousel-controls a').click();
};

let timer;
const delay = 5000;

document.querySelectorAll('#carousel-controls a').forEach(a => {
  a.addEventListener('click', changeImage);
});

timer = setTimeout(next, delay);

window.addEventListener('resize', changeImage);