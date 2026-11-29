<?php
require_once __DIR__.'/config/db.php';
require_once __DIR__.'/includes/functions.php';
require_login();
$uid=(int)$_SESSION['user_id'];

$mentors=$pdo->query('SELECT u.id,u.full_name,u.profile_picture,mp.expertise,mp.availability FROM mentor_profiles mp JOIN users u ON u.id=mp.user_id')->fetchAll();
$incoming=$pdo->prepare('SELECT m.*,u.full_name AS mentee_name FROM mentorships m JOIN users u ON u.id=m.mentee_id WHERE m.mentor_id=? ORDER BY m.created_at DESC');
$incoming->execute([$uid]);
$incoming=$incoming->fetchAll();
$outgoing=$pdo->prepare('SELECT m.*,u.full_name AS mentor_name FROM mentorships m JOIN users u ON u.id=m.mentor_id WHERE m.mentee_id=? ORDER BY m.created_at DESC');
$outgoing->execute([$uid]);
$outgoing=$outgoing->fetchAll();

$pageTitle='Mentorship | YMCA Sierra Leone';
require __DIR__.'/includes/header.php';
?>
<header class="page-intro"><span class="eyebrow">Learn with guidance</span><h1>Mentorship</h1></header>
<div class="two-columns">
  <section>
    <h2>Available mentors</h2>
    <?php foreach($mentors as$m):?>
    <article class="card">
      <h3><?=e($m['full_name'])?></h3>
      <p><?=e($m['expertise'])?></p>
      <p class="muted"><?=e($m['availability'])?></p>
      <form class="form-stack" action="mentorship_action.php" method="post">
        <?=csrf_field()?>
        <input type="hidden" name="action" value="request">
        <input type="hidden" name="mentor_id" value="<?= (int)$m['id'] ?>">
        <div class="field">
          <label for="message-<?= (int)$m['id'] ?>">Message</label>
          <textarea id="message-<?= (int)$m['id'] ?>" name="message" required></textarea>
        </div>
        <button class="button button-primary">Request mentorship</button>
      </form>
    </article>
    <?php endforeach?>
  </section>
  <section>
    <h2>My mentorship</h2>
    <?php foreach($incoming as$m):?>
    <article class="card">
      <strong><?=e($m['mentee_name'])?></strong>
      <p>Status: <?=e($m['status'])?></p>
      <p><?=e($m['message'])?></p>
      <?php if($m['status']==='pending'):?>
      <form method="post" action="mentorship_action.php" class="row">
        <?=csrf_field()?>
        <input type="hidden" name="mentorship_id" value="<?= (int)$m['id'] ?>">
        <button class="button button-primary" name="action" value="active">Accept</button>
        <button class="button button-danger" name="action" value="declined">Decline</button>
      </form>
      <?php endif?>
    </article>
    <?php endforeach?>
    <?php foreach($outgoing as$m):?>
    <article class="card">
      <strong><?=e($m['mentor_name'])?></strong>
      <p>Status: <?=e($m['status'])?></p>
    </article>
    <?php endforeach?>
  </section>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
