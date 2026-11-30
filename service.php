<?php
require_once 'database.php';

$serviceName = $_GET['service'] ?? '';
$legacyServiceNames = [
    'Physical Bunker Supplier' => 'Diesel Bunker Supply',
    'Lubricant and Fresh water' => 'Fresh Water Supply',
];
$serviceName = is_string($serviceName) ? ($legacyServiceNames[$serviceName] ?? $serviceName) : '';
$service = $services[$serviceName] ?? null;

if (!$service) {
    http_response_code(404);
}

include 'header.php';
$pageTitle = $service ? $serviceName : 'Service not found';
?>

<div class="wshipping-content-block wshipping-breadcroumb inner-bg-1">
  <div class="container">
    <div class="row">
      <div class="col-12 col-lg-7">
        <h1><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></h1>
        <a href="index.php">Home</a> / <a href="services.php">Services</a>
      </div>
    </div>
  </div>
</div>

<div class="wshipping-content-block" id="maincontent">
  <div class="container">
    <div class="row flex-lg-row-reverse">
      <div class="col-12 col-lg-9">
        <div class="right-block">
          <?php if ($service): ?>
            <p><?= htmlspecialchars($service['description'], ENT_QUOTES, 'UTF-8') ?></p>
            <a href="contact.php" class="wshipping-button">Enquire about this service</a>
          <?php else: ?>
            <p>This service is currently unavailable. <a href="services.php">View our current services</a>.</p>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-12 col-lg-3">
        <nav class="left-block left-menu" aria-label="Services">
          <ul>
            <?php foreach (array_keys($services) as $name): ?>
              <li<?= $serviceName === $name ? ' class="active"' : '' ?>>
                <a href="service.php?service=<?= rawurlencode($name) ?>"<?= $serviceName === $name ? ' aria-current="page"' : '' ?>><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></a>
              </li>
            <?php endforeach; ?>
          </ul>
        </nav>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
