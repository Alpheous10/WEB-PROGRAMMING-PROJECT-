<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#FFF8EE"><title>Member login | YMCA Sierra Leone</title><link rel="stylesheet" href="style.css"><script src="app.js" defer></script></head>
<body>
  <!-- BEGIN SHARED HEADER -->
  <header class="site-header"><div class="container header-inner"><a class="brand" href="index.php" aria-label="YMCA Sierra Leone home"><span class="brand-mark"><img src="assets/logo.png" alt="Y"></span><span class="brand-name"><strong>YMCA SIERRA LEONE</strong><span>Membersâ€™ community</span></span></a><button class="nav-toggle" type="button" data-nav-toggle aria-controls="public-nav" aria-expanded="false"><span class="menu-icon" aria-hidden="true"></span><span>Menu</span></button><!-- BEGIN SHARED NAVIGATION --><nav class="site-nav" id="public-nav" aria-label="Main navigation"><a href="index.php">Home</a><a href="about.php">About</a><a href="events.php">Events</a><a href="resources.php">Resources</a><a href="community.php">Community</a><a href="login.php" aria-current="page">Login</a><a href="signup.php">Sign up</a></nav><!-- END SHARED NAVIGATION --></div></header><!-- END SHARED HEADER -->
  <main class="container page-main"><div class="auth-wrap auth-wrap--narrow"><section class="card auth-card" aria-labelledby="login-title">
    <div class="auth-heading"><span class="eyebrow">Welcome back</span><h1 id="login-title">Member login</h1><p>Sign in to continue your learning and community journey.</p></div>
    <form class="form-stack" action="login_action.php" method="post">
      <!-- PHP: CSRF token input here -->
      <!-- PHP: show authentication error message -->
      <div class="form-error form-error--reserved" role="alert">Invalid email or password.</div>
      <div class="field"><label for="login-email">Email</label><input id="login-email" name="email" type="email" autocomplete="email" placeholder="you@example.com" required></div>
      <div class="field"><label for="login-password">Password</label><div class="password-wrap"><input id="login-password" name="password" type="password" autocomplete="current-password" required><button class="password-toggle" type="button" data-password-toggle aria-controls="login-password" aria-label="Show password">Show</button></div></div>
      <button class="button button-primary" type="submit">Log in</button><p class="form-foot">New to YMCA Sierra Leone? <a href="signup.php">Sign up</a></p><p class="form-note">Administrators are taken to the admin panel after login.</p><!-- PHP: show login success or error message --><p class="form-error" data-form-notice hidden role="status"></p>
    </form>
  </section></div></main>
  <!-- BEGIN SHARED FOOTER -->
  <footer class="site-footer"><div class="container"><div class="footer-grid"><nav aria-label="Explore"><h2>Explore</h2><ul><li><a href="about.php">About YMCA Sierra Leone</a></li><li><a href="events.php">Events</a></li><li><a href="resources.php">Resources</a></li><li><a href="community.php">Community</a></li></ul></nav><nav aria-label="Member links"><h2>Members</h2><ul><li><a href="index.php">Home</a></li><li><a href="login.php">Login</a></li><li><a href="signup.php">Sign up</a></li><li><a href="mentorship.php">Mentorship</a></li></ul></nav><address><h2>Contact</h2><p>32 Fort Street, Freetown, Sierra Leone<br>P.O. Box 243, Freetown</p><p><a href="tel:+23222223608">+232-22-223608</a><br><a href="tel:+23278952818">+232-78-952818</a><br>WhatsApp: <a href="https://wa.me/23278952805">+232-78-952805</a></p><p><a href="mailto:info@ymcasierraleone.org">info@ymcasierraleone.org</a><br><a href="mailto:ymcasl@yahoo.co.uk">ymcasl@yahoo.co.uk</a></p></address></div><div class="footer-bottom">Academic project, not the official YMCA Sierra Leone website.</div></div></footer><!-- END SHARED FOOTER -->
</body></html>
