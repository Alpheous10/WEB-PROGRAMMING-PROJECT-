<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
$eventStatement = $pdo->prepare('SELECT id, title, location, event_date FROM events WHERE event_date >= NOW() ORDER BY event_date LIMIT 3');
$eventStatement->execute();
$upcomingEvents = $eventStatement->fetchAll();
$pageTitle = 'YMCA Sierra Leone | Members’ Community';
require __DIR__ . '/includes/header.php';
?>

    <section class="card hero-card" id="about" aria-labelledby="hero-title">
      <div class="hero-copy">
        <span class="eyebrow">Since 1912 · Freetown, Sierra Leone</span>
        <h1 id="hero-title">Empowering Young People for the African Renaissance.</h1>
        <p>YMCA Sierra Leone is an ecumenical Christian organisation enhancing the capacity of young people through collaborative approaches for self-reliance and holistic development.</p>
        <div class="hero-actions"><a class="button button-primary" href="signup.php">Join the community</a><a class="button button-outline" href="login.php">Member login</a></div>
      </div>
      <div class="hero-photo"><?= site_image('hero', true) ?><span class="hero-photo__label">Learn · Serve · Lead</span></div>
    </section>

    <section class="section" aria-labelledby="programmes-heading">
      <div class="section-title"><div><span class="eyebrow">Take part</span><h2 id="programmes-heading">Learn, practise and serve</h2></div><p>Find a place to build skills, share what you know and take part in your community.</p></div>
      <div class="programme-grid">
        <article class="card programme-card"><?= site_image('training') ?><div class="programme-card__body"><h3>Skills training</h3><p>Explore learning sessions and practical workshops.</p></div></article>
        <article class="card programme-card"><?= site_image('livelihoods') ?><div class="programme-card__body"><h3>Livelihoods</h3><p>Find ideas and learning materials for work and enterprise.</p></div></article>
        <article class="card programme-card"><?= site_image('community') ?><div class="programme-card__body"><h3>Community service</h3><p>Meet other members and take part in local activities.</p></div></article>
      </div>
    </section>

    <section class="section" id="values" aria-labelledby="values-heading">
      <div class="section-title"><div><span class="eyebrow">What guides us</span><h2 id="values-heading">Our core values</h2></div><p>Our values are Christianity, Respect, Care, Tolerance, Spiritual Uplifting and Honesty.</p></div>
      <div class="grid values-grid">
        <article class="card value-card"><h3>Christianity</h3><p>We are a Christian organisation.</p></article>
        <article class="card value-card"><h3>Respect</h3><p>We respect everyone&apos;s opinions and views.</p></article>
        <article class="card value-card"><h3>Care</h3><p>We care for people and our environment.</p></article>
        <article class="card value-card"><h3>Tolerance</h3><p>We tolerate diversity and partnership.</p></article>
        <article class="card value-card"><h3>Spiritual Uplifting</h3><p>We spiritually uplift each other through our Christian values.</p></article>
        <article class="card value-card"><h3>Honesty</h3><p>We value honesty.</p></article>
      </div>
    </section>

    <section class="section card" id="bulletin" aria-labelledby="bulletin-heading">
      <div class="section-title"><div><span class="eyebrow">Learn, connect, take part</span><h2 id="bulletin-heading">Upcoming events</h2></div><a href="events.php">Browse all events</a></div>
      <div class="bulletin-list">
        <?php foreach ($upcomingEvents as $event): ?>
          <article class="event-teaser">
            <div class="date-block"><strong><?= e(date('d', strtotime($event['event_date']))) ?></strong><span><?= e(date('M · D', strtotime($event['event_date']))) ?></span></div>
            <div><h3><a href="<?= e(site_path('event.php')) ?>?id=<?= (int)$event['id'] ?>"><?= e($event['title']) ?></a></h3><p><?= e($event['location']) ?> · <?= e(date('H:i', strtotime($event['event_date']))) ?></p></div>
            <a href="<?= e(site_path('login.php')) ?>">Sign in to register</a>
          </article>
        <?php endforeach; ?>
        <?php if (!$upcomingEvents): ?>
          <div class="empty-state">
            <?= site_image('events') ?>
            <h3>No upcoming events just yet</h3>
            <p>Check back for new workshops and activities.</p>
          </div>
        <?php endif; ?>
      </div>
    </section>
<?php require __DIR__ . '/includes/footer.php'; ?>
