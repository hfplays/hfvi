<?php
$commentTime = format_jakarta_comment_time($comment['created_at'] ?? null);
$replies     = $comment['replies'] ?? [];
$replyCount  = count($replies);
$slugEncoded = rawurlencode((string) $launcher['slug']);
$commentId   = (int) $comment['id'];
?>
<div class="vi-comment-thread">
  <article class="vi-comment" id="launcher-comment-<?= $commentId ?>">
    <?php if (! empty($comment['parentComment'])): ?>
      <div class="vi-comment-context">
        Replying to <a href="#launcher-comment-<?= (int) $comment['parentComment']['id'] ?>">@<?= format_bold_text($comment['parentComment']['name'] ?? '') ?></a>
        <span aria-hidden="true">·</span>
        Thread <a href="#launcher-comment-<?= (int) $comment['rootComment']['id'] ?>">@<?= format_bold_text($comment['rootComment']['name'] ?? '') ?></a>
      </div>
    <?php endif; ?>
    <header class="vi-comment-heading">
      <strong><?= format_bold_text($comment['name'] ?? '') ?></strong>
      <time datetime="<?= esc($commentTime['datetime']) ?>"><?= esc($commentTime['label']) ?> · UTC+7</time>
    </header>
    <p class="vi-comment-text"><?= format_bold_text($comment['comment'] ?? '') ?></p>
    <div class="vi-comment-actions">
      <button class="vi-inline-button" type="button" data-comment-like="<?= $commentId ?>" aria-label="Like comment">
        <i class="fa-regular fa-thumbs-up" aria-hidden="true"></i>
        <span><?= (int) ($comment['likes_count'] ?? 0) ?></span>
      </button>
      <?php if (! empty($comment['canReply'])): ?>
        <button class="vi-inline-button" type="button" data-comment-reply aria-expanded="false" aria-controls="launcher-reply-form-<?= $commentId ?>">Reply</button>
      <?php endif; ?>
      <?php if ($replyCount > 0): ?>
        <button class="vi-inline-button vi-replies-toggle" type="button" data-comment-replies aria-expanded="true" aria-controls="launcher-replies-<?= $commentId ?>">
          <i class="fa-solid fa-chevron-up" aria-hidden="true"></i>
          <span><?= $replyCount ?> <?= $replyCount === 1 ? 'reply' : 'replies' ?></span>
        </button>
      <?php endif; ?>
      <button class="vi-inline-button" type="button" data-report-open="launcher-report-dialog-<?= $commentId ?>" aria-haspopup="dialog" aria-controls="launcher-report-dialog-<?= $commentId ?>">
        <i class="fa-regular fa-flag" aria-hidden="true"></i> Report
      </button>
    </div>
    <dialog class="vi-report-dialog" id="launcher-report-dialog-<?= $commentId ?>" data-report-dialog aria-labelledby="launcher-report-title-<?= $commentId ?>">
      <div class="vi-report-dialog-panel">
        <header class="vi-report-dialog-header">
          <div><p class="vi-report-dialog-kicker">Community moderation</p><h2 id="launcher-report-title-<?= $commentId ?>">Report comment</h2></div>
          <button class="vi-report-dialog-close" type="button" data-report-close aria-label="Close report dialog">&times;</button>
        </header>
        <p class="vi-report-dialog-copy">Your report will be sent to HF VI moderators for review.</p>
        <form class="vi-reply-form" method="post" action="/launchers/<?= $slugEncoded ?>/comments/<?= $commentId ?>/report">
          <?= csrf_field() ?>
          <label for="launcher-report-reason-<?= $commentId ?>">Reason (optional)<input id="launcher-report-reason-<?= $commentId ?>" type="text" name="reason" maxlength="250"></label>
          <div class="vi-report-dialog-actions">
            <button class="vi-button vi-button-secondary" type="button" data-report-close>Cancel</button>
            <button class="vi-button vi-button-primary" type="submit">Send report</button>
          </div>
        </form>
      </div>
    </dialog>
    <?php if (! empty($comment['canReply'])): ?>
      <form class="vi-reply-form vi-reply-compose" id="launcher-reply-form-<?= $commentId ?>" method="post" action="/launchers/<?= $slugEncoded ?>/comments" hidden>
        <?= csrf_field() ?>
        <input type="hidden" name="parent_comment_id" value="<?= $commentId ?>">
        <div class="vi-comment-form-context">
          Replying to <strong>@<?= format_bold_text($comment['name'] ?? '') ?></strong>
          <span aria-hidden="true">·</span>
          Thread <strong>@<?= format_bold_text($comment['rootComment']['name'] ?? '') ?></strong>
        </div>
        <label for="launcher-reply-name-<?= $commentId ?>">Display name<input id="launcher-reply-name-<?= $commentId ?>" type="text" name="name" maxlength="60" autocomplete="nickname" placeholder="Your name"></label>
        <label for="launcher-reply-text-<?= $commentId ?>">Your reply<textarea id="launcher-reply-text-<?= $commentId ?>" name="comment" maxlength="2000" rows="4" placeholder="Write a reply..." required></textarea></label>
        <label class="vi-honeypot" aria-hidden="true">Leave this field empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
        <button class="vi-button vi-button-reply" type="submit"><i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Reply</button>
      </form>
    <?php endif; ?>
  </article>
  <?php if ($replyCount > 0): ?>
    <div class="vi-comment-replies" id="launcher-replies-<?= $commentId ?>">
      <?php foreach ($replies as $reply): ?>
        <?= view('partials/launcher_comment', ['comment' => $reply, 'launcher' => $launcher, 'depth' => ($depth ?? 0) + 1]) ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
