<?= view('partials/header') ?>
<section class="vi-page-intro vi-home-intro">
  <span class="vi-home-mark" aria-hidden="true">VI</span>
  <div class="vi-home-copy">
    <span class="vi-eyebrow">HF VI / LAUNCHER OPTIMIZATION</span>
    <h1>Launcher <span>projects</span>, optimized.</h1>
    <p>Discover optimized launcher builds, performance improvements, release information, and practical setup guides.</p>
    <div class="vi-actions">
      <a class="vi-button vi-button-primary" href="/launchers">Browse Launchers <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
      <?php if (! empty($gameDownloadUrl)): ?>
        <a class="vi-button vi-button-secondary" href="<?= esc($gameDownloadUrl) ?>" target="_blank" rel="noopener noreferrer nofollow"><i class="fa-solid fa-download" aria-hidden="true"></i> Game File</a>
      <?php endif; ?>
    </div>
    <div class="vi-home-caption">Showing <?= count($launchers) ?> recently updated <?= count($launchers) === 1 ? 'project' : 'projects' ?></div>
  </div>
</section>

<?= view('partials/page_side_ad', ['adSide' => 'left']) ?>
<?= view('partials/page_side_ad', ['adSide' => 'right']) ?>

<section class="vi-section vi-home-projects">
  <div class="vi-section-heading">
    <div><span class="vi-eyebrow">PROJECTS</span><h2>Recently updated</h2></div>
    <a class="vi-text-link" href="/launchers">View all projects <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
  </div>
  <?php if (! empty($launchers)): ?>
    <div class="vi-card-grid vi-home-directory">
      <?php foreach ($launchers as $index => $launcher): ?>
        <a class="vi-launcher-card vi-home-project-card" href="/launchers/<?= rawurlencode((string) $launcher['slug']) ?>">
          <div class="vi-launcher-card-top">
            <?php if (! empty($launcher['logo_url'])): ?>
              <img src="<?= esc($launcher['logo_url']) ?>" alt="" class="vi-launcher-logo" loading="lazy">
            <?php else: ?>
              <span class="vi-launcher-logo vi-launcher-monogram" aria-hidden="true"><?= esc(strtoupper(mb_substr((string) $launcher['name'], 0, 2))) ?></span>
            <?php endif; ?>
            <span class="vi-status vi-status--<?= esc($launcher['badge_color'] ?: 'orange') ?>"><?= format_bold_text($launcher['status'] ?? '') ?></span>
          </div>
          <p class="vi-card-index">PROJECT / <?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></p>
          <h3><?= format_bold_text($launcher['name'] ?? '') ?></h3>
          <p><?= format_bold_text(! empty($launcher['short_description']) ? $launcher['short_description'] : 'Project information is being prepared.') ?></p>
          <div class="vi-card-meta"><span>Version <?= esc($launcher['version'] ?: 'not published') ?></span><span>Details <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span></div>
        </a>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p class="vi-empty">Launcher projects will appear here when published.</p>
  <?php endif; ?>
</section>

<section class="vi-section vi-home-updates" id="recent-releases">
  <div class="vi-section-heading">
    <div><span class="vi-eyebrow">RELEASE LOG</span><h2>Recent releases</h2></div>
  </div>
  <?php if (! empty($releases)): ?>
    <ul class="vi-simple-list vi-editorial-list">
      <?php foreach ($releases as $index => $release): ?>
        <li>
          <a href="/launchers/<?= rawurlencode((string) $release['launcher_slug']) ?>#release-<?= (int) $release['id'] ?>">
            <span class="vi-list-index"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
            <span class="vi-list-main"><strong><?= format_bold_text($release['launcher_name'] ?? '') ?></strong><small>Version <?= format_bold_text($release['version'] ?? '') ?></small></span>
            <time><?= esc($release['release_date'] ?: 'Date not listed') ?></time>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <p class="vi-empty">No verified releases have been published yet.</p>
  <?php endif; ?>
</section>

<?= view('partials/footer') ?>
