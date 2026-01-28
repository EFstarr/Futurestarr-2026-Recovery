import { safeBoot } from '../utils/boot';

export default function scrollTopArrow() {
  safeBoot('scroll-top-arrow', () => {
    const arrow = document.querySelector('.scroll-top-arrow');
    if (!arrow) return;

    const onScroll = () => {
      const y = window.scrollY || document.documentElement.scrollTop || 0;
      arrow.style.display = y > 100 ? '' : 'none';
    };

    arrow.addEventListener('click', (e) => {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  });
}

