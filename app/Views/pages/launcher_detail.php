<?= view('partials/header') ?>
<?php
$slugEncoded  = rawurlencode((string) $launcher['slug']);
$featureLines = array_values(array_filter(preg_split('/\r?\n/', (string) ($launcher['features'] ?? '')) ?: [], static fn (string $line): bool => $line !== ''));
$reqLines     = array_values(array_filter(preg_split('/\r?\n/', (string) ($launcher['requirements'] ?? '')) ?: [], static fn (string $line): bool => $line !== ''));
$summaryText  = ! empty($launcher['description'])
    ? $launcher['description']
    : (! empty($launcher['short_description']) ? $launcher['short_description'] : 'Project information is being prepared.');
?>

<nav class="vi-breadcrumbs vi-detail-breadcrumbs" aria-label="Breadcrumb">
  <a href="/launchers">Launchers</a><span aria-hidden="true">/</span><span aria-current="page"><?= format_bold_text($launcher['name'] ?? '') ?></span>
</nav>

<section class="vi-detail-hero">
  <div class="vi-detail-main">
    <div class="vi-detail-brand">
      <?php if (! empty($launcher['logo_url'])): ?>
        <img src="<?= esc($launcher['logo_url']) ?>" alt="<?= esc($launcher['name']) ?> logo" class="vi-detail-logo">
      <?php else: ?>
        <span class="vi-detail-logo vi-launcher-monogram" aria-hidden="true"><?= esc(strtoupper(mb_substr((string) $launcher['name'], 0, 2))) ?></span>
      <?php endif; ?>
      <div>
        <span class="vi-eyebrow">PROJECT DETAILS</span>
        <h1><?= format_bold_text($launcher['name'] ?? '') ?></h1>
        <span class="vi-status vi-status--<?= esc($launcher['badge_color'] ?: 'orange') ?>"><?= format_bold_text($launcher['status'] ?? '') ?></span>
      </div>
    </div>
    <p class="vi-detail-summary"><?= format_bold_text($summaryText) ?></p>
    <div class="vi-actions vi-detail-actions">
      <a class="vi-button vi-button-primary" href="#releases">Releases and guides <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
      <a class="vi-button vi-button-secondary" href="#releases">Release history</a>
    </div>
  </div>

  <aside class="vi-detail-aside" aria-label="Project facts">
    <span class="vi-eyebrow">PROJECT INFO</span>
    <dl class="vi-detail-facts">
      <div><dt>CURRENT VERSION</dt><dd><?= format_bold_text(! empty($launcher['version']) ? $launcher['version'] : 'Not published') ?></dd></div>
      <div><dt>PROJECT STATUS</dt><dd><?= format_bold_text($launcher['status'] ?? '') ?></dd></div>
      <div><dt>RELEASE RECORDS</dt><dd><?= count($releases) ?></dd></div>
    </dl>
    <p>Downloads are linked only when a verified URL is available.</p>
  </aside>
</section>

<nav class="vi-section-nav" aria-label="Project sections">
  <a href="#overview">Overview</a>
  <a href="#releases">Releases &amp; guides</a>
  <a href="#videos">Videos</a>
  <a href="#comments">Community</a>
</nav>

<section class="vi-info-grid" id="overview">
  <article class="vi-panel vi-detail-panel">
    <span class="vi-eyebrow">PROJECT NOTES</span>
    <h2>Features</h2>
    <?php if (trim((string) ($launcher['features'] ?? '')) !== ''): ?>
      <ul class="vi-bullet-list"><?php foreach ($featureLines as $item): ?><li><?= format_bold_text($item) ?></li><?php endforeach; ?></ul>
    <?php else: ?>
      <p class="vi-muted">Feature information has not been published yet.</p>
    <?php endif; ?>
  </article>
  <article class="vi-panel vi-detail-panel">
    <span class="vi-eyebrow">COMPATIBILITY</span>
    <h2>System requirements</h2>
    <?php if (trim((string) ($launcher['requirements'] ?? '')) !== ''): ?>
      <ul class="vi-bullet-list"><?php foreach ($reqLines as $item): ?><li><?= format_bold_text($item) ?></li><?php endforeach; ?></ul>
    <?php else: ?>
      <p class="vi-muted">System requirements have not been verified or published yet.</p>
    <?php endif; ?>
  </article>
</section>

