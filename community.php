<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$search = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$per = 10;
$offset = ($page - 1) * $per;

$sql = 'FROM forum_topics t JOIN users u ON u.id=t.user_id WHERE 1=1';
$params = [];

if ($search !== '') {
    $sql .= ' AND (t.title LIKE ? OR t.body LIKE ?)';
    $query = '%' . $search . '%';
    $params[] = $query;
    $params[] = $query;
}

if ($category !== '') {
    $sql .= ' AND t.category=?';
    $params[] = $category;
}

$count = $pdo->prepare('SELECT COUNT(*) ' . $sql);
$count->execute($params);
$total = (int)$count->fetchColumn();

$statement = $pdo->prepare(
    'SELECT t.*,u.full_name,(SELECT COUNT(*) FROM forum_replies r WHERE r.topic_id=t.id) replies '
    . $sql . ' ORDER BY t.created_at DESC LIMIT ' . $per . ' OFFSET ' . $offset
);
$statement->execute($params);
$topics = $statement->fetchAll();

$pageTitle = 'Community | YMCA Sierra Leone';
require __DIR__ . '/includes/header.php';
?>
<header class="page-intro">
  <span class="eyebrow">Listen · Share · Encourage</span>
  <h1>Member community</h1>
  <p>Ask questions, exchange ideas and encourage one another.</p>
</header>
<div class="page-banner"><?= site_image('community-banner') ?></div>

<section class="community-layout">
  <div class="stack">
    <form class="card form-stack" method="get">
      <div class="field">
        <label for="q">Search conversations</label>
        <input id="q" name="q" type="search" value="<?= e($search) ?>" placeholder="Search a topic">
      </div>
      <div class="field">
        <label for="category">Category</label>
        <select id="category" name="category">
          <option value="">All topics</option>
          <?php foreach (['Career Corner', 'Community Service', 'Digital Skills', 'Financial Literacy', 'Health', 'Leadership', 'Livelihoods', 'Mentorship'] as $topicCategory): ?>
            <option value="<?= e($topicCategory) ?>" <?= $category === $topicCategory ? 'selected' : '' ?>><?= e($topicCategory) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button class="button button-primary">Search</button>
    </form>

    <section class="card" aria-labelledby="new-topic-title">
      <span class="eyebrow">Start a conversation</span>
      <h2 id="new-topic-title">New topic</h2>
      <form class="form-stack section" action="<?= e(site_path('community_action.php')) ?>" method="post">
        <?= csrf_field() ?>
        <div class="field"><label for="topic-title">Title</label><input id="topic-title" name="title" maxlength="180" required></div>
        <div class="field"><label for="topic-category">Category</label><select id="topic-category" name="category" required>
          <?php foreach (['Career Corner', 'Community Service', 'Digital Skills', 'Financial Literacy', 'Health', 'Leadership', 'Livelihoods', 'Mentorship'] as $topicCategory): ?>
            <option value="<?= e($topicCategory) ?>"><?= e($topicCategory) ?></option>
          <?php endforeach; ?>
        </select></div>
        <div class="field"><label for="topic-body">Your post</label><textarea id="topic-body" name="body" required></textarea></div>
        <button class="button button-primary">Post topic</button>
      </form>
    </section>
  </div>

  <section class="card" aria-labelledby="topics-title">
    <div class="card-heading"><div><span class="eyebrow">Member conversations</span><h2 id="topics-title">Topics</h2></div></div>
    <?php if ($topics): ?>
      <ul class="topic-list public-topic-list">
        <?php foreach ($topics as $topic): ?>
          <li>
            <a class="topic-link" href="<?= e(site_path('topic.php')) ?>?id=<?= (int)$topic['id'] ?>">
              <span>
                <strong><?= e($topic['title']) ?></strong>
                <small><?= e($topic['category']) ?> · <?= e($topic['full_name']) ?> · <?= e(date('j M Y', strtotime($topic['created_at']))) ?></small>
              </span>
              <span class="topic-count" aria-label="<?= (int)$topic['replies'] ?> replies"><?= (int)$topic['replies'] ?></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <div class="community-empty">
        <?= site_image('community') ?>
        <h3>No topics here yet</h3>
        <p>Start a conversation or try another search.</p>
      </div>
    <?php endif; ?>
    <?php if ($total > $per): ?>
      <nav class="pagination section" aria-label="Topic pages">
        <?php if ($page > 1): ?><a href="?q=<?= urlencode($search) ?>&amp;category=<?= urlencode($category) ?>&amp;page=<?= $page - 1 ?>">Previous</a><?php endif; ?>
        <span>Page <?= $page ?> of <?= (int)ceil($total / $per) ?></span>
        <?php if ($offset + $per < $total): ?><a href="?q=<?= urlencode($search) ?>&amp;category=<?= urlencode($category) ?>&amp;page=<?= $page + 1 ?>">Next</a><?php endif; ?>
      </nav>
    <?php endif; ?>
  </section>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
