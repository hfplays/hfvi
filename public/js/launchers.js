document.addEventListener('click', async (event) => {
  const reportOpen = event.target.closest('[data-report-open]');
  if (reportOpen) {
    const dialog = document.getElementById(reportOpen.dataset.reportOpen);
    if (dialog && typeof dialog.showModal === 'function') dialog.showModal();
    return;
  }

  const reportClose = event.target.closest('[data-report-close]');
  if (reportClose) {
    const dialog = reportClose.closest('[data-report-dialog]');
    if (dialog && dialog.open) dialog.close();
    return;
  }

  if (event.target.matches('[data-report-dialog]')) {
    event.target.close();
    return;
  }

  const replyToggle = event.target.closest('[data-comment-reply]');
  if (replyToggle) {
    const form = document.getElementById(replyToggle.getAttribute('aria-controls'));
    if (!form) return;
    const expanded = replyToggle.getAttribute('aria-expanded') === 'true';
    replyToggle.setAttribute('aria-expanded', String(!expanded));
    form.hidden = expanded;
    if (!expanded) form.querySelector('input[name="name"]')?.focus();
    return;
  }

  const repliesToggle = event.target.closest('[data-comment-replies]');
  if (repliesToggle) {
    const replies = document.getElementById(repliesToggle.getAttribute('aria-controls'));
    if (!replies) return;
    const expanded = repliesToggle.getAttribute('aria-expanded') === 'true';
    repliesToggle.setAttribute('aria-expanded', String(!expanded));
    replies.hidden = expanded;
    return;
  }

  const likeButton = event.target.closest('[data-comment-like]');
  if (likeButton) {
    likeButton.disabled = true;
    try {
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      const headers = { Accept: 'application/json' };
      if (csrfToken) headers['X-CSRF-TOKEN'] = csrfToken;

      const response = await fetch(`${window.location.pathname}/comments/${likeButton.dataset.commentLike}/like`, {
        method: 'POST',
        headers
      });
      if (!response.ok) throw new Error('Could not update like.');
      const result = await response.json();
      if (result.csrfToken) {
        const meta = document.querySelector('meta[name="csrf-token"]');
        if (meta) meta.setAttribute('content', result.csrfToken);
      }
      likeButton.querySelector('span').textContent = String(result.likes);
      likeButton.setAttribute('aria-pressed', String(result.liked));
    } catch (error) {
      console.error('[HF VI] Could not update comment like.', error);
    } finally {
      likeButton.disabled = false;
    }
    return;
  }

  const videoButton = event.target.closest('[data-youtube-id]');
  if (videoButton) {
    const videoId = videoButton.dataset.youtubeId;
    if (!/^[A-Za-z0-9_-]{11}$/.test(videoId || '')) return;
    const frame = document.createElement('iframe');
    frame.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(videoId)}?rel=0`;
    frame.title = 'YouTube gameplay preview';
    frame.loading = 'lazy';
    frame.allow = 'accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
    frame.allowFullscreen = true;
    videoButton.replaceChildren(frame);
  }
});
