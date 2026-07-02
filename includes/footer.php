<!-- ─── FOOTER ─── -->
<footer class="site-footer">
  <div class="footer-inner">
    <div class="footer-brand">
      <img src="<?= img('logo-white.png') ?>" alt="Western Oregon University" width="200">
      <p class="footer-address">345 Monmouth Ave N<br>Monmouth, OR 97361</p>
      <p class="footer-phone"><a href="tel:+15038388000">(503) 838-8000</a></p>
    </div>
    <nav class="footer-nav" aria-label="Footer navigation">
      <div class="footer-col">
        <h3 class="footer-heading">Academics</h3>
        <ul>
          <li><a href="#">Programs &amp; Degrees</a></li>
          <li><a href="#">Colleges &amp; Departments</a></li>
          <li><a href="#">Academic Calendar</a></li>
          <li><a href="#">Library</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h3 class="footer-heading">Admissions</h3>
        <ul>
          <li><a href="#">Apply Now</a></li>
          <li><a href="#">Tuition &amp; Aid</a></li>
          <li><a href="#">Visit Campus</a></li>
          <li><a href="#">Contact Admissions</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h3 class="footer-heading">Student Life</h3>
        <ul>
          <li><a href="#">Housing &amp; Dining</a></li>
          <li><a href="#">Student Organizations</a></li>
          <li><a href="#">Athletics</a></li>
          <li><a href="#">Health &amp; Wellness</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h3 class="footer-heading">About WOU</h3>
        <ul>
          <li><a href="#">Our Mission</a></li>
          <li><a href="#">News &amp; Events</a></li>
          <li><a href="#">Campus Map</a></li>
          <li><a href="#">Employment</a></li>
        </ul>
      </div>
    </nav>
  </div>
  <div class="footer-bottom">
    <p>&copy; <?= date('Y') ?> Western Oregon University. All rights reserved.</p>
    <ul class="footer-legal">
      <li><a href="#">Privacy Policy</a></li>
      <li><a href="#">Accessibility</a></li>
      <li><a href="#">Disclaimer</a></li>
    </ul>
  </div>
</footer>

<script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
