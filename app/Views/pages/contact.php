<?= view('partials/header') ?>

<div class="search-heading">
  <span class="eyebrow">Direct Communications</span>
  <h1>Contact HF VI</h1>
  <p class="copy">
    Have a correction regarding a launcher project or its documentation? Reach out using the form below.
  </p>
</div>

<!-- Contact Layout -->
<div class="contact-layout">
  <!-- Contact Information Panel -->
  <div class="glass-card card-left">
    <h3>Editorial Desk</h3>
    <p class="desc">
      HF VI is an independent launcher project catalog. Contact us with questions, corrections, or documentation feedback.
    </p>

    <div class="info-list">
      <a href="mailto:<?= esc($adminEmail) ?>" class="info-item">
        <i class="fa-solid fa-envelope icon-email"></i>
        <div>
          <div style="font-size: 0.75rem; color: var(--muted); text-transform: uppercase;">Official Contact Email</div>
          <strong><?= esc($adminEmail) ?></strong>
        </div>
      </a>
    </div>

    <div class="social-section">
      <div class="divider"></div>
      <h4>Community &amp; External Presence</h4>
      <div class="social-links">
        <a href="https://youtube.com/@hfplays" target="_blank" rel="noopener noreferrer" title="YouTube Channel"><i class="fa-brands fa-youtube"></i></a>
        <a href="https://ko-fi.com/hfplays" target="_blank" rel="noopener noreferrer" title="Ko-fi" aria-label="Support HF Plays on Ko-fi"><i class="fa-solid fa-mug-hot" aria-hidden="true"></i></a>
      </div>
    </div>
  </div>

  <!-- Contact Form -->
  <div class="glass-card card-right">
    <h3>Send a Message</h3>
    <p class="desc">
      No account or registration required. Messages are saved in the site database for administrators to review.
    </p>

    <?php if (! empty($success)): ?>
      <div style="padding: 1rem 1.25rem; background: rgba(16, 185, 129, 0.15); border: 1px solid #10b981; border-radius: 8px; color: #10b981; font-size: 0.9rem; margin-bottom: 1.25rem;">
        <i class="fa-solid fa-circle-check"></i> <strong>Thank you!</strong> Your message has been received and saved. We will review it shortly.
      </div>
    <?php endif; ?>

    <?php if (! empty($error)): ?>
      <div style="padding: 1rem 1.25rem; background: rgba(244, 63, 94, 0.15); border: 1px solid var(--danger); border-radius: 8px; color: var(--danger); font-size: 0.9rem; margin-bottom: 1.25rem;">
        <i class="fa-solid fa-triangle-exclamation"></i> <?= esc($error) ?>
      </div>
    <?php endif; ?>

    <form action="/contact" method="POST" class="contact-form">
      <?= csrf_field() ?>
      <!-- Anti-spam honeypot (hidden from real users) -->
      <div style="display: none;" aria-hidden="true">
        <label for="honeypotField">Do not fill this:</label>
        <input type="text" name="honeypot" id="honeypotField" tabindex="-1" autocomplete="off">
      </div>

      <div class="form-group">
        <label for="contactName" style="display: block; font-size: 0.78rem; font-weight: 700; color: var(--muted); margin-bottom: 5px; text-transform: uppercase;">Your Name</label>
        <input type="text" id="contactName" name="name" class="form-input" placeholder="e.g. Alex Morgan" value="<?= esc($formData['name'] ?? '') ?>" required>
      </div>

      <div class="form-group">
        <label for="contactEmail" style="display: block; font-size: 0.78rem; font-weight: 700; color: var(--muted); margin-bottom: 5px; text-transform: uppercase;">Your Email Address</label>
        <input type="email" id="contactEmail" name="email" class="form-input" placeholder="e.g. alex@example.com" value="<?= esc($formData['email'] ?? '') ?>" required>
      </div>

      <div class="form-group">
        <label for="contactSubject" style="display: block; font-size: 0.78rem; font-weight: 700; color: var(--muted); margin-bottom: 5px; text-transform: uppercase;">Subject</label>
        <input type="text" id="contactSubject" name="subject" class="form-input" placeholder="e.g. ReVIctory release information correction" value="<?= esc($formData['subject'] ?? '') ?>" required>
      </div>

      <div class="form-group">
        <label for="contactMessage" style="display: block; font-size: 0.78rem; font-weight: 700; color: var(--muted); margin-bottom: 5px; text-transform: uppercase;">Message</label>
        <textarea id="contactMessage" name="message" class="form-textarea" placeholder="Include the launcher name, version, or guide and explain your correction..." required rows="5"><?= esc($formData['message'] ?? '') ?></textarea>
      </div>

      <button type="submit" class="btn-submit">
        <i class="fa-solid fa-paper-plane"></i> Send Message
      </button>
    </form>
  </div>
</div>

<?= view('partials/footer') ?>
