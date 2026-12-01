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
  const file = document.getElementById('bervas-ai-file');
  const submit = form.querySelector('button[type="submit"]');
  let csrf = '';
  let loading = false;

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
    if (moveFocus) (open ? minimize : toggle).focus({ preventScroll: true });
  }

  function updateSubmit() {
    submit.disabled = loading || !csrf;
  }

  async function editorRequest(options = {}) {
    const response = await fetch(root.dataset.endpoint, {
      ...options,
      cache: 'no-store',
      credentials: 'same-origin',
    });
    if (response.status === 401) {
      csrf = '';
      throw new Error('Your editor session has expired. Sign in again to save messages.');
    }

    const result = await response.json().catch(() => null);
    if (!response.ok || !result) {
      throw new Error(result?.error || 'The editor could not complete this request. Try again.');
    }
    return result;
  }

  async function loadEditor() {
    if (csrf || loading) return;
    loading = true;
    updateSubmit();
    try {
      const result = await editorRequest();
      if (typeof result.csrf !== 'string' || !result.csrf) {
        throw new Error('The editor could not start. Refresh the page to try again.');
      }
      csrf = result.csrf;
      addMessage(result.status, 'system');
    } catch (error) {
      addMessage(error.message, 'error');
    } finally {
      loading = false;
      updateSubmit();
    }
  }

  setPanelOpen(!panel.hidden);
  updateSubmit();
  if (!panel.hidden) loadEditor();

  toggle.addEventListener('click', () => {
    setPanelOpen(true, true);
    loadEditor();
  });

  minimize.addEventListener('click', () => setPanelOpen(false, true));
  panel.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
      event.preventDefault();
      setPanelOpen(false, true);
    }
  });

  // Recheck server-rendered authorization when the browser restores a cached page.
  window.addEventListener('pageshow', event => {
    if (event.persisted) window.location.reload();
  });

  form.addEventListener('submit', async event => {
    event.preventDefault();
    if (loading || !csrf) return;

    const draft = message.value;
    const attachment = file.files[0];
    if (!draft.trim() && !attachment) return;

    const data = new FormData();
    data.append('csrf', csrf);
    data.append('message', draft);
    if (attachment) data.append('file', attachment);

    loading = true;
    updateSubmit();
    try {
      const result = await editorRequest({ method: 'POST', body: data });
      if (result.saved !== true) throw new Error('The message could not be saved.');
      addMessage(draft.trim() || 'File uploaded: ' + attachment.name, 'user');
      addMessage(result.message, 'system');
      if (message.value === draft) message.value = '';
      if (file.files[0] === attachment) file.value = '';
    } catch (error) {
      addMessage(error.message, 'error');
    } finally {
      loading = false;
      updateSubmit();
    }
  });
})();
