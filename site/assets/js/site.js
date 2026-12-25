const nav = document.getElementById('nav');
const burger = document.querySelector('.burger');
const drop = document.querySelector('.drop');
const dropButton = drop.querySelector('button');

function setNav(open) {
  nav.classList.toggle('open', open);
  burger.setAttribute('aria-expanded', open);
}
function setDrop(open) {
  drop.classList.toggle('open', open);
  dropButton.setAttribute('aria-expanded', open);
}

burger.addEventListener('click', () => setNav(!nav.classList.contains('open')));
dropButton.addEventListener('click', () => setDrop(!drop.classList.contains('open')));
document.addEventListener('click', (e) => {
  if (!drop.contains(e.target)) setDrop(false);
});
document.addEventListener('keydown', (e) => {
  if (e.key !== 'Escape') return;
  if (drop.classList.contains('open')) { setDrop(false); dropButton.focus(); }
  if (nav.classList.contains('open')) { setNav(false); burger.focus(); }
});
