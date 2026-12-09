<?php
$isAdminPage = isset($activeAdminTab)
    || (isset($pageTitle) && str_contains((string) $pageTitle, 'Admin'))
    || (isset($currentUrl) && str_starts_with((string) $currentUrl, '/admin'));
$currentActiveNav = $activeNav ?? '';
$resolvedTitle    = $pageTitle ?? 'HF VI — Launcher Projects & Guides';
$resolvedDesc     = $pageDescription ?? 'Explore launcher projects, verified releases, and documentation.';
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#0B0C11">
  <meta name="mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-title" content="HF VI">
  <meta name="csrf-token" content="<?= esc(csrf_hash()) ?>">
  <meta name="csrf-header" content="<?= esc(csrf_header()) ?>">
  <link rel="manifest" href="/manifest.webmanifest?v=3">
  <link rel="apple-touch-icon" href="/hf-vi.svg?v=3">
  <title><?= esc($resolvedTitle) ?></title>
  <meta name="description" content="<?= esc($resolvedDesc) ?>">

  <!-- Open Graph / Social Sharing -->
  <meta property="og:title" content="<?= esc($pageTitle ?? 'HF VI') ?>">
  <meta property="og:description" content="<?= esc($pageDescription ?? 'Explore launcher projects, releases, and guides.') ?>">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="HF VI">
  <meta name="twitter:card" content="summary_large_image">

  <script>
    try {
      const savedTheme = localStorage.getItem('hf_theme');
      const consent = JSON.parse(localStorage.getItem('hf_cookie_consent') || 'null');
      if (consent?.essential === true && consent.preferences === true && (savedTheme === 'light' || savedTheme === 'dark')) {
        document.documentElement.setAttribute('data-theme', savedTheme);
      }
      if (consent?.essential === true && consent.advertising === true) {
        document.documentElement.setAttribute('data-ads-allowed', 'true');
      } else {
        document.documentElement.removeAttribute('data-ads-allowed');
      }
    } catch (error) {
      console.error('[HF VI] Could not read preferences.', error);
    }
  </script>
  <!-- Typography & Icons -->
  <link rel="icon" type="image/svg+xml" href="/hf-vi.svg?v=3">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <!-- Core Stylesheet System -->
  <link rel="stylesheet" href="/css/style.css?v=20261207-info-modal-style-r3">
  <link rel="stylesheet" href="/css/home.css?v=20261028-ads-repair">
  <?php if ($isAdminPage): ?>
    <link rel="stylesheet" href="/css/admin.css?v=20261206-vice-city-colors">
  <?php endif; ?>
  <link rel="stylesheet" href="/css/responsive.css?v=20261207-mobile-menu-background-r2">
  <link rel="stylesheet" href="/css/hf-vi.css?v=86">
</head>
<body<?= $isAdminPage ? ' class="admin-theme"' : '' ?>>

  <!-- Top Navigation Bar -->
  <header class="nav anim-nav">
    <div class="container">
      <div class="nav-inner">
        <!-- Logo -->
        <a href="/" class="brand" aria-label="HF VI Home">
          <span class="brand-wordmark">HF <span class="brand-wordmark-vi">VI</span></span>
        </a>

        <div class="nav-right-cluster">
          <!-- Navigation Links -->
          <nav class="links" id="navLinks" aria-label="Main Navigation">
            <a href="/" class="<?= $currentActiveNav === 'home' ? 'active' : '' ?>">Home</a>
            <a href="/launchers" class="<?= $currentActiveNav === 'launchers' ? 'active' : '' ?>">Launchers</a>
            <a href="/about" class="js-no-modal <?= $currentActiveNav === 'about' ? 'active' : '' ?>">About</a>
            <a href="/contact" class="<?= $currentActiveNav === 'contact' ? 'active' : '' ?>">Contact</a>
            <a href="https://ko-fi.com/hfplays" class="nav-kofi-link" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-mug-hot" aria-hidden="true"></i> Ko-fi</a>
            <span class="mobile-nav-divider" aria-hidden="true"></span>
            <a href="/privacy-policy" class="js-no-modal mobile-nav-utility-link <?= $currentActiveNav === 'privacy' ? 'active' : '' ?>">Privacy Policy</a>
            <a href="#cookie-settings" class="mobile-nav-utility-link" id="openCookieSettingsNav">Cookie Settings</a>
          </nav>

        <!-- Navigation Actions (Search, Theme, Mobile Toggle) -->
        <div class="nav-actions">
          <button type="button" class="nav-search-btn js-open-search" title="Search HF VI" aria-label="Search HF VI" aria-haspopup="dialog" aria-controls="navSearchModal">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
          </button>

          <button type="button" class="theme-toggle-btn" id="themeToggleBtn" title="Toggle Light/Dark Theme" aria-label="Toggle theme">
            <i class="fa-solid fa-sun"></i>
          </button>

          <button type="button" class="nav-toggle" id="navToggleBtn" aria-label="Open Navigation Menu">
            <i class="fa-solid fa-bars"></i>
          </button>
        </div><!-- /.nav-actions -->
      </div><!-- /.nav-right-cluster -->
    </div><!-- /.nav-inner -->
  </div>
