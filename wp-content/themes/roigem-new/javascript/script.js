/**
 * Tabs functionality
 */
document.addEventListener('DOMContentLoaded', function () {
  const tabTriggers = document.getElementById('tabTriggers');
  const tabContents = document.getElementById('tabContents');

  if (!tabTriggers || !tabContents) {
    console.error('Tab triggers or tab contents not found');
    return;
  }

  const buttons = tabTriggers.querySelectorAll('.tab-btn');
  const contents = tabContents.querySelectorAll('.tab-content');

  buttons.forEach(button => {
    button.addEventListener('click', () => {
      // Desativa todas as tabs e conteúdos ativos
      buttons.forEach(btn => btn.classList.remove('active-tab'));
      contents.forEach(content => content.classList.add('hidden'));

      // Ativa a tab clicada e o conteúdo correspondente
      const tabId = button.dataset.tab;
      button.classList.add('active-tab');
      const content = tabContents.querySelector(`[data-content="${tabId}"]`);
      if (content) {
        content.classList.remove('hidden');
      }
    });
  });

  // Garante que a primeira tab esteja ativa por padrão
  if (buttons.length > 0 && contents.length > 0) {
    buttons[0].classList.add('active-tab');
    contents[0].classList.remove('hidden');
  }
});
