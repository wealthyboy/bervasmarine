<?php include 'header.php';?>  
  <!-- Breadcroumbs start -->
  <div class="wshipping-content-block wshipping-breadcroumb inner-bg-1">
    <div class="container">
      <div class="row">
         <div class="col-12 col-lg-7">
            <h1>Contact Us</h1>
            <a href="index.php" title="Home">Home</a> / Contact Us
         </div>
         
      </div>
    </div>
  </div>
  <!-- Breadcroumbs end -->
  
  <!-- Contact Section Start -->
  <div class="wshipping-content-block" id="maincontent">
    <div class="container">
      <div class="row flex-lg-row-reverse">
         <div class="col-12 col-lg-12">
            <div class="address">
               <h3>Corporate Headquarters</h3>
               <div class="address-block">
                  <ul>
                    <li class="address-icon"><strong>Address:</strong><br><?= htmlspecialchars($settings['site_address'], ENT_QUOTES, 'UTF-8') ?></li>
                    <li class="phone-icon"><strong>Telephone No:</strong><br><?php echo $settings['site_tel']?></li>
                 
                    <li class="email-icon"><strong>Email:</strong><br><a href="" title=""><?php echo $settings['site_email']?></a></li>
                  </ul>
               </div>
            </div>
           
       </div>
    </div>
  </div>
  </div>
  <!-- Contact Section end -->
  
 

 <?php include 'footer.php';?>
