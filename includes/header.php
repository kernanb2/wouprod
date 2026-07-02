<?php require_once __DIR__ . '/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $page_title ?? 'Western Oregon University' ?></title>
  <meta name="description" content="<?= $page_desc ?? 'Experience small classes, diverse community, and strong support at WOU.' ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,700&family=Caveat:wght@400;500;600;700&family=La+Belle+Aurore&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>

<!-- ─── UTILITY BAR ─── -->
<div class="util-bar">
  <a href="#">Apply</a>
  <a href="#">Portal</a>
  <a href="#">Give</a>
  <span class="util-lang">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
    EN
  </span>
</div>

<!-- ─── MAIN HEADER ─── -->
<header class="site-header" id="site-header">
  <div class="header-inner">
    <a class="header-logo" href="<?= SITE_URL ?>">
      <img src="<?= img('logo.png') ?>" alt="Western Oregon University">
    </a>
    <div class="header-right">
      <button class="btn-search-text" aria-label="Search">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        SEARCH
      </button>
      <button class="btn-menu" aria-label="Main menu">
        <div class="hamburger"><span></span><span></span><span></span></div>
        MENU
      </button>
    </div>
  </div>
</header>
