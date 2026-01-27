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

  const auditToggle = document.querySelector('[data-audit-toggle]');
  if (auditToggle) {
    auditToggle.addEventListener('click', () => {
      const hiddenRows = document.querySelectorAll('[data-audit-row].is-hidden');
      const shouldShow = hiddenRows.length > 0;
      document.querySelectorAll('[data-audit-row]').forEach((row, index) => {
        if (index >= 10) {
          row.classList.toggle('is-hidden', !shouldShow);
        }
      });
      auditToggle.textContent = shouldShow ? auditToggle.dataset.labelLess : auditToggle.dataset.labelMore;
    });
  }

  document.querySelectorAll('.rich-editor').forEach((editor) => {
    const targetId = editor.dataset.target;
    const target = document.getElementById(targetId);
    if (!target) return;

    const toolbar = editor.previousElementSibling;
    if (toolbar && toolbar.classList.contains('rich-toolbar')) {
      toolbar.addEventListener('click', (event) => {
        const button = event.target.closest('button[data-command]');
        if (!button) return;
        const command = button.dataset.command;
        if (command === 'createLink') {
          const url = window.prompt('Enter link URL');
          if (url) {
            document.execCommand('createLink', false, url);
          }
          return;
        }
        if (command === 'insertImage') {
          editor.focus();
          const fileInput = document.createElement('input');
          fileInput.type = 'file';
          fileInput.accept = 'image/*';
          fileInput.addEventListener('change', async () => {
            const file = fileInput.files[0];
            if (!file) return;

            const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const formData = new FormData();
            formData.append('file', file);
            formData.append('csrf_token', token);

            try {
              const response = await fetch('/admin/media/upload', {
                method: 'POST',
                body: formData,
              });
              const data = await response.json();
              if (data.path) {
                document.execCommand('insertImage', false, data.path);
              } else {
                window.alert(data.error || 'Upload failed.');
              }
            } catch (error) {
              window.alert('Upload failed.');
            }
          });
          fileInput.click();
          return;
        }
        document.execCommand(command, false, null);
      });
    }

    const form = editor.closest('form');
    if (form) {
      form.addEventListener('submit', () => {
        target.value = editor.innerHTML;
      });
    }
  });
});
