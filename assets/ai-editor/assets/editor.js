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
  const editMode = document.getElementById('bervas-ai-mode-edit');
  const notesMode = document.getElementById('bervas-ai-mode-notes');
  const modeNote = document.getElementById('bervas-ai-note');
  const hint = form.querySelector('.bervas-ai-hint');
  const undo = document.getElementById('bervas-ai-undo');
  const themeStylesheet = document.getElementById('bervas-theme-stylesheet');
  const style = document.createElement('style');
  const MAX_FILES = 5, MAX_SIZE = 10 * 1024 * 1024, MAX_TOTAL = 30 * 1024 * 1024;
  const allowed = /\.(pdf|png|jpe?g|webp|docx|txt)$/i;
  const editHelp = 'Describe what to change on this page. Text, section and style edits go live immediately.';
  let attachments = [], csrf = '', loading = false, dragDepth = 0;
  let mode = 'edit', canUndo = false, version = null;
  const inputByMode = { edit: '', notes: '' };

  function scrollConversation() {
    log.scrollTop = log.scrollHeight;
  }

  function addMessage(text, kind) {
    const entry = document.createElement('p');
    entry.className = 'bervas-ai-msg ' + kind;
    entry.textContent = text;
    log.appendChild(entry);
    scrollConversation();
  }
  async function updatePublishedPage(result) {
    showLiveTheme(result);
    const page = root.dataset.page;
    if (!result.layoutChanged?.includes(page) && !(result.reload && page === 'home')
      && !(result.reloadContact && page === 'contact')) return;
    try {
      const url = new URL(window.location.href);
      url.searchParams.set('_bervas_version', result.version);
      const reply = await fetch(url, { cache: 'no-store', credentials: 'same-origin', redirect: 'error' });
      if (!reply.ok) throw new Error('Page unavailable.');
      const incoming = new DOMParser().parseFromString(await reply.text(), 'text/html').querySelector('#maincontent');
      const current = document.querySelector('#maincontent');
      if (!incoming || !current) throw new Error('Page content unavailable.');
      incoming.querySelectorAll('script').forEach(script => script.remove());
      current.replaceChildren(...incoming.childNodes);
    } catch {
      addMessage('Saved, but this tab could not display the updated layout. Reload to see it.', 'error');
    }
  }

  function setPanelOpen(open, moveFocus = false) {
    panel.hidden = !open;
    toggle.hidden = open;
    toggle.setAttribute('aria-expanded', String(open));
    if (moveFocus) (open ? message : toggle).focus({ preventScroll: true });
  }
  function updateSubmit() {
    const hasContent = message.value.trim() || (mode === 'notes' && attachments.length);
    submit.disabled = loading || !csrf || !hasContent;
    editMode.disabled = notesMode.disabled = loading;
    undo.disabled = loading || !csrf;
    undo.hidden = !canUndo;
    form.setAttribute('aria-busy', String(loading));
  }
  function setMode(next) {
    if (loading || next === mode) return;
    inputByMode[mode] = message.value;
    mode = next;
    message.value = inputByMode[mode];
    const editing = mode === 'edit';
    editMode.setAttribute('aria-pressed', String(editing));
    notesMode.setAttribute('aria-pressed', String(!editing));
    modeNote.textContent = editing ? editHelp : 'Save a private note or upload a file. Notes and files are not sent to the AI.';
    message.placeholder = editing ? 'Describe what you want to change' : 'Write a private note or attach files';
    submit.textContent = editing ? 'Apply live' : 'Save note';
    hint.textContent = editing ? 'Enter to apply · Shift+Enter for new line' : 'Enter to save · Shift+Enter for new line';
    fileInput.parentElement.hidden = previews.hidden = editing;
    showError();
    updateSubmit();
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
    if (loading || mode !== 'notes') return;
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
  async function themeRequest(action, values = {}) {
    const options = action ? {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
      body: JSON.stringify({ action, csrf, ...values }),
    } : {};
    const response = await fetch(root.dataset.themeEndpoint, { ...options, cache: 'no-store', credentials: 'same-origin' });
    if (response.status === 401) { csrf = ''; throw new Error('Your editor session has expired. Sign in again.'); }
    const result = await response.json().catch(() => null);
    if (!response.ok || result?.ok !== true) throw new Error(result?.error || 'The live editor could not complete this request.');
    if (typeof result.version === 'string') version = result.version;
    return result;
  }
  function showLiveCopy(copy) {
    if (!copy || typeof copy !== 'object' || Array.isArray(copy)) return;
    document.querySelectorAll('[data-bervas-copy]').forEach(element => {
      const key = element.getAttribute('data-bervas-copy');
      if (Object.prototype.hasOwnProperty.call(copy, key) && typeof copy[key] === 'string' && element.textContent !== copy[key]) {
        element.textContent = copy[key];
      }
    });
  }
  function showLiveTheme(result) {
    if (typeof result.css !== 'string') throw new Error('Refresh to see the current live page.');
    style.textContent = result.css;
    if (!style.isConnected) document.head.appendChild(style);
    if (themeStylesheet) themeStylesheet.disabled = true;
    showLiveCopy(result.copy);
    canUndo = result.canUndo === true;
  }
  async function applyLive(instruction) {
    const status = document.createElement('p');
    status.className = 'bervas-ai-msg system';
    status.textContent = 'Applying your change to the live site…';
    log.appendChild(status);
    scrollConversation();
    try {
      const result = await themeRequest('apply', { instruction, page: root.dataset.page });
      const notice = result.message || 'Live site updated.';
      await updatePublishedPage(result);
      addMessage(instruction, 'user');
      addMessage(notice, 'system');
      if (message.value.trim() === instruction) message.value = '';
    } finally {
      status.remove();
    }
  }
  async function undoLive() {
    if (loading || !csrf || !canUndo) return;
    loading = true; updateSubmit();
    try {
      const result = await themeRequest('undo', { version });
      const notice = result.message || 'The last live change was undone.';
      await updatePublishedPage(result);
      addMessage(notice, 'system');
    } catch (error) { addMessage(error.message, 'error'); }
    finally { loading = false; updateSubmit(); }
  }
  async function loadEditor() {
    if (csrf || loading) return;
    loading = true; updateSubmit();
    try {
      const result = await editorRequest();
      if (!result.csrf || typeof result.csrf !== 'string') throw new Error('The editor could not start. Refresh the page.');
      csrf = result.csrf;
      if (result.status) addMessage(result.status, 'system');
      try {
        const theme = await themeRequest();
        canUndo = theme.canUndo === true;
        showLiveCopy(theme.copy);
      } catch (error) { addMessage(error.message, 'error'); }
    } catch (error) { addMessage(error.message, 'error'); }
    finally { loading = false; updateSubmit(); }
  }
  setPanelOpen(!panel.hidden); updateSubmit();
  if (!panel.hidden) loadEditor();
  toggle.addEventListener('click', () => { setPanelOpen(true, true); loadEditor(); });
  minimize.addEventListener('click', () => setPanelOpen(false, true));
  editMode.addEventListener('click', () => setMode('edit'));
  notesMode.addEventListener('click', () => setMode('notes'));
  undo.addEventListener('click', () => {
    if (window.confirm('Undo the last change on the live site?')) undoLive();
  });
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
    if (event.dataTransfer?.files?.length) {
      setMode('notes');
      addFiles(event.dataTransfer.files);
    }
  });
  form.addEventListener('submit', async event => {
    event.preventDefault();
    if (submit.disabled) return;
    if (mode === 'edit') {
      loading = true; updateSubmit();
      try { await applyLive(message.value.trim()); }
      catch (error) { addMessage(error.message, 'error'); }
      finally { loading = false; updateSubmit(); }
      return;
    }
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
