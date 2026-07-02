<?php
$page_title = 'Welcome to WOU – Western Oregon University';
$page_desc  = 'Experience small classes, diverse community, and strong support at WOU. Join Western Oregon University and start shaping your future today!';
require_once __DIR__ . '/includes/header.php';
?>

<!-- ─── HERO ─── -->
<section class="hero">
  <img class="hero-img" src="<?= img('hero.jpg') ?>" alt="WOU students with Wolfie mascot">
  <div class="hero-overlay"></div>
  <div class="hero-text">
    <h1 class="hero-h1">We Got You.</h1>
  </div>
  <div class="hero-wave">
    <svg viewBox="0 0 1440 80" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0,40 C360,80 1080,0 1440,40 L1440,80 L0,80 Z" fill="#fff"/>
    </svg>
  </div>
</section>

<!-- ─── QUICK LINKS ─── -->
<section class="quicklinks">
  <div class="quicklinks-inner">
    <a class="ql-item" href="#">
      <img class="ql-icon" src="<?= img('icon_apply.jpg') ?>" alt="">
      <span>Apply</span>
    </a>
    <a class="ql-item" href="#">
      <img class="ql-icon" src="<?= img('icon_visit.jpg') ?>" alt="">
      <span>Visit</span>
    </a>
    <a class="ql-item" href="#">
      <img class="ql-icon" src="<?= img('icon_majors.jpg') ?>" alt="">
      <span>Majors</span>
    </a>
    <a class="ql-item" href="#">
      <img class="ql-icon" src="<?= img('icon_cost.jpg') ?>" alt="">
      <span>Financial Aid</span>
    </a>
  </div>
</section>

<!-- ─── CONTENT CARDS ─── -->
<section class="cards">
  <div class="cards-inner">

    <div class="card">
      <img class="card-img" src="<?= img('card-teachers.jpg') ?>" alt="Small classroom at WOU">
      <h2 class="card-h2"><a href="#">Know Your Teachers</a></h2>
      <p class="card-p">At Western Oregon University we offer small class sizes so that every student gets the personalized attention they need.</p>
      <div class="card-stat">
        <span class="card-stat-num">7</span>
        <span class="card-stat-label">Average Class Size</span>
      </div>
      <a class="btn-outline-red" href="#">Apply Now</a>
    </div>

    <div class="card">
      <img class="card-img" src="<?= img('card-diversity.jpg') ?>" alt="WOU diversity event">
      <h2 class="card-h2"><a href="#">Diversity at WOU</a></h2>
      <p class="card-p">We are proud to be a Hispanic Serving Institution, a vibrant community that empowers us to elevate and support every single student! This designation enriches our mission, allowing us to create dynamic programs and resources tailored to meet the diverse needs of our entire student body.</p>
      <div class="card-stat">
        <span class="card-stat-num">16%</span>
        <span class="card-stat-label">Students of Color</span>
      </div>
      <a class="btn-outline-red" href="#">Diversity Info</a>
    </div>

    <div class="card">
      <img class="card-img" src="<?= img('card-firstgen.jpg') ?>" alt="First generation students">
      <h2 class="card-h2"><a href="#">First Generation</a></h2>
      <p class="card-p">We know what kind of support you need because many of our faculty and staff have been the first in their family to go to college.</p>
      <div class="card-stat">
        <span class="card-stat-num">20%</span>
        <span class="card-stat-label">First-Generation Students</span>
      </div>
      <a class="btn-outline-red" href="#">First Gen Resources</a>
    </div>

  </div>
</section>

<!-- ─── OLDEST UNIVERSITY BANNER ─── -->
<section class="oldest-banner">
  <div class="oldest-banner-inner">
    <h2 class="oldest-h2">
      <span class="oldest-script">Oldest Public University in Oregon</span>
      <span class="oldest-sub">and located on the west coast</span>
    </h2>
    <div class="oldest-btns">
      <a class="btn-red-solid" href="#">Check out WOU life</a>
      <a class="btn-red-solid" href="#">Meet our students</a>
      <a class="btn-red-solid" href="#">See how we transform lives</a>
    </div>
  </div>
</section>

<!-- ─── VIDEO ─── -->
<section class="video-section">
  <div class="video-wrap">
    <img class="video-thumb" src="<?= img('video-thumb.jpg') ?>" alt="WOU campus life video">
    <a class="video-play" href="#" aria-label="Play video">
      <svg viewBox="0 0 72 72" fill="none"><circle cx="36" cy="36" r="35" fill="rgba(255,255,255,0.9)"/><polygon points="29,22 54,36 29,50" fill="#C8102E"/></svg>
    </a>
  </div>
</section>

<!-- ─── NEWS ─── -->
<section class="news">
  <div class="news-inner">
    <h2 class="section-heading">News</h2>
    <div class="news-grid">
      <?php
      $news = [
        ['title' => 'Western Oregon University inducts 24 new members into Phi Kappa Phi Honor Society', 'date' => 'Jun 26, 2026', 'img' => 'news1.jpg'],
        ['title' => 'Western Oregon University announces new name for student leadership conference',         'date' => 'Jun 9, 2026',  'img' => 'news2.jpg'],
        ['title' => '2026 Peter Sears Poetry Prize winners announced',                                       'date' => 'Jun 1, 2026',  'img' => 'news3.jpg'],
      ];
      foreach ($news as $n): ?>
      <article class="news-card">
        <img class="news-card-img" src="<?= img($n['img']) ?>" alt="<?= htmlspecialchars($n['title']) ?>">
        <div class="news-card-body">
          <h3 class="news-card-title"><a href="#"><?= htmlspecialchars($n['title']) ?></a></h3>
          <p class="news-card-date"><?= $n['date'] ?></p>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <div class="news-footer">
      <a class="btn-outline-red" href="#">View All News</a>
      <a class="btn-outline-red" href="#">WolfBytes Newsletters</a>
    </div>
  </div>
