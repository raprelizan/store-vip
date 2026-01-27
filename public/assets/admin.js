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

  const applyAlignmentToSelection = (value) => {
    document.execCommand('justify' + value, false, null);
  };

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
        if (command === 'editLink') {
          const selection = window.getSelection();
          const link = selection?.anchorNode?.parentElement?.closest('a');
          if (link) {
            const url = window.prompt('Update link URL', link.getAttribute('href') || '');
            if (url !== null) {
              link.setAttribute('href', url);
            }
          }
          return;
        }
        if (command === 'unlink') {
          document.execCommand('unlink', false, null);
          return;
        }
        if (command === 'linkTarget') {
          const selection = window.getSelection();
          const link = selection?.anchorNode?.parentElement?.closest('a');
          if (link) {
            link.setAttribute('target', '_blank');
            link.setAttribute('rel', 'noopener noreferrer');
          }
          return;
        }
        if (command === 'clearFormatting') {
          document.execCommand('removeFormat', false, null);
          return;
        }
        if (command === 'inlineCode') {
          document.execCommand('insertHTML', false, '<code>' + window.getSelection()?.toString() + '</code>');
          return;
        }
        if (command === 'highlight') {
          document.execCommand('hiliteColor', false, '#fff2a8');
          return;
        }
        if (command === 'formatH1') {
          document.execCommand('formatBlock', false, 'h1');
          return;
        }
        if (command === 'formatH2') {
          document.execCommand('formatBlock', false, 'h2');
          return;
        }
        if (command === 'formatH3') {
          document.execCommand('formatBlock', false, 'h3');
          return;
        }
        if (command === 'formatP') {
          document.execCommand('formatBlock', false, 'p');
          return;
        }
        if (command === 'alignLeft') {
          applyAlignmentToSelection('Left');
          return;
        }
        if (command === 'alignCenter') {
          applyAlignmentToSelection('Center');
          return;
        }
        if (command === 'alignRight') {
          applyAlignmentToSelection('Right');
          return;
        }
        if (command === 'alignJustify') {
          applyAlignmentToSelection('Full');
          return;
        }
        if (command === 'imageLeft' || command === 'imageCenter' || command === 'imageRight') {
          const selection = window.getSelection();
          const image = selection?.anchorNode?.parentElement?.closest('img');
          if (image) {
            image.classList.remove('img-left', 'img-center', 'img-right');
            image.classList.add(command === 'imageLeft' ? 'img-left' : command === 'imageCenter' ? 'img-center' : 'img-right');
          }
          return;
        }
        if (command === 'imageResize') {
          const selection = window.getSelection();
          const image = selection?.anchorNode?.parentElement?.closest('img');
          if (image) {
            const width = window.prompt('Image width (e.g. 50% or 300px)', image.style.width || '100%');
            if (width !== null) {
              image.style.width = width;
            }
          }
          return;
        }
        if (command === 'removeImage') {
          const selection = window.getSelection();
          const image = selection?.anchorNode?.parentElement?.closest('img');
          if (image) {
            image.remove();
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
        if (command === 'insertHTML' && button.dataset.html) {
          document.execCommand('insertHTML', false, button.dataset.html);
          return;
        }
        if (command === 'formatBlockquote') {
          document.execCommand('formatBlock', false, 'blockquote');
          return;
        }
        document.execCommand(command, false, null);
      });

      const select = toolbar.querySelector('select[data-command="formatSelect"]');
      if (select) {
        select.addEventListener('change', () => {
          const value = select.value;
          const commandMap = { h1: 'formatH1', h2: 'formatH2', h3: 'formatH3', p: 'formatP' };
          const cmd = commandMap[value] || 'formatP';
          if (cmd === 'formatH1') document.execCommand('formatBlock', false, 'h1');
          if (cmd === 'formatH2') document.execCommand('formatBlock', false, 'h2');
          if (cmd === 'formatH3') document.execCommand('formatBlock', false, 'h3');
          if (cmd === 'formatP') document.execCommand('formatBlock', false, 'p');
        });
      }
    }

    const form = editor.closest('form');
    if (form) {
      form.addEventListener('submit', () => {
        target.value = editor.innerHTML;
      });
    }
  });

  const updateProductPreview = (form) => {
    const title = form.querySelector('input[name="name"]')?.value || 'Product title';
    const price = form.querySelector('input[name="price"]')?.value || '0.00';
    const original = form.querySelector('input[name="original_price"]')?.value || '';
    const stock = form.querySelector('input[name="stock_quantity"]')?.value || '0';
    const description = form.querySelector('.rich-editor[data-target="product-description"]')?.innerHTML || '';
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
    const description = form.querySelector('.rich-editor[data-target="page-content"]')?.innerHTML || '';
    const preview = form.parentElement?.querySelector('.preview-panel');
    if (!preview) return;
    preview.querySelector('[data-preview-title]').textContent = title;
    preview.querySelector('[data-preview-description]').innerHTML = description;
  };

  document.querySelectorAll('.editor-form').forEach((form) => {
    const isProduct = form.querySelector('input[name="price"]');
    const isPage = form.querySelector('input[name="title"]') && form.querySelector('.rich-editor[data-target="page-content"]');

    const handler = () => {
      if (isProduct) updateProductPreview(form);
      if (isPage) updatePagePreview(form);
      if (isProduct) buildImageList(form);
    };

    form.addEventListener('input', handler);
    form.addEventListener('change', handler);
    const editor = form.querySelector('.rich-editor');
    if (editor) {
      editor.addEventListener('keyup', handler);
    }
    handler();
  });
});
