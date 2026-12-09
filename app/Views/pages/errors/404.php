<?= view('partials/header') ?>

<div class="not-available-container">
  <div class="not-available-card">
    <div class="not-available-icon">
      <i class="fa-solid fa-ghost"></i>
    </div>
    <h1>404 — Page Not Found</h1>
    <p>
      The launcher, guide, or page you were looking for is not available in the HF VI catalog. It may have been moved, renamed, or unpublished.
    </p>

    <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
      <a href="/" class="btn primary">
        <i class="fa-solid fa-house"></i> Return Home
      </a>
      <a href="/launchers" class="btn">
        <i class="fa-solid fa-gamepad"></i> Browse Launchers
      </a>
    </div>
  </div>
</div>

<?= view('partials/footer') ?>
