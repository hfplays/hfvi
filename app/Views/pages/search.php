<?= view('partials/header') ?>
<section class="vi-page-intro">
  <span class="vi-eyebrow">SEARCH HF VI</span>
  <h1>Find launchers and release guides</h1>
  <form class="vi-search-page-form" action="/search" method="get">
    <label for="siteSearchQuery">Search projects and guides</label>
    <div>
      <input id="siteSearchQuery" type="search" name="q" value="<?= esc($query) ?>" maxlength="100" minlength="2" placeholder="Search HF VI..." required>
      <button type="submit" class="vi-button">Search</button>
    </div>
  </form>
</section>

<?php if (mb_strlen((string) $query) < 2): ?>
  <p class="vi-empty">Enter at least 2 characters to search.</p>
<?php elseif (empty($launchers) && empty($tutorials)): ?>
  <p class="vi-empty">No projects or guides matched "<?= esc($query) ?>".</p>
<?php else: ?>
  <?php if (! empty($launchers)): ?>
    <section class="vi-section">
      <h2>Launchers</h2>
      <div class="vi-card-grid">
        <?php foreach ($launchers as $launcher): ?>
          <a class="vi-launcher-card" href="/launchers/<?= rawurlencode((string) $launcher['slug']) ?>">
            <div class="vi-launcher-card-top">
              <span class="vi-launcher-logo vi-launcher-monogram" aria-hidden="true"><?= esc(strtoupper(mb_substr((string) $launcher['name'], 0, 2))) ?></span>
              <span class="vi-status">Launcher</span>
            </div>
            <h3><?= format_bold_text($launcher['name'] ?? '') ?></h3>
            <p><?= format_bold_text(! empty($launcher['short_description']) ? $launcher['short_description'] : 'Project information is being prepared.') ?></p>
          </a>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
  <?php if (! empty($tutorials)): ?>
    <section class="vi-section">
      <h2>Release guides</h2>
      <div class="vi-card-grid">
        <?php foreach ($tutorials as $tutorial): ?>
          <a class="vi-launcher-card" href="/launchers/<?= rawurlencode((string) $tutorial['launcher_slug']) ?>/releases/<?= (int) $tutorial['release_id'] ?>/tutorials/<?= rawurlencode((string) $tutorial['slug']) ?>">
            <div class="vi-launcher-card-top">
              <span class="vi-launcher-logo vi-launcher-monogram" aria-hidden="true"><?= esc(strtoupper(mb_substr((string) $tutorial['launcher_name'], 0, 2))) ?></span>
              <span class="vi-status"><?= format_bold_text($tutorial['launcher_name'] ?? '') ?> · v<?= format_bold_text($tutorial['release_version'] ?? '') ?></span>
            </div>
            <h3><?= format_bold_text($tutorial['title'] ?? '') ?></h3>
            <p><?= format_bold_text(! empty($tutorial['summary']) ? $tutorial['summary'] : 'Open this guide for details.') ?></p>
          </a>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
<?php endif; ?>
<?= view('partials/footer') ?>
