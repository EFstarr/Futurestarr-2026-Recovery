import { safeBoot } from '../utils/boot';

export default function preloader() {
  safeBoot('preloader', () => {
    const root = document.getElementById('fs-preloader-root');
    if (!root) return;
    if (root.dataset.preloader !== 'on') return;

    const preload = document.createElement('div');
    preload.className = 'preloader';
    preload.innerHTML =
      `<p class="hello">
        <img src="/assets/images/gif-img/img-5.gif" alt="Preloader Image" class="img-fluid">
      </p>
      <div id="preloader"><div id="loader"></div></div>`;

    document.body.appendChild(preload);

    window.addEventListener('load', function () {
      preload.className += ' fade';
      setTimeout(function () {
        preload.style.display = 'none';
      }, 1500);
    }, { once: true });
  });
}

