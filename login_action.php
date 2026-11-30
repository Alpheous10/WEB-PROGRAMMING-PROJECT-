<?php
require_once __DIR__.'/config/db.php';require_once __DIR__.'/includes/functions.php';
if(is_logged_in())redirect(($_SESSION['role']==='admin')?'admin/index.php':'dashboard.php');
$error='';$email='';
if($_SERVER['REQUEST_METHOD']==='POST'){if(!verify_csrf()){$error='Your session expired. Please try again.';}else{$email=trim($_POST['email']??'');$password=$_POST['password']??'';$now=time();if(($_SESSION['login_locked_until']??0)>$now){$error='Too many failed attempts. Try again in 5 minutes.';}else{$stmt=$pdo->prepare('SELECT * FROM users WHERE email=? LIMIT 1');$stmt->execute([$email]);$user=$stmt->fetch();if(!$user||!password_verify($password,$user['password_hash'])||!(int)$user['is_active']){$_SESSION['login_failures']=($_SESSION['login_failures']??0)+1;if($_SESSION['login_failures']>=5){$_SESSION['login_locked_until']=$now+300;$_SESSION['login_failures']=0;}$error='Invalid email or password.';}else{$_SESSION['login_failures']=0;unset($_SESSION['login_locked_until']);session_regenerate_id(true);$_SESSION['user_id']=$user['id'];$_SESSION['role']=$user['role'];$_SESSION['user']=$user;$pdo->prepare('UPDATE users SET last_login=CURRENT_TIMESTAMP WHERE id=?')->execute([$user['id']]);redirect($user['role']==='admin'?'admin/index.php':'dashboard.php');}}}}
$pageTitle='Member login | YMCA Sierra Leone';require __DIR__.'/includes/header.php';
?><section class="auth-layout">
  <div class="auth-content">
    <?= site_image('auth-logo', false, 'auth-logo') ?>
    <div class="card auth-card">
      <div class="auth-heading"><span class="eyebrow">Welcome back</span><h1>Member login</h1><p>Sign in to continue with your member account.</p></div>
      <?php if($error):?><div class="form-error" role="alert"><?=e($error)?></div><?php endif?>
      <form class="form-stack" method="post" action="<?= e(site_path('login_action.php')) ?>">
        <?=csrf_field()?>
        <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="email" value="<?=e($email)?>" required></div>
        <div class="field"><label for="password">Password</label><div class="password-wrap"><input id="password" name="password" type="password" autocomplete="current-password" required><button class="password-toggle" type="button" data-password-toggle="password" aria-controls="password" aria-label="Show password">Show</button></div></div>
        <button class="button button-primary">Log in</button>
        <p class="form-foot">New to YMCA Sierra Leone? <a href="<?= e(site_path('signup.php')) ?>">Sign up</a></p>
      </form>
    </div>
  </div>
  <div class="auth-photo"><?= site_image('auth') ?></div>
</section><?php require __DIR__.'/includes/footer.php'; ?>
