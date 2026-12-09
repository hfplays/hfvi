<?= view('partials/header') ?>

<div class="admin-header-strip">
  <div class="admin-title-area">
    <span class="eyebrow"><i class="fa-solid fa-house" aria-hidden="true"></i> Homepage</span>
    <h1>Homepage CTA</h1>
    <p>Set the destination for the Game downloads button on the homepage.</p>
  </div>
</div>

<?= view('partials/admin_nav') ?>

<?php if (! empty($saved)): ?>
  <p class="ads-settings-notice" role="status">Homepage link saved.</p>
<?php endif; ?>

<form action="/admin/home-settings" method="POST" class="admin-table-card ads-settings-form">
  <?= csrf_field() ?>
  <section class="ads-settings-section" aria-labelledby="homepageDownloadHeading">
    <div class="ads-settings-heading">
      <div>
        <h2 id="homepageDownloadHeading">Game download destination</h2>
        <p>Enter the direct HTTPS URL for the game download.</p>
      </div>
    </div>

    <label class="admin-field">
      <span>Direct download URL</span>
      <input type="url" name="gameDownloadUrl" maxlength="2048" value="<?= esc($gameDownloadUrl ?? '') ?>" placeholder="https://example.com/game-download">
    </label>
    <p class="vi-muted">Leave this blank to hide the Game downloads button on the homepage.</p>
  </section>

  <div class="ads-settings-actions">
    <button type="submit" class="btn primary">
      <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Save Homepage Link
    </button>
  </div>
</form>

<?= view('partials/footer') ?>
