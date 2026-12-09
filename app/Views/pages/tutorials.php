<?= view('partials/header') ?>

<section class="vi-page-intro vi-guides-intro">
  <span class="vi-eyebrow">HF VI / DOCUMENTATION</span>
  <h1>Tutorials &amp; guides</h1>
  <div class="vi-guides-intro-row">
    <p>Practical, launcher-specific documentation. Follow each step manually; HF VI does not generate settings or configurations.</p>
    <span class="vi-guides-total"><strong><?= str_pad((string) count($tutorials), 2, '0', STR_PAD_LEFT) ?></strong> PUBLISHED GUIDE<?= count($tutorials) === 1 ? '' : 'S' ?></span>
  </div>
</section>

<?php if (! empty($tutorials)): ?>
  <?php $latestTutorial = $tutorials[0]; ?>
  <section class="vi-tutorial-shelf <?= count($tutorials) === 1 ? 'vi-tutorial-shelf-single' : '' ?>" aria-label="Published tutorials">
    <a class="vi-guide-feature" href="/launchers/<?= rawurlencode((string) $latestTutorial['launcher_slug']) ?>/tutorials/<?= rawurlencode((string) $latestTutorial['slug']) ?>">
      <div class="vi-guide-feature-head">
        <span class="vi-guide-feature-index">01</span>
        <span class="vi-guide-category"><?= format_bold_text($latestTutorial['category'] ?? '') ?></span>
      </div>
      <div>
        <p class="vi-guide-feature-label">LATEST GUIDE <span aria-hidden="true">/</span> <?= format_bold_text($latestTutorial['launcher_name'] ?? '') ?></p>
        <h2><?= format_bold_text($latestTutorial['title'] ?? '') ?></h2>
        <p class="vi-guide-feature-summary"><?= format_bold_text(! empty($latestTutorial['summary']) ? $latestTutorial['summary'] : 'Open this guide for the full instructions.') ?></p>
      </div>
      <span class="vi-guide-feature-link">Read this guide <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
    </a>

    <?php if (count($tutorials) > 1): ?>
      <div class="vi-guide-archive">
        <div class="vi-guide-archive-heading"><span class="vi-eyebrow">MORE DOCUMENTATION</span><span><?= str_pad((string) (count($tutorials) - 1), 2, '0', STR_PAD_LEFT) ?> GUIDES</span></div>
        <?php foreach (array_slice($tutorials, 1) as $index => $tutorial): ?>
          <a class="vi-guide-row" href="/launchers/<?= rawurlencode((string) $tutorial['launcher_slug']) ?>/tutorials/<?= rawurlencode((string) $tutorial['slug']) ?>">
            <span class="vi-guide-row-index"><?= str_pad((string) ($index + 2), 2, '0', STR_PAD_LEFT) ?></span>
            <span class="vi-guide-row-copy"><strong><?= format_bold_text($tutorial['title'] ?? '') ?></strong><small><?= format_bold_text($tutorial['category'] ?? '') ?> / <?= format_bold_text($tutorial['launcher_name'] ?? '') ?></small></span>
            <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
<?php else: ?>
  <div class="vi-empty vi-guides-empty">
    <span class="vi-eyebrow">GUIDES</span>
    <h2>Guides are being prepared</h2>
    <p>Verified launcher-specific tutorials will be published here as they become available.</p>
    <a class="vi-text-link" href="/launchers">Browse launcher projects <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
  </div>
<?php endif; ?>

<?= view('partials/footer') ?>
