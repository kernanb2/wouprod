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
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,700&family=Caveat:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>

<!-- ─── HEADER / NAV ─── -->
<header class="site-header" id="site-header">
  <div class="header-inner">
    <a class="header-logo" href="<?= SITE_URL ?>">
      <img src="<?= img('logo.png') ?>" alt="Western Oregon University" width="220">
    </a>
    <nav class="header-nav" aria-label="Primary navigation">
      <ul class="nav-list">
        <li class="nav-item has-dropdown">
          <a href="#">Academics <span class="nav-arrow">&#8964;</span></a>
        </li>
        <li class="nav-item has-dropdown">
          <a href="#">Admissions <span class="nav-arrow">&#8964;</span></a>
        </li>
        <li class="nav-item has-dropdown">
          <a href="#">Student Life <span class="nav-arrow">&#8964;</span></a>
        </li>
        <li class="nav-item has-dropdown">
          <a href="#">About <span class="nav-arrow">&#8964;</span></a>
        </li>
        <li class="nav-item has-dropdown">
          <a href="#">Alumni &amp; Giving <span class="nav-arrow">&#8964;</span></a>
        </li>
      </ul>
    </nav>
    <div class="header-actions">
      <a class="btn-apply" href="#">Apply</a>
      <button class="btn-search" aria-label="Search">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><circle cx="8.5" cy="8.5" r="5.75" stroke="currentColor" stroke-width="1.8"/><line x1="13.0" y1="13.0" x2="18" y2="18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
      </button>
    </div>
  </div>
</header>
