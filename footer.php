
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
  
  <!-- Tether JS -->
  <script src="assets/js/js.js"></script>

</body>
</html>
