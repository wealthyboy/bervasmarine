
  <!-- Footer start -->
  <footer class="site-footer">
    <!-- Footer Top start -->
    <div class="footer-top-area wow fadeInUp">
      <div class="container">
        <div class="row">
           <div class="col-12 col-md-6 col-lg-4">
              <div class="footer-wiz">
                 <h3 class="footer-logo"><img src="assets/images/image_1.png" alt="footer logo"/></h3>
                 <p>Marine and vessel support services</p>
                 <ul class="footer-contact">
                    <li><i class="fa fa-map-marker" aria-hidden="true"></i> <?= htmlspecialchars($settings['site_address'], ENT_QUOTES, 'UTF-8') ?></li>
                    <li><i class="fa fa-phone"></i><?php echo $settings['site_tel']?></li>
                    <li><i class="fa fa-envelope"></i> <?php echo $settings['site_email']?></li>
                    
                 </ul>
              </div>
              <div class="top-social bottom-social">
                <a href="#"><i class="fa fa-facebook"></i></a>
                <a href="#"><i class="fa fa-twitter"></i></a>
               
             </div>
           </div>
           <div class="col-12 col-md-6 col-lg-4">
             <div class="footer-wiz footer-menu">
                 <h3 class="footer-wiz-title">Quick Links</h3>
                 <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="about.php#board">Board of Directors</a></li>
                    <li><a href="assets/bervas-marine-corporate-profile.pdf" download>Download Brochure</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                    
                 </ul>
              </div>
           </div>
          
           <div class="col-12 col-md-6 col-lg-4">
              <div class="footer-wiz">
                 <h3 class="footer-wiz-title">Opening Hours</h3>
                 <ul class="open-hours">
                   <li><span>Mon to Fri:</span> <span class="text-right">08:30AM to 05:30PM</span></li>
                   <li><span>Sun:</span> <span class="text-right">8:30 50 to 06:30pm</span></li>
                 </ul>
                
              </div>
           </div>
        </div>
     </div>
   </div>
   <!-- footer top end -->
   
   <!-- copyright start -->
   <div class="footer-bottom-area">
     <div class="container">
        <div class="row">
           <div class="col-12 col-lg-6">Copyright © <?php echo date('Y')?> <span><?php echo $settings['site_name']?></span>. All Rights Reserved</div>
         </div>
      </div>     
    </div>
    <!-- copyright end -->
  </footer> 
  <!-- Footer end -->
  
  <!-- Start scroll top -->
  <div class="scrollup"><i class="fa fa-angle-up"></i></div>
  <!-- End scroll top -->
  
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
  <script src="/assets/ai-editor/assets/editor.js?v=2026120103" defer></script>
  <?php endif; ?>

  <!-- Tether JS -->
  <script src="assets/js/js.js"></script>

</body>
</html>
