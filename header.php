<?php
require_once 'config.php';
require_once 'database.php';
require_once __DIR__ . '/assets/ai-editor/auth.php';

// Open the editor session before sending any page markup, even with PHP buffering off.
header('Cache-Control: private, no-store');
header('Vary: Cookie', false);
$bervasEditorAuthenticated = bervas_ai_logged_in();
$bervasEditorOpen = $bervasEditorAuthenticated
    && in_array(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), ['/', '/index.php'], true);
?><!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="utf-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="<?php echo $settings['site_meta_title']?>" />
    <meta name="author" content="xWB">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Title -->
    <title><?php  ?></title>
    
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/png" href="assets/images/fevicon.png">
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    
    <!-- Font awesome CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    
   
    
    <!-- Animate CSS -->
    <link rel="stylesheet" href="assets/css/animate.min.css">
    
    <!-- OwlCarousel CSS -->
    <link rel="stylesheet" href="assets/css/owl.carousel.css">
    
    <!-- Magnific popup CSS -->
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    
    <!-- chat CSS -->
    <link rel="stylesheet" href="assets/css/chat.css">
    
    <!-- Slicknav CSS -->
    <link rel="stylesheet" href="assets/css/slicknav.min.css">
    
    <!-- Date picker CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap-datepicker.min.css">
    
    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="assets/css/responsive.css">
    <?php if ($bervasEditorAuthenticated): ?>
    <link rel="stylesheet" href="/assets/ai-editor/assets/editor.css?v=2026120102">
    <?php endif; ?>
    
    <!-- jQuery -->
    <script src="assets/js/jquery-2.1.3.min.js"></script>
</head>
<body>
  <!-- skiptocontent start ( This section for blind and Google SEO, Also for page speed )-->
  <a id="skiptocontent" href="#maincontent">skip navigation</a>
  <!-- skiptocontent End -->
<header>
    <!-- Header top area start -->
	<div class="header-top-area">
       <div class="container">
          <div class="row">
             <div class="col-12 col-lg-8">
                <div class="top-contact">
                   <a href="#"><i class="fa fa-envelope"></i> <?php echo $settings['site_email']?></a>
                   <a href="#"><i class="fa fa-phone"></i> <?php echo $settings['site_tel']?></a>
                   
                </div>   
             </div>
             <div class="col-12 col-lg-4">
                
             </div>
          </div>
       </div>
    </div>
    <!-- Header top area End -->
    
    <!-- Header area start -->
	<div class="header-area">
      <div class="container"> 
        <!-- Site logo Start --> 
        <div class="logo">
          <a href="index.php" title="W-shipping"><img src="assets/images/image_1.png" alt="W-shipping"/></a>
        </div>
        <!-- Site logo end -->
        <div class="mobile-menu-wrapper"></div>
      
        
        <!-- Main menu start -->
        <nav class="mainmenu">
          <ul id="navigation">
             <li class=""><a href="index.php">Home</a>
            
             </li>
               <li ><a href="about.php">About Us</a>  
             </li>
             <li ><a href="services.php">Services</a>
                <ul>
                  <?php foreach (array_keys($services) as $name): ?>
                    <li><a href="service.php?service=<?= rawurlencode($name) ?>"><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></a></li>
                  <?php endforeach; ?>
                </ul>
             </li>
           
          
             <li ><a href="contact.php">Contact Us</a></li>
          </ul>
        </nav>
        <!-- Main menu end -->   
      </div>
    </div>
    <!-- Header area End -->
  </header>
