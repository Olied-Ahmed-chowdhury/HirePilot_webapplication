/* ============================================================
   HirePilot AI — Context-Aware AI Help Assistant Drawer
   Author: Olied Ahmed Chowdhury (ID: 242-134-017, Batch: 7th)
   ============================================================ */

'use strict';

(function () {
  const drawer    = document.getElementById('hp-guide-drawer');
  const backdrop  = document.getElementById('hp-guide-backdrop');
  const closeBtn  = document.getElementById('hp-guide-close');
  const form      = document.getElementById('hp-guide-form');
  const input     = document.getElementById('hp-guide-input');
  const sendBtn   = document.getElementById('hp-guide-send');
  const messages  = document.getElementById('hp-guide-messages');
  const triggers  = document.querySelectorAll('[data-open-guide]');
  const chips     = document.querySelectorAll('.hp-guide-chip');

  if (!drawer || !form || !messages) return;

  const history = [];

  function openDrawer() {
    drawer.classList.add('open');
    backdrop && backdrop.classList.add('open');
    setTimeout(() => input && input.focus(), 180);
  }

  function closeDrawer() {
    drawer.classList.remove('open');
    backdrop && backdrop.classList.remove('open');
  }

  triggers.forEach(btn => btn.addEventListener('click', () => {
    drawer.classList.contains('open') ? closeDrawer() : openDrawer();
  }));
  closeBtn && closeBtn.addEventListener('click', closeDrawer);
  backdrop && backdrop.addEventListener('click', closeDrawer);

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && drawer.classList.contains('open')) {
      closeDrawer();
    }
  });

  function renderDeepLinks(links) {
    if (!Array.isArray(links) || !links.length) return null;
    const wrap = document.createElement('div');
    wrap.className = 'hp-guide-actions';
    links.forEach(link => {
      const a = document.createElement('a');
      a.className = 'hp-guide-deeplink';
      a.href = link.url || '#';
      a.innerHTML = `<i class="bi ${link.icon || 'bi-arrow-right'}"></i><span>${escHtml(link.label || 'Open')}</span>`;
      wrap.appendChild(a);
    });
    return wrap;
  }

  function appendMessage(text, role, links = []) {
    const bubble = document.createElement('div');
    bubble.className = 'hp-guide-bubble ' + role;

    const textNode = document.createElement('div');
    textNode.textContent = text;
    bubble.appendChild(textNode);

    if (role === 'bot' && links.length) {
      const linkRow = renderDeepLinks(links);
      if (linkRow) bubble.appendChild(linkRow);
    }

    messages.appendChild(bubble);
    messages.scrollTop = messages.scrollHeight;
    return bubble;
  }

  async function askGuide(question) {
    const trimmed = (question || '').trim();
    if (!trimmed) return;

    openDrawer();
    appendMessage(trimmed, 'user');

    const loading = document.createElement('div');
    loading.className = 'hp-guide-bubble bot';
    loading.innerHTML = '<span class="hp-spinner me-2"></span><span class="text-muted">Looking that up...</span>';
    messages.appendChild(loading);
    messages.scrollTop = messages.scrollHeight;

    if (sendBtn) sendBtn.disabled = true;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

    try {
      const res = await fetch((window.BASE_URL || '') + '/assistant/chat', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': csrf
        },
        body: JSON.stringify({
          message: trimmed,
          history: history,
          current_path: window.location.pathname,
          _csrf_token: csrf
        })
      });

      const data = await res.json();
      loading.remove();

      const reply = data.reply || data.error || 'Unable to answer right now. Please try again.';
      const links = Array.isArray(data.links) ? data.links : [];
      appendMessage(reply, 'bot', links);
      history.push({ role: 'user', content: trimmed }, { role: 'assistant', content: reply });
    } catch (err) {
      loading.textContent = 'Connection error. Please check your network and try again.';
    } finally {
      if (sendBtn) sendBtn.disabled = false;
    }
  }

  chips.forEach(chip => {
    chip.addEventListener('click', () => {
      askGuide(chip.getAttribute('data-prompt') || chip.textContent);
    });
  });

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const q = input.value.trim();
    if (!q) return;
    input.value = '';
    askGuide(q);
  });

  // Auto-open Upload modal if navigated via #upload deep-link on /resume
  if (window.location.hash === '#upload') {
    const modalEl = document.getElementById('uploadResumeModal');
    if (modalEl && window.bootstrap) {
      new bootstrap.Modal(modalEl).show();
    }
  }
})();
