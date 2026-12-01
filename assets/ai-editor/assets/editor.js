(() => {
  'use strict';
  const root = document.getElementById('bervas-ai-editor');
  if (!root) return;
  const panel = document.getElementById('bervas-ai-panel');
  const toggle = document.getElementById('bervas-ai-toggle');
  const minimize = document.getElementById('bervas-ai-close');
  const form = document.getElementById('bervas-ai-form');
  const log = document.getElementById('bervas-ai-messages');
  const message = document.getElementById('bervas-ai-message');
  const fileInput = document.getElementById('bervas-ai-file');
  const dropzone = document.getElementById('bervas-ai-dropzone');
  const previews = document.getElementById('bervas-ai-attachments');
  const attachmentError = document.getElementById('bervas-ai-attachment-error');
  const submit = form.querySelector('button[type="submit"]');
  const MAX_FILES = 5, MAX_SIZE = 10 * 1024 * 1024, MAX_TOTAL = 30 * 1024 * 1024;
  const allowed = /\.(pdf|png|jpe?g|webp|docx|txt)$/i;
  let attachments = [], csrf = '', loading = false, dragDepth = 0;

  function addMessage(text, kind) {
    const entry = document.createElement('p');
    entry.className = 'bervas-ai-msg ' + kind;
    entry.textContent = text;
    log.appendChild(entry);
    log.scrollTop = log.scrollHeight;
  }
  function setPanelOpen(open, moveFocus = false) {
    panel.hidden = !open;
    toggle.hidden = open;
    toggle.setAttribute('aria-expanded', String(open));
    if (moveFocus) (open ? message : toggle).focus({ preventScroll: true });
  }
  function updateSubmit() {
    submit.disabled = loading || !csrf || (!message.value.trim() && attachments.length === 0);
  }
  function showError(text = '') {
    attachmentError.textContent = text;
    attachmentError.hidden = !text;
  }
  function renderPreviews() {
    previews.replaceChildren();
    attachments.forEach((file, index) => {
      const chip = document.createElement('div');
      chip.className = 'bervas-ai-file-chip';
      if (file.type.startsWith('image/')) {
        const thumb = document.createElement('img');
        thumb.alt = '';
        const url = URL.createObjectURL(file);
        thumb.src = url;
        thumb.addEventListener('load', () => URL.revokeObjectURL(url), { once: true });
        thumb.addEventListener('error', () => URL.revokeObjectURL(url), { once: true });
        chip.appendChild(thumb);
      } else {
        const icon = document.createElement('span');
        icon.className = 'bervas-ai-file-icon';
        icon.textContent = '▤';
        chip.appendChild(icon);
      }
      const name = document.createElement('span');
      name.className = 'bervas-ai-file-name';
      name.textContent = file.name;
      name.title = file.name;
      chip.appendChild(name);
      const remove = document.createElement('button');
      remove.type = 'button';
      remove.className = 'bervas-ai-remove-file';
      remove.textContent = '×';
      remove.setAttribute('aria-label', 'Remove ' + file.name);
      remove.disabled = loading;
      remove.addEventListener('click', () => {
        attachments.splice(index, 1);
        renderPreviews(); updateSubmit(); showError();
      });
      chip.appendChild(remove);
      previews.appendChild(chip);
    });
  }
  function addFiles(files) {
    showError();
    for (const file of Array.from(files)) {
      if (!allowed.test(file.name)) { showError('Unsupported file type: ' + file.name); continue; }
      if (!file.size || file.size > MAX_SIZE) { showError('Each attachment must be under 10 MB: ' + file.name); continue; }
      if (attachments.length >= MAX_FILES) { showError('Maximum 5 attachments per message.'); break; }
      if (attachments.reduce((sum, f) => sum + f.size, 0) + file.size > MAX_TOTAL) { showError('Maximum 30 MB combined attachments.'); break; }
      if (!attachments.some(f => f.name === file.name && f.size === file.size && f.lastModified === file.lastModified)) attachments.push(file);
    }
    fileInput.value = '';
    renderPreviews(); updateSubmit();
  }
  async function editorRequest(options = {}) {
    const response = await fetch(root.dataset.endpoint, { ...options, cache: 'no-store', credentials: 'same-origin' });
    if (response.status === 401) { csrf = ''; throw new Error('Your editor session has expired. Sign in again.'); }
    const result = await response.json().catch(() => null);
    if (!response.ok || !result) throw new Error(result?.error || 'The editor could not complete this request.');
    return result;
  }
  async function loadEditor() {
    if (csrf || loading) return;
    loading = true; updateSubmit();
    try {
      const result = await editorRequest();
      if (!result.csrf || typeof result.csrf !== 'string') throw new Error('The editor could not start. Refresh the page.');
      csrf = result.csrf;
      addMessage(result.status, 'system');
    } catch (error) { addMessage(error.message, 'error'); }
    finally { loading = false; updateSubmit(); }
  }
  setPanelOpen(!panel.hidden); updateSubmit();
  if (!panel.hidden) loadEditor();
  toggle.addEventListener('click', () => { setPanelOpen(true, true); loadEditor(); });
  minimize.addEventListener('click', () => setPanelOpen(false, true));
  panel.addEventListener('keydown', event => {
    if (event.key === 'Escape') { event.preventDefault(); setPanelOpen(false, true); }
  });
  window.addEventListener('pageshow', event => { if (event.persisted) window.location.reload(); });
  message.addEventListener('input', updateSubmit);
  message.addEventListener('keydown', event => {
    if (event.key === 'Enter' && !event.shiftKey && !event.isComposing && !event.ctrlKey && !event.metaKey && !event.altKey) {
      event.preventDefault();
      if (!submit.disabled) form.requestSubmit();
    }
  });
  fileInput.addEventListener('change', () => addFiles(fileInput.files));
  dropzone.addEventListener('dragenter', event => { event.preventDefault(); dragDepth++; dropzone.classList.add('bervas-ai-dragover'); });
  dropzone.addEventListener('dragover', event => { event.preventDefault(); event.dataTransfer.dropEffect = 'copy'; });
  dropzone.addEventListener('dragleave', event => { event.preventDefault(); if (--dragDepth <= 0) { dragDepth = 0; dropzone.classList.remove('bervas-ai-dragover'); } });
  dropzone.addEventListener('drop', event => {
    event.preventDefault(); dragDepth = 0; dropzone.classList.remove('bervas-ai-dragover');
    if (event.dataTransfer?.files?.length) addFiles(event.dataTransfer.files);
  });
  form.addEventListener('submit', async event => {
    event.preventDefault();
    if (loading || !csrf || (!message.value.trim() && !attachments.length)) return;
    const draft = message.value, selected = [...attachments];
    const data = new FormData();
    data.append('csrf', csrf); data.append('message', draft);
    selected.forEach(f => data.append('files[]', f, f.name));
    loading = true; updateSubmit(); renderPreviews();
    try {
      const result = await editorRequest({ method: 'POST', body: data });
      if (result.saved !== true) throw new Error('The message could not be saved.');
      const filenames = selected.map(f => f.name).join(', ');
      addMessage([draft.trim(), filenames ? '📎 ' + filenames : ''].filter(Boolean).join('\n'), 'user');
      addMessage(result.message, 'system');
      if (message.value === draft) message.value = '';
      attachments = attachments.filter(f => !selected.includes(f));
      showError();
    } catch (error) { addMessage(error.message, 'error'); }
    finally { loading = false; renderPreviews(); updateSubmit(); }
  });
})();
