;(function () {
  const tabButtons = document.querySelectorAll('.tab-button');
  const tabContents = document.querySelectorAll('.tab-content');

  if (!tabButtons.length || !tabContents.length) {
    return;
  }

  // Descobrir qual conteúdo já veio marcado como ativo pelo PHP
  let activeId = null;
  tabContents.forEach((content) => {
    if (!activeId && content.classList.contains('active')) {
      activeId = content.id;
    }
  });

  // Se nenhum tiver "active", usa o primeiro como padrão
  if (!activeId && tabContents[0]) {
    activeId = tabContents[0].id;
    tabContents[0].classList.add('active');
  }

  // Sincronizar estado inicial dos botões
  if (activeId) {
    tabButtons.forEach((button) => {
      const tabId = button.getAttribute('data-tab');
      if (tabId === activeId) {
        button.classList.add('active');
      } else {
        button.classList.remove('active');
      }
    });
  }

  // Eventos de clique nas abas
  tabButtons.forEach((button) => {
    button.addEventListener('click', function () {
      const tabId = this.getAttribute('data-tab');
      if (!tabId) return;

      tabButtons.forEach((b) => b.classList.remove('active'));
      tabContents.forEach((c) => c.classList.remove('active'));

      this.classList.add('active');
      const target = document.getElementById(tabId);
      if (target) {
        target.classList.add('active');
      }
    });
  });
})();

