<?php
require_once __DIR__ . '/assets/ai-editor/theme.php';
$bervasHomepage = bervas_theme_page_settings();
$bervasHomepageCopy = bervas_theme_copy($bervasHomepage);
$pageTitle = 'Home';
include 'header.php';
?>
<?php ob_start(); ?>
<section class="hero"><div class="hero-image"></div><div class="hero-shade"></div><div class="wrap hero-content"><span class="hero-kicker"><span class="dot"></span> <span data-bervas-copy="hero_kicker"><?= bervas_theme_text($bervasHomepageCopy, 'hero_kicker') ?></span></span><h1><span data-bervas-copy="hero_heading_first"><?= bervas_theme_text($bervasHomepageCopy, 'hero_heading_first') ?></span><br><em data-bervas-copy="hero_heading_emphasis"><?= bervas_theme_text($bervasHomepageCopy, 'hero_heading_emphasis') ?></em> <span data-bervas-copy="hero_heading_tail"><?= bervas_theme_text($bervasHomepageCopy, 'hero_heading_tail') ?></span></h1><p data-bervas-copy="hero_description"><?= bervas_theme_text($bervasHomepageCopy, 'hero_description') ?></p><div class="hero-actions"><a class="btn btn-orange" href="services.php"><span data-bervas-copy="hero_primary_button"><?= bervas_theme_text($bervasHomepageCopy, 'hero_primary_button') ?></span> <span>↗</span></a><a class="btn btn-outline" href="about.php"><span data-bervas-copy="hero_secondary_button"><?= bervas_theme_text($bervasHomepageCopy, 'hero_secondary_button') ?></span> <span>↗</span></a></div><div class="hero-foot"><span>ESTABLISHED 2011</span><span>APAPA · LAGOS · NIGERIA</span><span>RC 986747</span></div></div></section>
<?php $bervasSections['hero'] = ob_get_clean(); ?>
<?php ob_start(); ?>
<section class="intro-section section"><div class="wrap intro-grid"><div><span class="eyebrow orange">WHO WE ARE</span><h2><span data-bervas-copy="intro_heading_first"><?= bervas_theme_text($bervasHomepageCopy, 'intro_heading_first') ?></span><br><em data-bervas-copy="intro_heading_emphasis"><?= bervas_theme_text($bervasHomepageCopy, 'intro_heading_emphasis') ?></em></h2></div><div><p class="lead" data-bervas-copy="intro_lead"><?= bervas_theme_text($bervasHomepageCopy, 'intro_lead') ?></p><p data-bervas-copy="intro_body"><?= bervas_theme_text($bervasHomepageCopy, 'intro_body') ?></p><a class="text-link" href="about.php">More about our company <b>↗</b></a></div></div></section>
<?php $bervasSections['intro'] = ob_get_clean(); ?>
<?php ob_start(); ?>
<section class="services-section section" id="services"><div class="wrap"><div class="section-heading"><div><span class="eyebrow orange">WHAT WE DO</span><h2><span data-bervas-copy="services_heading_start"><?= bervas_theme_text($bervasHomepageCopy, 'services_heading_start') ?></span> <em data-bervas-copy="services_heading_emphasis"><?= bervas_theme_text($bervasHomepageCopy, 'services_heading_emphasis') ?></em></h2></div><p data-bervas-copy="services_intro"><?= bervas_theme_text($bervasHomepageCopy, 'services_intro') ?></p></div><div class="services-grid"><a class="service-card" href="service.php?service=Diesel%20Bunker%20Supply"><div class="service-photo" style="background-image:url('assets/images/bervas-bunkering-deck.webp')"><span class="service-index">01</span></div><div class="service-body"><span class="eyebrow">Marine fuel solutions</span><h3>Diesel Bunker Supply</h3><p>Reliable marine diesel supply starts with careful planning. We support sourcing, vessel-specific requirements, delivery coordination and responsible transfer arrangements.</p><span class="text-link">Explore service <b>↗</b></span></div></a><a class="service-card" href="service.php?service=Fresh%20Water%20Supply"><div class="service-photo" style="background-image:url('assets/images/bervas-star-elroi-at-sea.webp')"><span class="service-index">02</span></div><div class="service-body"><span class="eyebrow">Vessel replenishment</span><h3>Fresh Water Supply</h3><p>From crew welfare to everyday shipboard needs, we coordinate fresh-water replenishment around vessel access, required quantities and delivery windows.</p><span class="text-link">Explore service <b>↗</b></span></div></a><a class="service-card" href="service.php?service=Ship-to-Ship%20Operations"><div class="service-photo" style="background-image:url('assets/images/bervas-ship-to-ship.webp')"><span class="service-index">03</span></div><div class="service-body"><span class="eyebrow">Offshore coordination</span><h3>Ship-to-Ship Operations</h3><p>Commercial and operational support for vessel-to-vessel transfers, with an emphasis on planning, specialist coordination, readiness and communication.</p><span class="text-link">Explore service <b>↗</b></span></div></a><a class="service-card" href="service.php?service=Marine%20Security%20Services"><div class="service-photo" style="background-image:url('assets/images/bervas-star-elroi-bow.webp')"><span class="service-index">04</span></div><div class="service-body"><span class="eyebrow">Asset protection</span><h3>Marine Security Services</h3><p>Risk-informed marine security support for ships, crews, cargo and offshore assets, coordinated with appropriately authorised providers.</p><span class="text-link">Explore service <b>↗</b></span></div></a></div><div class="center-action"><a href="services.php" class="btn btn-dark">Explore all services <span>↗</span></a></div></div></section>
<?php $bervasSections['services'] = ob_get_clean(); ?>
<?php ob_start(); ?>
<section class="feature-section"><div class="feature-image" role="img" aria-label="Commercial marine vessel"></div><div class="feature-copy"><span class="eyebrow">OUR PURPOSE</span><h2>Responsible service.<br><em>At every stage.</em></h2><p>Our mission is to support vessels of every relevant class through dependable bunkering and marine services, delivered safely, efficiently and responsibly — protecting people, supporting clients and respecting the marine environment.</p><div class="feature-points"><div><b>01</b><span>Safeguarding personnel and vessels</span></div><div><b>02</b><span>Clear communication and accountability</span></div><div><b>03</b><span>Environmental awareness in operations</span></div></div><a href="about.php#safety" class="btn btn-orange">Our commitments <span>↗</span></a></div></section>
<?php $bervasSections['purpose'] = ob_get_clean(); ?>
<?php ob_start(); ?>
<section class="section process-section" id="approach"><div class="wrap"><div class="section-heading"><div><span class="eyebrow orange">HOW WE WORK</span><h2>From request <em>to delivery.</em></h2></div><p>A structured approach to maritime requirements, grounded in careful planning and dependable follow-through.</p></div><div class="process-grid"><article><b>01</b><h3>Understand</h3><p>Establish the service requirement, vessel particulars, scope, location and timing.</p></article><article><b>02</b><h3>Assess</h3><p>Consider constraints, documentation, authorisations and operational risks.</p></article><article><b>03</b><h3>Coordinate</h3><p>Align vessel representatives and relevant service parties on an agreed plan.</p></article><article><b>04</b><h3>Execute</h3><p>Support delivery through communication and oversight by responsible parties.</p></article><article><b>05</b><h3>Close out</h3><p>Confirm completion, reconcile records and learn from feedback.</p></article></div></div></section>
<?php $bervasSections['approach'] = ob_get_clean(); ?>
<?php ob_start(); ?>
<section class="cta-section"><div class="wrap cta-inner"><div><span class="eyebrow">LET'S WORK TOGETHER</span><h2><span data-bervas-copy="cta_heading_first"><?= bervas_theme_text($bervasHomepageCopy, 'cta_heading_first') ?></span><br><em data-bervas-copy="cta_heading_emphasis"><?= bervas_theme_text($bervasHomepageCopy, 'cta_heading_emphasis') ?></em></h2><p data-bervas-copy="cta_description"><?= bervas_theme_text($bervasHomepageCopy, 'cta_description') ?></p></div><a href="contact.php" class="btn btn-orange"><span data-bervas-copy="cta_button"><?= bervas_theme_text($bervasHomepageCopy, 'cta_button') ?></span> <span>↗</span></a></div></section>
<?php $bervasSections['contact'] = ob_get_clean(); ?>
<main id="maincontent">
<?php foreach (bervas_theme_blocks($bervasHomepage) as $bervasBlock): ?>
  <?php if ($bervasBlock['kind'] === 'builtin'): ?>
    <?= $bervasSections[$bervasBlock['id']] ?>
  <?php else: ?>
    <?php $bervasBlockCopy = ['title' => $bervasBlock['title'], 'body' => $bervasBlock['body']]; ?>
    <?php if ($bervasBlock['kind'] === 'callout'): ?>
      <section class="cta-section" id="bervas-block-<?= $bervasBlock['id'] ?>">
        <div class="wrap cta-inner"><div>
          <h2><?= bervas_theme_text($bervasBlockCopy, 'title') ?></h2>
          <p><?= bervas_theme_text($bervasBlockCopy, 'body') ?></p>
        </div><a href="contact.php" class="btn btn-orange">Contact Bervas Marine <span aria-hidden="true">↗</span></a></div>
      </section>
    <?php else: ?>
      <section class="section" id="bervas-block-<?= $bervasBlock['id'] ?>">
        <div class="wrap">
          <div class="section-heading"><div><h2><?= bervas_theme_text($bervasBlockCopy, 'title') ?></h2></div></div>
          <p class="lead"><?= bervas_theme_text($bervasBlockCopy, 'body') ?></p>
        </div>
      </section>
    <?php endif; ?>
  <?php endif; ?>
<?php endforeach; ?>
</main>
<?php include 'footer.php'; ?>