</header>

  <?php if (! $isAdminPage): ?>
    <nav class="mobile-bottom-nav" aria-label="Primary mobile navigation">
      <a href="/" class="mobile-bottom-nav-item <?= $currentActiveNav === 'home' ? 'is-active' : '' ?>" aria-current="<?= $currentActiveNav === 'home' ? 'page' : 'false' ?>">
        <i class="fa-solid fa-house" aria-hidden="true"></i><span>Home</span>
      </a>
      <a href="/launchers" class="mobile-bottom-nav-item <?= $currentActiveNav === 'launchers' ? 'is-active' : '' ?>" aria-current="<?= $currentActiveNav === 'launchers' ? 'page' : 'false' ?>">
        <i class="fa-solid fa-gamepad" aria-hidden="true"></i><span>Launchers</span>
      </a>
      <button type="button" class="mobile-bottom-nav-item <?= in_array($currentActiveNav, ['about', 'contact', 'privacy'], true) ? 'is-active' : '' ?>" data-mobile-menu-open aria-controls="mobileMenuPanel" aria-expanded="false">
        <i class="fa-solid fa-bars" aria-hidden="true"></i><span>Menu</span>
      </button>
    </nav>

    <div class="mobile-menu-backdrop" id="mobileMenuBackdrop" hidden>
      <section class="mobile-menu-panel" id="mobileMenuPanel" role="dialog" aria-modal="true" aria-labelledby="mobileMenuTitle">
        <header class="mobile-menu-heading">
          <h2 id="mobileMenuTitle">Explore HF VI</h2>
          <button type="button" class="mobile-menu-close" data-mobile-menu-close aria-label="Close menu">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
          </button>
        </header>
        <nav class="mobile-menu-links" aria-label="More pages">
          <a href="/launchers"><span>Launcher catalog</span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <a href="/about" class="js-no-modal <?= $currentActiveNav === 'about' ? 'active' : '' ?>" aria-current="<?= $currentActiveNav === 'about' ? 'page' : 'false' ?>"><span>About</span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <a href="/contact" class="<?= $currentActiveNav === 'contact' ? 'active' : '' ?>" aria-current="<?= $currentActiveNav === 'contact' ? 'page' : 'false' ?>"><span>Contact</span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <a href="https://ko-fi.com/hfplays" target="_blank" rel="noopener noreferrer"><span>Ko-fi</span><i class="fa-solid fa-mug-hot" aria-hidden="true"></i></a>
          <a href="/privacy-policy" class="js-no-modal <?= $currentActiveNav === 'privacy' ? 'active' : '' ?>" aria-current="<?= $currentActiveNav === 'privacy' ? 'page' : 'false' ?>"><span>Privacy Policy</span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <a href="#cookie-settings" data-open-cookie-settings><span>Cookie Settings</span><i class="fa-solid fa-sliders" aria-hidden="true"></i></a>
        </nav>
      </section>
    </div>
  <?php endif; ?>

  <!-- Main Content Container -->
  <main>
    <div class="container">