<section class="vi-section vi-detail-section" id="releases">
  <div class="vi-section-heading">
    <div><span class="vi-eyebrow">VERSIONS / FILES</span><h2>Releases and downloads</h2></div>
    <span class="vi-section-count"><?= str_pad((string) count($releases), 2, '0', STR_PAD_LEFT) ?> RELEASES</span>
  </div>
  <?php if (! empty($releases)): ?>
    <div class="vi-release-list">
      <?php foreach ($releases as $index => $release): ?>
        <article class="vi-release-card" id="release-<?= (int) $release['id'] ?>">
          <div class="vi-release-heading">
            <div><span class="vi-release-index">RELEASE / <?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span><h3>Version <?= format_bold_text($release['version'] ?? '') ?></h3></div>
            <time><?= esc($release['release_date'] ?: 'Release date not listed') ?></time>
          </div>
          <?php if (! empty($release['changelog'])): ?>
            <details class="vi-release-changelog">
              <summary>View changelog <i class="fa-solid fa-chevron-down" aria-hidden="true"></i></summary>
              <div class="vi-prewrap vi-release-notes"><?= format_bold_text($release['changelog']) ?></div>
            </details>
          <?php endif; ?>
          <?php if (! empty($release['assets'])): ?>
            <?php foreach ($release['assets'] as $asset): ?>
              <div class="vi-download-row">
                <span><strong><?= format_bold_text($asset['file_name'] ?? '') ?></strong><small><?= format_bold_text(! empty($asset['file_size']) ? $asset['file_size'] : 'File size not listed') ?></small></span>
                <?php if (! empty($asset['download_url'])): ?><a class="vi-button vi-button-primary" href="<?= esc($asset['download_url']) ?>" target="_blank" rel="nofollow noopener noreferrer">Download</a><?php else: ?><span class="vi-unavailable">Download unavailable</span><?php endif; ?>
                <?php if (! empty($asset['mirror_url'])): ?><a class="vi-text-link" href="<?= esc($asset['mirror_url']) ?>" target="_blank" rel="nofollow noopener noreferrer">Mirror</a><?php endif; ?>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="vi-unavailable">No downloadable files are available for this release.</p>
          <?php endif; ?>
          <section class="vi-release-guides" aria-label="Guides for version <?= esc($release['version']) ?>">
            <div class="vi-release-guides-heading"><span class="vi-eyebrow">VERSION GUIDE</span><span>Version <?= format_bold_text($release['version'] ?? '') ?></span></div>
            <?php if (! empty($release['tutorials'])): ?>
              <ul class="vi-release-guide-list">
                <?php foreach ($release['tutorials'] as $tutorial): ?>
                  <li>
                    <a href="/launchers/<?= $slugEncoded ?>/releases/<?= (int) $release['id'] ?>/tutorials/<?= rawurlencode((string) $tutorial['slug']) ?>">
                      <span class="vi-release-guide-copy"><span><?= format_bold_text($tutorial['category'] ?? '') ?></span><strong><?= format_bold_text($tutorial['title'] ?? '') ?></strong><?php if (! empty($tutorial['summary'])): ?><small><?= format_bold_text($tutorial['summary']) ?></small><?php endif; ?></span>
                      <span class="vi-text-link">Open guide <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                    </a>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php else: ?>
              <p class="vi-unavailable">No guide has been published for this release.</p>
            <?php endif; ?>
          </section>
        </article>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p class="vi-empty">No verified releases or download links are available yet.</p>
  <?php endif; ?>
</section>

<section class="vi-section vi-detail-section" id="videos">
  <div class="vi-section-heading"><div><span class="vi-eyebrow">GAMEPLAY PREVIEWS</span><h2>Videos</h2></div></div>
  <?php if (! empty($videos)): ?>
    <div class="vi-video-grid">
      <?php foreach ($videos as $video): ?>
        <button type="button" class="vi-video" data-youtube-id="<?= esc($video['youtubeId']) ?>" aria-label="Play YouTube video">
          <img src="https://i.ytimg.com/vi/<?= esc($video['youtubeId']) ?>/hqdefault.jpg" alt="" loading="lazy">
          <span class="vi-play" aria-hidden="true"><i class="fa-solid fa-play"></i></span>
        </button>
      <?php endforeach; ?>
    </div>
  <?php else: ?><p class="vi-empty">No gameplay videos have been added yet.</p><?php endif; ?>
</section>

<section class="vi-section vi-community vi-detail-section" id="comments">
  <div class="vi-section-heading">
    <div><span class="vi-eyebrow">COMMUNITY</span><h2>Comments <span class="vi-count"><?= (int) $commentsCount ?></span></h2></div>
    <div class="vi-sort"><a class="<?= $sort === 'newest' ? 'is-active' : '' ?>" href="?sort=newest#comments">Newest</a><a class="<?= $sort === 'liked' ? 'is-active' : '' ?>" href="?sort=liked#comments">Most liked</a></div>
  </div>
  <?php if ($commentStatus === 'saved'): ?><p class="vi-notice">Your comment was posted.</p><?php endif; ?>
  <?php if ($commentStatus === 'invalid'): ?><p class="vi-notice vi-notice-error">Please check your nickname and comment, then try again.</p><?php endif; ?>
  <?php if ($commentStatus === 'reserved'): ?><p class="vi-notice vi-notice-error">HF VI is reserved for official admin replies. Choose another display name for public comments.</p><?php endif; ?>
  <?php if ($commentStatus === 'limited'): ?><p class="vi-notice vi-notice-error">You have reached the comment/report limit. Please try again later.</p><?php endif; ?>
  <?php if ($commentStatus === 'spam'): ?><p class="vi-notice vi-notice-error">That submission could not be accepted.</p><?php endif; ?>
  <?php if ($commentStatus === 'reported'): ?><p class="vi-notice">Thank you. The report was sent to moderators.</p><?php endif; ?>
  <form class="vi-comment-form" method="post" action="/launchers/<?= $slugEncoded ?>/comments">
    <?= csrf_field() ?>
    <label>Nickname <span class="vi-muted">(optional; defaults to Anonymous)</span><input type="text" name="name" maxlength="60" autocomplete="nickname"></label>
    <label>Comment<textarea name="comment" maxlength="2000" rows="4" required></textarea></label>
    <label class="vi-honeypot" aria-hidden="true">Leave this field empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
    <button class="vi-button vi-button-primary" type="submit">Post comment</button>
  </form>
  <div class="vi-comments-list">
    <?php if (! empty($comments)): ?>
      <?php foreach ($comments as $comment): ?>
        <?= view('partials/launcher_comment', ['comment' => $comment, 'launcher' => $launcher, 'depth' => 0]) ?>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="vi-empty">Start the conversation. Please keep comments respectful and on topic.</p>
    <?php endif; ?>
  </div>
</section>

<script src="/js/launchers.js" defer></script>
<?= view('partials/footer') ?>
