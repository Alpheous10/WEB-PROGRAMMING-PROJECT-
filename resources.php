<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$category = trim($_GET['category'] ?? '');
$search = trim($_GET['q'] ?? '');
$sql = 'SELECT * FROM resources WHERE 1=1';
$params = [];
if ($category !== '') {
    $sql .= ' AND category=?';
    $params[] = $category;
}
if ($search !== '') {
    $sql .= ' AND (title LIKE ? OR description LIKE ?)';
    $query = '%' . $search . '%';
    $params[] = $query;
    $params[] = $query;
}
$sql .= ' ORDER BY created_at DESC';
$statement = $pdo->prepare($sql);
$statement->execute($params);
$resources = $statement->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf() && isset($_POST['complete_resource'])) {
    $resourceId = (int)$_POST['complete_resource'];
    $pdo->prepare('INSERT INTO training_progress(user_id,resource_id,course_name,percent_complete) VALUES(?,?,(SELECT title FROM resources WHERE id=?),100) ON DUPLICATE KEY UPDATE percent_complete=100')->execute([(int)$_SESSION['user_id'], $resourceId, $resourceId]);
    flash('success', 'Resource marked complete.');
    redirect('resources.php');
}

$pageTitle = 'Resources | YMCA Sierra Leone';
require __DIR__ . '/includes/header.php';
?>
<header class="page-intro">
  <span class="eyebrow">Learn together</span>
  <h1>Resource library</h1>
  <p>Browse practical guides and learning materials shared with members.</p>
</header>
<div class="page-banner"><?= site_image('resources') ?></div>
<form class="toolbar card" method="get">
  <div class="field"><label for="q">Search</label><input id="q" name="q" value="<?= e($search) ?>"></div>
  <div class="field"><label for="category">Category</label><input id="category" name="category" value="<?= e($category) ?>"></div>
  <button class="button button-primary">Filter</button>
</form>
<section class="grid section" aria-label="Learning resources">
  <?php foreach ($resources as $resource): ?>
    <article class="card">
      <span class="eyebrow"><?= e($resource['category']) ?></span>
      <h2><?= e($resource['title']) ?></h2>
      <p><?= e($resource['description']) ?></p>
      <div class="row wrap">
        <a class="button button-outline" href="<?= e($resource['file_or_url']) ?>" target="_blank" rel="noopener noreferrer">Open resource</a>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="complete_resource" value="<?= (int)$resource['id'] ?>"><button class="button button-primary">Mark complete</button></form>
      </div>
    </article>
  <?php endforeach; ?>
  <?php if (!$resources): ?>
    <div class="empty-state">
      <?= site_image('resources') ?>
      <h2>No resources match that search</h2>
      <p>Try another title or category.</p>
    </div>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
