<?php
if (!isset($services)) {
    http_response_code(404);
    return;
}
?>
<div class="row">
  <?php foreach ($services as $name => $details): ?>
    <div class="col-12 col-md-6 d-flex">
      <article class="single-service-item w-100">
        <div class="service-item-bg <?= htmlspecialchars($details['image'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></div>
        <div class="service-content">
          <h4><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></h4>
          <p><?= htmlspecialchars($details['teaser'], ENT_QUOTES, 'UTF-8') ?></p>
          <a href="service.php?service=<?= rawurlencode($name) ?>" class="readmore-btn" aria-label="Read more about <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>">Read more <i class="fa fa-angle-right" aria-hidden="true"></i></a>
        </div>
      </article>
    </div>
  <?php endforeach; ?>
</div>
