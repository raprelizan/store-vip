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

  const froalaInstances = new Map();
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

  if (window.FroalaEditor) {
    document.querySelectorAll('textarea.froala-editor').forEach((textarea) => {
      const editor = new FroalaEditor(textarea, {
        heightMin: 260,
        direction: 'rtl',
        toolbarSticky: false,
        linkAlwaysBlank: true,
        imageUploadURL: '/admin/media/upload',
        imageUploadParams: { csrf_token: csrfToken },
        imageUploadMethod: 'POST',
        imageAllowedTypes: ['jpeg', 'jpg', 'png', 'gif', 'webp'],
      });
      froalaInstances.set(textarea, editor);
      editor.events.on('contentChanged', () => {
        textarea.dispatchEvent(new Event('froala:contentChanged'));
      });
    });
  }

  const updateProductPreview = (form) => {
    const title = form.querySelector('input[name="name"]')?.value || 'Product title';
    const price = form.querySelector('input[name="price"]')?.value || '0.00';
    const original = form.querySelector('input[name="original_price"]')?.value || '';
    const stock = form.querySelector('input[name="stock_quantity"]')?.value || '0';
    const descriptionField = form.querySelector('textarea[name="description"]');
    const descriptionEditor = descriptionField ? froalaInstances.get(descriptionField) : null;
    const description = descriptionEditor ? descriptionEditor.html.get() : (descriptionField?.value || '');
    const preview = form.parentElement?.querySelector('.preview-panel');
    if (!preview) return;

    preview.querySelector('[data-preview-title]').textContent = title;
    preview.querySelector('[data-preview-price]').textContent = `${parseFloat(price || 0).toFixed(2)} DZD`;
    const originalEl = preview.querySelector('[data-preview-original]');
    if (originalEl) {
      originalEl.textContent = original ? `${parseFloat(original || 0).toFixed(2)} DZD` : '';
    }
    preview.querySelector('[data-preview-description]').innerHTML = description;
    preview.querySelector('[data-preview-stock]').textContent = `Stock: ${stock}`;

    const mediaContainer = preview.querySelector('[data-preview-images]');
    if (mediaContainer) {
      mediaContainer.innerHTML = '';
      const fileInput = form.querySelector('input[name="media_files[]"]');
      if (fileInput?.files?.length) {
        Array.from(fileInput.files).forEach((file) => {
          const img = document.createElement('img');
          img.src = URL.createObjectURL(file);
          mediaContainer.appendChild(img);
        });
      }
      const urls = form.querySelector('textarea[name="images"]')?.value
        .split(/\r?\n/)
        .map((line) => line.trim())
        .filter(Boolean);
      urls?.forEach((url) => {
        const img = document.createElement('img');
        img.src = url;
        mediaContainer.appendChild(img);
      });
    }
  };

  const buildImageList = (form) => {
    const textarea = form.querySelector('textarea[name="images"]');
    const list = form.querySelector('[data-image-list]');
    if (!textarea || !list) return;

    const urls = textarea.value
      .split(/\r?\n/)
      .map((line) => line.trim())
      .filter(Boolean);

    list.innerHTML = '';
    urls.forEach((url, index) => {
      const card = document.createElement('div');
      card.className = 'image-card';
      card.draggable = true;
      card.dataset.index = index;

      const img = document.createElement('img');
      img.src = url;
      card.appendChild(img);

      const actions = document.createElement('div');
      actions.className = 'image-actions';

      const mainBtn = document.createElement('button');
      mainBtn.type = 'button';
      mainBtn.className = 'image-main';
      mainBtn.textContent = 'Main';
      mainBtn.addEventListener('click', () => {
        urls.unshift(urls.splice(index, 1)[0]);
        textarea.value = urls.join('\n');
        buildImageList(form);
        updateProductPreview(form);
      });

      const removeBtn = document.createElement('button');
      removeBtn.type = 'button';
      removeBtn.textContent = 'Remove';
      removeBtn.addEventListener('click', () => {
        urls.splice(index, 1);
        textarea.value = urls.join('\n');
        buildImageList(form);
        updateProductPreview(form);
      });

      actions.appendChild(mainBtn);
      actions.appendChild(removeBtn);
      card.appendChild(actions);

      card.addEventListener('dragstart', (event) => {
        event.dataTransfer.setData('text/plain', String(index));
      });
      card.addEventListener('dragover', (event) => {
        event.preventDefault();
      });
      card.addEventListener('drop', (event) => {
        event.preventDefault();
        const fromIndex = Number(event.dataTransfer.getData('text/plain'));
        const toIndex = index;
        if (Number.isNaN(fromIndex) || fromIndex === toIndex) return;
        const moved = urls.splice(fromIndex, 1)[0];
        urls.splice(toIndex, 0, moved);
        textarea.value = urls.join('\n');
        buildImageList(form);
        updateProductPreview(form);
      });

      list.appendChild(card);
    });
  };

  const updatePagePreview = (form) => {
    const title = form.querySelector('input[name="title"]')?.value || 'Page title';
    const contentField = form.querySelector('textarea[name="content"]');
    const contentEditor = contentField ? froalaInstances.get(contentField) : null;
    const description = contentEditor ? contentEditor.html.get() : (contentField?.value || '');
    const preview = form.parentElement?.querySelector('.preview-panel');
    if (!preview) return;
    preview.querySelector('[data-preview-title]').textContent = title;
    preview.querySelector('[data-preview-description]').innerHTML = description;
  };

  document.querySelectorAll('.editor-form').forEach((form) => {
    const isProduct = form.querySelector('input[name="price"]');
    const isPage = form.querySelector('input[name="title"]') && form.querySelector('textarea[name="content"]');

    const handler = () => {
      if (isProduct) updateProductPreview(form);
      if (isPage) updatePagePreview(form);
      if (isProduct) buildImageList(form);
    };

    form.addEventListener('input', handler);
    form.addEventListener('change', handler);
    const editor = form.querySelector('textarea.froala-editor');
    if (editor) {
      editor.addEventListener('froala:contentChanged', handler);
    }
    handler();
  });
});
