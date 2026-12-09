    </div><!-- /.container -->
  </main>

  <!-- Reusable Site Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-main">
        <div>
          <a href="/" class="footer-brand">HF <span>VI</span></a>
        </div>
      </div>

      <div class="footer-links">
        <a href="/">Home</a>
        <a href="/launchers">Launchers</a>
        <a href="/about">About</a>
        <a href="/contact">Contact</a>
        <a href="/privacy-policy">Privacy Policy</a>
        <a href="#cookie-settings" id="openCookieSettingsFooter" data-open-cookie-settings>Cookie Settings</a>
      </div>

      <div class="footer-legal footer-copy">
        <span>&copy; <?= date('Y') ?> HF VI. All rights reserved.</span>
        <span>Project names, trademarks, and artwork belong to their respective owners. HF VI is an independent information resource.</span>
      </div>
    </div>
  </footer>

  <?= view('partials/info_modals') ?>
  <?= view('partials/search_modal') ?>

  <!-- Cookie settings -->
  <?= view('partials/cookies') ?>

  <!-- Core Scripts -->
  <script src="/js/main.js?v=20261207-mobile-guide-dropdown"></script>
</body>
</html>
