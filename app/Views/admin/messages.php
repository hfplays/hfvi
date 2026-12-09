<?= view('partials/header') ?>

<div class="admin-header-strip">
  <div class="admin-title-area">
    <span class="eyebrow"><i class="fa-solid fa-inbox"></i> Communication Center</span>
    <h1>Contact Submissions</h1>
    <p>Inquiries, metadata corrections, and feedback submitted through the public contact form.</p>
  </div>
  <a href="/admin" class="btn">
    <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
  </a>
</div>

<!-- Admin Subnavigation (Desktop Tabs & Mobile Dropdown) -->
<?= view('partials/admin_nav') ?>

<!-- Messages List -->
<div class="admin-table-card">
  <div class="table-responsive-wrapper">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Date</th>
          <th>Sender</th>
          <th>Subject &amp; Message</th>
          <th>Status</th>
          <th style="text-align: right;">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (! empty($messages)): ?>
          <?php foreach ($messages as $m): ?>
            <tr class="<?= ! empty($m['is_read']) ? 'message-read' : 'message-unread' ?>">
              <td style="white-space: nowrap; font-size: 0.8rem; color: var(--muted);">
                <?= ! empty($m['created_at']) ? esc(explode(' ', (string) $m['created_at'])[0]) : 'N/A' ?>
              </td>
              <td>
                <div><strong><?= format_bold_text($m['name'] ?? '') ?></strong></div>
                <div style="font-size: 0.78rem; color: var(--accent);">
                  <a href="mailto:<?= esc($m['email']) ?>"><?= esc($m['email']) ?></a>
                </div>
              </td>
              <td style="max-width: 480px;">
                <div style="font-weight: 700; color: var(--text-bright); margin-bottom: 4px;">
                  <?= format_bold_text($m['subject'] ?? '') ?>
                </div>
                <div style="font-size: 0.85rem; color: var(--text); line-height: 1.5; white-space: pre-line;">
                  <?= format_bold_text($m['message'] ?? '') ?>
                </div>
              </td>
              <td>
                <?php if (! empty($m['is_read'])): ?>
                  <span class="admin-badge-status message-status-read">
                    Read
                  </span>
                <?php else: ?>
                  <span class="admin-badge-status message-status-unread">
                    New Unread
                  </span>
                <?php endif; ?>
              </td>
              <td>
                <div class="admin-actions-cell">
                  <!-- Toggle Read/Unread Form -->
                  <form action="/admin/messages/<?= (int) $m['id'] ?>/toggle-read" method="POST" style="display: inline;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn-admin-action" title="<?= ! empty($m['is_read']) ? 'Mark as Unread' : 'Mark as Read' ?>">
                      <i class="fa-solid <?= ! empty($m['is_read']) ? 'fa-envelope' : 'fa-envelope-open' ?>"></i>
                    </button>
                  </form>

                  <!-- Delete Message Form -->
                  <form action="/admin/messages/<?= (int) $m['id'] ?>/delete" method="POST" style="display: inline;" data-confirm-message="Delete message from <?= esc($m['name']) ?>?" onsubmit="return confirm(this.dataset.confirmMessage);">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn-admin-action delete" title="Delete Message">
                      <i class="fa-solid fa-trash"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" style="text-align: center; padding: 2.5rem; color: var(--muted);">
              No contact submissions in the database yet.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= view('partials/footer') ?>
