document.addEventListener('DOMContentLoaded', () => {
  const body = document.body;
  const toggles = document.querySelectorAll('[data-sidebar-toggle]');

  const stored = window.localStorage.getItem('sidebarCollapsed');
  if (stored === 'true') {
    body.classList.add('sidebar-collapsed');
  }

  toggles.forEach((toggle) => {
    toggle.addEventListener('click', () => {
      if (window.innerWidth <= 980) {
        body.classList.toggle('sidebar-open');
        return;
      }
      body.classList.toggle('sidebar-collapsed');
      window.localStorage.setItem('sidebarCollapsed', body.classList.contains('sidebar-collapsed'));
    });
  });
});
