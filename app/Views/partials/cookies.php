<section class="cookie-banner" id="cookieBanner" aria-labelledby="cookieBannerTitle" hidden>
  <button class="cookie-banner-close" type="button" aria-label="Decline optional cookies" data-cookie-choice="essential">
    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
  </button>
  <div class="cookie-banner-copy">
    <i class="fa-solid fa-cookie-bite cookie-banner-icon" aria-hidden="true"></i>
    <div>
      <h2 id="cookieBannerTitle">Cookie &amp; Data Policy</h2>
      <p>Choose whether to save optional display preferences or load advertising. Community comments are public, and likes are remembered with an anonymous browser cookie.</p>
    </div>
  </div>
  <div class="cookie-banner-actions">
    <button class="cookie-button cookie-button-secondary" type="button" id="openCookieSettings">Customize Cookies</button>
    <button class="cookie-button cookie-button-primary" type="button" data-cookie-choice="all">Accept All</button>
  </div>
</section>

<div class="cookie-settings-backdrop" id="cookie-settings" hidden>
  <section class="cookie-settings" role="dialog" aria-modal="true" aria-labelledby="cookieSettingsTitle" aria-describedby="cookieSettingsDescription">
    <button class="cookie-settings-close" type="button" aria-label="Close cookie settings" data-cookie-close>
      <i class="fa-solid fa-xmark" aria-hidden="true"></i>
    </button>
    <div class="cookie-settings-heading">
      <i class="fa-solid fa-cookie-bite cookie-banner-icon" aria-hidden="true"></i>
      <div>
        <h2 id="cookieSettingsTitle">Customize Cookies</h2>
        <p id="cookieSettingsDescription">Choose whether to save optional display preferences or load third-party advertising. See the Privacy Policy for details about community comments and likes.</p>
      </div>
    </div>

    <div class="cookie-category-list">
      <article class="cookie-category">
        <div>
          <h3>Consent Choice <span class="cookie-required-label">Required</span></h3>
          <p>Store your consent choices in this browser. Community comments are public, and likes use an anonymous browser cookie.</p>
        </div>
        <span class="cookie-required-indicator" aria-label="Always active"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
      </article>

      <article class="cookie-category">
        <div>
          <h3>Display Preferences</h3>
          <p>Remember your light/dark theme and Eco View choice for your next visit.</p>
        </div>
        <label class="cookie-switch">
          <input type="checkbox" id="cookiePreferencesToggle">
          <span class="cookie-switch-track" aria-hidden="true"></span>
          <span class="sr-only">Allow display preferences to be stored</span>
        </label>
      </article>

      <article class="cookie-category">
        <div>
          <h3>Third-Party Advertising</h3>
          <p>Allow the external advertising script and its banner placements to load directly. External scripts make network requests to the ad provider; see the Privacy Policy.</p>
        </div>
        <label class="cookie-switch">
          <input type="checkbox" id="cookieAdvertisingToggle">
          <span class="cookie-switch-track" aria-hidden="true"></span>
          <span class="sr-only">Allow third-party advertising</span>
        </label>
      </article>
    </div>

    <div class="cookie-settings-actions">
      <button class="cookie-button cookie-button-secondary" type="button" data-cookie-choice="all">Accept All</button>
      <button class="cookie-button cookie-button-secondary" type="button" data-cookie-choice="essential">Essential Only</button>
      <button class="cookie-button cookie-button-primary" type="button" id="saveCookieSettings">Save Preferences</button>
    </div>
  </section>
</div>
