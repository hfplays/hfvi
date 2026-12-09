<?= view('partials/header') ?>

<div class="admin-header-strip">
  <div class="admin-title-area">
    <span class="eyebrow"><i class="fa-solid fa-rectangle-ad"></i> Monetization</span>
    <h1>Ad Settings</h1>
    <p>Enable 300 × 250 advertising placements by screen size. Ads load only after advertising consent.</p>
  </div>
</div>

<!-- Admin Subnavigation (Desktop Tabs & Mobile Dropdown) -->
<?= view('partials/admin_nav') ?>

<?php if (! empty($saved)): ?>
  <p class="ads-settings-notice" role="status">Ad settings saved.</p>
<?php endif; ?>

<form action="/admin/ads" method="POST" class="admin-table-card ads-settings-form">
  <?= csrf_field() ?>
  <section class="ads-settings-section" aria-labelledby="desktopAdsHeading">
    <div class="ads-settings-heading">
      <div>
        <h2 id="desktopAdsHeading">Desktop Ads</h2>
        <p>Configure each side independently on wide screens.</p>
      </div>
    </div>

    <div class="ads-settings-fields">
      <?php
      $desktopSides = [
          [
              'side'    => 'left',
              'label'   => 'Left side',
              'enabled' => ! empty($adSettings['desktopLeftEnabled']),
              'count'   => (int) ($adSettings['desktopLeftCount'] ?? 3),
          ],
          [
              'side'    => 'right',
              'label'   => 'Right side',
              'enabled' => ! empty($adSettings['desktopRightEnabled']),
              'count'   => (int) ($adSettings['desktopRightCount'] ?? 3),
          ],
      ];
      foreach ($desktopSides as $sideCfg):
          $fieldPrefix = $sideCfg['side'] === 'left' ? 'Left' : 'Right';
          ?>
        <div class="admin-field ads-desktop-side-settings">
          <div class="ads-desktop-side-heading">
            <span><?= esc($sideCfg['label']) ?></span>
            <label class="ads-toggle">
              <input type="checkbox" name="desktop<?= $fieldPrefix ?>Enabled" <?= $sideCfg['enabled'] ? 'checked' : '' ?>>
              <span class="ads-toggle-track" aria-hidden="true"></span>
              <span class="ads-toggle-label">
                <span class="ads-toggle-on">Enabled</span>
                <span class="ads-toggle-off">Disabled</span>
              </span>
            </label>
          </div>
          <label class="admin-field ads-desktop-count-field">
            <span>Ads on this side (max 3)</span>
            <select name="desktop<?= $fieldPrefix ?>Count" class="admin-status-filter">
              <?php for ($count = 1; $count <= 3; $count += 1): ?>
                <option value="<?= $count ?>" <?= $sideCfg['count'] === $count ? 'selected' : '' ?>><?= $count ?></option>
              <?php endfor; ?>
            </select>
          </label>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="ads-settings-section" aria-labelledby="mobileAdsHeading">
    <div class="ads-settings-heading">
      <div>
        <h2 id="mobileAdsHeading">Mobile Ads</h2>
        <p>Set the number of ads per selected placement for each screen width. Selecting both positions shows that number at the top and again before the footer.</p>
      </div>
    </div>

    <div class="ads-settings-fields ads-responsive-fields">
      <?php foreach ($adSettings['responsiveAds'] as $profile):
          $suffix    = ucfirst((string) $profile['id']);
          $positions = $profile['positions'] ?? [];
          ?>
        <section class="admin-field ads-responsive-profile" aria-labelledby="ads-<?= esc($profile['id']) ?>-heading">
          <div class="ads-desktop-side-heading">
            <h3 id="ads-<?= esc($profile['id']) ?>-heading"><?= esc($profile['label']) ?></h3>
            <label class="ads-toggle">
              <input type="checkbox" name="mobile<?= $suffix ?>Enabled" <?= ! empty($profile['enabled']) ? 'checked' : '' ?>>
              <span class="ads-toggle-track" aria-hidden="true"></span>
              <span class="ads-toggle-label">
                <span class="ads-toggle-on">Enabled</span>
                <span class="ads-toggle-off">Disabled</span>
              </span>
            </label>
          </div>
          <label class="admin-field ads-desktop-count-field">
            <span>Number of ads (max 3)</span>
            <select name="mobile<?= $suffix ?>Count" class="admin-status-filter">
              <?php for ($count = 1; $count <= 3; $count += 1): ?>
                <option value="<?= $count ?>" <?= (int) $profile['count'] === $count ? 'selected' : '' ?>><?= $count ?></option>
              <?php endfor; ?>
            </select>
          </label>
          <fieldset class="admin-field ads-mobile-positions">
            <legend>Placement</legend>
            <label>
              <input type="checkbox" name="mobile<?= $suffix ?>Positions[]" value="top" <?= in_array('top', $positions, true) ? 'checked' : '' ?>>
              <span>After featured / main banner</span>
            </label>
            <label>
              <input type="checkbox" name="mobile<?= $suffix ?>Positions[]" value="bottom" <?= in_array('bottom', $positions, true) ? 'checked' : '' ?>>
              <span>Before footer</span>
            </label>
          </fieldset>
        </section>
      <?php endforeach; ?>
    </div>
  </section>

  <div class="ads-settings-actions">
    <button type="submit" class="btn primary">
      <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Save Ad Settings
    </button>
  </div>
</form>

<?= view('partials/footer') ?>
