// resources/js/app-v2/modules/talent-ui.js
export function initTalentUi() {
  // delegated so it works after partial reloads / Inertia
  document.addEventListener('click', (e) => {
    const a = e.target?.closest?.('ul.nav-tabs li a');
    if (!a) return;

    const ul = a.closest('ul.nav-tabs');
    if (!ul) return;

    ul.querySelectorAll('li.active').forEach((li) => li.classList.remove('active'));
    a.closest('li')?.classList.add('active');
  });
}

export default initTalentUi;

