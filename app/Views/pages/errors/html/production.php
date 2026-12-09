<?php
$pageTitle       = 'Error — HF VI';
$pageDescription = 'An unexpected server error occurred while processing your request.';
$activeNav       = '';
echo view('partials/header');
?>
<div class="not-available-container">
  <div class="not-available-card">
    <div class="not-available-icon">
      <i class="fa-solid fa-triangle-exclamation"></i>
    </div>
    <h1>Something Went Wrong</h1>
    <p>We hit an unexpected issue while handling that request. Please try again in a moment.</p>
    <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
      <a href="/" class="btn primary"><i class="fa-solid fa-house"></i> Return Home</a>
      <a href="/launchers" class="btn"><i class="fa-solid fa-gamepad"></i> Browse Launchers</a>
    </div>
  </div>
</div>
<?= view('partials/footer') ?>
