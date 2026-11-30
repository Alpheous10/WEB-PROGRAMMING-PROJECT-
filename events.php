<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$type = trim($_GET['type'] ?? '');
$search = trim($_GET['q'] ?? '');
$sql = 'SELECT * FROM events WHERE event_date>=NOW()';
$params = [];
if (in_array($type, ['event', 'workshop', 'training'], true)) {
    $sql .= ' AND type=?';
    $params[] = $type;
}
if ($search !== '') {
    $sql .= ' AND (title LIKE ? OR description LIKE ? OR location LIKE ?)';
    $query = '%' . $search . '%';
    $params[] = $query;
    $params[] = $query;
    $params[] = $query;
}
$sql .= ' ORDER BY event_date';
$statement = $pdo->prepare($sql);
$statement->execute($params);
$events = $statement->fetchAll();
$eventImages = ['event' => 'community', 'workshop' => 'workshop', 'training' => 'training'];

$pageTitle = 'Events | YMCA Sierra Leone';
require __DIR__ . '/includes/header.php';
?>
<header class="page-intro">
  <span class="eyebrow">Learn · Practise · Connect</span>
  <h1>Events and training</h1>
  <p>Find workshops, training sessions and activities for members.</p>
</header>
<div class="page-banner"><?= site_image('events') ?></div>
<section class="section" aria-label="Event types">
  <div class="programme-grid">
    <article class="card programme-card"><?= site_image('training') ?><div class="programme-card__body"><h2>Training</h2><p>Practical sessions to build skills.</p></div></article>
    <article class="card programme-card"><?= site_image('workshop') ?><div class="programme-card__body"><h2>Workshops</h2><p>Time to practise and share ideas.</p></div></article>
    <article class="card programme-card"><?= site_image('community') ?><div class="programme-card__body"><h2>Community events</h2><p>Activities for members to meet and take part.</p></div></article>
  </div>
</section>
<form class="toolbar card section" method="get">
  <div class="field"><label for="q">Search</label><input id="q" name="q" value="<?= e($search) ?>"></div>
  <div class="field">
    <label for="type">Type</label>
    <select id="type" name="type">
      <option value="">All types</option>
      <?php foreach (['event' => 'Events', 'workshop' => 'Workshops', 'training' => 'Training'] as $value => $label): ?>
        <option value="<?= e($value) ?>" <?= $type === $value ? 'selected' : '' ?>><?= e($label) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <button class="button button-primary">Filter</button>
</form>
<section class="grid" aria-label="Upcoming events">
  <?php foreach ($events as $event): ?>
    <?php
      $count = $pdo->prepare('SELECT COUNT(*) FROM event_registrations WHERE event_id=? AND status="registered"');
      $count->execute([$event['id']]);
      $taken = (int)$count->fetchColumn();
    ?>
    <article class="card event-list-card">
      <?= site_image($eventImages[$event['type']] ?? 'community') ?>
      <div class="event-list-card__body">
        <span class="eyebrow"><?= e(ucfirst($event['type'])) ?></span>
        <h2><a href="<?= e(site_path('event.php')) ?>?id=<?= (int)$event['id'] ?>"><?= e($event['title']) ?></a></h2>
        <p><?= e($event['location']) ?> · <?= e(date('j M Y · H:i', strtotime($event['event_date']))) ?></p>
        <p><?= $taken ?> of <?= (int)$event['capacity'] ?> places taken</p>
      </div>
    </article>
  <?php endforeach; ?>
  <?php if (!$events): ?>
    <div class="empty-state">
      <?= site_image('events') ?>
      <h2>No events match those filters</h2>
      <p>Try a different search or event type.</p>
    </div>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
