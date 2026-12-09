<?= view('partials/header') ?>
<section class="vi-admin-page vi-admin-community-page">
  <div class="admin-header-strip">
    <div class="admin-title-area">
      <span class="eyebrow"><i class="fa-solid fa-comments"></i> Community moderation</span>
      <h1>Comments &amp; reports</h1>
      <p>Review reports and moderate launcher discussions in one place.</p>
    </div>
    <a href="/" class="btn"><i class="fa-solid fa-arrow-up-right-from-square"></i> View Site</a>
  </div>
  <?= view('partials/admin_nav') ?>
  <?php if (! empty($status)): ?><p class="vi-notice" role="status"><?= esc(str_replace('-', ' ', (string) $status)) ?></p><?php endif; ?>
  <div class="vi-admin-overview vi-admin-community-overview" aria-label="Community moderation overview">
    <a class="vi-admin-stat" href="#community-reports"><span><i class="fa-solid fa-flag"></i> Pending reports</span><strong><?= count($reports) ?></strong><small>Items awaiting review</small></a>
    <a class="vi-admin-stat" href="#community-comments"><span><i class="fa-solid fa-comments"></i> Recent comments</span><strong><?= count($comments) ?></strong><small>Latest 100 comments</small></a>
  </div>
  <nav class="vi-admin-jumpnav vi-admin-flat-jumpnav" aria-label="Community moderation sections">
    <a href="#community-reports">Reports</a>
    <a href="#community-comments">Comments</a>
  </nav>

  <section class="vi-admin-section" id="community-reports">
    <div class="vi-admin-section-heading">
      <div><h2>Comment reports</h2><p>Review each report and decide whether the comment should stay public.</p></div>
      <span class="vi-admin-section-count"><?= count($reports) ?> pending</span>
    </div>
    <?php if (! empty($reports)): ?>
      <div class="vi-admin-community-list">
        <?php foreach ($reports as $report): ?>
          <article class="vi-admin-card vi-admin-community-card">
            <div class="vi-admin-community-meta">
              <span class="vi-guide-category"><?= format_bold_text($report['launcher_name'] ?? '') ?></span>
              <time datetime="<?= esc($report['reported_at']) ?>"><?= esc($report['reported_at']) ?></time>
            </div>
            <p class="vi-admin-community-quote"><strong><?= format_bold_text($report['name'] ?? '') ?></strong><span><?= format_bold_text($report['comment'] ?? '') ?></span></p>
            <p class="vi-admin-report-reason"><strong>Report reason:</strong> <?= format_bold_text(! empty($report['reason']) ? $report['reason'] : 'No reason provided') ?></p>
            <div class="vi-admin-actions">
              <a class="vi-button vi-button-secondary" href="/launchers/<?= rawurlencode((string) $report['launcher_slug']) ?>#launcher-comment-<?= (int) $report['comment_id'] ?>" target="_blank" rel="noopener">View comment</a>
              <form method="post" action="/admin/reports/<?= (int) $report['report_id'] ?>/resolve">
                <?= csrf_field() ?>
                <button class="vi-button vi-button-secondary" type="submit">Mark reviewed</button>
              </form>
              <form method="post" action="/admin/launcher-comments/<?= (int) $report['comment_id'] ?>/delete" onsubmit="return confirm('Delete this reported comment and its replies?')">
                <?= csrf_field() ?>
                <input type="hidden" name="section" value="reports">
                <button class="vi-button vi-button-danger" type="submit">Delete comment</button>
              </form>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p class="vi-empty">No pending reports. New reports will appear here.</p>
    <?php endif; ?>
  </section>

  <section class="vi-admin-section" id="community-comments">
    <div class="vi-admin-section-heading">
      <div><h2>Recent community comments</h2><p>Reply as the HF VI admin or remove comments that violate community rules.</p></div>
      <span class="vi-admin-section-count"><?= count($comments) ?> shown</span>
    </div>
    <?php if (! empty($comments)): ?>
      <div class="vi-admin-community-list">
        <?php foreach ($comments as $comment): ?>
          <article class="vi-admin-card vi-admin-community-card vi-admin-comment-card">
            <div class="vi-admin-community-meta">
              <a class="vi-guide-category" href="/launchers/<?= rawurlencode((string) $comment['launcher_slug']) ?>#launcher-comment-<?= (int) $comment['id'] ?>" target="_blank" rel="noopener"><?= format_bold_text($comment['launcher_name'] ?? '') ?></a>
              <time datetime="<?= esc($comment['created_at']) ?>"><?= esc($comment['created_at']) ?></time>
            </div>
            <p class="vi-admin-community-quote"><strong><?= format_bold_text($comment['name'] ?? '') ?><?php if (! empty($comment['parent_comment_id'])): ?> <span class="vi-admin-reply-badge">Reply</span><?php endif; ?></strong><span><?= format_bold_text($comment['comment'] ?? '') ?></span></p>
            <div class="vi-admin-actions">
              <?php if (! empty($comment['canReply'])): ?>
                <details class="vi-admin-reply-details">
                  <summary>Reply as HF VI</summary>
                  <form class="vi-admin-reply-form" method="post" action="/admin/launcher-comments/<?= (int) $comment['id'] ?>/reply">
                    <?= csrf_field() ?>
                    <label>Reply<textarea name="comment" maxlength="2000" rows="3" required></textarea></label>
                    <button class="vi-button vi-button-primary" type="submit">Post reply</button>
                  </form>
                </details>
              <?php else: ?>
                <span class="vi-muted">Maximum reply depth reached.</span>
              <?php endif; ?>
              <form method="post" action="/admin/launcher-comments/<?= (int) $comment['id'] ?>/delete" onsubmit="return confirm('Delete this comment and its replies?')">
                <?= csrf_field() ?>
                <input type="hidden" name="section" value="comments">
                <button class="vi-button vi-button-danger" type="submit">Delete comment</button>
              </form>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p class="vi-empty">No community comments yet.</p>
    <?php endif; ?>
  </section>
</section>
<script src="/js/launcher-admin.js" defer></script>
<?= view('partials/footer') ?>
