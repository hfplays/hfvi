<?= view('partials/header') ?>
<?php
$slugEncoded        = rawurlencode((string) $launcher['slug']);
$hasTitledSection   = false;
foreach ($sections as $sec) {
    if (! empty($sec['title'])) {
        $hasTitledSection = true;
        break;
    }
}
$hasTableOfContents = count($sections) > 1 && $hasTitledSection;
?>

<nav class="vi-breadcrumbs vi-doc-breadcrumbs" aria-label="Breadcrumb">
  <a href="/launchers">Launchers</a><span aria-hidden="true">/</span>
  <a href="/launchers/<?= $slugEncoded ?>"><?= format_bold_text($launcher['name'] ?? '') ?></a><span aria-hidden="true">/</span>
  <a href="/launchers/<?= $slugEncoded ?>#release-<?= (int) $releaseId ?>">Version <?= format_bold_text($tutorial['release_version'] ?? '') ?></a><span aria-hidden="true">/</span>
  <span aria-current="page"><?= format_bold_text($tutorial['title'] ?? '') ?></span>
</nav>

<article class="vi-doc">
  <header class="vi-doc-header">
    <div class="vi-doc-kicker"><span class="vi-guide-category"><?= format_bold_text($tutorial['category'] ?? '') ?></span><span><?= format_bold_text($launcher['name'] ?? '') ?> / VERSION <?= format_bold_text($tutorial['release_version'] ?? '') ?></span></div>
    <h1><?= format_bold_text($tutorial['title'] ?? '') ?></h1>
    <?php if (! empty($tutorial['summary'])): ?><p><?= format_bold_text($tutorial['summary']) ?></p><?php endif; ?>
    <a class="vi-doc-backlink" href="/launchers/<?= $slugEncoded ?>#release-<?= (int) $releaseId ?>"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to version <?= esc($tutorial['release_version']) ?></a>
  </header>

  <div class="vi-doc-layout <?= $hasTableOfContents ? '' : 'vi-doc-layout-no-toc' ?>">
    <?php if ($hasTableOfContents): ?>
      <nav class="vi-toc" aria-label="Table of contents">
        <span class="vi-eyebrow">IN THIS GUIDE</span>
        <details class="vi-toc-disclosure" open>
          <summary class="vi-toc-summary">
            <span class="vi-toc-summary-label">IN THIS GUIDE</span>
            <span class="vi-toc-current" data-toc-current>Choose a section</span>
            <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
          </summary>
          <ol><?php foreach ($sections as $section): if (! empty($section['title'])): ?><li><a href="#<?= esc($section['id']) ?>"><?= format_bold_text($section['title']) ?></a></li><?php endif; endforeach; ?></ol>
        </details>
      </nav>
    <?php endif; ?>

    <div class="vi-doc-content">
      <?php foreach ($sections as $index => $section): ?>
        <section class="vi-doc-section" <?= ! empty($section['title']) ? 'id="' . esc($section['id']) . '"' : '' ?>>
          <?php if (! empty($section['title'])): ?><h2><span class="vi-doc-step-number" aria-hidden="true"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span><span><?= format_bold_text($section['title']) ?></span></h2><?php endif; ?>
          <?php foreach ($section['blocks'] as $block): ?>
            <?php if ($block['type'] === 'code'): ?>
              <div class="vi-code-block">
                <button class="vi-code-copy" type="button" data-copy-code aria-label="Copy code" title="Copy code">
                  <i class="fa-regular fa-copy" aria-hidden="true"></i>
                </button>
                <pre class="vi-code"><code><?= esc($block['text']) ?></code></pre>
                <span class="vi-sr-only" data-copy-status aria-live="polite"></span>
              </div>
            <?php elseif ($block['type'] === 'image'): ?>
              <figure class="vi-doc-image"><img src="<?= esc($block['text']) ?>" alt="<?= esc($block['alt'] ?? '') ?>" loading="lazy"><?php if (! empty($block['alt'])): ?><figcaption><?= esc($block['alt']) ?></figcaption><?php endif; ?></figure>
            <?php elseif (trim((string) $block['text']) !== ''): ?>
              <p class="vi-prewrap"><?= format_bold_text($block['text']) ?></p>
            <?php endif; ?>
          <?php endforeach; ?>
        </section>
      <?php endforeach; ?>
    </div>
  </div>

  <footer class="vi-doc-footer">
    <span>End of guide</span>
    <a class="vi-text-link" href="/launchers/<?= $slugEncoded ?>#release-<?= (int) $releaseId ?>">Return to version <?= esc($tutorial['release_version']) ?> <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
  </footer>
</article>

<?= view('partials/footer') ?>
