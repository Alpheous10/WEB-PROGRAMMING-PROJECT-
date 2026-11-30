<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$userId = (int)$_SESSION['user_id'];
$userStatement = $pdo->prepare('SELECT * FROM users WHERE id=?');
$userStatement->execute([$userId]);
$user = $userStatement->fetch();
$myEventsStatement = $pdo->prepare('SELECT e.* FROM events e JOIN event_registrations r ON r.event_id=e.id WHERE r.user_id=? AND r.status="registered" AND e.event_date>=NOW() ORDER BY e.event_date LIMIT 4');
$myEventsStatement->execute([$userId]);
$myEvents = $myEventsStatement->fetchAll();
$progressStatement = $pdo->prepare('SELECT course_name,percent_complete FROM training_progress WHERE user_id=?');
$progressStatement->execute([$userId]);
$progress = $progressStatement->fetchAll();
$resources = $pdo->query('SELECT * FROM resources ORDER BY created_at DESC LIMIT 4')->fetchAll();
$topics = $pdo->query('SELECT t.*,u.full_name,(SELECT COUNT(*) FROM forum_replies r WHERE r.topic_id=t.id) replies FROM forum_topics t JOIN users u ON u.id=t.user_id ORDER BY t.created_at DESC LIMIT 4')->fetchAll();
$attendedStatement = $pdo->prepare('SELECT COUNT(*) FROM event_registrations WHERE user_id=? AND status="attended"');
$attendedStatement->execute([$userId]);
$attended = (int)$attendedStatement->fetchColumn();
$viewsStatement = $pdo->prepare('SELECT COUNT(*) FROM resource_views WHERE user_id=?');
$viewsStatement->execute([$userId]);
$views = (int)$viewsStatement->fetchColumn();
$postsStatement = $pdo->prepare('SELECT COUNT(*) FROM forum_topics WHERE user_id=?');
$postsStatement->execute([$userId]);
$posts = (int)$postsStatement->fetchColumn();

$pageTitle = 'Member dashboard | YMCA Sierra Leone';
require __DIR__ . '/includes/header.php';
?>
<section class="card welcome-card">
  <?php if (!empty($user['profile_picture'])): ?>
    <div class="profile-avatar profile-avatar--image"><img src="<?= e($user['profile_picture']) ?>" alt="Profile photo of <?= e($user['full_name']) ?>" width="96" height="96" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='<?= e(site_path('assets/brand/logo-icon.svg')) ?>'"></div>
  <?php else: ?>
    <div class="profile-avatar profile-avatar--image"><?= site_image('auth-logo') ?></div>
  <?php endif; ?>
  <div>
    <span class="eyebrow">Member hub</span>
    <h1>Welcome back, <?= e($user['full_name']) ?></h1>
    <p><?= e($user['email']) ?> · Member since <?= e(date('j F Y', strtotime($user['created_at']))) ?></p>
    <a class="button button-outline button-small" href="<?= e(site_path('profile.php')) ?>">Edit profile</a>
  </div>
</section>
<section class="stat-grid section" aria-label="Your activity">
  <div class="card"><h2><?= $attended ?></h2><p>Events attended</p></div>
  <div class="card"><h2><?= $views ?></h2><p>Resources viewed</p></div>
  <div class="card"><h2><?= $posts ?></h2><p>Forum posts</p></div>
</section>
<div class="two-columns section">
  <section class="card"><h2>Upcoming events</h2>
    <?php foreach ($myEvents as $event): ?>
      <article class="timeline-item"><h3><a href="<?= e(site_path('event.php')) ?>?id=<?= (int)$event['id'] ?>"><?= e($event['title']) ?></a></h3><p><?= e(date('j M Y · H:i', strtotime($event['event_date']))) ?></p></article>
    <?php endforeach; ?>
    <?php if (!$myEvents): ?><p>No upcoming registered events.</p><?php endif; ?>
  </section>
  <section class="card"><h2>Training progress</h2>
    <?php foreach ($progress as $item): ?>
      <div class="progress-item"><span><?= e($item['course_name']) ?></span><strong><?= (int)$item['percent_complete'] ?>%</strong><div class="progress-item__track"><div class="progress-item__fill" style="--progress:<?= (int)$item['percent_complete'] ?>"></div></div></div>
    <?php endforeach; ?>
  </section>
</div>
<div class="two-columns section">
  <section class="card"><h2>Recommended resources</h2>
    <?php foreach ($resources as $resource): ?>
      <p><a href="<?= e(site_path('resources.php')) ?>?resource=<?= (int)$resource['id'] ?>"><?= e($resource['title']) ?></a></p>
    <?php endforeach; ?>
  </section>
  <section class="card"><h2>Latest forum activity</h2>
    <?php foreach ($topics as $topic): ?>
      <p><a href="<?= e(site_path('topic.php')) ?>?id=<?= (int)$topic['id'] ?>"><?= e($topic['title']) ?></a> · <?= (int)$topic['replies'] ?> replies</p>
    <?php endforeach; ?>
  </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
