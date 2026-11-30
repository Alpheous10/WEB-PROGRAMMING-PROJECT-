<?php
require_once __DIR__ . '/includes/functions.php';
$images = require __DIR__ . '/includes/images.php';
$pageTitle = 'Photo credits | YMCA Sierra Leone';
require __DIR__ . '/includes/header.php';
$photographers = [];
foreach ($images as $image) {
    if (!empty($image['credit_name'])) {
        $photographers[$image['credit_name']] = $image['credit_url'];
    }
}
?>
<section class="page-intro">
  <span class="eyebrow">Images and artwork</span>
  <h1>Photo credits</h1>
  <?php if ($photographers): ?>
    <ul class="credit-list">
      <?php foreach ($photographers as $name => $url): ?>
        <li><a href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer"><?= e($name) ?></a></li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <p>No external photos are in use yet. The images on this demo page are local placeholders based on the YMCA brand patterns.</p>
    <h2>Photo searches to complete</h2>
    <ul class="credit-list">
      <?php foreach ($images as $key => $image): ?>
        <?php if (!empty($image['search_terms'])): ?>
          <li><strong><?= e(ucfirst($key)) ?>:</strong> <?= e($image['search_terms']) ?></li>
        <?php endif; ?>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
