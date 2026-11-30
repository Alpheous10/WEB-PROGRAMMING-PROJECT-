<?php
header('Content-Type: text/html; charset=utf-8');
require_once __DIR__ . '/functions.php';
$page = basename($_SERVER['PHP_SELF']);
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#FFFFFF">
<title><?= e($pageTitle ?? 'YMCA Sierra Leone') ?></title>
<link rel="icon" type="image/svg+xml" href="<?= e(site_path('assets/brand/favicon.svg')) ?>">
<link rel="icon" type="image/png" sizes="32x32" href="<?= e(site_path('assets/brand/favicon-32.png')) ?>">
<link rel="shortcut icon" href="<?= e(site_path('assets/brand/favicon.ico')) ?>">
<link rel="apple-touch-icon" sizes="180x180" href="<?= e(site_path('assets/brand/apple-touch-icon.png')) ?>">
<link rel="manifest" href="<?= e(site_path('site.webmanifest')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;600;800&amp;family=Archivo+Black&amp;display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(site_path('style.css')) ?>"><link rel="stylesheet" href="<?= e(site_path('assets/css/app.css')) ?>"><script src="<?= e(site_path('app.js')) ?>" defer></script>
</head>
<body>
<header class="site-header"><div class="container header-inner">
<a class="brand" href="<?= e(site_path('index.php')) ?>" aria-label="YMCA Sierra Leone home"><span class="brand-mark"><?= site_image('logo', false) ?></span></a>
<button class="nav-toggle" type="button" data-nav-toggle aria-controls="main-nav" aria-expanded="false"><span class="menu-icon" aria-hidden="true"></span><span>Menu</span></button>
<nav class="site-nav" id="main-nav" aria-label="Main navigation">
<a href="<?= e(site_path('index.php')) ?>" <?= $page==='index.php'?'aria-current="page"':'' ?>>Home</a><a href="<?= e(site_path('about.php')) ?>" <?= $page==='about.php'?'aria-current="page"':'' ?>>About</a><a href="<?= e(site_path('events.php')) ?>" <?= $page==='events.php'?'aria-current="page"':'' ?>>Events</a><a href="<?= e(site_path('resources.php')) ?>" <?= $page==='resources.php'?'aria-current="page"':'' ?>>Resources</a><a href="<?= e(site_path('community.php')) ?>" <?= $page==='community.php'?'aria-current="page"':'' ?>>Community</a>
<?php if (is_logged_in()): ?>
<a href="<?= e(site_path('dashboard.php')) ?>" <?= $page==='dashboard.php'?'aria-current="page"':'' ?>>Dashboard</a><a href="<?= e(site_path('mentorship.php')) ?>">Mentorship</a><?php if (($_SESSION['role']??'')==='admin'): ?><a href="<?= e(site_path('admin/index.php')) ?>">Admin</a><?php endif; ?><a class="button button-danger button-small" href="<?= e(site_path('logout.php')) ?>">Log out</a>
<?php else: ?><a href="<?= e(site_path('login.php')) ?>">Login</a><a href="<?= e(site_path('signup.php')) ?>">Sign up</a><?php endif; ?>
</nav></div></header>
<main class="container page-main">
<?php if ($message=flash('success')): ?><div class="flash flash-success" role="status"><?= e($message) ?></div><?php endif; ?>
<?php if ($message=flash('error')): ?><div class="flash flash-error" role="alert"><?= e($message) ?></div><?php endif; ?>
