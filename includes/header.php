<?php
require_once __DIR__ . '/functions.php';
$page = basename($_SERVER['PHP_SELF']);
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#FFF8EE">
<title><?= e($pageTitle ?? 'YMCA Sierra Leone') ?></title>
<link rel="stylesheet" href="style.css"><link rel="stylesheet" href="assets/css/app.css"><script src="app.js" defer></script>
</head>
<body>
<header class="site-header"><div class="container header-inner">
<a class="brand" href="index.php"><span class="brand-mark"><span aria-hidden="true">Y</span></span><span class="brand-name"><strong>YMCA SIERRA LEONE</strong><span>Membersâ€™ community</span></span></a>
<button class="nav-toggle" type="button" data-nav-toggle aria-controls="main-nav" aria-expanded="false"><span class="menu-icon" aria-hidden="true"></span><span>Menu</span></button>
<nav class="site-nav" id="main-nav" aria-label="Main navigation">
<a href="index.php" <?= $page==='index.php'?'aria-current="page"':'' ?>>Home</a><a href="about.php" <?= $page==='about.php'?'aria-current="page"':'' ?>>About</a><a href="events.php" <?= $page==='events.php'?'aria-current="page"':'' ?>>Events</a><a href="resources.php" <?= $page==='resources.php'?'aria-current="page"':'' ?>>Resources</a><a href="community.php" <?= $page==='community.php'?'aria-current="page"':'' ?>>Community</a>
<?php if (is_logged_in()): ?>
<a href="dashboard.php" <?= $page==='dashboard.php'?'aria-current="page"':'' ?>>Dashboard</a><a href="mentorship.php">Mentorship</a><?php if (($_SESSION['role']??'')==='admin'): ?><a href="admin/index.php">Admin</a><?php endif; ?><a class="button button-danger button-small" href="logout.php">Log out</a>
<?php else: ?><a href="login.php">Login</a><a href="signup.php">Sign up</a><?php endif; ?>
</nav></div></header>
<main class="container page-main">
<?php if ($message=flash('success')): ?><div class="flash flash-success" role="status"><?= e($message) ?></div><?php endif; ?>
<?php if ($message=flash('error')): ?><div class="flash flash-error" role="alert"><?= e($message) ?></div><?php endif; ?>
