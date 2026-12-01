<footer class="footer"><div class="wrap footer-grid"><div><a class="brand footer-brand" href="index.php"><span class="brand-mark">⚓</span><span><strong>BERVAS <em>MARINE</em></strong><small>SERVICES LIMITED</small></span></a><p>Dependable vessel support, practical problem-solving and responsible maritime service coordination.</p><span class="footer-rc">RC 986747 · Apapa, Lagos, Nigeria</span></div><div><h4>Explore</h4><a href="index.php">Home</a><a href="about.php">About Bervas</a><a href="services.php">Our Services</a><a href="about.php#board">Leadership</a></div><div><h4>Our Services</h4><?php foreach (array_keys($services) as $name): ?><a href="service.php?service=<?= rawurlencode($name) ?>"><?= htmlspecialchars($name,ENT_QUOTES,'UTF-8') ?></a><?php endforeach; ?></div><div><h4>Contact</h4><p>34 Payne Crescent, Apapa, Lagos, Nigeria</p><a href="mailto:info@bervasmarine.com">info@bervasmarine.com</a><a href="tel:+2348033579601">0803 357 9601</a><a href="tel:+23418819839">01-8819839</a></div></div><div class="wrap footer-bottom"><span>© <?= date('Y') ?> Bervas Marine Services Limited. All rights reserved.</span><a href="assets/bervas-marine-corporate-profile.pdf" download>Download company profile ↗</a></div></footer>
  <?php if ($bervasEditorAuthenticated ?? false): ?>
  <div id="bervas-ai-editor" data-endpoint="/assets/ai-editor/api.php">
    <button type="button" id="bervas-ai-toggle" aria-expanded="<?= $bervasEditorOpen ? 'true' : 'false' ?>" aria-controls="bervas-ai-panel"<?= $bervasEditorOpen ? ' hidden' : '' ?>>AI Editor</button>
    <section id="bervas-ai-panel" aria-labelledby="bervas-ai-title"<?= $bervasEditorOpen ? '' : ' hidden' ?>>
      <div class="bervas-ai-top"><strong id="bervas-ai-title">Bervas AI Editor</strong><button type="button" id="bervas-ai-close" aria-label="Minimize AI Editor" title="Minimize">−</button></div>
      <p class="bervas-ai-note">File uploads and chat notes are available. AI code editing is not connected yet.</p>
      <div id="bervas-ai-messages" role="log" aria-live="polite"></div>
      <form id="bervas-ai-form" enctype="multipart/form-data">
        <div id="bervas-ai-dropzone" class="bervas-ai-composer" aria-label="Message composer; drop files here to attach">
          <div id="bervas-ai-attachments" class="bervas-ai-attachments" aria-live="polite"></div>
          <label class="bervas-ai-sr-only" for="bervas-ai-message">Message</label>
          <textarea id="bervas-ai-message" maxlength="4000" rows="2" placeholder="Describe what you want to change..."></textarea>
          <div class="bervas-ai-composer-actions">
            <label for="bervas-ai-file" class="bervas-ai-attach" title="Attach files" aria-label="Attach files">+
              <input id="bervas-ai-file" type="file" multiple accept=".pdf,.png,.jpg,.jpeg,.webp,.docx,.txt">
            </label>
            <span class="bervas-ai-hint">Enter to send · Shift+Enter for new line</span>
            <button type="submit" class="bervas-ai-send" aria-label="Send message" title="Send message" disabled><svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7"/></svg></button>
          </div>
        </div>
        <p id="bervas-ai-attachment-error" class="bervas-ai-attachment-error" role="alert" hidden></p>
      </form>
      <form class="bervas-ai-logout" method="post" action="/assets/ai-editor/logout.php">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars(bervas_ai_csrf(), ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit">Log out</button>
      </form>
    </section>
  </div>
  <script src="/assets/ai-editor/assets/editor.js?v=2026120104" defer></script>
  <?php endif; ?>

<script src="assets/js/bervas-modern.js?v=20261201" defer></script></body></html>
