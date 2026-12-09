<?= view('partials/header') ?>
<article class="editorial-page">
  <header class="search-heading">
    <span class="eyebrow">HF VI / ABOUT</span>
    <h1>About HF VI</h1>
  </header>

  <div class="about-feature-grid">
    <article class="about-feature-card">
      <span class="about-feature-icon" aria-hidden="true"><i class="fa-solid fa-rocket"></i></span>
      <h2>A Better Way to Launch</h2>
      <p>HF VI builds custom launchers and practical setup improvements tailored to a growing range of supported projects.</p>
    </article>
    <article class="about-feature-card">
      <span class="about-feature-icon" aria-hidden="true"><i class="fa-solid fa-gauge-high"></i></span>
      <h2>Optimized Launcher</h2>
      <p>Each project can get tailored performance improvements, simpler setup, and usability updates shaped around its needs.</p>
    </article>
    <article class="about-feature-card">
      <span class="about-feature-icon" aria-hidden="true"><i class="fa-solid fa-book-open"></i></span>
      <h2>Getting Started</h2>
      <p>Guides help you set up and use supported projects, explore launcher features, and troubleshoot common issues.</p>
    </article>
  </div>

  <div class="editorial-content">
    <section class="editorial-intro">
      <h2>Built for the Community</h2>
      <p>HF VI is an independent community platform focused on making projects easier to set up and use. Our launcher, optimization, and documentation work is designed to support a growing range of projects.</p>
    </section>

    <section>
      <h2>Our Mission</h2>
      <p>Our goal is to make each supported project more accessible with practical, project-specific optimizations and reliable setup guidance.</p>
    </section>

    <section class="about-technology">
      <h2>Technology Behind HF VI</h2>
      <p>This website is built with a lightweight, dependable web stack:</p>
      <ul class="about-tech-list" aria-label="Website technologies">
        <li>PHP 8.2+</li>
        <li>CodeIgniter 4</li>
        <li>SQLite</li>
        <li>Redis</li>
        <li>JavaScript</li>
        <li>HTML &amp; CSS</li>
      </ul>
    </section>

    <section class="editorial-wide">
      <h2>Independent Project</h2>
      <p>HF VI is not affiliated with, endorsed by, or sponsored by Rockstar Games or any other publisher, developer, or project owner. All trademarks and product names belong to their respective owners.</p>
      <p>HF VI does not include or distribute game files. For games that require them, users must provide their own legally obtained files.</p>
    </section>
  </div>

  <section class="editorial-cta">
    <i class="fa-solid fa-comments editorial-cta-icon" aria-hidden="true"></i>
    <div>
      <h2>Help Improve HF VI</h2>
      <p>Found an issue or have a suggestion? Your feedback helps us improve HF VI and bring useful launcher tools to more projects.</p>
    </div>
    <a class="vi-button editorial-cta-button" href="/contact">
      <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
      Contact Us
    </a>
  </section>
</article>
<?= view('partials/footer') ?>
