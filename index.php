<?php
$page_title = 'Welcome to WOU – Western Oregon University';
$page_desc  = 'Experience small classes, diverse community, and strong support at WOU. Join Western Oregon University and start shaping your future today!';
require_once __DIR__ . '/includes/header.php';
?>

<!-- ─── HERO ─── -->
<section class="hero">
  <img class="hero-img" src="<?= img('hero.jpg') ?>" alt="WOU campus">
  <div class="hero-content">
    <p class="hero-eyebrow">Western Oregon University</p>
    <h1 class="hero-h1">Your Future<br>Starts Here</h1>
    <p class="hero-sub">Small classes. Real support. A community built for your success.</p>
    <div class="hero-ctas">
      <a class="btn-primary" href="#">Apply Now</a>
      <a class="btn-outline" href="#">Explore Programs</a>
    </div>
  </div>
</section>

<!-- ─── QUICK LINKS ─── -->
<section class="quicklinks">
  <div class="quicklinks-inner">
    <a class="ql-item" href="#">
      <span class="ql-icon">&#127979;</span>
      <span class="ql-label">Academics</span>
    </a>
    <a class="ql-item" href="#">
      <span class="ql-icon">&#128203;</span>
      <span class="ql-label">Apply</span>
    </a>
    <a class="ql-item" href="#">
      <span class="ql-icon">&#128176;</span>
      <span class="ql-label">Tuition &amp; Aid</span>
    </a>
    <a class="ql-item" href="#">
      <span class="ql-icon">&#127968;</span>
      <span class="ql-label">Housing</span>
    </a>
    <a class="ql-item" href="#">
      <span class="ql-icon">&#128205;</span>
      <span class="ql-label">Campus Map</span>
    </a>
    <a class="ql-item" href="#">
      <span class="ql-icon">&#128222;</span>
      <span class="ql-label">Contact</span>
    </a>
  </div>
</section>

<!-- ─── STATS ─── -->
<section class="stats">
  <div class="stats-inner">
    <div class="stat-item">
      <span class="stat-num">4,200+</span>
      <span class="stat-label">Students</span>
    </div>
    <div class="stat-item">
      <span class="stat-num">100+</span>
      <span class="stat-label">Programs</span>
    </div>
    <div class="stat-item">
      <span class="stat-num">16:1</span>
      <span class="stat-label">Student-Faculty Ratio</span>
    </div>
    <div class="stat-item">
      <span class="stat-num">1856</span>
      <span class="stat-label">Est. Oregon's Oldest Public University</span>
    </div>
  </div>
</section>

<!-- ─── FEATURED STORY ─── -->
<section class="featured">
  <div class="featured-inner">
    <div class="featured-img-wrap">
      <img src="<?= img('featured.jpg') ?>" alt="Featured story">
    </div>
    <div class="featured-body">
      <p class="section-eyebrow">News &amp; Stories</p>
      <h2 class="featured-h2">WOU Recognized as a Top Hispanic-Serving Institution</h2>
      <p class="featured-p">Western Oregon University continues its commitment to student success and diversity, earning recognition for its work supporting underrepresented communities.</p>
      <a class="btn-red" href="#">Read the Story</a>
    </div>
  </div>
</section>

<!-- ─── PROGRAMS CTA ─── -->
<section class="programs-cta">
  <div class="programs-cta-inner">
    <h2 class="programs-cta-h2">Find Your Program</h2>
    <p class="programs-cta-sub">Choose from 100+ undergraduate and graduate degrees across business, education, liberal arts, natural sciences, and more.</p>
    <a class="btn-primary" href="#">Browse All Programs</a>
  </div>
</section>

<!-- ─── NEWS GRID ─── -->
<section class="news">
  <div class="news-inner">
    <div class="news-hdr">
      <h2 class="news-h2">Latest News</h2>
      <a class="news-more" href="#">See All News &rarr;</a>
    </div>
    <div class="news-grid">
      <?php
      $news = [
        ['cat' => 'Academics',    'title' => 'WOU Launches New Data Science Program',        'img' => 'news1.jpg'],
        ['cat' => 'Athletics',    'title' => 'Wolves Win GNAC Championship',                 'img' => 'news2.jpg'],
        ['cat' => 'Campus Life',  'title' => 'New Student Union Opens This Fall',            'img' => 'news3.jpg'],
      ];
      foreach ($news as $n): ?>
      <article class="news-card">
        <img class="news-card-img" src="<?= img($n['img']) ?>" alt="<?= htmlspecialchars($n['title']) ?>">
        <div class="news-card-body">
          <span class="news-chip"><?= $n['cat'] ?></span>
          <h3 class="news-card-title"><?= htmlspecialchars($n['title']) ?></h3>
          <a class="news-link" href="#">Read more &rarr;</a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