</section>

<!-- ─── EVENTS ─── -->
<section class="events">
  <div class="events-inner">
    <h2 class="section-heading">Upcoming Events</h2>
    <div class="events-grid">
      <?php
      $events = [
        ['date' => 'JUN 28 – JUL 3', 'title' => 'USA Rugby High Performance Pathways',  'img' => 'event1.jpg'],
        ['date' => 'JUL 4',          'title' => 'Independence Day Grand Parade',          'img' => 'event2.jpg'],
        ['date' => 'JUL 8',          'title' => 'Connect Day Summer Orientation',         'img' => 'event3.jpg'],
      ];
      foreach ($events as $e): ?>
      <article class="event-card">
        <div class="event-img-wrap">
          <img src="<?= img($e['img']) ?>" alt="<?= htmlspecialchars($e['title']) ?>">
          <span class="event-date-badge"><?= $e['date'] ?></span>
        </div>
        <h3 class="event-title"><a href="#"><?= htmlspecialchars($e['title']) ?></a></h3>
      </article>
      <?php endforeach; ?>
    </div>
    <div class="events-footer">
      <a class="btn-outline-red" href="#">View All Events</a>
    </div>
  </div>
</section>

<!-- ─── STAY CONNECTED ─── -->
<section class="social">
  <div class="social-panel">
    <h2 class="social-h2"><span class="social-serif">Stay</span> <span class="social-script">Connected</span></h2>
    <div class="social-icons">
      <a class="social-icon" href="#" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="#fff"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg></a>
      <a class="social-icon" href="#" aria-label="Instagram"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="#fff"/></svg></a>
      <a class="social-icon" href="#" aria-label="Pinterest"><svg viewBox="0 0 24 24" fill="#fff"><path d="M12 2C6.48 2 2 6.48 2 12c0 4.24 2.65 7.86 6.39 9.29-.09-.78-.17-1.98.04-2.83.18-.77 1.22-5.17 1.22-5.17s-.31-.63-.31-1.56c0-1.46.85-2.55 1.9-2.55.9 0 1.33.67 1.33 1.48 0 .9-.58 2.26-.87 3.51-.25 1.05.52 1.9 1.54 1.9 1.85 0 3.09-2.37 3.09-5.16 0-2.13-1.43-3.62-3.49-3.62-2.38 0-3.77 1.79-3.77 3.63 0 .72.28 1.49.62 1.91a.25.25 0 01.06.24l-.23.94c-.04.15-.12.18-.28.11C7.82 13.43 7 11.74 7 10.36 7 7.58 9.08 5 12.6 5c2.84 0 5.04 2.03 5.04 4.73 0 2.82-1.76 5.09-4.21 5.09-.82 0-1.6-.43-1.86-.93l-.51 1.9c-.18.71-.68 1.59-1.02 2.13.77.24 1.58.37 2.42.37 5.52 0 10-4.48 10-10S17.52 2 12 2z"/></svg></a>
      <a class="social-icon" href="#" aria-label="TikTok"><svg viewBox="0 0 24 24" fill="#fff"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 00-.79-.05A6.34 6.34 0 003.15 15.3a6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V9.05a8.16 8.16 0 004.78 1.52V7.12a4.85 4.85 0 01-1.01-.43z"/></svg></a>
    </div>
    <div class="social-feed">
      <div class="social-post">
        <div class="social-post-header">
          <img class="social-avatar" src="<?= img('logo.png') ?>" alt="WOU">
          <span class="social-post-age">6 days ago</span>
          <svg class="social-post-ig" viewBox="0 0 24 24" fill="none" stroke="#0095f6" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.8" fill="#0095f6"/></svg>
        </div>
        <img class="social-post-img" src="<?= img('event2.jpg') ?>" alt="WOU students on campus">
        <p class="social-post-caption">While the route may change, the vibes stay the same.</p>
      </div>
      <div class="social-post">
        <div class="social-post-header">
          <img class="social-avatar" src="<?= img('logo.png') ?>" alt="WOU">
          <span class="social-post-age">1 weeks ago</span>
          <svg class="social-post-ig" viewBox="0 0 24 24" fill="none" stroke="#0095f6" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.8" fill="#0095f6"/></svg>
        </div>
        <img class="social-post-img" src="<?= img('card-teachers.jpg') ?>" alt="WOU campus tour">
        <p class="social-post-caption">Yesterday's campus tour with Oregon State Treasurer Elizabeth Steiner was a highlight! We enjoyed showing her around our beautiful campus.</p>
      </div>
      <div class="social-post">
        <div class="social-post-header">
          <img class="social-avatar" src="<?= img('logo.png') ?>" alt="WOU">
          <span class="social-post-age">1 weeks ago</span>
          <svg class="social-post-ig" viewBox="0 0 24 24" fill="none" stroke="#0095f6" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.8" fill="#0095f6"/></svg>
        </div>
        <img class="social-post-img" src="<?= img('event3.jpg') ?>" alt="WOU Wolfie with student">
        <p class="social-post-caption">Wolfie showing up and showing out at this week's events!</p>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
