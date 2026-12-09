<?= view('partials/header') ?>
<article class="editorial-page container">
  <header>
    <span class="editorial-kicker">Legal transparency</span>
    <h1 class="editorial-title">Privacy Policy</h1>
    <p class="policy-updated">Last updated &bull; December 6, 2026</p>
  </header>

  <div class="policy-content">
    <section class="policy-bubble policy-intro">
      <h2>Privacy at HF VI</h2>
      <p><strong>No account is required to browse.</strong> HF VI is an independent launcher-project catalog and documentation site. This policy explains what information this application may handle when you browse, contact us, or use community features.</p>
    </section>

    <section class="policy-bubble">
      <h2>1. Community comments</h2>
      <p>Comments and optional display names are stored in the site's SQLite database and are publicly visible. A nickname defaults to Anonymous. To help limit abuse, the server stores a keyed hash of the request address with comments and reports; the raw address is not stored in those records. A random browser cookie remembers comment likes. Please do not post personal or sensitive information.</p>
    </section>

    <section class="policy-bubble">
      <h2>2. Contact and technical information</h2>
      <p>If you use the contact form, submitted details are retained so the site administrator can review and respond. The server may also process routine request information for security, diagnostics, and rate limiting.</p>
    </section>

    <section class="policy-bubble">
      <h2>3. Browser storage</h2>
      <p>The site stores your cookie-consent choice and, when enabled, display preferences such as the selected theme. Community features use browser storage to remember comment and voting state. The administrator area uses an HTTP-only session cookie.</p>
    </section>

    <section class="policy-bubble">
      <h2>4. External services and links</h2>
      <p>Launcher logos, download destinations, and video previews may link to or load content from third parties. A YouTube player loads only after you choose to play a preview. If advertising is enabled in your browser's consent settings, the configured provider at bauval.org may receive browser requests to display ads. External sites and services have their own privacy practices.</p>
    </section>

    <section class="policy-bubble">
      <h2>5. Retention and your choices</h2>
      <p>Comments, reports, and contact messages may be retained until removed by an administrator or as required for site operations. You can clear browser-stored data using your browser's site-data controls. Cookie and advertising choices can be changed through <a href="#cookie-settings" data-open-cookie-settings>Cookie Settings</a>.</p>
    </section>

    <section class="policy-bubble">
      <h2>6. Questions or requests</h2>
      <p>For privacy questions or requests about information you have submitted, please use the <a href="/contact">HF VI contact page</a>.</p>
    </section>
  </div>
</article>
<?= view('partials/footer') ?>
