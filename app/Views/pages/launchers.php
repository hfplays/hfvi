<?= view('partials/header') ?>

<section class="vi-page-intro vi-catalog-intro">
  <span class="vi-eyebrow">HF VI / PROJECT INDEX</span>
  <div class="vi-catalog-intro-row">
    <div>
      <h1>Launcher projects</h1>
      <p>Published project details, release history, and available downloads.</p>
    </div>
    <div class="vi-catalog-count" aria-label="<?= count($launchers) ?> published <?= count($launchers) === 1 ? 'project' : 'projects' ?>">
      <strong><?= str_pad((string) count($launchers), 2, '0', STR_PAD_LEFT) ?></strong>
      <span><?= count($launchers) === 1 ? 'PROJECT' : 'PROJECTS' ?><br>LISTED</span>
    </div>
  </div>
</section>

<?php if (! empty($launchers)): ?>
  <section class="vi-catalog-grid" aria-label="Published launcher projects">
    <?php foreach ($launchers as $index => $launcher): ?>
      <a class="vi-launcher-card vi-catalog-card" href="/launchers/<?= rawurlencode((string) $launcher['slug']) ?>">
        <div class="vi-catalog-card-head">
          <span class="vi-card-index">ENTRY / <?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <span class="vi-status vi-status--<?= esc($launcher['badge_color'] ?: 'orange') ?>"><?= format_bold_text($launcher['status'] ?? '') ?></span>
        </div>
        <div class="vi-catalog-project">
          <?php if (! empty($launcher['logo_url'])): ?>
            <img src="<?= esc($launcher['logo_url']) ?>" alt="" class="vi-launcher-logo" loading="lazy">
          <?php else: ?>
            <span class="vi-launcher-logo vi-launcher-monogram" aria-hidden="true"><?= esc(strtoupper(mb_substr((string) $launcher['name'], 0, 2))) ?></span>
          <?php endif; ?>
          <div><h2><?= format_bold_text($launcher['name'] ?? '') ?></h2><span class="vi-catalog-slug"><?= esc($launcher['slug']) ?></span></div>
        </div>
        <p class="vi-catalog-description"><?= format_bold_text(! empty($launcher['short_description']) ? $launcher['short_description'] : 'Project information is being prepared.') ?></p>
        <dl class="vi-catalog-facts">
          <div><dt>VERSION</dt><dd><?= format_bold_text(! empty($launcher['version']) ? $launcher['version'] : 'Not published') ?></dd></div>
          <div><dt>RELEASES</dt><dd><?= (int) ($launcher['release_count'] ?? 0) ?></dd></div>
          <div><dt>UPDATED</dt><dd><?= esc($launcher['latest_release_date'] ?: mb_substr((string) ($launcher['updated_at'] ?? ''), 0, 10) ?: 'Not listed') ?></dd></div>
        </dl>
        <span class="vi-catalog-link">Open project <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
      </a>
    <?php endforeach; ?>
  </section>
<?php else: ?>
  <div class="vi-empty vi-catalog-empty">
    <span class="vi-eyebrow">CATALOG</span>
    <h2>No public projects yet</h2>
    <p>Launcher projects will appear here after their information has been reviewed and published.</p>
  </div>
<?php endif; ?>

<?= view('partials/footer') ?>
