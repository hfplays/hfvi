<?= view('partials/header') ?>
<section class="vi-admin-page">
  <?php
  $publishedLauncherCount = count(array_filter($launchers, static fn (array $l): bool => ! empty($l['published'])));
  $releaseGuideCount      = count(array_filter($tutorials, static fn (array $t): bool => ! empty($t['release_id'])));
  $badgeColorOptions      = [
      ['value' => 'orange', 'label' => 'Orange'],
      ['value' => 'turquoise', 'label' => 'Turquoise'],
      ['value' => 'pink', 'label' => 'Pink'],
      ['value' => 'coral', 'label' => 'Coral'],
      ['value' => 'blue', 'label' => 'Blue'],
      ['value' => 'green', 'label' => 'Green'],
      ['value' => 'purple', 'label' => 'Purple'],
      ['value' => 'gray', 'label' => 'Gray'],
  ];
  $validBadgeValues = array_column($badgeColorOptions, 'value');
  ?>
  <div class="admin-header-strip">
    <div class="admin-title-area">
      <span class="eyebrow"><i class="fa-solid fa-rocket"></i> Launcher Center</span>
      <h1>Launcher management</h1>
      <p>Only publish details, release data, and files you have verified. A blank download URL remains unavailable on the public site.</p>
    </div>
    <a href="/" class="btn"><i class="fa-solid fa-arrow-up-right-from-square"></i> View Site</a>
  </div>
  <?= view('partials/admin_nav') ?>
  <?php if (! empty($status)): ?><p class="vi-notice"><?= esc(str_replace('-', ' ', (string) $status)) ?></p><?php endif; ?>
  <div class="vi-admin-overview" aria-label="Launcher content overview">
    <a class="vi-admin-stat" href="#launcher-projects"><span><i class="fa-solid fa-rocket"></i> Projects</span><strong><?= count($launchers) ?></strong><small><?= $publishedLauncherCount ?> published · <?= count($launchers) - $publishedLauncherCount ?> drafts</small></a>
    <a class="vi-admin-stat" href="#launcher-projects"><span><i class="fa-solid fa-box-open"></i> Releases</span><strong><?= count($releases) ?></strong><small>Grouped by project</small></a>
    <a class="vi-admin-stat" href="#launcher-projects"><span><i class="fa-solid fa-book-open"></i> Release guides</span><strong><?= $releaseGuideCount ?></strong><small>Grouped by release</small></a>
    <a class="vi-admin-stat" href="#launcher-projects"><span><i class="fa-brands fa-youtube"></i> Videos</span><strong><?= count($videos) ?></strong><small>Grouped by project</small></a>
  </div>
  <nav class="vi-admin-jumpnav vi-admin-flat-jumpnav" aria-label="Launcher management sections">
    <a href="#launcher-projects">Project workspace</a>
  </nav>

  <section class="vi-admin-section" id="launcher-projects">
    <div class="vi-admin-section-heading"><div><h2>Launcher projects</h2><p>Manage project profiles, visibility, and verified details.</p></div><span class="vi-admin-section-count"><?= count($launchers) ?> total</span></div>
    <details class="vi-admin-accordion vi-admin-create-accordion" id="add-launcher">
      <summary class="vi-admin-accordion-summary">
        <span class="vi-admin-accordion-icon"><i class="fa-solid fa-plus" aria-hidden="true"></i></span>
        <span class="vi-admin-accordion-copy"><strong>Add launcher project</strong><small>Create a new project profile for the catalog</small></span>
        <span class="vi-admin-summary-action">Add project <i class="fa-solid fa-chevron-down" aria-hidden="true"></i></span>
      </summary>
      <form class="vi-admin-card vi-admin-create-form" method="post" action="/admin/launchers/save">
        <?= csrf_field() ?>
        <div class="vi-admin-form-heading"><div><h3>New launcher details</h3><p>Start with the project name and publish only information you have verified.</p></div></div>
        <div class="vi-admin-create-grid">
          <label>Name<input name="name" maxlength="120" required></label>
          <label>Slug<input name="slug" maxlength="120" placeholder="generated from name"></label>
          <label class="vi-admin-field-wide">Logo URL (HTTPS or site-relative)<input name="logo_url" maxlength="2048"></label>
          <label>Current version<input name="version" maxlength="80" placeholder="Leave blank until verified"></label>
          <label>Status<input name="status" maxlength="80" value="Information pending"></label>
          <label class="vi-admin-field-wide">Short description<textarea name="short_description" maxlength="500" rows="2"></textarea></label>
          <label class="vi-admin-field-wide">Description<textarea name="description" rows="4"></textarea></label>
          <label>Features (one item per line)<textarea name="features" rows="4"></textarea></label>
          <label>System requirements (one item per line)<textarea name="requirements" rows="4"></textarea></label>
          <label>Status badge color<select name="badge_color"><?php foreach ($badgeColorOptions as $color): ?><option value="<?= esc($color['value']) ?>" <?= $color['value'] === 'orange' ? 'selected' : '' ?>><?= esc($color['label']) ?></option><?php endforeach; ?></select></label>
          <label>Visibility<select name="published"><option value="0">Hidden draft</option><option value="1">Published</option></select></label>
        </div>
        <button class="vi-button vi-button-primary" type="submit">Add project</button>
      </form>
    </details>
    <div class="vi-admin-toolbar">
      <label class="vi-admin-search"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><span class="vi-sr-only">Search launcher projects</span><input type="search" data-launcher-search placeholder="Search by name, slug, version, or status"></label>
      <span class="vi-admin-result-count"><strong data-launcher-visible-count><?= count($launchers) ?></strong> of <?= count($launchers) ?> projects</span>
    </div>
    <h3 class="vi-admin-subheading">Existing projects</h3>
    <div class="vi-admin-grid vi-admin-launcher-grid">
      <?php
      foreach ($launchers as $launcher):
          $launcherId              = (int) $launcher['id'];
          $projectReleases         = array_values(array_filter($releases, static fn (array $r): bool => (int) $r['launcher_id'] === $launcherId));
          $projectVideos           = array_values(array_filter($videos, static fn (array $v): bool => (int) $v['launcher_id'] === $launcherId));
          $projectGuides           = array_values(array_filter($tutorials, static fn (array $t): bool => (int) $t['launcher_id'] === $launcherId));
          $projectGuideCount       = count($projectGuides);
          $projectUnassignedGuides = array_values(array_filter($projectGuides, static fn (array $t): bool => empty($t['release_id'])));
          $projectBadgeColor       = in_array($launcher['badge_color'] ?? '', $validBadgeValues, true)
              ? (string) $launcher['badge_color']
              : 'orange';
          $searchText = strtolower(implode(' ', [
              (string) $launcher['name'],
              (string) $launcher['slug'],
              (string) ($launcher['version'] ?? ''),
              (string) ($launcher['status'] ?? ''),
              ! empty($launcher['published']) ? 'published' : 'draft',
          ]));
          ?>
        <article class="vi-admin-entry" data-launcher-entry data-search-text="<?= esc($searchText) ?>">
          <details class="vi-admin-accordion">
            <summary class="vi-admin-accordion-summary vi-admin-project-summary">
              <span class="vi-admin-accordion-icon"><i class="fa-solid fa-rocket" aria-hidden="true"></i></span>
              <span class="vi-admin-accordion-copy"><strong><?= format_bold_text($launcher['name'] ?? '') ?></strong><small><?= esc($launcher['slug']) ?> · <?= count($projectReleases) ?> releases · <?= $projectGuideCount ?> guides · <?= count($projectVideos) ?> videos</small></span>
              <span class="vi-admin-status-chip <?= ! empty($launcher['published']) ? 'is-published' : 'is-draft' ?>"><?= ! empty($launcher['published']) ? 'Published' : 'Draft' ?></span>
              <span class="vi-admin-summary-action">Edit <i class="fa-solid fa-chevron-down" aria-hidden="true"></i></span>
            </summary>
            <form class="vi-admin-card vi-admin-edit-form" method="post" action="/admin/launchers/save">
              <?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= $launcherId ?>">
              <h3>Edit <?= format_bold_text($launcher['name'] ?? '') ?></h3>
              <div class="vi-admin-create-grid">
                <label>Name<input name="name" maxlength="120" value="<?= esc($launcher['name']) ?>" required></label>
                <label>Slug<input name="slug" maxlength="120" value="<?= esc($launcher['slug']) ?>" required></label>
                <label class="vi-admin-field-wide">Logo URL (HTTPS or site-relative)<input name="logo_url" maxlength="2048" value="<?= esc($launcher['logo_url'] ?? '') ?>"></label>
                <label class="vi-admin-field-wide">Short description<textarea name="short_description" maxlength="500" rows="2"><?= esc($launcher['short_description'] ?? '') ?></textarea></label>
                <label class="vi-admin-field-wide">Description<textarea name="description" rows="4"><?= esc($launcher['description'] ?? '') ?></textarea></label>
                <label>Current version<input name="version" maxlength="80" value="<?= esc($launcher['version'] ?? '') ?>" placeholder="Leave blank until verified"></label>
                <label>Status<input name="status" maxlength="80" value="<?= esc($launcher['status'] ?? '') ?>"></label>
                <label>Features (one item per line)<textarea name="features" rows="4"><?= esc($launcher['features'] ?? '') ?></textarea></label>
                <label>System requirements (one item per line)<textarea name="requirements" rows="4"><?= esc($launcher['requirements'] ?? '') ?></textarea></label>
                <label>Status badge color<select name="badge_color"><?php foreach ($badgeColorOptions as $color): ?><option value="<?= esc($color['value']) ?>" <?= $color['value'] === $projectBadgeColor ? 'selected' : '' ?>><?= esc($color['label']) ?></option><?php endforeach; ?></select></label>
                <label>Visibility<select name="published"><option value="1" <?= ! empty($launcher['published']) ? 'selected' : '' ?>>Published</option><option value="0" <?= ! empty($launcher['published']) ? '' : 'selected' ?>>Hidden</option></select></label>
              </div>
              <div class="vi-admin-actions"><button class="vi-button vi-button-primary" type="submit">Save project</button><button class="vi-button vi-button-danger" type="submit" form="delete-launcher-<?= $launcherId ?>">Delete</button></div>
            </form>
            <?= view('admin/partials/launcher_project_resources', [
                'launcher'                => $launcher,
                'launchers'               => $launchers,
                'releases'                => $releases,
                'projectReleases'         => $projectReleases,
                'projectVideos'           => $projectVideos,
                'projectUnassignedGuides' => $projectUnassignedGuides,
            ]) ?>
          </details>
          <form id="delete-launcher-<?= $launcherId ?>" method="post" action="/admin/launchers/<?= $launcherId ?>/delete" onsubmit="return confirm('Delete this launcher and its associated releases, guides, videos, and comments?')">
            <?= csrf_field() ?>
          </form>
        </article>
      <?php endforeach; ?>
    </div>
    <?php if (empty($launchers)): ?><p class="vi-empty">No launcher projects yet. Use “Add launcher project” to create the first one.</p><?php endif; ?>
    <p class="vi-empty vi-admin-filter-empty" data-launcher-empty hidden>No projects match your search.</p>
  </section>

  <?php if (isset($reports, $comments)): ?>
  <section class="vi-admin-section" id="community-reports"><h2>Comment reports</h2>
    <?php if (! empty($reports)): ?><div class="vi-admin-list vi-reports"><?php foreach ($reports as $report): ?><article class="vi-admin-card"><span class="vi-guide-category"><?= format_bold_text($report['launcher_name'] ?? '') ?> · <?= esc($report['reported_at']) ?></span><p><strong><?= format_bold_text($report['name'] ?? '') ?></strong> — <?= format_bold_text($report['comment'] ?? '') ?></p><p class="vi-muted">Report: <?= format_bold_text(! empty($report['reason']) ? $report['reason'] : 'No reason provided') ?></p><div class="vi-admin-actions"><form method="post" action="/admin/reports/<?= (int) $report['report_id'] ?>/resolve"><?= csrf_field() ?><button class="vi-button vi-button-secondary" type="submit">Mark reviewed</button></form><form method="post" action="/admin/launcher-comments/<?= (int) $report['comment_id'] ?>/delete" onsubmit="return confirm('Delete this reported comment and its replies?')"><?= csrf_field() ?><button class="vi-button vi-button-danger" type="submit">Delete comment</button></form></div></article><?php endforeach; ?></div><?php else: ?><p class="vi-empty">No pending reports.</p><?php endif; ?>
  </section>
  <section class="vi-admin-section" id="community-comments"><h2>Recent community comments</h2>
    <?php if (! empty($comments)): ?><div class="vi-admin-list vi-reports"><?php foreach ($comments as $comment): ?><article class="vi-admin-card vi-admin-comment-card"><span class="vi-guide-category"><a href="/launchers/<?= rawurlencode((string) $comment['launcher_slug']) ?>#launcher-comment-<?= (int) $comment['id'] ?>" target="_blank" rel="noopener"><?= format_bold_text($comment['launcher_name'] ?? '') ?></a> · <?= esc($comment['created_at']) ?></span><p><strong><?= format_bold_text($comment['name'] ?? '') ?></strong> — <?= format_bold_text($comment['comment'] ?? '') ?></p><div class="vi-admin-actions">
      <?php if (! empty($comment['canReply'])): ?><details class="vi-admin-reply-details"><summary>Reply as HF VI</summary><form class="vi-admin-reply-form" method="post" action="/admin/launcher-comments/<?= (int) $comment['id'] ?>/reply"><?= csrf_field() ?><label>Reply as HF VI<textarea name="comment" maxlength="2000" rows="3" required></textarea></label><button class="vi-button vi-button-primary" type="submit">Post reply</button></form></details><?php else: ?><span class="vi-muted">Maximum reply depth reached.</span><?php endif; ?>
      <form method="post" action="/admin/launcher-comments/<?= (int) $comment['id'] ?>/delete" onsubmit="return confirm('Delete this comment and its replies?')"><?= csrf_field() ?><button class="vi-button vi-button-danger" type="submit">Delete comment</button></form>
    </div></article><?php endforeach; ?></div><?php else: ?><p class="vi-empty">No community comments yet.</p><?php endif; ?>
  </section>
  <?php endif; ?>
</section>
<script src="/js/launcher-admin.js" defer></script>
<?= view('partials/footer') ?>
