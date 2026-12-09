<div class="vi-admin-project-resources">
  <section class="vi-admin-project-group vi-admin-project-releases">
    <div class="vi-admin-project-group-heading">
      <div><h3>Releases and guides</h3><p>Versions, download files, and documentation for this project.</p></div>
      <span class="vi-admin-section-count"><?= count($projectReleases) ?> releases</span>
    </div>
    <p class="vi-admin-guidance"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Use verified HTTPS links only. Leave download URLs blank when they are not available.</p>
    <?php if (! empty($projectReleases)): ?>
      <div class="vi-admin-record-list">
        <?php foreach ($projectReleases as $release):
            $releaseId    = (int) $release['id'];
            $assets       = ! empty($release['assets']) ? $release['assets'] : [[]];
            $relTutorials = $release['tutorials'] ?? [];
            ?>
          <details class="vi-admin-accordion vi-admin-record">
            <summary class="vi-admin-accordion-summary">
              <span class="vi-admin-accordion-icon"><i class="fa-solid fa-box-open" aria-hidden="true"></i></span>
              <span class="vi-admin-accordion-copy"><strong>Version <?= esc($release['version']) ?></strong><small><?= esc(! empty($release['release_date']) ? $release['release_date'] : 'Release date not set') ?> · <?= count($release['assets'] ?? []) ?> files · <?= count($relTutorials) ?> guides</small></span>
              <span class="vi-admin-summary-action">Edit <i class="fa-solid fa-chevron-down" aria-hidden="true"></i></span>
            </summary>
            <form class="vi-admin-card vi-admin-edit-form vi-admin-wide" method="post" action="/admin/releases/save">
              <?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= $releaseId ?>">
              <h4>Edit version <?= esc($release['version']) ?></h4>
              <div class="vi-admin-fields">
                <label>Project<select name="launcher_id" required><?php foreach ($launchers as $option): ?><option value="<?= (int) $option['id'] ?>" <?= (int) $option['id'] === (int) $release['launcher_id'] ? 'selected' : '' ?>><?= esc($option['name']) ?></option><?php endforeach; ?></select></label>
                <label>Version<input name="version" maxlength="80" value="<?= esc($release['version']) ?>" required></label>
                <label>Release date<input type="date" name="release_date" value="<?= esc($release['release_date'] ?? '') ?>"></label>
              </div>
              <label>Changelog<textarea name="changelog" rows="3"><?= esc($release['changelog'] ?? '') ?></textarea></label>
              <div class="vi-assets-list" data-assets-list>
                <?php foreach ($assets as $asset): ?>
                  <div class="vi-asset-fields">
                    <label>File name<input name="asset_file_name[]" maxlength="255" value="<?= esc($asset['file_name'] ?? '') ?>"></label>
                    <label>File size<input name="asset_file_size[]" maxlength="80" value="<?= esc($asset['file_size'] ?? '') ?>"></label>
                    <label>Download URL (HTTPS)<input type="url" name="asset_download_url[]" value="<?= esc($asset['download_url'] ?? '') ?>"></label>
                    <label>Mirror URL (HTTPS)<input type="url" name="asset_mirror_url[]" value="<?= esc($asset['mirror_url'] ?? '') ?>"></label>
                  </div>
                <?php endforeach; ?>
              </div>
              <button class="vi-button vi-button-secondary" type="button" data-add-asset>Add another file</button>
              <div class="vi-admin-actions">
                <button class="vi-button vi-button-primary" type="submit">Save release</button>
                <button class="vi-button vi-button-danger" type="submit" formaction="/admin/releases/<?= $releaseId ?>/delete" formmethod="post" onclick="return confirm('Delete this release, its files, and its guides?')">Delete</button>
              </div>
            </form>
            <section class="vi-admin-release-guides">
              <div class="vi-admin-section-heading">
                <div><h4>Guides for version <?= esc($release['version']) ?></h4><p>Documentation attached to this release.</p></div>
                <span class="vi-admin-section-count"><?= count($relTutorials) ?> total</span>
              </div>
              <?php if (! empty($relTutorials)): ?>
                <div class="vi-admin-record-list">
                  <?php foreach ($relTutorials as $tutorial):
                      $tutorialId = (int) $tutorial['id'];
                      ?>
                    <details class="vi-admin-accordion vi-admin-record">
                      <summary class="vi-admin-accordion-summary">
                        <span class="vi-admin-accordion-icon"><i class="fa-solid fa-book-open" aria-hidden="true"></i></span>
                        <span class="vi-admin-accordion-copy"><strong><?= format_bold_text($tutorial['title'] ?? '') ?></strong><small><?= format_bold_text($tutorial['category'] ?? '') ?></small></span>
                        <span class="vi-admin-status-chip <?= ! empty($tutorial['published']) ? 'is-published' : 'is-draft' ?>"><?= ! empty($tutorial['published']) ? 'Published' : 'Draft' ?></span>
                        <span class="vi-admin-summary-action">Edit <i class="fa-solid fa-chevron-down" aria-hidden="true"></i></span>
                      </summary>
                      <form class="vi-admin-card vi-admin-edit-form vi-admin-wide" method="post" action="/admin/tutorials/save">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= $tutorialId ?>">
                        <div class="vi-admin-fields">
                          <label>Release<select name="release_id" required><?php foreach ($releases as $option): ?><option value="<?= (int) $option['id'] ?>" <?= (int) $option['id'] === (int) ($tutorial['release_id'] ?? 0) ? 'selected' : '' ?>><?= esc($option['launcher_name']) ?> · Version <?= esc($option['version']) ?></option><?php endforeach; ?></select></label>
                          <label>Category<input name="category" maxlength="80" value="<?= esc($tutorial['category'] ?? '') ?>"></label>
                        </div>
                        <div class="vi-admin-fields">
                          <label>Title<input name="title" maxlength="160" value="<?= esc($tutorial['title'] ?? '') ?>" required></label>
                          <label>Slug<input name="slug" maxlength="120" value="<?= esc($tutorial['slug'] ?? '') ?>" required></label>
                        </div>
                        <label>Summary<textarea name="summary" maxlength="500" rows="2"><?= esc($tutorial['summary'] ?? '') ?></textarea></label>
                        <label>Content (use # headings, ``` fenced code blocks, and ![alt](https://...) images)<textarea name="content" rows="8" required><?= esc($tutorial['content'] ?? '') ?></textarea></label>
                        <label>Visibility<select name="published"><option value="1" <?= ! empty($tutorial['published']) ? 'selected' : '' ?>>Published</option><option value="0" <?= ! empty($tutorial['published']) ? '' : 'selected' ?>>Draft</option></select></label>
                        <div class="vi-admin-actions">
                          <button class="vi-button vi-button-primary" type="submit">Save guide</button>
                          <button class="vi-button vi-button-danger" type="submit" formaction="/admin/tutorials/<?= $tutorialId ?>/delete" formmethod="post" onclick="return confirm('Delete this guide?')">Delete</button>
                        </div>
                      </form>
                    </details>
                  <?php endforeach; ?>
                </div>
              <?php else: ?>
                <p class="vi-empty">No guides are attached to this release yet.</p>
              <?php endif; ?>
              <details class="vi-admin-accordion vi-admin-create-accordion vi-admin-wide">
                <summary class="vi-admin-accordion-summary">
                  <span class="vi-admin-accordion-icon"><i class="fa-solid fa-plus" aria-hidden="true"></i></span>
                  <span class="vi-admin-accordion-copy"><strong>Add guide for version <?= esc($release['version']) ?></strong><small>Write instructions that apply to this release</small></span>
                  <span class="vi-admin-summary-action">New guide <i class="fa-solid fa-chevron-down" aria-hidden="true"></i></span>
                </summary>
                <form class="vi-admin-card vi-admin-create-form" method="post" action="/admin/tutorials/save">
                  <?= csrf_field() ?>
                  <input type="hidden" name="release_id" value="<?= $releaseId ?>">
                  <div class="vi-admin-fields">
                    <label>Category<input name="category" maxlength="80" value="Installation"></label>
                    <label>Title<input name="title" maxlength="160" required></label>
                    <label>Slug<input name="slug" maxlength="120" placeholder="generated from title"></label>
                  </div>
                  <label>Summary<textarea name="summary" maxlength="500" rows="2"></textarea></label>
                  <label>Content (use # headings, ``` fenced code blocks, and ![alt](https://...) images)<textarea name="content" rows="8" required></textarea></label>
                  <label>Visibility<select name="published"><option value="0">Draft</option><option value="1">Published</option></select></label>
                  <button class="vi-button vi-button-primary" type="submit">Add guide</button>
                </form>
              </details>
            </section>
          </details>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p class="vi-empty">No releases yet. Add a verified version to start adding guides and files.</p>
    <?php endif; ?>
    <details class="vi-admin-accordion vi-admin-create-accordion vi-admin-wide">
      <summary class="vi-admin-accordion-summary">
        <span class="vi-admin-accordion-icon"><i class="fa-solid fa-plus" aria-hidden="true"></i></span>
        <span class="vi-admin-accordion-copy"><strong>Add release</strong><small>Create a version and attach one or more files</small></span>
        <span class="vi-admin-summary-action">New release <i class="fa-solid fa-chevron-down" aria-hidden="true"></i></span>
      </summary>
      <form class="vi-admin-card vi-admin-create-form" method="post" action="/admin/releases/save">
        <?= csrf_field() ?>
        <input type="hidden" name="launcher_id" value="<?= (int) $launcher['id'] ?>">
        <h4>New release details</h4>
        <div class="vi-admin-fields">
          <label>Version<input name="version" maxlength="80" required></label>
          <label>Release date<input type="date" name="release_date"></label>
        </div>
        <label>Changelog<textarea name="changelog" rows="3"></textarea></label>
        <div class="vi-assets-list" data-assets-list>
          <div class="vi-asset-fields">
            <label>File name<input name="asset_file_name[]" maxlength="255"></label>
            <label>File size<input name="asset_file_size[]" maxlength="80"></label>
            <label>Download URL (HTTPS)<input type="url" name="asset_download_url[]"></label>
            <label>Mirror URL (HTTPS)<input type="url" name="asset_mirror_url[]"></label>
          </div>
        </div>
        <button class="vi-button vi-button-secondary" type="button" data-add-asset>Add another file</button>
        <button class="vi-button vi-button-primary" type="submit">Add release</button>
      </form>
    </details>
    <?php if (! empty($projectUnassignedGuides)): ?>
      <div class="vi-admin-unassigned-guides">
        <div class="vi-admin-project-group-heading">
          <div><h4>Guides awaiting a release</h4><p>Attach existing guides to a version in this project.</p></div>
          <span class="vi-admin-section-count"><?= count($projectUnassignedGuides) ?> unassigned</span>
        </div>
        <?php if (! empty($releases)): ?>
          <?php foreach ($projectUnassignedGuides as $tutorial): ?>
            <form class="vi-admin-unassigned-guide" method="post" action="/admin/tutorials/save">
              <?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= (int) $tutorial['id'] ?>">
              <input type="hidden" name="title" value="<?= esc($tutorial['title']) ?>">
              <input type="hidden" name="slug" value="<?= esc($tutorial['slug']) ?>">
              <input type="hidden" name="category" value="<?= esc($tutorial['category']) ?>">
              <input type="hidden" name="summary" value="<?= esc($tutorial['summary'] ?? '') ?>">
              <input type="hidden" name="content" value="<?= esc($tutorial['content']) ?>">
              <input type="hidden" name="published" value="<?= ! empty($tutorial['published']) ? '1' : '0' ?>">
              <strong><?= format_bold_text($tutorial['title'] ?? '') ?></strong>
              <label>Assign to release<select name="release_id" required><?php foreach ($releases as $option): ?><option value="<?= (int) $option['id'] ?>"><?= esc($option['launcher_name']) ?> · Version <?= esc($option['version']) ?></option><?php endforeach; ?></select></label>
              <button class="vi-button vi-button-secondary" type="submit">Assign guide</button>
            </form>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="vi-empty">Add a release before assigning these guides.</p>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </section>

  <section class="vi-admin-project-group vi-admin-project-videos">
    <div class="vi-admin-project-group-heading">
      <div><h3>YouTube videos</h3><p>Gameplay previews linked to this project.</p></div>
      <span class="vi-admin-section-count"><?= count($projectVideos) ?> videos</span>
    </div>
    <?php if (! empty($projectVideos)): ?>
      <div class="vi-admin-record-list">
        <?php foreach ($projectVideos as $video):
            $videoId = (int) $video['id'];
            ?>
          <details class="vi-admin-accordion vi-admin-record">
            <summary class="vi-admin-accordion-summary">
              <span class="vi-admin-accordion-icon"><i class="fa-brands fa-youtube" aria-hidden="true"></i></span>
              <span class="vi-admin-accordion-copy"><strong><?= format_bold_text($launcher['name'] ?? '') ?> gameplay preview</strong><small><?= esc($video['youtube_url']) ?></small></span>
              <span class="vi-admin-summary-action">Edit <i class="fa-solid fa-chevron-down" aria-hidden="true"></i></span>
            </summary>
            <form class="vi-admin-card vi-admin-edit-form vi-admin-wide" method="post" action="/admin/videos/<?= $videoId ?>/save">
              <?= csrf_field() ?>
              <div class="vi-admin-fields">
                <label>Project<select name="launcher_id"><?php foreach ($launchers as $option): ?><option value="<?= (int) $option['id'] ?>" <?= (int) $option['id'] === (int) $video['launcher_id'] ? 'selected' : '' ?>><?= esc($option['name']) ?></option><?php endforeach; ?></select></label>
                <label>YouTube URL<input type="url" name="youtube_url" value="<?= esc($video['youtube_url']) ?>" required></label>
              </div>
              <div class="vi-admin-actions">
                <button class="vi-button vi-button-primary" type="submit">Save video</button>
                <button class="vi-button vi-button-danger" type="submit" formaction="/admin/videos/<?= $videoId ?>/delete" formmethod="post" onclick="return confirm('Remove this video?')">Remove</button>
              </div>
            </form>
          </details>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p class="vi-empty">No gameplay videos have been added to this project.</p>
    <?php endif; ?>
    <details class="vi-admin-accordion vi-admin-create-accordion vi-admin-wide">
      <summary class="vi-admin-accordion-summary">
        <span class="vi-admin-accordion-icon"><i class="fa-solid fa-plus" aria-hidden="true"></i></span>
        <span class="vi-admin-accordion-copy"><strong>Add gameplay video</strong><small>Add a responsive YouTube preview to this project</small></span>
        <span class="vi-admin-summary-action">New video <i class="fa-solid fa-chevron-down" aria-hidden="true"></i></span>
      </summary>
      <form class="vi-admin-card vi-admin-create-form" method="post" action="/admin/videos/save">
        <?= csrf_field() ?>
        <input type="hidden" name="launcher_id" value="<?= (int) $launcher['id'] ?>">
        <label>YouTube URL<input type="url" name="youtube_url" placeholder="YouTube or Shorts URL" required></label>
        <button class="vi-button vi-button-primary" type="submit">Add video</button>
      </form>
    </details>
  </section>
</div>
